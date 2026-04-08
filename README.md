# RealEstate Nepal

RealEstate Nepal is a coin-based property marketplace for Nepal. Instead of separating buyers, sellers, and agents into different account types, the platform uses one unified user model and a virtual coin wallet. Users spend coins to perform platform actions such as listing properties, unlocking details, contacting owners, editing listings, and boosting visibility.

This document converts the raw project brief into a cleaner product and technical specification that can guide design and implementation.

## 1. Product Summary

### Core idea

- Every account is a `User`.
- Users can both browse and list properties from the same dashboard.
- Actions on the platform consume coins.
- Coins are purchased with NPR through local gateways like Esewa and Khalti.
- Admins approve listings, manage users, monitor payments, adjust platform settings, and review analytics.

### Why this model

- Simpler than separate buyer/seller/agent account types
- More flexible than fixed monthly subscription packages
- Easier to scale from casual users to professional agents
- Clearer revenue model through pay-per-action monetization

## 2. Primary User Roles

### User

A single user account can do all of the following:

- register and verify identity through OTP
- receive welcome coins
- buy additional coin packages
- create and manage property listings
- browse public listings for free
- spend coins to unlock premium actions
- save favorites and contact owners

### Admin

An admin manages platform trust, economics, and operations:

- approve or reject property listings
- review payment activity
- adjust user coins manually for refunds or bonuses
- suspend or activate user accounts
- view platform analytics
- update system settings like pricing and limits

## 3. Coin Economy

### Default action pricing

| Action | Coin Cost |
| --- | ---: |
| List a property | 5 |
| View full property details | 2 |
| Contact owner | 3 |
| Edit property | 2 |
| Refresh listing | 3 |
| Highlight boost | 10 |
| Featured boost | 15 |
| Premium boost | 20 |

### Default coin packages

| Package | Coins | Price (NPR) |
| --- | ---: | ---: |
| Starter | 10 | 100 |
| Standard | 25 | 200 |
| Premium | 55 | 350 |
| Enterprise | 120 | 600 |

### Additional rules

- New users receive a signup bonus of 5 coins after successful verification.
- Coin pricing and package definitions should be configurable by admins.
- Every coin balance change must generate an auditable transaction record.

## 4. Main User Flows

### Registration and verification

1. User submits name, email, phone, and password.
2. Backend validates uniqueness and creates an unverified account.
3. System generates and sends OTP via SMS and/or email.
4. User submits OTP.
5. Backend verifies OTP, marks account as verified, issues auth token, and credits welcome coins.

### Buying coins

1. User opens the coin purchase page.
2. User selects a package.
3. User chooses a payment gateway such as Esewa or Khalti.
4. Payment is initiated and verified through the gateway callback or polling flow.
5. On success, the user wallet is credited and a payment plus coin transaction is stored.

### Listing a property

1. User opens the property submission form.
2. System checks whether the user has enough coins.
3. User submits property details, pricing, location, specifications, images, and contact info.
4. Backend validates inputs and uploads images.
5. Property is created with `pending` status.
6. Listing coins are deducted.
7. A coin transaction is recorded.
8. Admin is notified for review.

### Viewing premium property details

1. User browses public property cards for free.
2. When the user requests full details, the system checks required coins.
3. If sufficient, coins are deducted and access is granted.
4. The system records the paid access so the user does not need to repay for the same action unless business rules require it.

### Contacting owner

1. User selects `Contact Owner`.
2. System checks contact unlock cost.
3. Coins are deducted.
4. Phone, WhatsApp, or email contact details are revealed.
5. A transaction log records the unlock event.

### Boosting a property

1. Owner opens their listing management area.
2. User selects a boost type.
3. System checks available balance.
4. Coins are deducted.
5. Boost metadata is applied to the listing with a defined duration.

## 5. Functional Requirements

### Authentication and accounts

- email and phone based registration
- password hashing
- OTP verification with expiry
- login and JWT or session-based authentication
- profile management
- wallet balance display

### Property management

- create property listing
- upload and manage multiple images
- draft, pending, approved, rejected, expired, and boosted listing states
- edit listing with optional coin charge
- refresh listing with optional coin charge
- favorites and saved properties
- public browsing with filters

### Search and discovery

- search by property type
- filter by location
- filter by price range
- basic free previews in listing cards
- featured and premium sections

### Wallet and billing

- coin wallet per user
- coin purchase history
- coin spend history
- payment gateway integration
- successful, pending, failed, and refunded payment states

### Notifications

- OTP delivery notifications
- listing submission notifications
- admin approval or rejection notifications
- payment success/failure notifications
- boost expiry or listing expiry reminders

### Admin features

- property moderation queue
- user management
- payment monitoring
- manual coin adjustments
- analytics dashboard
- system settings management

## 6. Non-Functional Requirements

- secure authentication and password storage
- strong audit logging for money-like coin operations
- transactional consistency when deducting or crediting coins
- scalable image storage using object storage such as S3-compatible services
- admin-only access control for moderation and settings
- observability for failed payments and suspicious activity
- localized UX for Nepal including NPR and local payment methods

## 7. Suggested Data Model

### users

- id
- full_name
- email
- phone
- password_hash
- email_verified
- phone_verified
- status
- coin_balance
- created_at
- updated_at

### otp_verifications

- id
- user_id
- otp_code
- channel
- expires_at
- verified_at

### properties

- id
- user_id
- title
- description
- property_type
- province
- district
- area
- exact_address
- latitude
- longitude
- bedrooms
- bathrooms
- area_value
- area_unit
- price
- is_negotiable
- contact_name
- contact_phone
- contact_email
- status
- approval_notes
- approved_by
- approved_at
- expires_at
- created_at
- updated_at

### property_images

- id
- property_id
- image_url
- sort_order
- is_thumbnail
- created_at

### property_features

- id
- property_id
- feature_key

### favorites

- id
- user_id
- property_id
- created_at

### coin_transactions

- id
- user_id
- type
- amount
- balance_before
- balance_after
- related_type
- related_id
- description
- created_by
- created_at

### payment_transactions

- id
- user_id
- gateway
- external_transaction_id
- package_name
- amount_npr
- coins_credited
- status
- gateway_payload
- created_at
- updated_at

### property_unlocks

- id
- user_id
- property_id
- unlock_type
- coin_cost
- created_at

### property_boosts

- id
- property_id
- boost_type
- coin_cost
- starts_at
- ends_at
- created_at

### notifications

- id
- user_id
- type
- title
- body
- is_read
- related_type
- related_id
- created_at

### admin_users

- id
- full_name
- email
- password_hash
- role
- status
- created_at

### admin_actions

- id
- admin_user_id
- action_type
- target_type
- target_id
- payload
- created_at

### system_settings

- id
- setting_key
- setting_value
- updated_by
- updated_at

## 8. API Surface Proposal

### Auth

- `POST /api/auth/register`
- `POST /api/auth/verify-otp`
- `POST /api/auth/login`
- `POST /api/auth/resend-otp`
- `GET /api/auth/me`

### User and wallet

- `GET /api/user/profile`
- `PUT /api/user/profile`
- `GET /api/user/coins`
- `GET /api/user/coin-transactions`

### Payments

- `GET /api/payments/packages`
- `POST /api/payments/initiate`
- `POST /api/payments/esewa/callback`
- `POST /api/payments/khalti/callback`
- `GET /api/payments/history`

### Properties

- `GET /api/properties`
- `GET /api/properties/:id/preview`
- `POST /api/properties`
- `PUT /api/properties/:id`
- `POST /api/properties/:id/refresh`
- `POST /api/properties/:id/view-details`
- `POST /api/properties/:id/contact-owner`
- `POST /api/properties/:id/boost`
- `GET /api/my-properties`
- `POST /api/properties/:id/favorite`
- `DELETE /api/properties/:id/favorite`

### Notifications

- `GET /api/notifications`
- `POST /api/notifications/:id/read`

### Admin

- `GET /api/admin/properties`
- `POST /api/admin/properties/:id/approve`
- `POST /api/admin/properties/:id/reject`
- `GET /api/admin/users`
- `POST /api/admin/users/:id/suspend`
- `POST /api/admin/users/:id/activate`
- `POST /api/admin/users/:id/adjust-coins`
- `GET /api/admin/payments`
- `GET /api/admin/analytics`
- `GET /api/admin/settings`
- `PUT /api/admin/settings`

## 9. Important Business Rules

- A user must have enough balance before any paid action is completed.
- Coin deduction and action fulfillment must happen in a single database transaction.
- Failed payment attempts must never credit coins.
- Admin coin adjustments must record both actor and reason.
- Approved listings are publicly visible; pending or rejected listings are not.
- Boost priority should be deterministic when multiple listings are boosted.
- Repeated unlock rules should be explicit:
  - either charge every time
  - or persist unlock access per user and property

## 10. Risks and Design Decisions to Clarify

- Should phone verification be mandatory or optional?
- Should users repay coins when editing only minor listing details?
- Does unlocking full details also include owner contact, or is contact always separate?
- How long should a property detail unlock remain valid?
- Are manual payment verification flows required for failed or pending gateway responses?
- Should agents get any extra tools beyond higher-volume usage with the same user model?
- What abuse-prevention rules are needed for spam listings and repeated fake accounts?

## 11. Recommended MVP Scope

### Phase 1

- user registration, login, and OTP verification
- signup bonus coins
- wallet balance and transaction history
- property creation with image upload
- admin property approval
- public listing browse and search
- coin purchase packages
- one working payment gateway
- paid full-detail unlock
- paid contact unlock
- simple property boost
- admin settings for pricing

### Phase 2

- favorites
- notifications center
- second payment gateway
- advanced analytics
- refunds and manual transaction workflows
- expiry reminders and auto-expiry

### Phase 3

- recommendations
- fraud detection
- agent productivity tools
- reporting exports
- marketing and campaign tooling

## 12. Suggested Tech Stack

This can be implemented in many ways, but a practical modern stack would be:

- Frontend: Next.js or React
- Backend: Node.js with Express, NestJS, or Next.js API routes
- Database: PostgreSQL or MySQL
- Cache/queue: Redis
- Storage: S3-compatible object storage
- Auth: JWT with refresh tokens or secure session-based auth
- Payments: Esewa and Khalti integrations
- Deployment: Vercel for frontend plus a VPS, Render, Railway, or similar for backend services

## 13. Build Order

1. Set up project repository structure and environment configuration.
2. Implement auth, OTP flow, and user wallet model.
3. Implement coin transaction ledger and payment package configuration.
4. Implement property submission, storage, and moderation workflow.
5. Implement public browse plus paid unlock flows.
6. Add payment gateway integration.
7. Add admin management screens and analytics basics.
8. Harden security, logging, and operational tooling.

## 14. Next Recommended Deliverables

The most useful next files to create from here are:

- a product requirements document
- a database schema
- API contracts
- a frontend route map
- an MVP implementation scaffold

If we continue in this workspace, the next practical step is to generate the actual app skeleton and database schema from this README.
