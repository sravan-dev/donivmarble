# Doniv marble - Dynamic PHP Website

A professional marble and tiles website built with PHP and SQLite database, featuring an admin panel for content management.

## Features

### Frontend
- Responsive design using Bootstrap
- Dynamic content from database
- Modern UI with animations
- Gallery with image filtering
- Contact form
- SEO-friendly structure

### Admin Panel
- Secure login system
- Dashboard with statistics
- Services management (Add, Edit, Delete)
- Gallery management (Add, Edit, Delete)
- Image upload functionality
- Modern admin interface

## Installation

1. **Prerequisites**
   - Apache/Nginx web server
   - PHP 7.4 or higher
   - PDO SQLite extension enabled

2. **Setup**
   - Extract files to your web server directory (e.g., `htdocs/doniv-marble`)
   - Ensure the `database/` and `uploads/` directories are writable
   - Access the website: `http://localhost/doniv-marble/`

3. **Database**
   - Database and tables are created automatically on first access
   - SQLite database file: `database/doniv_marble.db`
   - Default data is inserted automatically

## Admin Access

- **URL**: `http://localhost/doniv-marble/admin/`
- **Username**: `admin`
- **Password**: `admin123`

**Important**: Change the default admin credentials after first login!

## File Structure

```
doniv-marble/
├── config/
│   ├── config.php          # Main configuration
│   └── database.php        # Database setup
├── includes/
│   ├── header.php          # Common header
│   └── footer.php          # Common footer
├── admin/
│   ├── includes/
│   │   ├── header.php      # Admin header
│   │   └── footer.php      # Admin footer
│   ├── login.php           # Admin login
│   ├── dashboard.php       # Admin dashboard
│   ├── services.php        # Manage services
│   ├── gallery.php         # Manage gallery
│   └── logout.php          # Admin logout
├── uploads/
│   ├── services/           # Service images
│   └── gallery/            # Gallery images
├── database/
│   └── doniv_marble.db    # SQLite database
├── css/                    # Stylesheets
├── js/                     # JavaScript files
├── images/                 # Static images
├── fonts/                  # Web fonts
├── index.php               # Homepage
├── about.php               # About page
├── services.php            # Services page
├── gallery.php             # Gallery page
├── contact.php             # Contact page
└── .htaccess               # URL rewriting
```

## Key Features

### Database Tables
- `admin_users` - Admin login credentials
- `services` - Service items with images and descriptions
- `gallery` - Gallery items with categories and images

### Security Features
- Password hashing using PHP's `password_hash()`
- SQL injection prevention with prepared statements
- File upload validation and sanitization
- Session-based authentication
- XSS protection with `htmlspecialchars()`

### Admin Functions
- **Services Management**
  - Add/Edit/Delete services
  - Image upload with preview
  - Icon selection with preview
  - Status management (Active/Inactive)

- **Gallery Management**
  - Add/Edit/Delete gallery items
  - Category management
  - Bulk image operations
  - Image filtering and preview

## Customization

### Adding New Pages
1. Create a new PHP file (e.g., `newpage.php`)
2. Include the config and set current page
3. Add to navigation in `includes/header.php`

### Modifying Design
- Main styles: `css/style.css`
- Bootstrap: `css/bootstrap.min.css`
- Responsive: `css/responsive.css`

### Database Schema
The database automatically creates necessary tables. To add custom fields:
1. Modify the `createTables()` function in `config/database.php`
2. Update relevant forms and display logic

## Troubleshooting

### Common Issues
1. **Database errors**: Ensure `database/` directory is writable
2. **Image uploads fail**: Check `uploads/` directory permissions
3. **Admin login fails**: Verify default credentials or check database

### File Permissions
```bash
chmod 755 database/
chmod 755 uploads/
chmod 755 uploads/services/
chmod 755 uploads/gallery/
```

## Support

For issues and questions:
- Check file permissions
- Verify PHP version and extensions
- Review error logs
- Ensure all required files are present

## License

This project is for educational and commercial use. Modify as needed for your requirements.

---

**Note**: Remember to change default admin credentials and customize the content for your business needs.
