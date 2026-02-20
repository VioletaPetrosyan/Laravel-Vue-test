# Property Search – Laravel & Vue.js

PHP Developer Test: property search API and frontend using **Laravel 12**, **Vue 3**, and **Element Plus**.

## Requirements

- PHP 8.4+
- Composer
- Node.js 18+
- SQLite (default; or MySQL/PostgreSQL via `.env`)

## Setup

1. **Install PHP dependencies**
   ```bash
   composer install
   ```

2. **Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   The default `.env` uses SQLite. For MySQL/PostgreSQL, set `DB_CONNECTION`, `DB_DATABASE`, etc.

3. **Database**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   This runs migrations and seeds the `properties` table from `database/data/properties.csv`.

4. **Frontend**
   ```bash
   npm install
   npm run build
   ```
   For development with hot reload: `npm run dev`

5. **Run the app**
   ```bash
   php artisan serve
   ```
   Open http://localhost:8000

## API

**GET** `/api/properties/search`

All query parameters are optional. Omitted params are not applied.

| Parameter   | Type   | Behaviour        |
|------------|--------|------------------|
| `name`     | string | Partial match (LIKE) |
| `bedrooms` | int    | Exact            |
| `bathrooms`| int    | Exact            |
| `storeys`  | int    | Exact            |
| `garages`  | int    | Exact            |
| `price_min`| int    | Price ≥ value    |
| `price_max`| int    | Price ≤ value    |

**Example:**  
`/api/properties/search?bedrooms=2&bathrooms=2`  
Returns JSON: `{ "data": [ { "id", "name", "bedrooms", "bathrooms", "storeys", "garages", "price" }, ... ] }`  
All values in `data` are numeric/plain (no HTML).

## Project layout

- **API:** `routes/api.php` → `App\Http\Controllers\Api\PropertySearchController`
- **Database:** `database/migrations/..._create_properties_table.php`, `database/seeders/PropertySeeder.php`, `database/data/properties.csv`
- **Model:** `App\Models\Property`
- **Frontend:** `resources/js/components/PropertySearch.vue` (Vue 3 + Element Plus), search form + results table, loading state, empty state when no results

## Notes

- **Element Plus** is used for the frontend (bonus requirement): form inputs, table, buttons, loading indicator, empty state.
- **Git:** Commits are split by feature (migrations/seeders, API, frontend) for a “commit early, commit often” workflow.
- To re-seed only properties: `php artisan db:seed --class=PropertySeeder`
