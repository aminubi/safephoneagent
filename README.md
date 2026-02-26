# SafePhone Agent Certification Portal

## Setup Instructions

### 1. Install Dependencies
```bash
composer install
```

### 2. Setup Database
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Create database: `safephoneagent`
3. Import `database_schema.sql`
4. (Optional) Import `database_seed.sql` for sample data

### 3. Configure Environment
Copy `.env.example` to `.env` and update settings if needed.

### 4. Access Application
- Homepage: http://localhost/safephoneagent/
- Login: http://localhost/safephoneagent/pages/login.php
- Register: http://localhost/safephoneagent/pages/register.php

### Default Credentials (after importing seed data)
- **Super Admin**: admin@safephone.com / admin123
- **Test User**: user@example.com / user123

## Project Structure
```
safephoneagent/
├── config/          # Configuration files
├── pages/           # HTML pages
│   ├── dashboard/   # Dashboard pages
│   └── components/  # Reusable components
├── public/          # Public assets
│   ├── css/         # Stylesheets
│   ├── js/          # JavaScript files
│   └── images/      # Images
├── src/             # PHP source files
├── uploads/         # File uploads
└── vendor/          # Composer dependencies
```
