# Fifa Holidays — Reusable Tour & Travel Website

## Quick Setup for a New Domain

1. **Copy the entire `fifaholidays/` folder** to a new directory for the new domain.

2. **Edit `config.php`** — this is the ONLY file you need to change for basic customization:
   - `DB_*` constants — set your MySQL database credentials
   - `SITE_NAME`, `SITE_TAGLINE`, `SITE_REGION` — business identity
   - `CONTACT_EMAIL`, `CONTACT_PHONE`, `WHATSAPP_NUMBER` — contact info
   - `SOCIAL_*` constants — social media links
   - Color theme variables (`PRIMARY_COLOR`, `SECONDARY_COLOR`, etc.)
   - `ADMIN_USER`, `ADMIN_PASS` — default admin credentials

3. **Create a MySQL database** on your hosting and note the credentials.

4. **Upload files** to your hosting via FTP or file manager.

5. **Run the installer** by visiting: `https://yourdomain.com/install.php`
   - This creates all tables and seeds initial data
   - Delete `install.php` after running it!

6. **Login to admin** at: `https://yourdomain.com/admin/`
   - Default: admin / admin123 (change immediately!)

## Changing the Design

### Quick Theme Changes (config.php only)
- `PRIMARY_COLOR` — main accent color (buttons, headings)
- `SECONDARY_COLOR` — secondary backgrounds
- `ACCENT_COLOR` — hover states, highlights
- `HERO_OVERLAY` — hero section overlay color

### Deeper Design Changes
- `assets/css/style.css` — all frontend styles use CSS variables from config
- `includes/header.php` / `footer.php` — layout structure
- `pages/*.php` — individual page layouts

### Creating a Different Theme
1. Copy `assets/css/style.css` to `assets/css/style-theme2.css`
2. Modify colors, fonts, layout in the new file
3. Update the CSS reference in `includes/header.php`

## File Structure
```
fifaholidays/
├── config.php          ← EDIT THIS for each new domain
├── install.php         ← Run once, then delete
├── index.php           ← Main router
├── .htaccess           ← URL rewriting
├── assets/
│   ├── css/style.css   ← Frontend styles
│   ├── js/             ← JavaScript files
│   └── images/         ← Static images
├── includes/
│   ├── db.php          ← Database class
│   ├── helpers.php     ← Utility functions
│   ├── header.php      ← Site header
│   └── footer.php      ← Site footer
├── pages/
│   ├── home.php        ← Homepage
│   ├── packages.php    ← Package listing
│   ├── package.php     ← Package detail
│   ├── book-tour.php   ← Booking form
│   ├── about.php       ← About page
│   ├── contact.php     ← Contact page
│   └── gallery.php     ← Photo gallery
├── admin/
│   ├── index.php       ← Admin router
│   ├── assets/css/     ← Admin styles
│   ├── includes/       ← Admin header
│   └── pages/          ← All admin CRUD pages
└── uploads/            ← User uploads (chmod 755)
```

## Hostinger Deployment
1. Go to Hostinger → Websites → Manage → File Manager
2. Upload all files to `public_html/`
3. Create a MySQL database in Hostinger → Databases
4. Update `config.php` with the DB credentials
5. Visit `yourdomain.com/install.php`
6. Ensure `uploads/` directory is writable

## Requirements
- PHP 7.4+ with PDO MySQL
- MySQL 5.7+
- Apache with mod_rewrite (standard on Hostinger)
