# AI Lara - Meeting Room Booking System

A modern, intuitive meeting room booking system built with Laravel 12, Livewire 3, and Flux UI components.

## 🚧 Work in Progress

This project is currently under active development. Features are being implemented in phases:

- ✅ **Phase 1**: Basic setup and authentication
- ✅ **Phase 2.1**: Room management (listing, creation, editing, search/filtering)
- ✅ **Phase 2.2**: Room backend functionality (controllers, validation, status management)
- 🚧 **Phase 3**: Booking management (in development)
- 📋 **Phase 4**: Advanced features (calendar integration, notifications, reporting)

## ✨ Features

### Current Features
- **User Authentication**: Secure login/registration with Laravel Fortify
- **Room Management**: Complete CRUD operations for meeting rooms
- **Room Search & Filtering**: Real-time search by name, location, and capacity
- **Room Status Management**: Activate/deactivate rooms
- **Responsive Design**: Built with Tailwind CSS v4 and Flux UI components
- **Real-time Availability**: Check current room availability status

### Upcoming Features
- Booking creation and management
- Calendar integration
- Conflict detection
- Email notifications
- Advanced reporting and analytics
- Mobile app support

## 🛠️ Tech Stack

- **Backend**: Laravel 12 (PHP 8.3+)
- **Frontend**: Livewire 3, Volt, Tailwind CSS v4, Flux UI
- **Database**: SQLite (development), supports MySQL/PostgreSQL
- **Authentication**: Laravel Fortify
- **Testing**: Pest v4 with browser testing support
- **Asset Building**: Vite
- **Code Quality**: Laravel Pint (PHP CS Fixer)

## 📋 Requirements

- PHP 8.3 or higher
- Composer
- Node.js & NPM
- SQLite (for development)

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd ailara
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node Dependencies

```bash
npm install
```

### 4. Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Database Setup

The project uses SQLite for development. The database file is already included.

```bash
# Run migrations and seeders
php artisan migrate --seed
```

### 6. Build Assets

```bash
# For development
npm run dev

# For production
npm run build
```

### 7. Start Development Server

```bash
# Laravel development server
php artisan serve

# Or using Laravel Sail (if preferred)
./vendor/bin/sail up
```

The application will be available at `http://localhost:8000`

## 🧪 Testing

Run the test suite using Pest:

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/RoomManagementTest.php

# Run with filter
php artisan test --filter=RoomManagement
```

## 🎨 Code Style

The project uses Laravel Pint for code formatting:

```bash
# Format code
./vendor/bin/pint

# Check formatting (dry run)
./vendor/bin/pint --test
```

## 📁 Project Structure

```
app/
├── Http/Controllers/     # HTTP controllers
├── Http/Requests/        # Form request validation
├── Livewire/            # Livewire components
├── Models/              # Eloquent models
└── Providers/           # Service providers

resources/
├── views/               # Blade templates
├── css/                 # Stylesheets
└── js/                  # JavaScript files

tests/
├── Feature/             # Feature tests
└── Unit/                # Unit tests

database/
├── migrations/          # Database migrations
├── seeders/             # Database seeders
└── factories/           # Model factories
```

## 🔧 Development

### Adding New Features

1. Create migrations: `php artisan make:migration create_feature_table`
2. Create models: `php artisan make:model Feature`
3. Create controllers: `php artisan make:controller FeatureController`
4. Create tests: `php artisan make:test FeatureTest --pest`

### Working with Livewire/Volt

```bash
# Create new Livewire component
php artisan make:livewire ComponentName

# Create new Volt component
php artisan make:volt component-name --test --pest
```

## 🤝 Contributing

This is a development project. Currently not accepting external contributions.

## 📄 License

This project is proprietary and not open source.

## 🐛 Known Issues

- Booking functionality is not yet implemented
- Calendar integration is planned for Phase 4
- Some UI components may need refinement

## 📞 Support

For development questions or issues, please refer to the project documentation or contact the development team.

---

**Note**: This README will be updated as new features are implemented and the project evolves.