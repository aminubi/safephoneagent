# SafePhone Agent Certification Portal - Product Requirements Document

## Overview

The SafePhone Agent Certification Portal is a web application designed to manage the certification process for SafePhone agents in Nigeria. The system provides role-based access for agents, administrators, and super administrators to handle certification applications, approvals, profile management, and public certificate verification.

This PRD outlines the requirements for rebuilding the application using PHP for the backend and MySQL for the database, with Bootstrap CSS and vanilla JavaScript for the frontend.

## Current Architecture Analysis

The existing application is built with:
- **Frontend**: React 18, TypeScript, Vite, Tailwind CSS, shadcn/ui components
- **Backend**: Supabase (PostgreSQL, Edge Functions in TypeScript)
- **Authentication**: Supabase Auth
- **Database**: PostgreSQL with tables for profiles, certifications, user_roles, audit_logs
- **Key Features**:
  - User registration and login
  - Role-based dashboards (Agent, Admin, SuperAdmin)
  - Certification application and approval workflow
  - Profile management
  - Certificate download and public verification
  - Audit logging
  - Email notifications for approvals/rejections/expiry reminders
  - Automatic expiry checking

## Proposed Architecture

### Backend (PHP + MySQL)

#### Technology Stack
- **Language**: PHP 8.1+
- **Framework**: Custom MVC structure with Composer
- **Database**: MySQL 8.0+
- **Authentication**: Custom JWT/session-based
- **Email**: PHPMailer
- **File Storage**: Local filesystem (for ID documents)
- **Cron Jobs**: Custom cron job handlers (for expiry checks)

#### Database Schema

```sql
-- Users table (replaces Supabase auth.users)
CREATE TABLE users (
    id VARCHAR(36) PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email_verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Profiles table
CREATE TABLE profiles (
    id VARCHAR(36) PRIMARY KEY,
    user_id VARCHAR(36) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NULL,
    state VARCHAR(100) NULL,
    lga VARCHAR(100) NULL,
    id_document_url VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_profile (user_id)
);

-- User roles table
CREATE TABLE user_roles (
    id VARCHAR(36) PRIMARY KEY,
    user_id VARCHAR(36) NOT NULL,
    role ENUM('super_admin', 'admin', 'moderator', 'certified_agent', 'pending', 'expired', 'rejected') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_role (user_id, role)
);

-- Certifications table
CREATE TABLE certifications (
    id VARCHAR(36) PRIMARY KEY,
    user_id VARCHAR(36) NOT NULL,
    status ENUM('pending_approval', 'certified_agent', 'rejected', 'expired') DEFAULT 'pending_approval',
    valid_from TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    approved_by VARCHAR(36) NULL,
    rejection_reason TEXT NULL,
    admin_comment TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id)
);

-- Audit logs table
CREATE TABLE audit_logs (
    id VARCHAR(36) PRIMARY KEY,
    performed_by VARCHAR(36) NOT NULL,
    action VARCHAR(255) NOT NULL,
    target_user_id VARCHAR(36) NULL,
    details JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (performed_by) REFERENCES users(id),
    FOREIGN KEY (target_user_id) REFERENCES users(id)
);
```

#### API Endpoints

##### Authentication
- `POST /api/auth/register` - User registration
- `POST /api/auth/login` - User login
- `POST /api/auth/logout` - User logout
- `GET /api/auth/me` - Get current user info

##### Profiles
- `GET /api/profile` - Get user profile
- `PUT /api/profile` - Update user profile
- `POST /api/profile/id-document` - Upload ID document

##### Certifications
- `POST /api/certifications/apply` - Apply for certification
- `GET /api/certifications/my` - Get user's certifications
- `POST /api/certifications/{id}/renew` - Request renewal
- `GET /api/certifications/{id}/download` - Download certificate

##### Admin Endpoints (Role-based access)
- `GET /api/admin/pending-certifications` - Get pending approvals
- `POST /api/admin/certifications/{id}/approve` - Approve certification
- `POST /api/admin/certifications/{id}/reject` - Reject certification
- `GET /api/admin/agents` - List all agents
- `GET /api/admin/certification-trends` - Get certification statistics

##### Super Admin Endpoints
- `GET /api/super-admin/roles` - Get all user roles
- `PUT /api/super-admin/users/{id}/role` - Update user role
- `GET /api/super-admin/audit-logs` - Get audit logs

##### Public Endpoints
- `GET /api/public/verify-certificate/{id}` - Verify certificate

#### Authentication & Authorization

##### Authentication Methods
1. **Session-based Authentication**
   - PHP sessions stored in database
   - CSRF protection
   - Session timeout: 24 hours

2. **JWT Tokens** (Alternative)
   - Token-based authentication for API calls
   - Refresh token mechanism
   - Token expiry: 1 hour for access, 7 days for refresh

##### Authorization
- **Role-based Access Control (RBAC)**
- **Roles**:
  - `pending`: New users awaiting certification
  - `certified_agent`: Approved agents
  - `moderator`: Can approve certifications
  - `admin`: Full admin access
  - `super_admin`: System administration

- **Middleware Implementation**:
  - `auth`: Require authentication
  - `role:admin`: Require admin or super_admin role
  - `role:super_admin`: Require super_admin role

##### Permission Matrix

| Feature | pending | certified_agent | moderator | admin | super_admin |
|---------|---------|-----------------|-----------|-------|-------------|
| View Profile | ✓ | ✓ | ✓ | ✓ | ✓ |
| Edit Profile | ✓ | ✓ | ✓ | ✓ | ✓ |
| Apply for Certification | ✓ | ✓ | ✓ | ✓ | ✓ |
| View Own Certificate | - | ✓ | ✓ | ✓ | ✓ |
| Download Certificate | - | ✓ | ✓ | ✓ | ✓ |
| Request Renewal | - | ✓ (if expired) | ✓ | ✓ | ✓ |
| View Pending Approvals | - | - | ✓ | ✓ | ✓ |
| Approve/Reject Certifications | - | - | ✓ | ✓ | ✓ |
| View All Agents | - | - | - | ✓ | ✓ |
| View Statistics | - | - | - | ✓ | ✓ |
| Manage User Roles | - | - | - | - | ✓ |
| View Audit Logs | - | - | - | - | ✓ |

### Frontend (Bootstrap CSS + JavaScript)

#### Technology Stack
- **HTML5**: Semantic markup
- **CSS**: Bootstrap 5.3+
- **JavaScript**: ES6+ (vanilla, no frameworks)
- **AJAX**: Fetch API for API calls
- **Charts**: Chart.js for data visualization
- **QR Code**: qrcode.js for certificate QR codes
- **PDF Generation**: jsPDF for certificate downloads

#### Page Structure

##### Public Pages
- **Landing Page** (`/`): Marketing page with login/register links
- **Login** (`/login`): Authentication form
- **Register** (`/register`): User registration form
- **Verify Certificate** (`/verify?id={cert_id}`): Public certificate verification

##### Protected Pages (Role-based)
- **Dashboard** (`/dashboard`): Role-specific dashboard
  - Agent: Profile, certification status, renewal
  - Admin: Approval queue, agent list, statistics
  - Super Admin: All admin features + role management + audit logs

#### Components Structure

```
public/
├── css/
│   ├── bootstrap.min.css
│   └── custom.css
├── js/
│   ├── bootstrap.bundle.min.js
│   ├── chart.js
│   ├── qrcode.min.js
│   ├── jspdf.min.js
│   └── app.js
└── images/
    └── logo.png

pages/
├── landing.html
├── login.html
├── register.html
├── verify.html
├── dashboard/
│   ├── agent.html
│   ├── admin.html
│   └── super-admin.html
└── components/
    ├── navbar.html
    ├── profile-form.html
    ├── approval-queue.html
    └── audit-logs.html
```

#### JavaScript Architecture

##### Core Modules
- **auth.js**: Authentication handling, token management
- **api.js**: API client with error handling
- **ui.js**: UI utilities, modals, notifications
- **validation.js**: Form validation
- **charts.js**: Chart rendering for statistics

##### Key Features Implementation

1. **Authentication Flow**
   ```javascript
   // Login example
   async function login(email, password) {
       const response = await api.post('/api/auth/login', { email, password });
       if (response.token) {
           auth.setToken(response.token);
           window.location.href = '/dashboard';
       }
   }
   ```

2. **Role-based Rendering**
   ```javascript
   function renderDashboard() {
       const role = auth.getUserRole();
       switch(role) {
           case 'certified_agent':
               loadAgentDashboard();
               break;
           case 'admin':
               loadAdminDashboard();
               break;
           case 'super_admin':
               loadSuperAdminDashboard();
               break;
       }
   }
   ```

3. **AJAX API Calls**
   ```javascript
   const api = {
       async get(url) {
           const response = await fetch(url, {
               headers: {
                   'Authorization': `Bearer ${auth.getToken()}`,
                   'Content-Type': 'application/json'
               }
           });
           return response.json();
       },
       async post(url, data) {
           // Similar implementation
       }
   };
   ```

## Migration Strategy

### Data Migration
1. Export data from Supabase PostgreSQL
2. Transform data types (UUID to VARCHAR, TIMESTAMPTZ to TIMESTAMP)
3. Import into MySQL database
4. Update file paths for ID documents

### Feature Migration
1. Replace Supabase auth with PHP authentication
2. Implement role-based middleware
3. Convert React components to Bootstrap HTML/JS
4. Replace Supabase functions with PHP endpoints
5. Implement email notifications with PHPMailer
6. Set up cron jobs for expiry checks

## Security Requirements

### Backend Security
- Input validation and sanitization
- SQL injection prevention (PDO prepared statements)
- XSS protection
- CSRF protection
- Password hashing (bcrypt)
- Rate limiting
- File upload security (type, size, malware scanning)

### Frontend Security
- Content Security Policy (CSP)
- XSS prevention in dynamic content
- Secure token storage (HttpOnly cookies)
- Input validation
- Safe file handling

## Performance Requirements

### Backend
- Response time < 500ms for API calls
- Support 1000+ concurrent users
- Database query optimization
- Caching for frequently accessed data

### Frontend
- Page load time < 3 seconds
- Progressive enhancement
- Responsive design for mobile devices
- Accessibility compliance (WCAG 2.1)

## Testing Requirements

### Unit Tests
- PHP unit tests for business logic
- JavaScript unit tests for client-side logic

### Integration Tests
- API endpoint testing
- Database integration testing

### End-to-End Tests
- User workflow testing
- Cross-browser compatibility

## Deployment Requirements

### Server Requirements
- PHP 8.1+ with required extensions
- MySQL 8.0+
- Apache/Nginx web server
- SSL certificate
- Cron job scheduler

### Environment Configuration
- Environment-specific config files
- Database connection settings
- Email SMTP settings
- File storage paths

## Success Metrics

- User registration conversion rate
- Certification approval time
- System uptime (99.9%)
- Page load performance
- Mobile responsiveness
- Security incident rate

## Future Enhancements

- Mobile app development
- Advanced reporting and analytics
- Integration with external verification systems
- Multi-language support
- API rate limiting and monetization
- Blockchain-based certificate verification