# Job Portal Application - Setup Guide

## Overview
This is a fully functional Job Portal application built with Laravel. It allows employers to post jobs and applicants to apply. It includes role-based authentication, admin dashboard, resume upload, and more.

## Features

### For Applicants
- Browse available jobs
- Apply to jobs with resume upload
- View application status
- Manage profile
- Track applications

### For Employers
- Post new job listings
- Edit and close job postings
- View and manage applications
- Accept or reject applications
- Download applicant resumes

### For Admins
- Admin dashboard with statistics
- View all users, jobs, and applications
- System overview and analytics

## Database Setup

### Step 1: Start MySQL
Make sure XAMPP is running and MySQL service is started.

### Step 2: Create Database
Open phpMyAdmin (http://localhost/phpmyadmin) and create a database named `exp6` (or update DB_DATABASE in .env)

### Step 3: Run Migrations
```bash
cd c:\xampp\htdocs\lara_pro\myapp
php artisan migrate
```

### Step 4: Seed Admin User (Optional)
You can create test data or create an admin user manually.

## Installation & Running

### Step 1: Install Dependencies
```bash
cd c:\xampp\htdocs\lara_pro\myapp
composer install
npm install
```

### Step 2: Generate Application Key
```bash
php artisan key:generate
```

### Step 3: Run the Development Server
```bash
php artisan serve
```

Visit http://localhost:8000 in your browser

### Step 4: Build Frontend Assets
In another terminal:
```bash
npm run dev
```

## Default Routes

### Public Routes
- `/` - Home page
- `/jobs` - Browse all jobs
- `/jobs/{id}` - View job details
- `/register` - Registration
- `/login` - Login

### Applicant Routes (Protected)
- `/applicant/dashboard` - Dashboard
- `/applicant/applications` - My applications
- `/applicant/jobs/{job}/apply` - Apply to job
- `/profile` - View profile
- `/profile/edit` - Edit profile

### Employer Routes (Protected)
- `/employer/dashboard` - Dashboard
- `/employer/jobs/create` - Post new job
- `/employer/jobs/{job}/edit` - Edit job
- `/employer/applications` - View applications

### Admin Routes (Protected)
- `/admin/dashboard` - Admin dashboard

## Creating Test Accounts

### As Applicant
1. Go to /register
2. Fill in details
3. Select "Job Applicant" role
4. Create account

### As Employer
1. Go to /register
2. Fill in details
3. Select "Employer" role
4. Create account

### As Admin
Manually update user role in database:
```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

## File Structure

```
app/
  ├── Models/
  │   ├── User.php          - User model with roles
  │   ├── Job.php           - Job postings
  │   └── Application.php   - Job applications
  ├── Http/
  │   ├── Controllers/
  │   │   ├── JobController.php
  │   │   ├── ApplicationController.php
  │   │   ├── DashboardController.php
  │   │   ├── ProfileController.php
  │   │   └── Auth/
  │   │       ├── RegisteredUserController.php
  │   │       └── AuthenticatedSessionController.php
  │   ├── Middleware/
  │   │   ├── IsEmployer.php
  │   │   ├── IsApplicant.php
  │   │   └── IsAdmin.php
  │   └── Policies/
  │       ├── JobPolicy.php
  │       └── ApplicationPolicy.php
├── database/
│   ├── migrations/
│   │   ├── create_jobs_table.php
│   │   ├── create_applications_table.php
│   │   └── add_role_to_users.php
resources/
  └── views/
      ├── layout.blade.php          - Main layout with styles
      ├── welcome.blade.php          - Home page
      ├── jobs/
      │   ├── index.blade.php       - Jobs listing
      │   ├── show.blade.php        - Job details
      │   ├── create.blade.php      - Create job form
      │   └── edit.blade.php        - Edit job form
      ├── applications/
      │   ├── index.blade.php       - My applications (applicant)
      │   ├── employer-list.blade.php - Applications list (employer)
      │   └── create.blade.php      - Application form
      ├── dashboard/
      │   ├── applicant.blade.php
      │   ├── employer.blade.php
      │   └── admin.blade.php
      ├── profile/
      │   ├── show.blade.php
      │   └── edit.blade.php
      └── auth/
          ├── login.blade.php
          └── register.blade.php
routes/
  ├── web.php          - Web routes
  └── auth.php         - Auth routes
```

## Key Functionalities

### Role-Based Access Control
- Uses middleware to protect routes
- Three roles: admin, employer, applicant
- Custom middleware checks in `/app/Http/Middleware/`

### File Upload
- Resume upload during application (max 2MB)
- Supports PDF, DOC, DOCX formats
- Stored in `storage/app/public/resumes/`

### Database Relationships
- User → Jobs (One to Many) - Employer posts jobs
- User → Applications (One to Many) - Applicant applies
- Job → Applications (One to Many)
- Application → User & Job (Belongs To)

### Responsive Design
- Built with vanilla CSS (included in layout.blade.php)
- Mobile-friendly layout
- Card-based design system

## Troubleshooting

### Database Connection Error
- Ensure MySQL service is running
- Check DB_HOST, DB_PORT, DB_NAME in .env
- Verify database exists

### Migration Errors
- Clear cache: `php artisan cache:clear`
- Check migration files for syntax errors
- Run: `php artisan migrate:fresh` (⚠️ Drops all tables)

### CSS/JS Not Loading
- Run: `npm run build`
- Check `public/` folder for compiled assets

### Permission Denied Errors
- Ensure `storage/` and `bootstrap/cache/` are writable
- On Windows: No special permissions needed usually

## API Authorization

All protected routes require authentication. The application uses Laravel's built-in authentication.

## Next Steps (Future Enhancements)

1. Email notifications for applications
2. Advanced job search and filtering
3. Application tracking system
4. Interview scheduling
5. Payment integration for premium listings
6. Email verification

---

**Created:** November 2025
**Framework:** Laravel 11
**PHP Version:** 8.1+
