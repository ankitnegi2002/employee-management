# Employee Management System

Laravel-based employee management app with CRUD operations, server-side search/filtering, and pagination.

## Repository
- URL: https://github.com/ankitnegi2002/employee-management
- Branch: `main`

## Tech Stack
- PHP 8+
- Laravel 12
- SQLite (default local setup)
- Blade templates + vanilla JavaScript

## Features
- Create, update, and delete employees
- Employee list with pagination
- Server-side filters:
  - Search by employee name
  - Filter by department
  - Filter by manager
  - Filter by joining date range (`from`/`to`)
- Validation for all create/update fields
- Filter state preserved across paginated pages using `withQueryString()`

## Data Model (Employee)
- `full_name`
- `employee_code` (unique)
- `email` (unique)
- `phone`
- `address`
- `department_name`
- `manager_name`
- `joining_date`

## Local Setup
1. Clone repository:
```bash
git clone https://github.com/ankitnegi2002/employee-management.git
cd employee-management
```

2. Install PHP dependencies:
```bash
composer install
```

3. Configure environment:
```bash
cp .env.example .env
php artisan key:generate
```

4. Run database migrations:
```bash
php artisan migrate
```

5. Start application:
```bash
php artisan serve
```

6. Open in browser:
```text
http://127.0.0.1:8000
```

## Optional: Seed/Test Data
If no seeders are added yet, you can create entries from the UI directly after running migrations.

## Run Tests
```bash
php artisan test
```

## Key Implementation Notes
- Main list/filter logic: `app/Http/Controllers/EmployeeController.php` (`index` method)
- UI and filter form: `resources/views/employees/index.blade.php`
- Pagination preserves active filters using:
```php
->withQueryString();
```

## Security Notes
- `.env` is gitignored and not part of the repository.
- Use `.env.example` for environment variable template.

## Demo Flow (2-3 min)
1. Add a new employee
2. Edit an existing employee
3. Use top filters (search/department/manager/date range)
4. Navigate pagination and verify filter state is retained
5. Delete an employee

## Potential Improvements
- Move inline styles/scripts to dedicated assets
- Add feature tests for filter combinations
- Add authentication and role-based access
- Add export (CSV/Excel) for filtered results
