# Security Policy

## Reporting Security Vulnerabilities

**⚠️ IMPORTANT:** Do NOT open public GitHub issues for security vulnerabilities!

### How to Report

1. **Email:** security@southsudanrelief.org
2. **Include:**
   - Description of vulnerability
   - Affected files/components
   - Steps to reproduce
   - Potential impact
   - Your contact information

3. **Response:** We'll acknowledge within 48 hours and provide updates

### Supported Versions

| Version | Status | Security Updates |
|---------|--------|------------------|
| 1.0+ | ✅ Active | Yes |
| < 1.0 | ❌ Deprecated | No |

## Security Features Implemented

✅ **Password Security**
- bcrypt hashing (cost factor: 10)
- Minimum 6 characters
- Secure verification

✅ **SQL Injection Prevention**
- PDO prepared statements
- Parameter binding
- Input validation

✅ **Session Security**
- Server-side session storage
- Secure session IDs
- Automatic timeout (30 min)
- Session destruction on logout

✅ **Authentication**
- Email verification (recommended)
- Login attempt limiting (recommended)
- Secure password reset (recommended)

✅ **Data Protection**
- Encrypted database connections (recommended)
- SSL/TLS for transmission (recommended)
- Card data: last 4 digits only
- Passwords never logged

✅ **Input Validation**
- Email format validation
- Numeric amount validation
- String length limits
- Special character filtering

## Security Checklist

### Before Production Deployment

- [ ] Change default admin password
- [ ] Enable HTTPS/SSL certificate
  ```
  Get free certificate from Let's Encrypt
  https://letsencrypt.org/
  ```

- [ ] Configure secure database user
  ```sql
  CREATE USER 'app_user'@'localhost' IDENTIFIED BY 'strong_password';
  GRANT SELECT, INSERT, UPDATE, DELETE ON south_sudan_relief.* TO 'app_user'@'localhost';
  FLUSH PRIVILEGES;
  ```

- [ ] Setup environment variables
  ```bash
  # Create .env file with sensitive data
  DB_PASS=your_strong_password
  PAYPAL_CLIENT_ID=your_client_id
  PAYPAL_SECRET=your_secret
  ```

- [ ] Disable error display in production
  ```php
  // php/config.php
  ini_set('display_errors', 0);
  error_reporting(E_ALL);
  ini_set('log_errors', 1);
  ```

- [ ] Setup error logging
  ```php
  ini_set('error_log', '/var/log/php_errors.log');
  ```

- [ ] Implement CORS security
  ```php
  header('X-Content-Type-Options: nosniff');
  header('X-Frame-Options: DENY');
  header('X-XSS-Protection: 1; mode=block');
  ```

- [ ] Configure rate limiting
  - Limit login attempts: 5 per 15 minutes
  - Limit donation submissions: 10 per hour
  - Implement using session or database

- [ ] Setup file upload restrictions
  ```php
  // Max 10MB, only allowed types
  define('MAX_UPLOAD_SIZE', 10 * 1024 * 1024);
  $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
  ```

- [ ] Implement CSRF token validation
  ```php
  // Generate on form
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  
  // Verify on submission
  if (empty($_POST['csrf_token']) || 
      $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
      exit('CSRF token validation failed');
  }
  ```

- [ ] Add security headers
  ```php
  header("Content-Security-Policy: default-src 'self'");
  header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
  header("X-Permitted-Cross-Domain-Policies: none");
  ```

- [ ] Backup database regularly
  ```bash
  # Daily backup script
  mysqldump -u app_user -p south_sudan_relief > backup_$(date +%Y%m%d).sql
  ```

- [ ] Review and update dependencies
  - PHP 8.0+ recommended
  - MySQL 8.0+ recommended
  - Check for deprecated functions

- [ ] Implement two-factor authentication (2FA)
  - SMS-based OTP
  - Email-based OTP
  - Authenticator app

- [ ] Add Terms of Service & Privacy Policy
  - Required for legal compliance
  - Include data handling practices
  - Payment processing terms

- [ ] Setup monitoring & alerting
  - Monitor failed logins
  - Alert on suspicious activities
  - Log all admin actions
  - Track payment discrepancies

## Best Practices

### Password Management
```php
// Hashing (registration)
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

// Verification (login)
if (password_verify($password, $hash)) {
    // Password correct
}

// Never use: md5(), sha1(), hash()
```

### SQL Queries
```php
// ✅ CORRECT - Prepared Statement
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

// ❌ WRONG - String concatenation
$query = "SELECT * FROM users WHERE email = '" . $email . "'";
```

### Session Management
```php
// Regenerate on login
session_regenerate_id(true);

// Destroy on logout
session_destroy();

// Set timeout
ini_set('session.gc_maxlifetime', 1800); // 30 minutes
```

### Input Validation
```php
// Trim & validate
$email = trim($_POST['email']);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Invalid email format');
}

// Amount validation
$amount = (float)$_POST['amount'];
if ($amount <= 0 || $amount > 1000000) {
    exit('Invalid amount');
}
```

## Common Vulnerabilities to Avoid

### 1. SQL Injection
```php
❌ $query = "SELECT * FROM users WHERE email = '$email'";
✅ $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
✅ $stmt->execute([$email]);
```

### 2. Cross-Site Scripting (XSS)
```php
❌ echo $_GET['name'];
✅ echo htmlspecialchars($_GET['name'], ENT_QUOTES, 'UTF-8');
```

### 3. Cross-Site Request Forgery (CSRF)
```php
✅ // Always validate CSRF token
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    exit('Invalid request');
}
```

### 4. Weak Password Storage
```php
❌ hash('md5', $password);
❌ hash('sha1', $password);
✅ password_hash($password, PASSWORD_BCRYPT);
```

### 5. Unencrypted Data Transmission
```php
❌ http://yoursite.com (data sent in plain text)
✅ https://yoursite.com (data encrypted)
```

### 6. Sensitive Data Logging
```php
❌ error_log("User: " . $email . " Password: " . $password);
✅ error_log("Login attempt failed");
```

### 7. File Upload Vulnerabilities
```php
// Validate file type
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $_FILES['file']['tmp_name']);

if (!in_array($mime, ['image/jpeg', 'image/png'])) {
    exit('Invalid file type');
}

// Store outside web root
$upload_dir = '/var/uploads/'; // Not in web directory
```

### 8. Privilege Escalation
```php
// Always verify user role
if ($_SESSION['role'] !== 'admin') {
    header('Location: unauthorized.php');
    exit;
}
```

## Testing Security

### Manual Testing
1. Test SQL injection attempts
   ```
   Email: ' OR '1'='1
   ```

2. Test XSS payloads
   ```
   <script>alert('XSS')</script>
   ```

3. Test authentication bypass
   - Try default credentials
   - Try empty password
   - Try special characters

4. Test session security
   - Check session ID changes on login
   - Verify timeout works
   - Test session destruction

### Automated Testing
```bash
# Using OWASP ZAP
docker run -t owasp/zap2docker-stable zap-baseline.py \
  -t http://localhost/My%20Project%20Assign/

# Using sqlmap
python sqlmap.py -u "http://localhost/php/donor_signin.php" \
  --data="email=test&password=test" -p email
```

## Dependency Management

### PHP Extensions Required
```
✅ PDO
✅ PDO MySQL
✅ OpenSSL (for HTTPS)
✅ Hash (for password hashing)
✅ Filter (for input validation)
```

### Keep Updated
```bash
# Update PHP
sudo apt update && sudo apt upgrade php

# Update MySQL
sudo apt upgrade mysql-server

# Check PHP version
php -v

# Check MySQL version
mysql --version
```

## Incident Response

### If Compromised
1. **Immediate Actions**
   - Disable all user accounts
   - Change database password
   - Check server logs for unauthorized access
   - Take affected site offline

2. **Investigation**
   - Review access logs
   - Check file modifications
   - Audit database changes
   - Identify entry point

3. **Recovery**
   - Restore from clean backup
   - Patch vulnerability
   - Change all passwords
   - Notify users
   - Monitor for re-compromise

4. **Follow-up**
   - Security audit
   - Update documentation
   - Train team
   - Implement preventive measures

## Resources

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [PHP Security](https://www.php.net/manual/en/security.php)
- [MySQL Security](https://dev.mysql.com/doc/refman/8.0/en/security.html)
- [Let's Encrypt SSL](https://letsencrypt.org/)
- [NIST Cybersecurity](https://www.nist.gov/cybersecurity)

## Security Updates

Subscribe to security mailing lists:
- [PHP Security Releases](https://www.php.net/downloads.php)
- [MySQL Security Announcements](https://www.mysql.com/news-and-events/)
- [OWASP Updates](https://owasp.org/)

---

**Last Updated:** April 24, 2026  
**Status:** Active  
**Questions?** Email security@southsudanrelief.org
