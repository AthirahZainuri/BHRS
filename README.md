# BHRS (Booking and Hotel Reservation System)

A comprehensive Laravel-based booking and hotel reservation management system with integrated email notifications, Google Calendar synchronization, and invoice generation capabilities.

## 🚀 Features

- **User Management**: Multi-role authentication (Admin, Super Admin, Staff)
- **Customer Management**: Complete CRUD operations for customer data
- **Package Management**: Create and manage service packages with pricing
- **Reservation System**: Book reservations with slot management
- **Invoice Generation**: Automatic PDF invoice creation and management
- **Email Notifications**: Automated email reminders and notifications
- **Google Calendar Integration**: Sync reservations with Google Calendar
- **Dashboard**: Comprehensive analytics and overview
- **Responsive Design**: Modern UI with Tailwind CSS

## 📋 Prerequisites

- PHP 8.1 or higher
- Composer
- MySQL/MariaDB
- Node.js & NPM
- Git

## 🛠️ Installation

### 1. Clone the Repository

```bash
git clone https://github.com/AthirahZainuri/BHRS.git
cd BHRS
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database

Edit your `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bhrs_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Run Migrations and Seeders

```bash
php artisan migrate
php artisan db:seed
```

### 6. Build Assets

```bash
npm run build
```

### 7. Set Up Storage

```bash
php artisan storage:link
```

## 📧 Email Configuration

### Option 1: Gmail Setup
Follow the instructions in [GMAIL_SETUP.md](GMAIL_SETUP.md)

### Option 2: Alternative Email Setup
Follow the instructions in [GMAIL_ALTERNATIVE_SETUP.md](GMAIL_ALTERNATIVE_SETUP.md)

## 📅 Google Calendar Integration

Follow the instructions in [GOOGLE_CALENDAR_SETUP.md](GOOGLE_CALENDAR_SETUP.md)

## 🎨 Font Configuration

For proper font display, follow the instructions in [FONT_GUIDE.md](FONT_GUIDE.md)

## 🚀 Running the Application

### Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### Queue Worker (for email notifications)

```bash
php artisan queue:work
```

## 👥 Default Users

After running the seeders, you can log in with:

- **Super Admin**: 
  - Email: `superadmin@example.com`
  - Password: `password`

- **Admin**: 
  - Email: `admin@example.com`
  - Password: `password`

## 📁 Project Structure

```
BHRS/
├── app/
│   ├── Console/Commands/     # Custom Artisan commands
│   ├── Http/Controllers/     # Application controllers
│   ├── Models/              # Eloquent models
│   ├── Notifications/       # Email notifications
│   └── Services/            # Business logic services
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/            # Database seeders
├── resources/
│   └── views/              # Blade templates
└── routes/                 # Application routes
```

## 🔧 Available Commands

- `php artisan send:reservation-reminders` - Send reminder emails
- `php artisan send:manual-email` - Send manual emails
- `php artisan migrate:reservation-customers` - Migrate customer data
- `php artisan test:email` - Test email functionality
- `php artisan view:email-log` - View email logs

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📞 Support

For support and questions, please contact the development team.

---

**Note**: Make sure to configure your email settings and Google Calendar integration before using the notification features.
