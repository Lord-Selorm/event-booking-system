# Event Booking System

A comprehensive event management and ticket booking system built with Laravel, featuring multi-role authentication, event management, ticket booking, and payment processing.

## Features

- User registration and authentication (JWT)
- Role-based access control (Admin, Organizer, Customer)
- Event creation and management
- Ticket booking system
- Secure payment processing
- Admin dashboard
- RESTful API

## Tech Stack

- **Backend**: Laravel 10.x
- **Frontend**: Inertia.js with Vue.js
- **Database**: MySQL/PostgreSQL
- **Authentication**: Laravel Sanctum
- **Testing**: PHPUnit
- **API Documentation**: Postman Collection

## Prerequisites

- PHP >= 8.1
- Composer
- Node.js >= 16.x
- MySQL >= 8.0 or PostgreSQL >= 13
- Redis (for caching and queues)

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/yourusername/event-booking-system.git
   cd event-booking-system
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install JavaScript dependencies:
   ```bash
   npm install
   ```

4. Create and configure `.env` file:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Configure your database in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=event_booking
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Run migrations and seed the database:
   ```bash
   php artisan migrate --seed
   ```

7. Generate application key:
   ```bash
   php artisan key:generate
   ```

8. Link storage:
   ```bash
   php artisan storage:link
   ```

9. Start the development server:
   ```bash
   php artisan serve
   ```

10. Build frontend assets (in a new terminal):
    ```bash
    npm run dev
    ```

## API Documentation

### Authentication
- `POST /api/register` - Register a new user
  - Required fields: `name`, `email`, `password`, `password_confirmation`
  - Optional fields: `role` (default: 'customer')

- `POST /api/login` - Login user
  - Required fields: `email`, `password`

- `POST /api/logout` - Logout user (requires authentication)
  - Requires Bearer token in Authorization header

- `GET /api/me` - Get current user details (requires authentication)
  - Returns user details and roles

### Public Routes
- `GET /api/events` - List all published events
- `GET /api/events/{id}` - Get event details

### Customer Routes (Requires 'customer' role)
- `POST /api/tickets/{ticket}/bookings` - Create a new booking
- `GET /api/bookings` - List user's bookings
- `GET /api/bookings/{id}` - Get booking details
- `PUT /api/bookings/{id}` - Update booking
- `PUT /api/bookings/{id}/cancel` - Cancel booking
- `POST /api/bookings/{booking}/payment` - Process payment for booking
- `GET /api/payments/{id}` - Get payment details

### Organizer Routes (Requires 'organizer' role)
- `GET /api/organizer/events` - List organizer's events
- `POST /api/organizer/events` - Create new event
- `GET /api/organizer/events/{id}` - Get event details
- `PUT /api/organizer/events/{id}` - Update event
- `DELETE /api/organizer/events/{id}` - Delete event
- `POST /api/organizer/events/{event}/tickets` - Add ticket type to event
- `PUT /api/organizer/tickets/{id}` - Update ticket
- `DELETE /api/organizer/tickets/{id}` - Delete ticket

### Admin Routes (Requires 'admin' role)
- `GET /api/admin/users` - List all users
- `POST /api/admin/users` - Create new user
- `GET /api/admin/users/{id}` - Get user details
- `PUT /api/admin/users/{id}` - Update user
- `DELETE /api/admin/users/{id}` - Delete user
- `GET /api/admin/events` - List all events
- `GET /api/admin/bookings` - List all bookings
- `GET /api/admin/payments` - List all payments
- `GET /api/events/{id}` - Get event details
- `POST /api/events` - Create new event (Organizer/Admin only)
- `PUT /api/events/{id}` - Update event (Organizer/Admin only)
- `DELETE /api/events/{id}` - Delete event (Organizer/Admin only)

### Bookings
- `POST /api/tickets/{ticket}/bookings` - Book a ticket (Customer only)
- `GET /api/bookings` - List user's bookings (Customer only)
- `GET /api/bookings/{id}` - Get booking details (Customer/Organizer/Admin)
- `PUT /api/bookings/{id}` - Update booking (Customer/Organizer/Admin)
- `PUT /api/bookings/{id}/cancel` - Cancel booking (Customer/Organizer/Admin)

### Payments
- `POST /api/bookings/{booking}/payment` - Process payment for booking
- `GET /api/payments/{id}` - Get payment details

### Admin Endpoints (Admin only)
- `GET /admin/users` - List all users
- `GET /admin/events` - List all events (admin view)
- `GET /admin/bookings` - List all bookings
- `GET /admin/payments` - List all payments

## Testing

### Running Tests

1. **Unit Tests**
   ```bash
   php artisan test --testsuite=Unit
   ```

2. **Feature Tests**
   ```bash
   php artisan test --testsuite=Feature
   ```

3. **Run All Tests**
   ```bash
   php artisan test
   ```

4. **Run Specific Test File**
   ```bash
   php artisan test tests/Feature/EventTest.php
   ```

5. **Generate Test Coverage Report** (requires Xdebug)
   ```bash
   XDEBUG_MODE=coverage php artisan test --coverage-html=coverage
   ```

### Available Test Suites

- **Authentication Tests**
  - User registration
  - Login/logout
  - Email verification
  - Password reset

- **Event Management Tests**
  - Event CRUD operations
  - Event status management
  - Ticket management

- **Booking Tests**
  - Ticket booking process
  - Booking status updates
  - Booking cancellation

- **Payment Tests**
  - Payment processing
  - Payment status updates
  - Refund processing

## Postman Collection

1. Import the `Event-Booking-System.postman_collection.json` file into Postman
2. Set up the following environment variables in Postman:
   - `base_url`: Your local development URL (e.g., http://localhost:8000)
   - `token`: Will be automatically set after login

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is open-source and available under the [MIT License](LICENSE).

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
