# Ne' Gandeng Tourism Village — Booking System

A booking and rental platform for **Desa Wisata Ne' Gandeng**, a tourism village in Toraja. Guests can browse and book stays in traditional **Tongkonan** houses and **Alang** rice barns, pay online, and request refunds. Village administrators manage units, coupons, bookings and statistics from one dashboard.

## Features

**Guests**
- Register and log in (role-based access)
- Gallery and detail page for every unit
- Booking with live availability and **schedule-conflict checking**, so a unit cannot be double-booked
- Discount coupons validated at checkout
- Online payment through **Midtrans Snap**
- Booking history and refund requests

**Administrators**
- CRUD for units (Tongkonan / Alang) including photos
- CRUD for discount coupons
- Booking management and refund approval
- Statistics page with charts

## Tech stack

| Layer | Tools |
| --- | --- |
| Backend | PHP 8, CodeIgniter 4 (MVC, route filters for `admin` / `user` roles) |
| Database | MySQL with CodeIgniter migrations |
| Payment | Midtrans Snap |
| Frontend | CodeIgniter views, Tailwind CSS |

## Running locally

Requirements: PHP 8.1+, Composer and MySQL.

```bash
git clone https://github.com/aybs13/Desa_wisata.git
cd Desa_wisata
composer install
cp env .env        # set app.baseURL, database credentials and Midtrans keys
php spark migrate
php spark serve    # http://localhost:8080
```

## Main routes

| Route | Access | Purpose |
| --- | --- | --- |
| `/unit`, `/unit/{id}` | public | Unit gallery and details |
| `/penyewaan/create` | user | New booking with conflict and coupon check |
| `/penyewaan/bayar/{id}` | user | Payment via Midtrans |
| `/penyewaan/refund/{id}` | user | Refund request |
| `/admin/kupon` | admin | Coupon management |
| `/admin/penyewaan` | admin | Bookings and refunds |
| `/admin/statistik` | admin | Statistics |

## Author

**Ayub Rantesalu** — [GitHub](https://github.com/aybs13) · ayubrantesalu7@gmail.com
