# JE CEBU TOUR - Car Rental System

A modern car rental system built with Laravel 11, featuring a dark theme with orange accents inspired by the JE CEBU TOUR brand.

## Features

### Customer Features
- **Landing Page** with hero section, featured cars, services, and testimonials
- **Car Listings** with search and filter functionality
- **Online Booking System** with date selection and payment options
- **Booking History** for logged-in users
- **Contact Form** for inquiries
- **About Page** with company information and services
- **Team Page** showcasing staff members
- **User Authentication** (Login/Register)

### Admin Features
- **Dashboard** with statistics and recent bookings
- **Car Management** (Add, Edit, Delete cars)
- **Booking Management** (Approve, Reject, Complete bookings)
- **User Management** (View all users and their roles)
- **Real-time Status Updates**

## Design

- **Dark Theme** with gray backgrounds
- **Orange Accents** (#ff6b35 to #ffcc00 gradient)
- **Modern UI** with Tailwind CSS
- **Responsive Design** for all devices
- **Smooth Animations** and hover effects

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL or SQLite
- Node.js & NPM (for asset compilation)

### Setup Instructions

1. **Navigate to the frontend directory**
   ```bash
   cd frontend
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database configuration**
   - Edit `.env` file and set your database credentials
   - For SQLite, the database is already configured at `database/database.sqlite`

5. **Run migrations and seed database**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Link storage for file uploads**
   ```bash
   php artisan storage:link
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

8. **Access the application**
   - Open your browser and visit: `http://localhost:8000`

## Default Credentials

### Admin User
- **Email:** admin@jecebutour.com
- **Password:** password
- **Role:** Admin

### Test User
- **Email:** test@example.com
- **Password:** password
- **Role:** User

## Available Cars (Seeded)

The system comes with 11 pre-seeded cars:
- Fortuner (Toyota) - ₱3,500/day
- Montero (Mitsubishi) - ₱3,500/day
- Wigo (Toyota) - ₱1,500/day
- Vios (Toyota) - ₱1,800/day
- Innova (Toyota) - ₱2,800/day
- Expander (Mitsubishi) - ₱2,500/day
- Rush (Toyota) - ₱2,500/day
- Avanza (Toyota) - ₱2,500/day
- Raize (Toyota) - ₱2,200/day
- Van (Toyota) - ₱3,800/day (Manual)
- Van Premium (Toyota) - ₱4,500/day (Automatic)

## Project Structure

```
frontend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php
│   │   │   ├── BookingController.php
│   │   │   ├── CarController.php
│   │   │   ├── ContactController.php
│   │   │   ├── HomeController.php
│   │   │   ├── AboutController.php
│   │   │   └── TeamController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/
│       ├── Car.php
│       ├── Booking.php
│       ├── Contact.php
│       └── User.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── CarSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── home.blade.php
│       ├── about/
│       ├── cars/
│       ├── booking/
│       ├── contact/
│       ├── team/
│       ├── admin/
│       └── auth/
└── routes/
    └── web.php
```

## Routes

### Public Routes
- `/` - Home page
- `/about` - About page
- `/team` - Team page
- `/cars` - Car listings
- `/cars/search` - Search cars
- `/booking/create/{carId}` - Create booking
- `/contact` - Contact page

### Auth Routes
- `/login` - Login page
- `/register` - Register page
- `/logout` - Logout

### Admin Routes (Requires Authentication)
- `/admin/dashboard` - Admin dashboard
- `/admin/cars` - Manage cars
- `/admin/bookings` - Manage bookings
- `/admin/users` - Manage users

## Adding Car Images

To add car images:

1. Place images in `storage/app/public/cars/` directory
2. Access them via the admin panel at `/admin/cars`
3. The images will be accessible at `/storage/cars/{filename}`

## Customization

### Colors
Edit the gradient colors in `resources/views/layouts/app.blade.php`:
```css
.gradient-orange {
    background: linear-gradient(135deg, #ff6b35 0%, #f7931e 50%, #ffcc00 100%);
}
```

### Logo
Replace the logo in the layout file with your own image or SVG.

### Contact Information
Update contact details in:
- `resources/views/layouts/app.blade.php` (footer)
- `resources/views/contact/index.blade.php`

## License

This project is open source and available for educational purposes.

## Support

For issues or questions, please contact the development team.