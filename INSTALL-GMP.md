# How to Enable GMP Extension in Local by Flywheel

## The Issue
The web-push library requires the GMP (GNU Multiple Precision) PHP extension for encryption, but it's not enabled in your Local by Flywheel environment.

## Solution 1: Check if GMP is already installed but not enabled

1. **Right-click your site in Local** → **Open Site Shell**
2. Run:
   ```bash
   php --ini | grep "Loaded Configuration File"
   ```
   This shows your php.ini location

3. Open that php.ini file and look for:
   ```ini
   ;extension=gmp
   ```

4. If you find it with a semicolon, remove the semicolon to enable it:
   ```ini
   extension=gmp
   ```

5. **Restart your site** in Local

## Solution 2: Install GMP if not available

1. **Right-click your site in Local** → **Open Site Shell**
2. Run:
   ```bash
   # Check PHP version
   php -v
   
   # Install GMP via Homebrew (if using Local's custom PHP)
   brew install gmp
   ```

3. Then install the PHP extension:
   ```bash
   pecl install gmp
   ```

4. Add to php.ini:
   ```ini
   extension=gmp.so
   ```

5. **Restart your site** in Local

## Solution 3: Use Docker/Different Environment

If the above doesn't work, you may need to use a different local environment that has GMP pre-installed:
- XAMPP
- MAMP Pro
- Docker with official PHP images

## Verify Installation

After any solution, verify GMP is loaded:
```bash
php -m | grep gmp
```

Or visit: https://cod.local/wp-content/plugins/tls-web-push/check-php.php

## Alternative: Test on Production

If you can't get GMP working locally, you can:
1. Deploy the plugin to a production/staging server (which usually has GMP)
2. Test there instead

Most hosting providers (WP Engine, SiteGround, etc.) have GMP enabled by default.
