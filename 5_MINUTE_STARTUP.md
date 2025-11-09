# 🎯 GET YOUR JOB PORTAL RUNNING - 5 MINUTE GUIDE

## ⏱️ 5-Minute Startup

### Minute 1: Start XAMPP

**Open XAMPP Control Panel:**
```
C:\xampp\xampp-control.exe
```

Or search "XAMPP" in Windows Start Menu.

**You should see:**
```
┌─────────────────────────────────────┐
│ XAMPP Control Panel                 │
├─────────────────────────────────────┤
│ Apache    [ Start ] [ Stop ]         │
│ MySQL     [ Start ] [ Stop ]         │ ← Click Start here
│ FileZilla [ Start ] [ Stop ]         │
└─────────────────────────────────────┘
```

Click **Start** next to MySQL and wait for it to turn green/show "Running"

---

### Minute 2: Open Terminal

Open **PowerShell** (or Command Prompt):
```
Windows Key + X → PowerShell
```

Navigate to project:
```powershell
cd c:\xampp\htdocs\lara_pro\myapp
```

---

### Minute 3: Run the Application

```bash
php artisan serve
```

You should see:
```
Starting Laravel development server: http://127.0.0.1:8000
```

---

### Minute 4: Open Browser

Click this link or copy-paste to browser:
```
http://localhost:8000
```

---

### Minute 5: You're Done! 🎉

You should see the Job Portal homepage with featured jobs!

---

## 🧪 What to Test

### Test 1: Register as Applicant
1. Click "Register" (top right)
2. Fill in name, email, password
3. Select "Job Applicant"
4. Click Register
5. You should see dashboard

### Test 2: Browse Jobs
1. Click "Browse Jobs" in menu
2. You should see job listings
3. Click on a job to see details

### Test 3: Register as Employer
1. Logout (top right)
2. Register again with different email
3. Select "Employer" role
4. After login, you'll see "Post Job" button

### Test 4: Post a Job (as Employer)
1. Click "Post Job"
2. Fill in: Title, Description, Company, Location
3. Click "Post Job"
4. Go back to job listings - your job should appear!

---

## ⚠️ If You See an Error

### Error: "No connection could be made"
**Solution:** MySQL is not running
1. Open XAMPP Control Panel
2. Click Start next to MySQL
3. Wait for it to show Running
4. Refresh the browser (F5)

### Error: "Class not found"
**Solution:** Run this in terminal:
```bash
composer dump-autoload
php artisan cache:clear
```

### Error: "SQLSTATE exception"
**Solution:** Run migrations:
```bash
php artisan migrate
php artisan db:seed
```

---

## 🎮 Using Test Data (Optional)

If you want sample jobs and users to test with:

```bash
php artisan db:seed
```

Then login with:
```
Email: applicant@example.com
Password: password

OR

Email: employer@example.com
Password: password
```

---

## 📋 Complete Checklist

- [ ] XAMPP opened
- [ ] MySQL started (green/Running)
- [ ] Terminal opened in project folder
- [ ] `php artisan serve` running
- [ ] Browser showing http://localhost:8000
- [ ] Homepage displays
- [ ] You can register
- [ ] You can login
- [ ] You can browse jobs

---

## 🎊 All Done!

Your Job Portal is now running! You can:
- ✅ Register as Applicant or Employer
- ✅ Browse jobs
- ✅ Post jobs (as Employer)
- ✅ Apply to jobs (as Applicant)
- ✅ Upload resumes
- ✅ Manage applications
- ✅ Edit profiles

---

## 💡 Pro Tips

1. **Keep XAMPP running** while using the app
2. **Keep terminal open** - it shows the development server
3. **Use Ctrl+C** in terminal to stop the server
4. **Use Ctrl+Shift+Delete** to clear browser cache if things look weird
5. **Check XAMPP Control Panel** if you get connection errors

---

## 📚 Need More Help?

- **XAMPP_STARTUP_GUIDE.md** - Detailed XAMPP setup
- **MYSQL_CONNECTION_FIX.md** - Database connection troubleshooting
- **QUICK_START.md** - All features explained
- **JOB_PORTAL_README.md** - Complete documentation

---

**That's it! Enjoy your Job Portal! 🚀**

Questions? Check the docs or restart XAMPP MySQL! 😊
