# Ne' Gandeng Tourism Village — Booking System

Online booking for **Desa Wisata Ne' Gandeng**, a tourism village in Toraja. Guests book a night in a traditional **Tongkonan** house or an **Alang** (rice barn), apply a discount coupon, and pay through **Midtrans Snap**. The booking is confirmed automatically once Midtrans reports the payment. Village staff manage units, coupons, bookings and refunds from an admin panel.

## Features

**Guests**
- Landing page, unit catalog and unit detail pages
- Booking form with a live price summary (nights × nightly price, coupon discount)
- Availability check: a unit cannot be double-booked; check-out day can be the next guest's check-in
- Payment through Midtrans Snap (QRIS, e-wallets, bank transfer)
- "My bookings" with status, pay again, cancel unpaid bookings, request a refund (with WhatsApp contact)

**Admins**
- Dashboard: revenue per month, unpaid bookings, refunds waiting, upcoming guests
- Bookings: filter by status, search, change status, process refunds
- Units: CRUD with photo upload; units with booking history are deactivated instead of deleted
- Coupons: percentage or fixed amount, validity dates, active/inactive

## Security and correctness

- Passwords hashed with `password_hash()`; old plain-text passwords are re-hashed automatically on next login
- Every route behind login and role filters (`role:user`, `role:admin`); guests only see and change their own bookings
- CSRF protection on all forms; destructive actions use POST
- Prices, discounts and availability are calculated on the server (`app/Libraries/Quote.php`); the form only previews them
- Midtrans notifications are verified with `signature_key` (SHA-512), the paid amount is checked, and a booking moves from *pending* to *paid* only once
- Midtrans keys and database credentials live in `.env`, not in the code
- Database-agnostic queries (tested on MySQL-compatible schema and SQLite)

## Tech stack

PHP 8.2+ · CodeIgniter 4.7 · MySQL/MariaDB · Midtrans PHP SDK · plain CSS (no framework)

## Running locally

```bash
git clone https://github.com/aybs13/Desa_wisata.git
cd Desa_wisata
composer install
cp env .env
```

Edit `.env`:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = desa_wisata
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi

midtrans.serverKey = SB-Mid-server-xxxx
midtrans.clientKey = SB-Mid-client-xxxx
midtrans.isProduction = false

wisata.whatsapp = 6281234567890
```

```bash
php spark migrate
php spark db:seed DemoSeeder   # admin@negandeng.test / admin123, tamu@negandeng.test / tamu12345
php spark serve
```

Migrations only create missing tables and columns, so an existing database keeps its data.

Set the **Payment Notification URL** in the Midtrans dashboard to `https://<your-domain>/payment/notify`.

## Project structure

```
app/
├─ Controllers/          Home, Units, Auth, Bookings, Payment, Admin/{Dashboard,Bookings,Units,Coupons}
├─ Libraries/            Quote (pricing + availability), Payments (Midtrans)
├─ Models/               UserModel, UnitModel, BookingModel, CouponModel
├─ Filters/              AuthFilter, RoleFilter
├─ Database/             migrations + DemoSeeder
└─ Views/                site layout, admin layout, pages
public/css/app.css       design system
```

## Author

**Ayub Rantesalu** — [GitHub](https://github.com/aybs13) · ayubrantesalu7@gmail.com
