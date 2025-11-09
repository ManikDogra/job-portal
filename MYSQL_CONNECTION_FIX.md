# ✅ MySQL Connection - Troubleshooting Checklist

## 🎯 The Error You Got
```
SQLSTATE[HY000] [2002] No connection could be made because 
the target machine actively refused it
```

**Translation:** MySQL is not running.

---

## ✅ Quick Fix Checklist

### Step 1: Start XAMPP
- [ ] Open Windows Start Menu
- [ ] Search for "XAMPP"
- [ ] Click "XAMPP Control Panel"
- [ ] (Or navigate to: `C:\xampp\xampp-control.exe`)

### Step 2: Start MySQL
- [ ] Find the row labeled "MySQL"
- [ ] Check if it says "Running" or "Stopped"
- [ ] If "Stopped", click the **"Start"** button
- [ ] Wait 5-10 seconds
- [ ] Verify it now shows **"Running"** (green)

### Step 3: Test Connection
```bash
cd c:\xampp\htdocs\lara_pro\myapp
php artisan tinker
```

In tinker, type:
```php
>>> DB::connection()->getPdo();
```

Should show: `PDOConnection Object` (not an error)

### Step 4: Run Application
```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 🚀 If Everything Works Now

✅ Homepage loads
✅ Jobs display
✅ Can register
✅ Can login
✅ Can apply to jobs
✅ No more connection errors

---

## 🆘 If MySQL Still Won't Start

### Check 1: Is MySQL Already Running?
```powershell
netstat -ano | findstr :3306
```

If shows a process, try:
- Restart XAMPP
- Or restart your computer

### Check 2: Check MySQL Logs
In XAMPP Control Panel:
1. Click on MySQL row
2. Click "Logs" button
3. Look for errors

### Check 3: Change MySQL Port
If port 3306 is busy, use a different port:

Edit `.env`:
```
DB_PORT=3307
```

Edit `C:\xampp\mysql\bin\my.ini`:
```
port=3307
```

### Check 4: Reset MySQL
```bash
# In XAMPP folder
cd C:\xampp
mysql -u root < mysql_database_drop.sql
```

---

## 📋 Requirements Met?

- [ ] PHP installed (XAMPP includes it)
- [ ] MySQL installed (XAMPP includes it)
- [ ] MySQL is running
- [ ] Database `exp6` exists (will be created by migration)
- [ ] Connection string correct in `.env`

---

## 🎉 Once MySQL is Running

Everything else will work automatically:
- ✅ Database connection
- ✅ Job listings
- ✅ User registration
- ✅ Applications
- ✅ Dashboards

---

**Most Common Issue:** MySQL not running. Just start it in XAMPP and you're done! 🚀
