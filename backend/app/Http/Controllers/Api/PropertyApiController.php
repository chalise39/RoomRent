<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MarketplaceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PropertyApiController extends Controller
{
    public function __construct(private readonly MarketplaceService $marketplace)
    {
    }

    public function index(Request $request)
    {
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
            ->where('properties.status', 'approved')
            ->where('properties.availability_status', 'available');

        if ($request->filled('district')) {
            $query->where('properties.district', (string) $request->input('district'));
        }

        if ($request->filled('property_type')) {
            $query->where('properties.property_type', (string) $request->input('property_type'));
        }

        return response()->json([
            'success' => true,
            'data' => [
                'properties' => $query->orderByDesc('properties.created_at')->paginate(10),
            ],
        ]);
    }

    public function show(Request $request, int $property)
    {
        $listing = DB::table('properties')
            ->leftJoin('users', 'users.id', '=', 'properties.user_id')
            ->select('properties.*', 'users.full_name as owner_name')
            ->where('properties.id', $property)
            ->first();

        abort_if(! $listing, 404);

        $userId = (int) $request->attributes->get('api_user_id', 0);
        $isOwner = $userId && $userId === (int) $listing->user_id;
        abort_if(! $isOwner && $listing->status !== 'approved', 403);

        if (! $isOwner) {
            DB::table('properties')->where('id', $property)->increment('view_count');
            $listing->view_count = ((int) $listing->view_count) + 1;
        }

        $detailUnlocked = false;
        $contactUnlocked = false;
        if ($userId) {
            $detailUnlocked = DB::table('property_unlocks')->where('user_id', $userId)->where('property_id', $property)->where('unlock_type', 'details')->exists();
            $contactUnlocked = DB::table('property_unlocks')->where('user_id', $userId)->where('property_id', $property)->where('unlock_type', 'contact')->exists();
        }

        return response()->json([
            'success' => true,
            'data' => [
                'property' => [
                    'id' => $listing->id,
                    'title' => $listing->title,
                    'property_type' => $listing->property_type,
                    'province' => $listing->province,
                    'district' => $listing->district,
                    'area' => $listing->area,
                    'price' => $listing->price,
                    'bedrooms' => $listing->bedrooms,
                    'bathrooms' => $listing->bathrooms,
                    'availability_status' => $listing->availability_status,
                    'available_from' => $listing->available_from,
                    'available_until' => $listing->available_until,
                    'availability_message' => $this->marketplace->propertyAvailabilityMessage($listing),
                    'view_count' => (int) $listing->view_count,
                    'description' => ($detailUnlocked || $isOwner) ? $listing->description : null,
                    'exact_address' => ($detailUnlocked || $isOwner) ? $listing->exact_address : null,
                    'contact_name' => ($contactUnlocked || $isOwner) ? $listing->contact_name : null,
                    'contact_phone' => ($contactUnlocked || $isOwner) ? $listing->contact_phone : null,
                    'contact_email' => ($contactUnlocked || $isOwner) ? $listing->contact_email : null,
                    'detail_unlocked' => $detailUnlocked || $isOwner,
                    'contact_unlocked' => $contactUnlocked || $isOwner,
                    'pricing' => [
                        'details' => $this->marketplace->getFeatureCharge('view_details', (int) $this->marketplace->getSetting('view_property_cost', 2), $userId ?: null),
                        'contact' => $this->marketplace->getFeatureCharge('contact_owner', (int) $this->marketplace->getSetting('contact_owner_cost', 3), $userId ?: null),
                    ],
                    'images' => DB::table('property_images')->where('property_id', $property)->orderBy('sort_order')->pluck('image_url'),
                    'features' => DB::table('property_features')->where('property_id', $property)->pluck('feature_key'),
                ],
                'monetization' => $this->marketplace->monetizationSnapshot($userId ?: null),
            ],
        ]);
    }

    public function mine(Request $request)
    {
        $userId = (int) $request->attributes->get('api_user_id');

        return response()->json([
            'success' => true,
            'data' => [
                'properties' => DB::table('properties')->where('user_id', $userId)->latest('id')->get(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $userId = (int) $request->attributes->get('api_user_id');
        $request->merge([
            'availability_status' => $request->input('availability_status', 'available'),
        ]);
        $data = $request->validate([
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
            'is_negotiable' => ['nullable', 'boolean'],
            'contact_name' => ['required', 'string', 'max:150'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'availability_status' => ['required', 'in:available,reserved,booked,sold,rented,inactive'],
            'available_from' => ['nullable', 'date'],
            'available_until' => ['nullable', 'date', 'after_or_equal:available_from'],
            'image_urls' => ['required', 'array', 'min:1'],
            'image_urls.*' => ['required', 'string'],
            'features' => ['nullable', 'array'],
            'features.*' => ['required', 'string'],
        ]);

        $cost = $this->marketplace->getFeatureCharge('list_property', (int) $this->marketplace->getSetting('list_property_cost', 5), $userId);

        try {
            $propertyId = DB::transaction(function () use ($userId, $data, $cost) {
                $propertyId = DB::table('properties')->insertGetId([
                    'user_id' => $userId,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'property_type' => $data['property_type'],
                    'province' => $data['province'],
                    'district' => $data['district'],
                    'area' => $data['area'],
                    'exact_address' => $data['exact_address'] ?? null,
                    'bedrooms' => $data['bedrooms'] ?? null,
                    'bathrooms' => $data['bathrooms'] ?? null,
                    'area_value' => $data['area_value'] ?? null,
                    'area_unit' => $data['area_unit'] ?? null,
                    'price' => $data['price'],
                    'is_negotiable' => (bool) ($data['is_negotiable'] ?? false),
                    'contact_name' => $data['contact_name'],
                    'contact_phone' => $data['contact_phone'],
                    'contact_email' => $data['contact_email'] ?? null,
                    'status' => 'pending',
                    'availability_status' => $data['availability_status'],
                    'available_from' => $data['available_from'] ?? null,
                    'available_until' => $data['available_until'] ?? null,
                    'availability_confirmed_at' => now(),
                    'expires_at' => now()->addDays((int) $this->marketplace->getSetting('property_expiry_days', 90)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($data['image_urls'] as $index => $image) {
                    DB::table('property_images')->insert([
                        'property_id' => $propertyId,
                        'image_url' => $image,
                        'sort_order' => $index + 1,
                        'is_thumbnail' => $index === 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                foreach ($data['features'] ?? [] as $feature) {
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
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'INSUFFICIENT_COINS',
                    'message' => $e->getMessage(),
                ],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'property_id' => $propertyId,
            ],
            'message' => 'Property submitted for approval.',
        ], 201);
    }

    public function unlockDetails(Request $request, int $property)
    {
        return $this->unlock($request, $property, 'details', $this->marketplace->getFeatureCharge('view_details', (int) $this->marketplace->getSetting('view_property_cost', 2), (int) $request->attributes->get('api_user_id')), 'Unlocked full property details');
    }

    public function contactOwner(Request $request, int $property)
    {
        return $this->unlock($request, $property, 'contact', $this->marketplace->getFeatureCharge('contact_owner', (int) $this->marketplace->getSetting('contact_owner_cost', 3), (int) $request->attributes->get('api_user_id')), 'Unlocked owner contact information');
    }

    private function unlock(Request $request, int $propertyId, string $type, int $cost, string $description)
    {
        $userId = (int) $request->attributes->get('api_user_id');
        $property = DB::table('properties')->find($propertyId);
        abort_if(! $property, 404);

        if (! $this->marketplace->propertyIsAvailable($property)) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'PROPERTY_UNAVAILABLE',
                    'message' => $this->marketplace->propertyAvailabilityMessage($property),
                ],
            ], 422);
        }

        if (! DB::table('property_unlocks')->where('user_id', $userId)->where('property_id', $propertyId)->where('unlock_type', $type)->exists()) {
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
                return response()->json([
                    'success' => false,
                    'error' => [
                        'code' => 'INSUFFICIENT_COINS',
                        'message' => $e->getMessage(),
                    ],
                ], 422);
            }
        }

        return response()->json([
            'success' => true,
            'message' => ucfirst($type).' unlocked successfully.',
        ]);
    }
}
