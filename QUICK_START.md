# Quick Start Guide

## Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js (for frontend assets)

## Installation Steps

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Create Database
```bash
touch database/database.sqlite
```

### 4. Run Migrations
```bash
php artisan migrate
```

### 5. Start Development Server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Running Tests

### All Tests
```bash
php artisan test
```

### Specific Test Class
```bash
php artisan test tests/Feature/SupplierCrudTest.php
php artisan test tests/Feature/ImportSupplierTest.php
php artisan test tests/Feature/ConflictResolutionTest.php
```

### With Coverage
```bash
php artisan test --coverage
```

## Default Credentials

The application uses Laravel Breeze authentication. Create a test user:

```bash
php artisan tinker
User::factory()->create(['email' => 'test@example.com', 'password' => bcrypt('password')]);
```

Then login with:
- Email: `test@example.com`
- Password: `password`

## Application Flow

### 1. Suppliers Management
- Navigate to `/suppliers` to view all suppliers
- Click "Add Supplier" to create a new supplier
- Click supplier name to view details and manage layups

### 2. Layups Management
- From supplier detail page, click "Add Layup"
- Manage layups for each supplier
- Each layup can have multiple layers

### 3. Layers Management
- From layup detail page, click "Add Layer"
- Define layer properties: order, thickness, width, angle
- Layers are ordered by layer_order

### 4. Import/Export

#### Export
- From supplier detail page, click "Export"
- Downloads JSON file with complete supplier hierarchy

#### Import
- From supplier detail page, click "Import"
- Upload JSON file
- Select conflict resolution strategy (Skip or Overwrite)
- Review conflicts if detected
- Confirm import

## Example Import JSON

```json
{
  "supplier": {
    "name": "Test Supplier"
  },
  "layups": [
    {
      "name": "Standard 3-Ply Wall",
      "layers": [
        {
          "layer_order": 1,
          "thickness": 40,
          "width": 1200,
          "angle": 0
        },
        {
          "layer_order": 2,
          "thickness": 20,
          "width": 1200,
          "angle": 90
        },
        {
          "layer_order": 3,
          "thickness": 40,
          "width": 1200,
          "angle": 0
        }
      ]
    }
  ]
}
```

## Troubleshooting

### Database Issues
```bash
# Reset database
php artisan migrate:fresh

# Reset with seeding
php artisan migrate:fresh --seed
```

### Cache Issues
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Permission Issues
```bash
chmod -R 775 storage bootstrap/cache
```

## API Endpoints

All endpoints require authentication (middleware: auth).

### Suppliers
- `GET /suppliers` - List suppliers
- `GET /suppliers/create` - Show create form
- `POST /suppliers` - Create supplier
- `GET /suppliers/{id}` - Show supplier
- `GET /suppliers/{id}/edit` - Show edit form
- `PUT /suppliers/{id}` - Update supplier
- `DELETE /suppliers/{id}` - Delete supplier
- `GET /suppliers/{id}/export` - Export as JSON

### Layups
- `GET /suppliers/{supplier}/layups/create` - Show create form
- `POST /suppliers/{supplier}/layups` - Create layup
- `GET /suppliers/{supplier}/layups/{id}/edit` - Show edit form
- `PUT /suppliers/{supplier}/layups/{id}` - Update layup
- `DELETE /suppliers/{supplier}/layups/{id}` - Delete layup

### Layers
- `GET /layups/{layup}` - Show layup with layers
- `GET /layups/{layup}/layers/create` - Show create form
- `POST /layups/{layup}/layers` - Create layer
- `GET /layups/{layup}/layers/{id}/edit` - Show edit form
- `PUT /layups/{layup}/layers/{id}` - Update layer
- `DELETE /layups/{layup}/layers/{id}` - Delete layer

### Import
- `GET /suppliers/{supplier}/import` - Show import form
- `POST /suppliers/{supplier}/import/detect-conflicts` - Detect conflicts (AJAX)
- `POST /suppliers/{supplier}/import` - Process import

## Development Commands

### Generate Model with Migration
```bash
php artisan make:model ModelName -m
```

### Generate Controller
```bash
php artisan make:controller ControllerName
```

### Generate Service
```bash
php artisan make:class Services/ServiceName
```

### Generate Test
```bash
php artisan make:test FeatureTestName
```

## File Locations

- **Models**: `app/Models/`
- **Controllers**: `app/Http/Controllers/`
- **Services**: `app/Services/`
- **Repositories**: `app/Repositories/`
- **Interfaces**: `app/Interfaces/`
- **Views**: `resources/views/`
- **Migrations**: `database/migrations/`
- **Tests**: `tests/Feature/`
- **Routes**: `routes/web.php`

## Notes

- Application uses SQLite by default
- All timestamps are UTC
- Decimal precision: 2 places for measurements
- Pagination: 15 items per page
- Authentication: Laravel Breeze
- Frontend: Blade + TailwindCSS
