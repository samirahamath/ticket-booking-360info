# Movie Ticket Booking System - Deployment Guide

## Part 1: Push Code to GitHub

### Prerequisites
- Git installed on your machine
- GitHub account (https://github.com/samirahamath/)
- Repository created: `ticket-booking-360info`

### Steps to Push Code

#### Step 1: Configure Git Locally
```bash
cd d:\xampp\htdocs\movie_ticket
git config user.email "samirahamath@example.com"
git config user.name "Samira Ahamath"
```

#### Step 2: Initialize Repository (Already Done)
```bash
git init
```

#### Step 3: Create .gitignore (Already Done)
The `.gitignore` file has been created to exclude:
- `vendor/` (Composer dependencies)
- `composer.lock`
- `application/config/database.php`
- `application/logs/`
- Editor files and OS files

#### Step 4: Add Files and Commit
```bash
git add .
git commit -m "Initial commit: Complete movie ticket booking system with CodeIgniter 3, Stripe payments, and admin panel"
```

#### Step 5: Add Remote Repository
```bash
git remote add origin https://github.com/samirahamath/ticket-booking-360info.git
```

#### Step 6: Push to GitHub
```bash
git push -u origin master
```

**If prompted for credentials:**
- Use your GitHub username
- Use a Personal Access Token (not your password)
  - Go to GitHub Settings → Developer settings → Personal access tokens
  - Create a token with `repo` scope
  - Use this token as your password

---

## Part 2: Deploy to Infinity Free

### Infinity Free Overview
- Free PHP hosting (no credit card required)
- MySQL database included
- FTP/SFTP file access
- 5GB disk space

### Step-by-Step Deployment

#### Step 1: Create Infinity Free Account
1. Visit https://www.infinityfree.net/
2. Click "Get Started" → Sign up with email
3. Verify email address
4. Login to your account

#### Step 2: Create a New Account/Domain
1. In dashboard, click "Create New Account"
2. Choose a domain name:
   - `yourname-movieticket.rf.gd` (free subdomain)
   - Or upload to existing domain
3. Complete setup

#### Step 3: Get FTP Credentials
1. In your account dashboard, find "FTP File Manager" or "FTP Details"
2. Note down:
   - FTP Host
   - FTP Username
   - FTP Password
   - Public HTML path (usually `/public_html/`)

#### Step 4: Upload Files via FTP

**Option A: Using FTP Manager (Web-based)**
1. Go to Infinity Free dashboard → FTP File Manager
2. Navigate to `/public_html/` folder
3. Delete the default index.php
4. Upload all files from your local project:
   - `index.php`
   - `application/` folder
   - `assets/` folder
   - `vendor/` folder
   - `system/` folder (if not using symlink)
   - `database/` folder
   - `.htaccess` (if exists)

**Option B: Using FileZilla (Recommended)**
1. Download FileZilla (https://filezilla-project.org/)
2. Open Site Manager:
   - Protocol: FTP
   - Host: [Your Infinity Free FTP Host]
   - User: [Your FTP Username]
   - Password: [Your FTP Password]
3. Connect
4. On right side, navigate to `/public_html/`
5. Drag and drop all files from local project

#### Step 5: Create Database

1. In Infinity Free dashboard, find "MySQL Manager" or "Create MySQL Database"
2. Create new database:
   - Database Name: `ticket_booking` (or similar)
   - Note the database name, username, and password

#### Step 6: Configure Database Connection

1. Download `application/config/database.php` from the server via FTP
2. Open it and update (or create if not exists):

```php
$db['default'] = array(
    'dsn'   => '',
    'hostname' => 'localhost',
    'username' => 'root_ticket',        // Infinity Free database username
    'password' => 'your_db_password',   // Your database password
    'database' => 'id12345678_ticket_booking',  // Your database name
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'pconnect' => FALSE,
    'db_debug' => (ENVIRONMENT !== 'production'),
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'utf8',
    'dbcollat' => 'utf8_general_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE
);
```

3. Upload the updated database.php back via FTP

#### Step 7: Run Migrations

1. Visit: `http://yourdomain/migrate` (replace yourdomain with your actual domain)
2. This will run the initial schema migration
3. Database tables will be created automatically

#### Step 8: Update Stripe Settings (Important)

1. Visit admin login: `http://yourdomain/admin`
2. Default credentials:
   - Email: `admin@example.com`
   - Password: `admin123`
3. Go to Settings → enter your Stripe keys:
   - Stripe Secret Key
   - Stripe Publishable Key
   - Stripe Webhook Secret

**Get Stripe Keys:**
- Login to Stripe Dashboard (https://dashboard.stripe.com/)
- Go to Developers → API Keys
- Copy "Secret Key" and "Publishable Key"
- For webhook secret, go to Webhooks → Get signing secret

#### Step 9: Update Email Settings (Optional)

1. In admin Settings page, configure SMTP:
   - Mail From Address
   - Mail From Name
   - SMTP Host
   - SMTP Port
   - SMTP Username
   - SMTP Password

**Recommendation:** Use Gmail SMTP:
- Host: `smtp.gmail.com`
- Port: `587`
- Username: `your-email@gmail.com`
- Password: `your-app-password` (not your actual password)
- Encryption: `tls`

**Get Gmail App Password:**
- Go to Google Account Security (https://myaccount.google.com/security)
- Enable 2-Factor Authentication
- Go to App Passwords
- Select Mail → Windows Computer
- Copy the generated password

#### Step 10: Update File Permissions

If you get permission errors:
1. Use FTP File Manager (web-based)
2. Right-click on `application/logs/` folder
3. Select "Change Permissions"
4. Set to `755` or `777`

#### Step 11: Update .htaccess (if needed)

Create/update `.htaccess` in public_html root:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    
    # Redirect all requests to index.php
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php/$1 [L]
</IfModule>
```

#### Step 12: Test Your Application

1. Visit your domain: `http://yourdomain`
2. You should see the landing page with movies
3. Try booking a ticket (end-to-end test)
4. Admin login: `http://yourdomain/admin`

---

## Part 3: Troubleshooting

### Common Issues & Solutions

#### "System folder not found"
- Make sure all files including `system/` folder were uploaded
- Check that file permissions are correct (755)

#### "Database connection error"
- Verify database credentials in `application/config/database.php`
- Check database name matches
- Ensure MySQL service is running on Infinity Free

#### "Stripe payment error"
- Verify Stripe keys are correct in admin Settings
- Test key: starts with `sk_test_`
- Publishable key: starts with `pk_test_`

#### "Email not sending"
- Test SMTP settings in admin Settings
- Check firewall/port 587 is open
- If using Gmail, verify app password (not regular password)

#### "Sessions not working"
- Check `application/config/config.php` for session settings
- Ensure `sess_save_path` is writable
- Update permissions on `/application/logs/` folder

#### "404 errors on admin pages"
- Check `.htaccess` file exists in root
- Enable mod_rewrite on server
- Ask Infinity Free support to enable mod_rewrite

---

## Part 4: Maintenance

### Regular Tasks

1. **Backup Database**
   - Monthly export from Infinity Free MySQL Manager

2. **Monitor Logs**
   - Check `/application/logs/` for errors
   - Download via FTP and review

3. **Update Settings**
   - Change default admin password
   - Update SMTP credentials if needed
   - Review Stripe webhook settings

4. **Deploy Updates**
   - Make changes locally
   - Commit to GitHub: `git add . && git commit -m "message" && git push`
   - Pull changes on server or re-upload via FTP

---

## Quick Reference

**Local Testing:**
```bash
cd d:\xampp\htdocs\movie_ticket
# Start XAMPP, then visit:
http://localhost/movie_ticket/
http://localhost/movie_ticket/admin
http://localhost/movie_ticket/migrate
```

**GitHub:**
```bash
git add .
git commit -m "Update message"
git push origin master
```

**Infinity Free FTP:**
- Host: [Your FTP details]
- Use FileZilla for easy drag-drop

**Admin Default:**
- Email: `admin@example.com`
- Password: `admin123`

---

## Support

- **Infinity Free Help:** https://www.infinityfree.net/support/
- **GitHub Help:** https://docs.github.com/
- **CodeIgniter Docs:** https://codeigniter.com/user_guide/
- **Stripe API:** https://stripe.com/docs/api

