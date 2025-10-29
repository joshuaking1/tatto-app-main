# Sjinkand Beyond - Tattoo Studio Management System

A comprehensive web application built with Laravel for managing tattoo studio operations, including artist management, client bookings, inventory tracking, and point-of-sale functionality.

## Features

- **Artist Management**: Manage tattoo artists, their portfolios, and schedules
- **Client Management**: Store client information and booking history
- **Appointment Booking**: Calendar-based booking system with availability checking
- **Inventory Management**: Track products, supplies, and stock levels
- **Point of Sale (POS)**: Process sales and payments
- **Queue Management**: Handle walk-in clients and appointment queues
- **Consent Forms**: Digital consent forms with electronic signatures
- **Portfolio Management**: Showcase artist work and studio portfolio
- **Payment Processing**: Integrated payment processing with multiple methods

## Technology Stack

- **Backend**: Laravel 12.x (PHP 8.2+)
- **Frontend**: Blade templates with Tailwind CSS
- **Database**: SQLite (development) / MySQL/PostgreSQL (production)
- **Real-time**: Laravel Reverb for WebSocket connections
- **Payments**: Paystack integration
- **SMS**: Twilio integration

## Installation

1. Clone the repository:
```bash
git clone https://github.com/sjinkandbeyond/tattoo-app.git
cd tattoo-app
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install Node.js dependencies:
```bash
npm install
```

4. Copy environment file:
```bash
cp .env.example .env
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Create database:
```bash
touch database/database.sqlite
```

7. Run migrations:
```bash
php artisan migrate
```

8. Build frontend assets:
```bash
npm run build
```

9. Start the development server:
```bash
php artisan serve
```

## Configuration

Update your `.env` file with the following configurations:

- Database settings
- Mail configuration
- Payment gateway credentials (Paystack)
- SMS service credentials (Twilio)
- Application URL and name

## Usage

### Admin Dashboard
Access the admin dashboard to manage:
- Artists and their schedules
- Client information
- Services and pricing
- Inventory and products
- Sales and reports

### Public Website
The public website allows clients to:
- View artist portfolios
- Browse available services
- Book appointments
- Complete consent forms

### POS Terminal
Use the built-in POS system for:
- Processing walk-in sales
- Managing inventory
- Generating receipts
- Tracking payments

## Development

### Running Tests
```bash
php artisan test
```

### Code Style
```bash
./vendor/bin/pint
```

### Development Server
```bash
composer run dev
```

This will start:
- Laravel development server
- Queue worker
- Log viewer
- Vite development server

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Support

For support and questions, please contact:
- Email: info@sjinkandbeyond.com
- Website: https://sjinkandbeyond.com

## Acknowledgments

Built with Laravel framework and various open-source packages. Special thanks to the Laravel community for their excellent documentation and packages.
