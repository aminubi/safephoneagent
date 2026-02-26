# SafePhone Agent Certification Portal - Setup Guide

## Prerequisites
- XAMPP (with PHP 8.0+ and MySQL 8.0+)
- Composer

## Step 1: Install Dependencies

Open terminal in the project directory and run:
```bash
composer install
```

## Step 2: Setup Database

### Option A: Using phpMyAdmin (Recommended for XAMPP)

1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click "New" to create a new database
3. Enter database name: `safephoneagent`
4. Click "Create"
5. Select the `safephoneagent` database
6. Click "Import" tab
7. Click "Choose File" and select `database_schema.sql`
8. Click "Go" to import
9. (Optional) Repeat steps 5-8 for `database_seed.sql` to add sample data

### Option B: Using MySQL Command Line

```bash
# Navigate to project directory
cd /Applications/XAMPP/xamppfiles/htdocs/safephoneagent

# Create database and import schema
mysql -u root -p < database_schema.sql

# (Optional) Import sample data
mysql -u root -p < database_seed.sql
```

## Step 3: Start XAMPP Services

1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL

## Step 4: Access the Application

Open your browser and navigate to:
- **Homepage**: http://localhost/safephoneagent/
- **Login**: http://localhost/safephoneagent/pages/login.php
- **Register**: http://localhost/safephoneagent/pages/register.php

## Default Credentials (if you imported sample data)

### Super Admin
- **Email**: admin@safephone.com
- **Password**: admin123

### Test User (Pending)
- **Email**: user@example.com
- **Password**: user123

## Testing the Application

### 1. Test Registration
1. Go to http://localhost/safephoneagent/pages/register.php
2. Fill in the form with your details
3. Click "Create Account"
4. You should be redirected to login

### 2. Test Login
1. Go to http://localhost/safephoneagent/pages/login.php
2. Use the credentials you just created (or sample data)
3. Click "Sign In"
4. You should be redirected to the dashboard

### 3. Test Agent Dashboard
1. Login as a pending user
2. Click "Apply for Certification"
3. Your status should show as "Pending Approval"

### 4. Test Admin Dashboard
1. Login as admin (admin@safephone.com)
2. You should see the pending application
3. Click "Review" to approve or reject

### 5. Test Super Admin Dashboard
1. Login as super admin
2. Navigate to "User Management"
3. Change user roles
4. View "Audit Logs"

## Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check database name is `safephoneagent`
- Verify credentials in `config/database.php`

### Page Not Loading
- Ensure Apache is running in XAMPP
- Check that you're accessing via `http://localhost/safephoneagent/`
- Clear browser cache

### Session/Login Issues
- Clear browser cookies
- Check PHP session is enabled in php.ini
- Ensure `uploads/` folder has write permissions

## File Permissions

Make sure the uploads folder is writable:
```bash
chmod -R 777 uploads/
```

## Next Steps

After setup, you can:
1. Customize the branding in config/app.php
2. Configure email settings for notifications
3. Add more admin users via Super Admin dashboard
4. Customize the UI themes in public/css/
