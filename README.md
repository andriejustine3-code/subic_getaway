# Subic Getaway (Laravel + PostgreSQL)

A Laravel 12 rebuild of the Subic Getaway static website. It has a public
hotel-showcase frontend and an admin panel for managing hotels, features,
amenities, rooms, bookings, and contact messages.

> **Disclaimer:** This website is for educational purposes only. Most or all
> content is fictional and should not be used for travel planning, bookings, or
> payments.

## Features

**Public site**

- Home page with a five-image hero carousel, hotel highlights, and testimonials
- Hotels listing with keyword search and pagination
- Hotel detail pages with description, features, amenities, rooms, and rates
- Editorial pages for About Us, Attractions, and News & Events
- Booking request form (validated, saved to the database as `pending`)
- Contact page and message form (validated, saved to the admin inbox)
- Image placeholders when a hotel, room, feature, or amenity has no image
- Responsive layout, sticky header, and mobile navigation

**Admin panel** (`/admin`)

- Secure login for admin users (Laravel session authentication)
- Dashboard with counts, recent bookings, latest messages, and quick actions
- Hotels: create, view, edit, delete (uploads optional)
- Features, amenities, and rooms nested per hotel: create, edit, delete
- Bookings: filter by status, search guests, view details, update status, delete
- Messages: filter read/unread, read message details, toggle read state, delete
- Image uploads stored in `public/uploads/{hotels,rooms,features,amenities}`
- Admin responses use `no-store` headers; signing out also invalidates the session,
  and back/forward cache restores reload so signed-out pages cannot be reopened

## Demo admin account

```
Email:    admin@subicgetaway.com
Password: password
```

The login page also shows these credentials. They are seeded by
`DatabaseSeeder`.

## Tech stack

- PHP 8.2+ (tested on PHP 8.5)
- Laravel 12
- PostgreSQL (tested with PostgreSQL 19 / pgAdmin 4)
- Blade templates with plain CSS and vanilla JavaScript (no npm/Vite build)

## Getting started

### 1. Install dependencies

```bash
composer install
```

### 2. Create the database

In pgAdmin 4 (or `psql`), create an empty PostgreSQL database named
`subic_getaway`:

```sql
CREATE DATABASE subic_getaway;
```

### 3. Configure the environment

Copy `.env.example` to `.env` if needed, then set your database credentials:

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=subic_getaway
DB_USERNAME=postgres
DB_PASSWORD=your-postgres-password
```

Generate the application key if `.env` does not have one yet:

```bash
php artisan key:generate
```

### 4. Migrate and seed

```bash
php artisan migrate:fresh --seed
```

This creates the schema, the demo admin user, five sample hotels with
features/amenities/rooms, and sample bookings and messages.

### 5. Start the development server

```bash
php artisan serve --no-reload
```

Open <http://127.0.0.1:8000>.

> **Windows note:** `--no-reload` is recommended on Windows. Without it,
> Laravel 12 strips most environment variables before starting PHP's built-in
> server, which can make PHP fail to load the `curl` extension on some Herd /
> PHP 8.5 setups (`Unable to start curl module`). `--no-reload` avoids that.
> On other platforms plain `php artisan serve` works too.

You can also use `composer run serve` or `composer run dev`, which run the same
command.

### 6. Windows permissions (if needed)

If Laravel reports that `bootstrap/cache` or `storage` is not writable, clear
the read-only attribute:

```powershell
attrib -R .\* /S /D
```

## Project structure

```
app/
  Http/Controllers/              Public controllers
  Http/Controllers/Admin/        Admin controllers; HotelChildController is shared
                                 by features, amenities, and rooms
  Http/Middleware/               EnsureUserIsAdmin, PreventAdminCaching
  Models/                        Hotel, Feature, Amenity, Room, Booking, Message
  Support/                       Media URL helper and image upload trait
database/
  migrations/                    Schema
  seeders/                       Demo admin, hotels, bookings, messages
public/
  css/app.css                    Theme tokens and shared primitives
  css/site.css                   Public website components
  css/admin.css                  Admin panel components
  js/site.js, js/admin.js        Frontend behaviour
  images/, slides/               Site artwork (from the original static site)
  uploads/                       Admin image uploads
resources/views/
  layouts/                       Public and admin layouts
  admin/                         Admin screens (children/ is shared by features,
                                 amenities, and rooms)
  pages/                         About Us, Attractions, News & Events
  hotels/, partials/             Public screens and shared partials
  pagination/default.blade.php   Shared pagination markup
routes/web.php                   Public and admin routes
```

## Theming

All colours, radii, and shadows are CSS custom properties in
`public/css/app.css`. Change them once and both the public site and the admin
panel follow. Shared primitives (buttons, forms, alerts, brand, typography) also
live in `app.css`; page-specific rules stay in `site.css` and `admin.css`.
Layouts load the files in that order, and no inline `style` attributes are used
in the Blade templates.

## Useful commands

```bash
php artisan migrate:fresh --seed   # reset the database with demo data
php artisan route:list             # list public and admin routes
php artisan optimize:clear         # clear caches and compiled views
```

## Notes

- Uploaded images are written directly to `public/uploads`, so no
  `php artisan storage:link` step is required.
- Removing a hotel also removes its features, amenities, rooms, and their
  uploaded images (database rows cascade, uploads are deleted by the controller).
- Booking and contact forms are demonstration-only. No emails are sent and no
  payments are processed.
