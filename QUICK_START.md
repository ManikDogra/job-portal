# Job Portal - Quick Start Guide

## 🚀 Getting Started

### Prerequisites
- XAMPP (or any local server with PHP and MySQL)
- Composer
- Node.js and npm

### Step 1: Start Services
```bash
# Start XAMPP from Control Panel
# Make sure MySQL and Apache are running
```

### Step 2: Navigate to Project
```bash
cd c:\xampp\htdocs\lara_pro\myapp
```

### Step 3: Setup Database
```bash
# Create database using phpMyAdmin or MySQL CLI
# Database name: exp6

# Or run this in MySQL:
# CREATE DATABASE exp6;
```

### Step 4: Run Setup Script (Easy Way)
```bash
setup.bat
```

**OR do it manually:**

```bash
# Install dependencies
composer install
npm install

# Generate key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed sample data (optional)
php artisan db:seed

# Build frontend
npm run build
```

### Step 5: Start Development Server
```bash
# Terminal 1 - Laravel Server
php artisan serve

# Terminal 2 (optional) - Frontend watcher
npm run dev
```

Visit: **http://localhost:8000**

---

## 📋 Test Accounts

### Admin
- Email: `admin@example.com`
- Password: `password`
- Role: Admin

### Employer
- Email: `employer@example.com`
- Password: `password`
- Role: Employer/Hiring Manager

### Applicant
- Email: `applicant@example.com`
- Password: `password`
- Role: Job Seeker

**Note:** These accounts are created when you run `php artisan db:seed`

---

## 🎯 Features to Test

### As an Applicant
1. ✅ Browse jobs on homepage
2. ✅ Click "Apply Now" on any job
3. ✅ Upload resume (PDF/DOC/DOCX)
4. ✅ Add cover letter
5. ✅ View applications on dashboard
6. ✅ Edit profile

### As an Employer
1. ✅ Post a new job
   - Fill in title, description, location, salary
   - Click "Post Job"
2. ✅ View dashboard with stats
3. ✅ Edit job listings
4. ✅ Close job postings
5. ✅ View applicants for each job
6. ✅ Accept/Reject applications

### As Admin
1. ✅ View admin dashboard
2. ✅ See all system statistics
3. ✅ View total users, jobs, applications

---

## 🔧 Common Issues & Fixes

### Issue: "Connection refused" error
**Solution:**
1. Check if MySQL is running in XAMPP
2. Verify DB_HOST, DB_PORT, DB_NAME in `.env`
3. Restart MySQL

### Issue: "Class not found" error
**Solution:**
```bash
composer dump-autoload
php artisan cache:clear
```

### Issue: CSS/Styling not showing
**Solution:**
```bash
npm run build
php artisan serve
```

### Issue: "Storage" permissions error
**Solution:**
```bash
php artisan storage:link
```

### Issue: Upload fails for resumes
**Solution:**
1. Check `storage/app/public` folder exists
2. Run: `php artisan storage:link`
3. Verify file permissions

---

## 📂 Project Structure

```
myapp/
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Job.php
│   │   └── Application.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── JobController.php
│   │   │   ├── ApplicationController.php
│   │   │   ├── DashboardController.php
│   │   │   └── Auth/
│   │   ├── Middleware/
│   │   │   ├── IsEmployer.php
│   │   │   ├── IsApplicant.php
│   │   │   └── IsAdmin.php
│   │   └── Policies/
│   │       ├── JobPolicy.php
│   │       └── ApplicationPolicy.php
├── routes/
│   ├── web.php
│   └── auth.php
├── resources/
│   └── views/
│       ├── layout.blade.php
│       ├── jobs/
│       ├── applications/
│       ├── dashboard/
│       ├── profile/
│       └── auth/
├── database/
│   ├── migrations/
│   └── seeders/
└── storage/
    └── app/
        └── public/
            └── resumes/  ← Uploaded resumes go here
```

---

## 💡 Key Routes

| Route | Method | Purpose |
|-------|--------|---------|
| `/` | GET | Home page |
| `/jobs` | GET | Browse all jobs |
| `/jobs/{id}` | GET | Job details |
| `/register` | GET/POST | User registration |
| `/login` | GET/POST | User login |
| `/employer/dashboard` | GET | Employer dashboard |
| `/employer/jobs/create` | GET/POST | Post new job |
| `/applicant/dashboard` | GET | Applicant dashboard |
| `/applicant/jobs/{id}/apply` | GET/POST | Apply to job |
| `/admin/dashboard` | GET | Admin dashboard |

---

## 🎨 Customization

### Change App Name
Edit `.env`:
```
APP_NAME=JobPortal
```

### Change Database
Edit `.env`:
```
DB_DATABASE=your_db_name
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Modify Styling
Edit `resources/views/layout.blade.php` - All CSS is inline

---

## 📞 Support

For errors:
1. Check `storage/logs/laravel.log`
2. Run `php artisan config:cache`
3. Clear all caches: `php artisan cache:clear config:clear view:clear`

---

## ✅ Application Checklist

- [x] Role-based authentication (Admin, Employer, Applicant)
- [x] Job posting system
- [x] Application submission with resume upload
- [x] Application tracking for applicants
- [x] Application management for employers
- [x] User profile management
- [x] Admin dashboard with statistics
- [x] Responsive UI
- [x] Database relationships
- [x] Middleware for authorization
- [x] Policies for resource authorization
- [x] Sample data/seeders

---

**Happy hiring! 🎉**
