<?php

namespace App\Http\Controllers;

use App\Services\MarketplaceService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PropertyController extends Controller
{
    public function __construct(private readonly MarketplaceService $marketplace)
    {
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $query = DB::table('properties')
            ->leftJoin('property_images', function ($join) {
                $join->on('property_images.property_id', '=', 'properties.id')
                    ->where('property_images.is_thumbnail', true);
            })
            ->select(
                'properties.id',
                'properties.title',
                'properties.property_type',
                'properties.province',
                'properties.district',
                'properties.area',
                'properties.price',
                'properties.bedrooms',
                'properties.bathrooms',
                'properties.status',
                'properties.availability_status',
                'properties.available_from',
                'properties.available_until',
                'property_images.image_url as thumbnail'
            )
            ->where('properties.status', 'approved');

        if (! $request->boolean('include_unavailable')) {
            $query->where('properties.availability_status', 'available');
        }

        if ($search !== '') {
            $query->where(function ($inner) use ($search) {
                $inner->where('properties.title', 'like', '%'.$search.'%')
                    ->orWhere('properties.area', 'like', '%'.$search.'%')
                    ->orWhere('properties.district', 'like', '%'.$search.'%')
                    ->orWhere('properties.province', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('district')) {
            $query->where('properties.district', (string) $request->input('district'));
        }

        if ($request->filled('property_type')) {
            $query->where('properties.property_type', (string) $request->input('property_type'));
        }

        $properties = $query->orderByDesc('properties.created_at')->paginate(9)->withQueryString();
        $properties->getCollection()->transform(function ($property) {
            $property->thumbnail = $this->resolveDisplayImageUrl($property->thumbnail);

            return $property;
        });
        $districts = DB::table('properties')->distinct()->orderBy('district')->pluck('district');
        $types = DB::table('properties')->distinct()->orderBy('property_type')->pluck('property_type');

        return view('properties.index', compact('properties', 'districts', 'types', 'search'));
    }

    public function show(Request $request, int $property)
    {
        $listing = DB::table('properties')
            ->leftJoin('users', 'users.id', '=', 'properties.user_id')
            ->select('properties.*', 'users.full_name as owner_name')
            ->where('properties.id', $property)
            ->first();

        abort_if(! $listing, 404);

        $sessionUserId = (int) $request->session()->get('user_id', 0);
        $isOwner = $sessionUserId && $sessionUserId === (int) $listing->user_id;

        abort_if(! $isOwner && ! in_array($listing->status, ['approved'], true), 403);

        $viewSessionKey = 'property_viewed_'.$property;
        if (! $isOwner && ! $request->session()->has($viewSessionKey)) {
            DB::table('properties')->where('id', $property)->increment('view_count');
            $request->session()->put($viewSessionKey, true);
            $listing->view_count = ((int) $listing->view_count) + 1;
        }

        $images = DB::table('property_images')->where('property_id', $property)->orderBy('sort_order')->get()
            ->map(function ($image) {
                $image->image_url = $this->resolveDisplayImageUrl($image->image_url);

                return $image;
            });
        $features = DB::table('property_features')->where('property_id', $property)->pluck('feature_key');
        $detailUnlocked = false;
        $contactUnlocked = false;
        $isFavorite = false;
        $isAvailable = $this->marketplace->propertyIsAvailable($listing);
        $availabilityMessage = $this->marketplace->propertyAvailabilityMessage($listing);
        $similarProperties = DB::table('properties')
            ->leftJoin('property_images', function ($join) {
                $join->on('property_images.property_id', '=', 'properties.id')
                    ->where('property_images.is_thumbnail', true);
            })
            ->select(
                'properties.id',
                'properties.title',
                'properties.property_type',
                'properties.area',
                'properties.district',
                'properties.price',
                'property_images.image_url as thumbnail'
            )
            ->where('properties.id', '!=', $property)
            ->where('properties.status', 'approved')
            ->where('properties.availability_status', 'available')
            ->where('properties.property_type', $listing->property_type)
            ->orderByDesc('properties.created_at')
            ->limit(2)
            ->get()
            ->map(function ($similar) {
                $similar->thumbnail = $this->resolveDisplayImageUrl($similar->thumbnail);

                return $similar;
            });

        if ($sessionUserId) {
            $detailUnlocked = DB::table('property_unlocks')
                ->where('user_id', $sessionUserId)
                ->where('property_id', $property)
                ->where('unlock_type', 'details')
                ->exists();

            $contactUnlocked = DB::table('property_unlocks')
                ->where('user_id', $sessionUserId)
                ->where('property_id', $property)
                ->where('unlock_type', 'contact')
                ->exists();

            $isFavorite = DB::table('favorites')
                ->where('user_id', $sessionUserId)
                ->where('property_id', $property)
                ->exists();
        }

        return view('properties.show', [
            'property' => $listing,
            'images' => $images,
            'features' => $features,
            'isOwner' => $isOwner,
            'isAvailable' => $isAvailable,
            'availabilityMessage' => $availabilityMessage,
            'detailUnlocked' => $detailUnlocked || $isOwner,
            'contactUnlocked' => $contactUnlocked || $isOwner,
            'isFavorite' => $isFavorite,
            'similarProperties' => $similarProperties,
            'monetization' => $this->marketplace->monetizationSnapshot($sessionUserId ?: null),
            'availabilityStatuses' => $this->marketplace->availabilityStatuses(),
            'costs' => [
                'details' => $this->marketplace->getFeatureCharge('view_details', (int) $this->marketplace->getSetting('view_property_cost', 2), $sessionUserId ?: null),
                'contact' => $this->marketplace->getFeatureCharge('contact_owner', (int) $this->marketplace->getSetting('contact_owner_cost', 3), $sessionUserId ?: null),
                'refresh' => $this->marketplace->getFeatureCharge('refresh_listing', (int) $this->marketplace->getSetting('refresh_listing_cost', 3), $sessionUserId ?: null),
                'reactivate' => $this->marketplace->getFeatureCharge('refresh_listing', (int) $this->marketplace->getSetting('refresh_listing_cost', 3), $sessionUserId ?: null),
            ],
        ]);
    }

    public function create(Request $request)
    {
        return view('properties.create', [
            'costs' => ['list' => $this->marketplace->getFeatureCharge('list_property', (int) $this->marketplace->getSetting('list_property_cost', 5), (int) $request->session()->get('user_id'))],
            'monetization' => $this->marketplace->monetizationSnapshot((int) $request->session()->get('user_id')),
            'availabilityStatuses' => $this->marketplace->availabilityStatuses(),
        ]);
    }

    public function store(Request $request)
    {
        $userId = (int) $request->session()->get('user_id');
        $data = $this->validateProperty($request);
        $cost = $this->marketplace->getFeatureCharge('list_property', (int) $this->marketplace->getSetting('list_property_cost', 5), $userId);

        try {
            $propertyId = DB::transaction(function () use ($request, $data, $userId, $cost) {
                $propertyId = DB::table('properties')->insertGetId([
                    'user_id' => $userId,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'property_type' => $data['property_type'],
                    'province' => $data['province'],
                    'district' => $data['district'],
                    'area' => $data['area'],
                    'exact_address' => $data['exact_address'] ?: null,
                    'bedrooms' => $data['bedrooms'] ?: null,
                    'bathrooms' => $data['bathrooms'] ?: null,
                    'area_value' => $data['area_value'] ?: null,
                    'area_unit' => $data['area_unit'] ?: null,
                    'price' => $data['price'],
                    'is_negotiable' => ! empty($data['is_negotiable']),
                    'contact_name' => $data['contact_name'],
                    'contact_phone' => $data['contact_phone'],
                    'contact_email' => $data['contact_email'] ?: null,
                    'status' => 'pending',
                    'availability_status' => $data['availability_status'],
                    'available_from' => $data['available_from'] ?? null,
                    'available_until' => $data['available_until'] ?? null,
                    'availability_confirmed_at' => now(),
                    'expires_at' => now()->addDays((int) $this->marketplace->getSetting('property_expiry_days', 90)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($this->resolveImagePaths($request, $data) as $index => $url) {
                    DB::table('property_images')->insert([
                        'property_id' => $propertyId,
                        'image_url' => $url,
                        'sort_order' => $index + 1,
                        'is_thumbnail' => $index === 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                foreach ($this->extractList($data['features'] ?? '') as $feature) {
                    DB::table('property_features')->insert([
                        'property_id' => $propertyId,
                        'feature_key' => $feature,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                if ($cost > 0) {
                    $this->marketplace->spendCoins($userId, $cost, 'spent', 'Listed property', 'property_list', $propertyId);
                }

                return $propertyId;
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $this->marketplace->notifyUser($userId, 'listing', 'Property submitted', 'Your property was sent to admin review.', 'property', $propertyId);

        return redirect()->route('dashboard')->with('success', 'Property submitted for approval.');
    }

    public function edit(Request $request, int $property)
    {
        $userId = (int) $request->session()->get('user_id');
        $listing = DB::table('properties')->where('id', $property)->where('user_id', $userId)->first();
        abort_if(! $listing, 404);

        return view('properties.edit', [
            'property' => $listing,
            'images' => '',
            'existingImages' => DB::table('property_images')->where('property_id', $property)->orderBy('sort_order')->pluck('image_url')->map(fn ($url) => $this->resolveDisplayImageUrl($url))->all(),
            'features' => DB::table('property_features')->where('property_id', $property)->pluck('feature_key')->implode(', '),
            'costs' => ['edit' => $this->marketplace->getFeatureCharge('edit_property', (int) $this->marketplace->getSetting('edit_property_cost', 2), $userId)],
            'monetization' => $this->marketplace->monetizationSnapshot($userId),
            'availabilityStatuses' => $this->marketplace->availabilityStatuses(),
        ]);
    }

    public function update(Request $request, int $property)
    {
        $userId = (int) $request->session()->get('user_id');
        $listing = DB::table('properties')->where('id', $property)->where('user_id', $userId)->first();
        abort_if(! $listing, 404);

        $data = $this->validateProperty($request);
        $cost = $this->marketplace->getFeatureCharge('edit_property', (int) $this->marketplace->getSetting('edit_property_cost', 2), $userId);

        try {
            DB::transaction(function () use ($request, $data, $property, $userId, $cost) {
                DB::table('properties')->where('id', $property)->update([
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'property_type' => $data['property_type'],
                    'province' => $data['province'],
                    'district' => $data['district'],
                    'area' => $data['area'],
                    'exact_address' => $data['exact_address'] ?: null,
                    'bedrooms' => $data['bedrooms'] ?: null,
                    'bathrooms' => $data['bathrooms'] ?: null,
                    'area_value' => $data['area_value'] ?: null,
                    'area_unit' => $data['area_unit'] ?: null,
                    'price' => $data['price'],
                    'is_negotiable' => ! empty($data['is_negotiable']),
                    'contact_name' => $data['contact_name'],
                    'contact_phone' => $data['contact_phone'],
                    'contact_email' => $data['contact_email'] ?: null,
                    'status' => 'pending',
                    'availability_status' => $data['availability_status'],
                    'available_from' => $data['available_from'] ?? null,
                    'available_until' => $data['available_until'] ?? null,
                    'availability_confirmed_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('property_images')->where('property_id', $property)->delete();
                foreach ($this->resolveImagePaths($request, $data) as $index => $url) {
                    DB::table('property_images')->insert([
                        'property_id' => $property,
                        'image_url' => $url,
                        'sort_order' => $index + 1,
                        'is_thumbnail' => $index === 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('property_features')->where('property_id', $property)->delete();
                foreach ($this->extractList($data['features'] ?? '') as $feature) {
                    DB::table('property_features')->insert([
                        'property_id' => $property,
                        'feature_key' => $feature,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                if ($cost > 0) {
                    $this->marketplace->spendCoins($userId, $cost, 'spent', 'Edited property', 'property_edit', $property);
                }
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('dashboard')->with('success', 'Property updated and resubmitted for approval.');
    }

    public function refresh(Request $request, int $property)
    {
        $userId = (int) $request->session()->get('user_id');
        $listing = DB::table('properties')->where('id', $property)->where('user_id', $userId)->first();
        abort_if(! $listing, 404);

        $cost = $this->marketplace->getFeatureCharge('refresh_listing', (int) $this->marketplace->getSetting('refresh_listing_cost', 3), $userId);

        try {
            DB::transaction(function () use ($property, $userId, $cost) {
                DB::table('properties')->where('id', $property)->update([
                    'updated_at' => now(),
                ]);

                if ($cost > 0) {
                    $this->marketplace->spendCoins($userId, $cost, 'spent', 'Refreshed listing', 'property_refresh', $property);
                }
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Listing refreshed.');
    }

    public function updateAvailability(Request $request, int $property)
    {
        $userId = (int) $request->session()->get('user_id');
        $listing = DB::table('properties')->where('id', $property)->where('user_id', $userId)->first();
        abort_if(! $listing, 404);

        $data = $request->validate([
            'availability_status' => ['required', 'in:available,reserved,booked,sold,rented,inactive'],
            'available_from' => ['nullable', 'date'],
            'available_until' => ['nullable', 'date', 'after_or_equal:available_from'],
        ]);

        $reactivating = ($listing->availability_status ?? 'available') === 'inactive' && $data['availability_status'] === 'available';
        $cost = $reactivating
            ? $this->marketplace->getFeatureCharge('refresh_listing', (int) $this->marketplace->getSetting('refresh_listing_cost', 3), $userId)
            : 0;

        try {
            DB::transaction(function () use ($property, $userId, $data, $cost, $reactivating) {
                DB::table('properties')->where('id', $property)->update([
                    'availability_status' => $data['availability_status'],
                    'available_from' => $data['available_from'] ?? null,
                    'available_until' => $data['available_until'] ?? null,
                    'availability_confirmed_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($reactivating && $cost > 0) {
                    $this->marketplace->spendCoins($userId, $cost, 'spent', 'Reactivated listing', 'property_reactivate', $property);
                }
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $reactivating ? 'Property reactivated successfully.' : 'Availability updated successfully.');
    }

    public function unlockDetails(Request $request, int $property)
    {
        return $this->unlock($request, $property, 'details', $this->marketplace->getFeatureCharge('view_details', (int) $this->marketplace->getSetting('view_property_cost', 2), (int) $request->session()->get('user_id')), 'Unlocked full property details');
    }

    public function contactOwner(Request $request, int $property)
    {
        return $this->unlock($request, $property, 'contact', $this->marketplace->getFeatureCharge('contact_owner', (int) $this->marketplace->getSetting('contact_owner_cost', 3), (int) $request->session()->get('user_id')), 'Unlocked owner contact information');
    }

    public function boost(Request $request, int $property)
    {
        $validated = $request->validate([
            'boost_type' => ['required', 'in:highlight,featured,premium'],
        ]);

        $userId = (int) $request->session()->get('user_id');
        $listing = DB::table('properties')->where('id', $property)->where('user_id', $userId)->first();
        abort_if(! $listing, 404);
        if (! $this->marketplace->propertyIsAvailable($listing)) {
            return back()->with('error', $this->marketplace->propertyAvailabilityMessage($listing));
        }

        $costMap = [
            'highlight' => $this->marketplace->getFeatureCharge('boost_listing', (int) $this->marketplace->getSetting('highlight_boost_cost', 10), $userId),
            'featured' => $this->marketplace->getFeatureCharge('boost_listing', (int) $this->marketplace->getSetting('featured_boost_cost', 15), $userId),
            'premium' => $this->marketplace->getFeatureCharge('boost_listing', (int) $this->marketplace->getSetting('premium_boost_cost', 20), $userId),
        ];

        try {
            DB::transaction(function () use ($property, $userId, $validated, $costMap) {
                $boostId = DB::table('property_boosts')->insertGetId([
                    'property_id' => $property,
                    'boost_type' => $validated['boost_type'],
                    'coin_cost' => $costMap[$validated['boost_type']],
                    'starts_at' => now(),
                    'ends_at' => now()->addDays((int) $this->marketplace->getSetting('boost_duration_days', 7)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($costMap[$validated['boost_type']] > 0) {
                    $this->marketplace->spendCoins(
                        $userId,
                        $costMap[$validated['boost_type']],
                        'spent',
                        ucfirst($validated['boost_type']).' boost applied',
                        'property_boost',
                        $boostId
                    );
                }
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Boost applied successfully.');
    }

    public function toggleFavorite(Request $request, int $property)
    {
        $userId = (int) $request->session()->get('user_id');
        $listing = DB::table('properties')->where('id', $property)->where('status', 'approved')->first();
        abort_if(! $listing, 404);

        $existing = DB::table('favorites')
            ->where('user_id', $userId)
            ->where('property_id', $property)
            ->first();

        if ($existing) {
            DB::table('favorites')
                ->where('user_id', $userId)
                ->where('property_id', $property)
                ->delete();

            return back()->with('success', 'Property removed from favorites.');
        }

        DB::table('favorites')->insert([
            'user_id' => $userId,
            'property_id' => $property,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Property saved to favorites.');
    }

    private function unlock(Request $request, int $propertyId, string $type, int $cost, string $description)
    {
        $userId = (int) $request->session()->get('user_id');
        $property = DB::table('properties')->find($propertyId);
        abort_if(! $property, 404);

        if (! $this->marketplace->propertyIsAvailable($property)) {
            return back()->with('error', $this->marketplace->propertyAvailabilityMessage($property).' Coins were not charged.');
        }

        $existing = DB::table('property_unlocks')
            ->where('user_id', $userId)
            ->where('property_id', $propertyId)
            ->where('unlock_type', $type)
            ->exists();

        if (! $existing) {
            try {
                DB::transaction(function () use ($userId, $propertyId, $type, $cost, $description) {
                    DB::table('property_unlocks')->insert([
                        'user_id' => $userId,
                        'property_id' => $propertyId,
                        'unlock_type' => $type,
                        'coin_cost' => $cost,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    if ($cost > 0) {
                        $this->marketplace->spendCoins($userId, $cost, 'spent', $description, 'property_unlock', $propertyId);
                    }
                });
            } catch (RuntimeException $e) {
                return back()->with('error', $e->getMessage());
            }
        }

        return redirect()->route('properties.show', $propertyId)->with('success', ucfirst($type).' unlocked successfully.');
    }

    private function validateProperty(Request $request): array
    {
        $request->merge([
            'availability_status' => $request->input('availability_status', 'available'),
        ]);

        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'property_type' => ['required', 'string', 'max:50'],
            'province' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:150'],
            'exact_address' => ['nullable', 'string'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'area_value' => ['nullable', 'numeric', 'min:0'],
            'area_unit' => ['nullable', 'string', 'max:20'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_negotiable' => ['nullable'],
            'contact_name' => ['required', 'string', 'max:150'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'availability_status' => ['required', 'in:available,reserved,booked,sold,rented,inactive'],
            'available_from' => ['nullable', 'date'],
            'available_until' => ['nullable', 'date', 'after_or_equal:available_from'],
            'image_urls' => ['nullable', 'string'],
            'image_files.*' => ['nullable', 'image', 'max:5120'],
            'keep_existing_images' => ['nullable', 'array'],
            'keep_existing_images.*' => ['nullable', 'string'],
            'features' => ['nullable', 'string'],
        ]);
    }

    private function resolveImagePaths(Request $request, array $data): array
    {
        $images = [];

        foreach ($data['keep_existing_images'] ?? [] as $existingImage) {
            if (is_string($existingImage) && $existingImage !== '') {
                $images[] = $existingImage;
            }
        }

        foreach ($this->extractList($data['image_urls'] ?? '') as $url) {
            $images[] = $url;
        }

        foreach ($request->file('image_files', []) as $file) {
            if ($file instanceof UploadedFile) {
                $storedPath = $file->store('properties', 'public');
                $images[] = '/storage/'.$storedPath;
            }
        }

        if ($images === []) {
            throw new RuntimeException('At least one property image is required.');
        }

        return $images;
    }

    private function extractList(string $value): array
    {
        return array_values(array_filter(array_map(
            fn ($item) => trim($item),
            preg_split('/[\r\n,]+/', $value) ?: []
        )));
    }

    private function resolveDisplayImageUrl(?string $url): ?string
    {
        if (! $url) {
            return $url;
        }

        if (str_starts_with($url, '/storage/')) {
            return $url;
        }

        $parts = parse_url($url);

        if (($parts['scheme'] ?? null) && in_array($parts['host'] ?? '', ['localhost', '127.0.0.1'], true)) {
            $path = $parts['path'] ?? null;
            $query = isset($parts['query']) ? '?'.$parts['query'] : '';

            return $path ? $path.$query : $url;
        }

        return $url;
    }
}
