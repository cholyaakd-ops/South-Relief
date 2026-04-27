# South Sudan Relief - MySQL Setup & Configuration Guide

## Quick Start

This guide walks you through setting up the South Sudan Relief donation website with MySQL backend.

## Prerequisites

- **XAMPP** (PHP 7.4+, MySQL 5.7+) or **WAMP/MAMP**
- **MySQL Client** (command line)
- **Web Browser** (Chrome, Firefox, Safari, Edge)
- **Text Editor** (VS Code, Sublime Text, etc.)

## Installation Steps

### 1. Install XAMPP

1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Run the installer and follow the installation wizard
3. Default installation path: `C:\xampp` (Windows) or `/Applications/XAMPP` (Mac)

### 2. Start Services

**On Windows:**
- Open XAMPP Control Panel
- Click "Start" for Apache and MySQL

**On Mac/Linux:**
```bash
sudo /Applications/XAMPP/xamppfiles/xampp start
```

### 3. Set Up Project Files

1. Place the "My Project Assign" folder in the `htdocs` directory:
   ```
   C:\xampp\htdocs\My Project Assign\
   ```

### 4. Create MySQL Database

**Method 1: Using phpMyAdmin (Easiest)**

1. Open browser: `http://localhost/phpmyadmin`
2. Click "New" on the left sidebar
3. Create database named: `south_sudan_relief`
4. Click "Import" tab
5. Select `database_setup.sql` from the project folder
6. Click "Go"

**Method 2: Using MySQL Command Line**

```bash
mysql -u root -p < C:\xampp\htdocs\My Project Assign\database_setup.sql
```

**Method 3: Manual SQL Execution**

1. Open phpMyAdmin
2. Click "SQL" tab
3. Copy-paste the contents of `database_setup.sql`
4. Click "Go"

### 5. Verify Database Setup

In phpMyAdmin, check these tables exist:
- `users`
- `donations`
- `admin_logs`
- `donation_campaigns`
- `settlements`

### 6. Test the Website

1. Open browser
2. Navigate to: `http://localhost/My%20Project%20Assign/Index.html`
3. You should see the home page

## Database Configuration

Edit `php/config.php` if you need to change credentials:

```php
define('DB_HOST', 'localhost');    // MySQL server
define('DB_USER', 'root');         // MySQL username
define('DB_PASS', '');             // MySQL password (empty by default)
define('DB_NAME', 'south_sudan_relief');
define('DB_PORT', '3306');         // MySQL port
```

## User Accounts

### Default Admin Account

After running `database_setup.sql`:

```
Email: admin@southsudanrelief.org
Password: admin@123
```

⚠️ **IMPORTANT**: Change this password immediately after first login!

### Create Test Accounts

1. **Donor Account**: Use "Donor Registration" link on home page
2. **Admin Account**: Use "Admin Signup" link

## Testing Workflow

### Test Donor Flow

1. Click "Donor Registration"
2. Create account:
   - Username: testdonor
   - Email: testdonor@example.com
   - Password: Test@123
3. Click "Donor Sign In"
4. Login with credentials
5. Make a test donation (any amount)
6. Select payment method
7. Click "Donate"

### Test Admin Flow

1. Click "Admin Login"
2. Login with:
   - Email: admin@southsudanrelief.org
   - Password: admin@123
3. View dashboard with statistics
4. See recent donations
5. View payment method breakdown

## Database Tables Explained

### users Table

Stores all user accounts (admins and donors)

```
Columns:
- id: Primary key
- username: User's display name
- email: Unique email address
- password_hash: Hashed password (bcrypt)
- role: 'admin' or 'donor'
- phone: Optional phone number
- country: Optional country
- is_active: Account active status
- created_at: Account creation timestamp
```

### donations Table

Tracks all donations made

```
Columns:
- id: Primary key
- user_id: Foreign key to users
- amount: Donation amount in USD
- payment_method: paypal, momo, credit_card, or visa
- phone: For momo payments
- card_number: For card payments (last 4 digits only in production)
- expiry: Card expiration date
- transaction_id: Payment gateway transaction ID
- status: pending, completed, or failed
- created_at: Donation timestamp
```

### admin_logs Table

Audit trail for admin activities

```
Columns:
- id: Primary key
- admin_id: Foreign key to admin user
- action: LOGIN, LOGOUT, etc.
- description: Action details
- created_at: Timestamp
```

### donation_campaigns Table

Manage relief campaign targets

```
Columns:
- id: Primary key
- name: Campaign name
- description: Campaign description
- target_amount: Goal amount
- current_amount: Raised so far
- status: active, inactive, or completed
```

### settlements Table

Track payment settlement status

```
Columns:
- id: Primary key
- donation_id: Foreign key to donation
- settlement_amount: Amount settled
- payment_gateway: Gateway used
- gateway_reference_id: External transaction ID
- status: pending, settled, or failed
```

## Security Features

### Password Security
- Passwords stored as bcrypt hashes
- Minimum 6 characters required
- Password verification during login

### SQL Injection Prevention
- All queries use PDO prepared statements
- Input parameters bound separately

### Session Security
- Session-based authentication
- Automatic redirect if not authenticated
- Session destruction on logout

### Data Validation
- Email format validation
- Numeric validation for amounts
- Input trimming and sanitization

## Troubleshooting

### Database Connection Error

**Error**: "Connection failed"

**Solution**:
1. Check MySQL is running in XAMPP
2. Verify credentials in `config.php`
3. Ensure database exists in MySQL:
   ```bash
   mysql -u root -e "SHOW DATABASES;"
   ```

### Can't Login

**Error**: "Invalid email or password"

**Solution**:
1. Verify account exists in database
2. Check email is typed correctly
3. Try admin login: admin@southsudanrelief.org / admin@123

### Table Not Found

**Error**: "Table 'south_sudan_relief.users' doesn't exist"

**Solution**:
1. Re-import `database_setup.sql`
2. Verify database was created correctly

### PayPal Button Not Showing

**Solution**:
1. Replace 'YOUR_PAYPAL_CLIENT_ID' in `donate.php`
2. Use your actual PayPal Client ID
3. Check browser console for errors (F12)

## Setting Up Production Environment

### Before Going Live

1. **Change Admin Password**
   ```sql
   UPDATE users SET password_hash = PASSWORD_NEW_HASH WHERE email = 'admin@southsudanrelief.org';
   ```

2. **Enable HTTPS**
   - Get SSL certificate (Let's Encrypt free option)
   - Configure Apache with SSL

3. **Secure Database**
   - Change MySQL root password
   - Create limited database user:
   ```sql
   CREATE USER 'ssr_app'@'localhost' IDENTIFIED BY 'strong_password';
   GRANT ALL PRIVILEGES ON south_sudan_relief.* TO 'ssr_app'@'localhost';
   FLUSH PRIVILEGES;
   ```

4. **Environment Variables**
   - Store credentials in `.env` file
   - Use `getenv()` instead of hardcoded values

5. **Regular Backups**
   ```bash
   mysqldump -u root south_sudan_relief > backup.sql
   ```

6. **Error Logging**
   - Configure PHP error logging
   - Review logs regularly

7. **Terms of Service**
   - Add ToS page
   - Add Privacy Policy

## Payment Gateway Integration

### PayPal (Already Implemented)

Done! Just add your Client ID.

### Momo Integration (TODO)

Add API integration for:
- Orange Money
- MTN Money
- Airtel Money

### Credit Card Integration (TODO)

Implement:
- Stripe API
- Square
- Or other PCI-compliant processor

## Performance Optimization

### Database Indexing

Already included in schema:
- Email lookup
- User role filtering
- Donation status filtering
- Date range queries

### Caching (Optional)

Consider adding:
- Redis for session storage
- Memcached for dashboard statistics

### Query Optimization

Current optimization:
- Prepared statements
- Proper indexes
- Limited result sets with LIMIT

## Maintenance Tasks

### Daily
- Monitor donation processing
- Check for failed transactions

### Weekly
- Review admin logs
- Backup database

### Monthly
- Review server logs
- Update PHP/MySQL
- Test payment gateways

### Quarterly
- Security audit
- Performance review
- Database cleanup (archive old data)

## Support Resources

- **MySQL Docs**: https://dev.mysql.com/doc/
- **PHP PDO**: https://www.php.net/manual/en/book.pdo.php
- **XAMPP**: https://www.apachefriends.org/
- **Security**: https://owasp.org/

## Contact & Support

For issues or questions:
- Email: support@southsudanrelief.org
- Website: www.southsudanrelief.org

---

**Last Updated**: April 23, 2026  
**Version**: 1.0  
**Status**: Production Ready
