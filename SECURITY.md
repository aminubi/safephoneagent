# Security Features - SafePhone Agent Portal

## Implemented Security Measures

### 1. URL Rewriting (Hide .php extensions)
All `.php` extensions are now hidden from URLs.

**Before:** `http://localhost/safephoneagent/pages/login.php`
**After:** `http://localhost/safephoneagent/login`

**Clean URLs:**
- `/login` - Login page
- `/register` - Registration page
- `/dashboard` - Agent dashboard
- `/dashboard/admin` - Admin dashboard
- `/dashboard/super-admin` - Super admin dashboard
- `/public/extend-session` - Session extension

### 2. Session Timeout & Auto Logout

**Timeout Settings:**
- **Session Duration**: 30 minutes (total session age)
- **Idle Timeout**: 15 minutes (no activity)
- **Warning Time**: 5 minutes before timeout

**Features:**
- Automatic logout after 15 minutes of inactivity
- Warning modal appears 5 minutes before timeout
- "Stay Logged In" button extends session
- Countdown timer shows remaining time
- Activity tracking (mouse, keyboard, scroll, touch)

**How it works:**
1. User is inactive for 10 minutes
2. Warning modal appears with 5-minute countdown
3. User can click "Stay Logged In" to reset timer
4. If no action, auto-logout after countdown reaches 0

### 3. Security Headers

```
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
X-XSS-Protection: 1; mode=block
Referrer-Policy: strict-origin-when-cross-origin
Content-Security-Policy: default-src 'self' ...
```

**Protection against:**
- MIME type sniffing
- Clickjacking
- XSS attacks
- Referrer information leakage

### 4. File Access Protection

**Blocked Files:**
- `.env` - Environment configuration
- `.sql` - Database scripts
- `.md` - Documentation
- `.log` - Log files
- `.ini` - Configuration files

**Directory Listing:** Disabled

### 5. Session Security

```php
session.cookie_httponly = 1      // JavaScript can't access session cookie
session.cookie_secure = 0        // Set to 1 for HTTPS only
session.use_strict_mode = 1      // Prevent session fixation
session.cookie_samesite = Strict // Prevent CSRF
```

### 6. CSRF Protection

Token-based CSRF protection available via `Security::generateCsrfToken()` and `Security::verifyCsrfToken()`.

### 7. Rate Limiting

Prevents brute force attacks:
```php
Security::checkRateLimit('login', 5, 300); // 5 attempts per 5 minutes
```

### 8. Input Sanitization

```php
Security::sanitize($input); // XSS prevention
Security::isValidEmail($email); // Email validation
```

## Usage Examples

### Include Security in Pages

```php
<?php
require_once BASE_PATH . '/src/Security.php';
// Security auto-initializes on include
```

### Check Session Info

```php
$sessionInfo = Security::getSessionInfo();
echo "Idle for: " . $sessionInfo['idle_time'] . " seconds";
```

### Regenerate Session (for privilege changes)

```php
Security::regenerateSession();
```

### Rate Limiting Example

```php
if (!Security::checkRateLimit('login', 5, 300)) {
    die('Too many login attempts. Try again in 5 minutes.');
}
```

## Testing Security Features

### 1. Test URL Rewriting
Try accessing these URLs:
- ✓ `http://localhost/safephoneagent/login` (works)
- ✓ `http://localhost/safephoneagent/dashboard/admin` (works)
- ✗ `http://localhost/safephoneagent/.env` (blocked - 403)
- ✗ `http://localhost/safephoneagent/database_schema.sql` (blocked - 403)

### 2. Test Session Timeout
1. Login to dashboard
2. Don't touch mouse or keyboard for 10 minutes
3. Warning modal should appear with countdown
4. Wait without clicking "Stay Logged In"
5. Should auto-logout after countdown reaches 0

### 3. Test "Stay Logged In"
1. Wait for warning modal to appear
2. Click "Stay Logged In"
3. Modal should close
4. Timer should reset

### 4. Test Security Headers
Open browser DevTools → Network tab → Click any request → Check Response Headers:
- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: SAMEORIGIN`
- `X-XSS-Protection: 1; mode=block`

## Security Best Practices

### For Administrators:
1. Change default admin password immediately
2. Use strong passwords (12+ characters)
3. Enable HTTPS in production
4. Regular database backups
5. Monitor audit logs regularly
6. Review suspended/deleted accounts

### For Developers:
1. Never commit `.env` file
2. Use `Security::sanitize()` on all user inputs
3. Implement CSRF tokens on forms
4. Use prepared statements (already implemented)
5. Log all security events
6. Set `session.cookie_secure = 1` when using HTTPS

## File Permissions (Production)

```bash
chmod 755 /path/to/safephoneagent
chmod 644 /path/to/safephoneagent/.htaccess
chmod 600 /path/to/safephoneagent/.env
chmod 777 /path/to/safephoneagent/uploads
```

## Emergency Procedures

### If Compromised:
1. Change all admin passwords immediately
2. Review audit logs for suspicious activity
3. Check for unauthorized user accounts
4. Regenerate all session tokens
5. Update `JWT_SECRET` in config
6. Review server logs

### Contact:
Report security vulnerabilities to: security@safephone.com
