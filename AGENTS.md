# Repository Guidelines

## Project Structure & Module Organization
This is a CodeIgniter 4 PHP application. Application code lives in `app/`: controllers in `app/Controllers`, API controllers in `app/Controllers/Api`, models in `app/Models`, filters in `app/Filters`, services/libraries in `app/Services` and `app/Libraries`, and views in `app/Views`. Database migrations and seeders are under `app/Database/Migrations` and `app/Database/Seeds`. Public web assets and the front controller live in `public/`; the bundled NiceAdmin theme is in `public/NiceAdmin`. Tests are in `tests/`, with unit, database, session, and API request examples. Runtime files belong in `writable/` and should not be treated as source.

## Build, Test, and Development Commands
- `composer install`: install PHP dependencies from `composer.lock`.
- `php spark serve`: run the local CodeIgniter development server.
- `composer test`: run the PHPUnit suite configured by `phpunit.xml.dist`.
- `vendor/bin/phpunit tests/unit/HealthTest.php`: run a single test file.
- `php spark migrate`: apply database migrations.
- `php spark db:seed ProductSeeder`: run a specific database seeder.

Copy or adjust `.env` for local database and `app.baseURL` settings before running the app. Do not commit machine-specific secrets.

## Coding Style & Naming Conventions
Use PSR-4 namespaces already defined in `composer.json`: `App\` maps to `app/` and `Config\` maps to `app/Config/`. Follow existing CodeIgniter naming: controllers and models use PascalCase with role suffixes such as `ProdukController`, `TransactionModel`, and `UserSeeder`. Test classes should end in `Test`. Use 4-space indentation for PHP and keep methods focused on one behavior. Prefer framework helpers, services, models, and validation rules over ad hoc SQL or request parsing in controllers.

## Testing Guidelines
PHPUnit 10 is the test framework. Place tests in the relevant `tests/` subdirectory and name files `*Test.php`. Test methods should start with `test`, for example `testProductCanBeCreated()`. Add or update tests for controller behavior, model/database changes, migrations, and regressions. Coverage reports are configured to write under `build/logs`; keep generated coverage output out of commits.

## Commit & Pull Request Guidelines
Recent commits use short, descriptive messages, often Indonesian, with occasional conventional prefixes such as `feat:`. Keep commits concise and action-oriented, for example `feat: add product seeder` or `menambahkan validasi transaksi`. Pull requests should include a clear summary, test results (`composer test`), database migration or seed notes, linked issues when applicable, and screenshots for UI changes in `app/Views` or `public/NiceAdmin`.

## Agent-Specific Instructions
Before editing, check for existing user changes and avoid overwriting them. Keep generated changes scoped to the requested feature or fix, and update this guide when repository workflows change.
