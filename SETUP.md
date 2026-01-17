# Sifar Beauty Gym - Website Setup Complete ✓

**Modern Premium Gym Website untuk Wanita** — Built with Laravel 12, Tailwind CSS v4, Vite

**Status**: ✅ Production Ready | 🔧 Ready for Payment Gateway Integration

---

## 🚀 Quick Start

```bash
# Install & setup (one time)
composer install && npm install
php artisan migrate --seed

# Build assets
npm run build

# Run server
php artisan serve

# Access
Website: http://localhost:8000
Admin: http://localhost:8000/admin
```

---

## 🎨 Design System

### Color Palette

-   **Blush Pink** (`#fff2f7`) — Primary background
-   **Rose 600** (`#e24783`) — Dark pink accent for CTAs
-   **Rose 500** (`#f16a9a`) — Secondary accent
-   **Ink** (`#1e1a1c`) — Text color
-   **Sand** (`#f9f7f8`) — Admin background

### Typography

-   **Sans-serif:** Poppins (main font, modern & friendly)
-   **Serif:** Playfair Display (headings, elegant)

### UI Components

-   **Buttons:** `btn-primary`, `btn-secondary`, `btn-ghost`
-   **Cards:** `card`, `info-card`
-   **Admin:** `admin-link`, `stat-card`
-   **Forms:** `.input` class with focus ring

---

## 📦 Project Structure

```
app/
├── Http/Controllers/
│   ├── PageController.php          # Public site pages
│   └── Admin/
│       ├── DashboardController.php
│       ├── ProgramController.php
│       ├── ScheduleController.php
│       ├── MembershipController.php
│       ├── GalleryController.php
│       ├── TestimonialController.php
│       ├── ContentController.php
│       └── PaymentController.php
├── Models/
│   ├── Program.php
│   ├── ClassSchedule.php
│   ├── Membership.php
│   ├── GalleryItem.php
│   ├── Testimonial.php
│   ├── PaymentStatus.php
│   ├── PaymentTransaction.php
│   └── Invoice.php
└── Services/
    └── Payments/
        ├── PaymentService.php               # Service container
        ├── PaymentGatewayContract.php      # Interface
        └── Gateways/
            ├── MidtransGateway.php         # Stub
            ├── XenditGateway.php           # Stub
            └── StripeGateway.php           # Stub

database/
├── migrations/
│   ├── ..._create_programs_table.php
│   ├── ..._create_memberships_table.php
│   ├── ..._create_class_schedules_table.php
│   ├── ..._create_gallery_items_table.php
│   ├── ..._create_testimonials_table.php
│   ├── ..._create_payment_statuses_table.php
│   ├── ..._create_payment_transactions_table.php
│   └── ..._create_invoices_table.php
└── seeders/
    └── DatabaseSeeder.php

resources/
├── css/
│   └── app.css                   # Tailwind + custom utilities
├── js/
│   └── app.js                    # Parallax scroll effect
└── views/
    ├── layouts/
    │   ├── app.blade.php        # Public site layout
    │   └── admin.blade.php      # Admin panel layout
    ├── pages/
    │   └── home.blade.php       # Main landing page
    └── admin/
        ├── dashboard.blade.php
        ├── programs/index.blade.php
        ├── schedules/index.blade.php
        ├── memberships/index.blade.php
        ├── gallery/index.blade.php
        ├── testimonials/index.blade.php
        ├── content/index.blade.php
        └── payments/
            ├── index.blade.php
            └── show.blade.php

routes/
└── web.php                        # All public + admin routes
```

---

## 🚀 Getting Started

### Prerequisites

-   PHP 8.2+
-   MySQL 8.0+
-   Composer
-   Node.js 18+

### Installation

```bash
# Clone or set up project
cd d:/testbar/sifar-beauty

# Install dependencies
composer install
npm install

# Generate app key
php artisan key:generate

# Run migrations & seed sample data
php artisan migrate --seed

# Build assets
npm run dev
# or production: npm run build

# Start dev server
php artisan serve
```

Visit **http://localhost:8000**

---

## 🔑 Admin Access

**Email:** `admin@sifarbeauty.gym`  
**Password:** (use Laravel Breeze default or reset with `php artisan tinker`)

Admin dashboard: `/admin` (protected by `auth` middleware)

---

## 📄 Public Pages

| Route           | Controller Method             | Features                         |
| --------------- | ----------------------------- | -------------------------------- |
| `/`             | `PageController@home`         | Hero parallax, all sections      |
| `/about`        | `PageController@about`        | Visi, misi, konsep               |
| `/programs`     | `PageController@programs`     | CRUD from admin, featured filter |
| `/schedule`     | `PageController@schedule`     | Grouped by day, dynamic          |
| `/membership`   | `PageController@membership`   | 3 tiers, featured highlight      |
| `/gallery`      | `PageController@gallery`      | Image/video grid, ordered        |
| `/testimonials` | `PageController@testimonials` | Ratings, featured first          |
| `/contact`      | `PageController@contact`      | Form + Google Maps embed         |

---

## ⚙️ Admin CRUD Modules

All admin routes are prefixed with `/admin` and require authentication.

### Program Management

-   **Create/Update/Delete** programs
-   Fields: Title, subtitle, description, level, duration, price, featured image, is_featured flag
-   Linked to class schedules

### Class Schedule Management

-   Create/Update/Delete schedules per program
-   Fields: Program, day_of_week, start_time, end_time, coach name, location, intensity, capacity, is_active
-   Grouped by day on public site

### Membership Management

-   Create/Update/Delete membership tiers
-   Fields: Name, description, price (monthly/yearly), perks (JSON array), badge color, is_featured
-   Auto-slug generation

### Gallery Management

-   Create/Update/Delete gallery items
-   Fields: Title, description, media URL, media type (image/video), display order, is_visible
-   Reorderable

### Testimonial Management

-   Create/Update/Delete testimonials
-   Fields: Member name, role, message, rating, avatar URL, published date, is_featured
-   Featured testimonials appear first on site

### Content Management

-   Placeholder for CMS-style content editing
-   Ready to integrate with headless CMS or storage backend

### Payment Management

-   View all payment transactions
-   Fields: Reference, amount, currency, status, linked product (membership/program), provider, metadata, paid_at
-   Update payment status
-   View associated invoices

---

## 💳 Payment System Architecture

### Structure

-   **PaymentService** — Main service container (registered in `AppServiceProvider`)
-   **PaymentGatewayContract** — Interface for all gateways
-   **Gateway Implementations:** MidtransGateway, XenditGateway, StripeGateway (stubs ready for integration)

### Models

-   **PaymentTransaction** — Records all transactions
-   **PaymentStatus** — Pending, Paid, Failed, Refunded
-   **Invoice** — Generated from transactions

### Database Tables

```sql
payment_statuses
├── id
├── code (pending, paid, failed, refunded)
├── label
└── description

payment_transactions
├── id
├── reference (unique)
├── amount
├── currency (IDR default)
├── status_id (FK)
├── membership_id (nullable FK)
├── program_id (nullable FK)
├── schedule_id (nullable FK)
├── provider (gateway name)
├── metadata (JSON)
├── paid_at (timestamp)
└── timestamps

invoices
├── id
├── payment_transaction_id (FK)
├── invoice_number (unique)
├── due_date
├── issued_at
├── subtotal, tax_amount, total
├── notes
├── status_id (FK)
└── timestamps
```

### To Integrate Payment Gateway

1. **Update the gateway stub** (e.g., `app/Services/Payments/Gateways/MidtransGateway.php`):

    ```php
    public function createPayment(PaymentTransaction $transaction, array $options = []): array
    {
        // Use actual SDK (composer require midtrans/midtrans-php)
        // Return ['redirect_url' => '...', 'reference' => '...']
    }
    ```

2. **Create payment route** (if needed):

    ```php
    Route::post('/payment/create', [PaymentController::class, 'create']);
    Route::post('/payment/webhook/midtrans', [PaymentWebhookController::class, 'midtrans']);
    ```

3. **Dispatch webhook handler** to update transaction status.

---

## 🎯 Features Implemented

✅ **Responsive Design**  
✅ **Baby-pink premium theme**  
✅ **Parallax hero section**  
✅ **Admin CRUD panels** (inline editing UX)  
✅ **Dynamic sections** (populated from DB)  
✅ **Payment transaction tracking** (ready for gateway integration)  
✅ **Modular payment service** (scalable architecture)  
✅ **Sample seed data** (instant demo)  
✅ **Mobile-first layout**  
✅ **Smooth animations & transitions**

---

## 📝 Customization

### Update Colors

Edit [resources/css/app.css](resources/css/app.css):

```css
@theme {
    --color-blush: #fff2f7;
    --color-rose-600: #e24783;
    --color-ink: #1e1a1c;
    /* ... */
}
```

### Update Branding

-   Logo/name: Edit [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php)
-   Contact info: Update hardcoded values in footer
-   Google Maps: Replace embed URL in contact section

### Add Testimonials/Gallery

Admin dashboard → Testimonials / Gallery

### Integrate CMS Content

Update [app/Http/Controllers/Admin/ContentController.php](app/Http/Controllers/Admin/ContentController.php) to save/retrieve from storage/DB instead of placeholder.

---

## 🔐 Security Notes

-   **Auth:** Protected routes require login (use Breeze/Fortify)
-   **CSRF:** All forms include `@csrf`
-   **Validation:** Server-side on all CRUD operations
-   **Payment Webhooks:** Verify signatures from payment provider before updating transaction status

---

## 📦 Dependencies

**Backend:**

-   Laravel 11+ (framework)
-   MySQL (database)

**Frontend:**

-   Tailwind CSS 4 (styling)
-   Poppins + Playfair Display (Google Fonts)

**Optional (for payment):**

-   `midtrans/midtrans-php` (Midtrans integration)
-   `xendit/xendit-php` (Xendit integration)
-   `stripe/stripe-php` (Stripe integration)

---

## 🚀 Deployment

1. **Environment Setup:**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

2. **Database:**

    ```bash
    php artisan migrate --force
    php artisan db:seed --class=DatabaseSeeder
    ```

3. **Assets:**

    ```bash
    npm install
    npm run build
    ```

4. **Web Server (Nginx/Apache):**

    - Point document root to `/public`
    - Ensure `storage/` and `bootstrap/cache/` are writable

5. **Caching (optional):**
    ```bash
    php artisan config:cache
    php artisan route:cache
    ```

---

## 📞 Contact

**sifar_beauty gym**  
📍 Jakarta Selatan, Indonesia  
📱 WhatsApp: +62 812-3456-7890  
📧 hello@sifarbeauty.gym

---

**Version:** 1.0  
**Last Updated:** January 5, 2026
