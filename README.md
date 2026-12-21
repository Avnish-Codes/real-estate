# UrbanNest Realty — Core PHP Real Estate Platform

## Stack
- PHP 8.1+
- MySQL 8+
- Bootstrap 5
- Vanilla JavaScript
- PDO with prepared statements

## Setup
1. Copy the `real-estate` folder into XAMPP `htdocs`.
2. Create/import the database:
   - Open phpMyAdmin.
   - Import `database/schema.sql`.
3. Update `config/config.php`:
   - DB credentials
   - BASE_URL
4. Run `php database/seed.php` once from the project root, or execute the seed SQL manually.
5. Open `/real-estate/`.
6. Admin: `/real-estate/admin/login.php`

Default development admin:
- Email: admin@example.com
- Password: Admin@12345

Change the password before production.

## Production checklist
- Set `BASE_URL` to the real HTTPS URL.
- Use a dedicated MySQL user with least privilege.
- Move DB credentials to environment variables/secrets.
- Disable PHP display_errors; enable server-side logging.
- Force HTTPS and secure cookies.
- Keep uploads non-executable and ideally outside the public web root.
- Replace default admin credentials.
- Configure backups, SMTP, monitoring and log rotation.
- Add rate limiting/WAF at the server or reverse proxy layer.
- Configure real Google Maps/social URLs in Admin > Settings.

## Structure
admin/        Secure admin panel
assets/       CSS, JS, images
config/       Database/application configuration
database/     Schema and seed
includes/     Shared UI/auth/helpers
uploads/      Uploaded media
*.php         Public frontend

## Implemented core flow
Admin login -> dashboard -> property CRUD -> MySQL -> frontend listings -> search -> details -> user registration/login -> favourites -> enquiries -> admin management.

The specification also calls for blogs, visits and advanced analytics; the schema is prepared for those modules and the admin shell contains the navigation points. The next production iteration can expand the blog CRUD, visit submission UI, multi-image manager, charts, email notifications and saved searches without changing the core architecture.
