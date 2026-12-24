# hr-management-system
# HR Management System

A complete HR operations starter with:

- Employee and department management
- Attendance and check-in/check-out
- Leave requests and approval workflow
- Payroll calculation and statuses
- Performance reviews
- Employee documents
- Announcements
- Sanctum-based mobile/API authentication
- Role support for admin, HR, manager, and employee

## Backend

```bash
cd backend
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --host=0.0.0.0 --port=8000
```

Demo login:

- Email: `admin@hr.local`
- Password: `password`

Open `http://localhost:8000/hr` for the responsive HR dashboard.

## API

All protected endpoints use `Authorization: Bearer <token>`.

Main endpoints include authentication, employees, departments, attendance, leave requests, payroll, performance reviews, and dashboard metrics.