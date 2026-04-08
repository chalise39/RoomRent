# API Contract Draft

This file defines an initial API contract for the RealEstate Nepal marketplace. It is intentionally implementation-agnostic and should be refined into OpenAPI once the backend framework is chosen.

## Conventions

- Base path: `/api`
- Authentication: bearer token or secure session cookie
- Response shape:

```json
{
  "success": true,
  "data": {},
  "message": "Optional message"
}
```

- Error shape:

```json
{
  "success": false,
  "error": {
    "code": "INSUFFICIENT_COINS",
    "message": "You need 3 coins to contact the owner."
  }
}
```

## Auth

### `POST /api/auth/register`

Creates an unverified user and sends OTP.

Request:

```json
{
  "fullName": "Sita Sharma",
  "email": "sita@example.com",
  "phone": "9812345678",
  "password": "strong-password"
}
```

### `POST /api/auth/verify-otp`

Verifies OTP and credits signup bonus coins.

Request:

```json
{
  "userId": 1,
  "otp": "123456"
}
```

### `POST /api/auth/login`

Authenticates a verified user.

## Wallet and Payments

### `GET /api/user/coins`

Returns the current balance and optionally current platform prices.

### `GET /api/user/coin-transactions`

Returns paginated coin ledger entries.

### `GET /api/payments/packages`

Returns currently active coin packages and gateway options.

### `POST /api/payments/initiate`

Starts a payment.

Request:

```json
{
  "packageName": "Standard",
  "gateway": "esewa"
}
```

### `POST /api/payments/esewa/callback`

Receives Esewa payment confirmation.

### `POST /api/payments/khalti/callback`

Receives Khalti payment confirmation.

### `GET /api/payments/history`

Returns payment transaction history.

## Properties

### `GET /api/properties`

Public browse endpoint with filters:

- `propertyType`
- `province`
- `district`
- `area`
- `minPrice`
- `maxPrice`
- `status`
- `sort`
- `page`
- `limit`

### `GET /api/properties/:id/preview`

Returns free preview data only.

### `POST /api/properties`

Creates a property in pending status and deducts listing coins.

Request:

```json
{
  "title": "2BHK Apartment in Baneshwor",
  "description": "Well-lit apartment with parking.",
  "propertyType": "apartment",
  "location": {
    "province": "Bagmati",
    "district": "Kathmandu",
    "area": "Baneshwor",
    "exactAddress": "Baneshwor Chowk",
    "latitude": 27.6901,
    "longitude": 85.3488
  },
  "specifications": {
    "bedrooms": 2,
    "bathrooms": 2,
    "areaValue": 1200,
    "areaUnit": "sqft",
    "features": ["parking", "lift", "water_24_7"]
  },
  "pricing": {
    "price": 7500000,
    "isNegotiable": true
  },
  "contact": {
    "name": "Sita Sharma",
    "phone": "9812345678",
    "email": "sita@example.com"
  },
  "images": [
    "https://cdn.example.com/image-1.jpg"
  ]
}
```

### `PUT /api/properties/:id`

Updates property content and optionally deducts edit coins depending on rules.

### `POST /api/properties/:id/refresh`

Refreshes listing recency and deducts refresh coins.

### `POST /api/properties/:id/view-details`

Unlocks full property details for the current user.

Response data should include:

- full image set
- precise address and map data
- full specifications
- whether contact remains locked

### `POST /api/properties/:id/contact-owner`

Unlocks owner contact information for the current user.

### `POST /api/properties/:id/boost`

Applies a boost to the property.

Request:

```json
{
  "boostType": "featured"
}
```

### `GET /api/my-properties`

Returns the authenticated user's listings.

### `POST /api/properties/:id/favorite`

Adds a listing to favorites.

### `DELETE /api/properties/:id/favorite`

Removes a listing from favorites.

## Notifications

### `GET /api/notifications`

Returns recent notifications for the authenticated user.

### `POST /api/notifications/:id/read`

Marks one notification as read.

## Admin

All admin routes require elevated permissions.

### `GET /api/admin/properties`

Returns listings with moderation filters such as `status`, `userId`, `dateFrom`, and `dateTo`.

### `POST /api/admin/properties/:id/approve`

Approves a pending property.

### `POST /api/admin/properties/:id/reject`

Rejects a property with a reason.

### `GET /api/admin/users`

Returns user management data.

### `POST /api/admin/users/:id/suspend`

Suspends a user account.

### `POST /api/admin/users/:id/activate`

Reactivates a user account.

### `POST /api/admin/users/:id/adjust-coins`

Manually adds or deducts coins and creates an audit entry.

Request:

```json
{
  "amount": 10,
  "reason": "Support refund"
}
```

### `GET /api/admin/payments`

Returns payment transactions with filters like `status`, `gateway`, and `period`.

### `GET /api/admin/analytics`

Returns summarized metrics for user growth, listings, revenue, and coin movement.

### `GET /api/admin/settings`

Returns configurable system settings.

### `PUT /api/admin/settings`

Updates one or more setting values.

