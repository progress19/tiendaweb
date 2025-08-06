# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a Laravel 12 application for managing tourist activities ("actividades") with a Vue.js 3 frontend. The app is for an adventure tourism company called "EucaTigre" and includes a reservation/cart system with multilingual support (Spanish, English, Portuguese). The application features a sophisticated booking system with packages ("paquetes"), email notifications, and dynamic pricing.

## Development Commands

### PHP/Laravel Commands
- **Start development server**: `composer dev` (runs server, queue, logs, and Vite concurrently)
- **Alternative server start**: `php artisan serve`
- **Run tests**: `composer test` or `php artisan test`
- **Clear config cache**: `php artisan config:clear`
- **Run migrations**: `php artisan migrate`
- **Database seeding**: `php artisan db:seed`
- **Queue processing**: `php artisan queue:listen --tries=1`
- **View logs**: `php artisan pail --timeout=0`
- **Code formatting**: `./vendor/bin/pint` (Laravel Pint for PHP formatting)

### Frontend Commands
- **Build for production**: `npm run build`
- **Development mode**: `npm run dev`

### Testing
- **Run all tests**: `php artisan test`
- **Run specific test**: `php artisan test --filter TestName`
- PHPUnit configuration is in `phpunit.xml`

## Architecture Overview

### Database
- **Primary database**: Custom "eucatigre" connection (MySQL)
- **Test database**: SQLite with in-memory database
- **Default connection**: `eucatigre` (configured in config/database.php)

### Models
- **Actividad**: Main model for tourist activities with pricing, difficulty levels, and scheduling
  - Uses custom database connection `eucatigre`
  - Includes scopes for active items, ordering, and filtering by difficulty
  - Has pricing logic with discount calculations (adult, minor, senior pricing)
  - Image management with fallback to placeholder
- **Reserva**: Reservation/booking system with status tracking and activity relationships
- **Paquete**: Activity packages with combined pricing and difficulty/height attributes
- **User**: Standard Laravel user authentication model
- **Config**: Configuration settings storage for dynamic app behavior

### Controllers
- **ActividadController**: API endpoints for activities
  - `GET /api/actividades` - List all active activities
  - `GET /api/actividades/{id}` - Get specific activity
  - `GET /api/actividades/dificultad/{dificultad}` - Filter by difficulty
  - `GET /actividades` - Frontend view
  - `GET /api/config/texto-checkout` - Get checkout configuration text
- **ReservaController**: Complete reservation management system
  - Full CRUD operations for reservations
  - Availability verification and status updates
  - Payment confirmation and statistics endpoints
- **PaqueteController**: Package management for bundled activities
- **LocalizationController**: Multi-language support (ES/EN/PT)
  - Dynamic translation loading and locale switching

### Frontend
- **Vue.js 3** with Vite build system and Composition API
- **TailwindCSS 4** for styling with PostCSS
- **Skeleton UI** component library for design system
- **Vue I18n** for internationalization support
- **Lucide Vue Next** for icons
- Main Vue app: `CarritoApp.vue` (shopping cart system with background rotation)
- Entry point: `resources/js/app.js`
- Composables for state management:
  - `useCarrito.js` - Shopping cart functionality with localStorage
  - `useActividades.js` - Activities data fetching
  - `useCheckout.js` - Reservation/checkout process
  - `useLocalization.js` - Multi-language support
  - `useUI.js` - UI state management

### Routes
- **Activity routes**: `/api/actividades/*` for all activity-related endpoints
- **Reservation routes**: `/api/reservas/*` for reservation management with full CRUD
- **Config route**: `/api/config/texto-checkout` for dynamic checkout text
- **Database test route**: `/test-db` for connection verification with detailed diagnostics
- **Frontend routes**: Serve Blade templates as Vue.js entry points
- **Localization routes**: Dynamic language switching and translation loading

### File Structure
- **Models**: `app/Models/` (all use `eucatigre` connection)
- **Controllers**: `app/Http/Controllers/`
- **Middleware**: `app/Http/Middleware/` (LocalizationMiddleware for language switching)
- **Mail**: `app/Mail/` (ReservaConfirmada for booking confirmations)
- **Views**: `resources/views/` (Blade templates and email templates)
- **Vue Components**: `resources/js/components/` (modular Vue.js components)
- **Composables**: `resources/js/composables/` (Vue 3 Composition API logic)
- **Translations**: `resources/lang/{es,en,pt}/` (multi-language support)
- **Assets**: `public/images/` (actividades, fondo, logos)
- **Migrations**: `database/migrations/` (eucatigre connection specific)
- **Factories/Seeders**: `database/factories/` and `database/seeders/`

## Key Patterns

### Model Conventions
- Uses `$connection = 'eucatigre'` for custom database connection
- Eloquent scopes for common queries (`activas()`, `ordenadas()`, `porDificultad()`)
- Price calculation methods with discount support
- Image URL generation with fallback to placeholder

### API Response Format
- JSON responses for all API endpoints
- Uses Laravel's `response()->json()` method
- Error handling with proper HTTP status codes

### Frontend Integration
- Vite handles asset bundling and HMR
- Vue components mounted to `#app` div
- Blade templates serve as entry points for Vue apps

## Email System

- **Laravel Mail**: Uses `ReservaConfirmada` mailable for booking confirmations
- **Email templates**: Located in `resources/views/emails/`
- **Queue system**: Configured for email processing (`php artisan queue:listen`)

## Internationalization

- **Supported languages**: Spanish (default), English, Portuguese
- **Translation files**: `resources/lang/{es,en,pt}/app.php`
- **LocalizationController**: Handles dynamic language switching
- **LocalizationMiddleware**: Manages session-based locale persistence
- **Vue I18n**: Frontend internationalization integration

## Database Configuration

- **Custom connection**: `eucatigre` (MySQL) - primary database for all models
- **Testing**: SQLite in-memory database for tests
- **Connection config**: Environment variables prefixed with `EUCATIGRE_DB_`
- **Migrations**: All use `Schema::connection('eucatigre')` explicitly

## Development Notes

- Uses SQLite for testing environment with Laravel's built-in testing features
- Images stored in `public/images/actividades/` with automatic placeholder fallback
- Custom database connection named "eucatigre" for all business models
- Pricing supports multiple age categories (adult, minor, senior) with discount calculations
- Activity difficulty levels: facil, moderada, dificil, extrema
- Frontend uses Composition API pattern with composables for state management
- Shopping cart persists to localStorage with key `eucatigre_carrito`
- Background images rotate dynamically with smooth transitions