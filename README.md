<p align="center"><img src="public/assets/images/logo_icon/logo.png" alt="PartPilot" width="360"></p>

# PartPilot

PartPilot is an online store for auto parts and vehicle accessories. Shoppers browse and buy parts, and store owners run the catalog, orders, shipping and payments from an admin panel.

## Features

- **Shop front:** product catalog with brands, categories, attributes and variations, search, wishlist, cart, coupons and checkout.
- **Products:** simple, variable, grouped and downloadable products, related and cross-sell items, stock units and stock logs, and customer reviews with replies.
- **Orders and shipping:** order management, shipping zones, shipping methods and rates, and taxes.
- **Marketing:** campaigns, offers, coupons, newsletter subscribers and SEO settings.
- **Payments:** 30+ online payment gateways (including Stripe, PayPal, Razorpay, Paystack, Flutterwave and Mollie) plus manual payment methods.
- **AI content:** optional AI-generated product content using your own OpenAI key.
- **Customers:** user accounts, addresses, order history and support tickets.
- **Administration:** page builder for the storefront, languages, email and push notification templates, extensions and reports.

## Tech stack

- PHP 8.3 and Laravel
- Blade templates with Bootstrap and jQuery, built with Vite

## Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create an empty MySQL database, then set the `DB_*` connection (`DB_CONNECTION=mysql`) and the `ADMIN_*` values in `.env`, then:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

The seeder creates the store settings (site name, English language, notification templates, frontend content and pages, payment gateways and extensions, all disabled until you add your keys) and the first admin from `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_USERNAME` and `ADMIN_PASSWORD`. Running it again does not create duplicates. Sign in at `/admin`.

To add a few sample products for testing, run `php artisan db:seed --class=DemoSeeder`.

## Author

Built by [AceNetics](https://acenetics.dev).
