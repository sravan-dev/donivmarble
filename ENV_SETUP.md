# Environment Configuration Guide

This project uses `.env` files to manage environment-specific configurations. This allows you to easily switch between development, staging, and production settings.

## Quick Setup

1. **Copy the example file:**
   ```bash
   cp .env.example .env
   ```

2. **Edit the `.env` file** with your specific settings

3. **Test your configuration** by visiting `test_config.php`

## Environment Files

- `.env.example` - Template with all available options
- `.env` - Your local configuration (not in git)
- `.env.production` - Example production configuration

## Configuration Options

### Application Settings
```env
APP_ENV=development          # Environment: development, production, staging
SITE_NAME="Doniv marble"     # Your site name
SITE_URL="http://localhost/doniv/"     # Base URL for your site
ADMIN_URL="http://localhost/doniv/admin/"  # Admin panel URL
```

### Database Configuration

**For SQLite (recommended for development):**
```env
DB_TYPE=sqlite
DB_PATH="database/doniv_marble.db"
```

**For MySQL (recommended for production):**
```env
DB_TYPE=mysql
DB_HOST=localhost
DB_PORT=3306
DB_NAME=doniv_marble
DB_USER=your_username
DB_PASS=your_password
```

### Upload Settings
```env
UPLOAD_BASE_DIR="uploads/"
SERVICE_UPLOAD_DIR="uploads/services/"
GALLERY_UPLOAD_DIR="uploads/gallery/"
SLIDER_UPLOAD_DIR="uploads/slider/"
```

### Security Settings
```env
SESSION_LIFETIME=3600                    # Session timeout in seconds
UPLOAD_MAX_SIZE=5242880                  # Max upload size in bytes (5MB)
ALLOWED_IMAGE_TYPES="jpg,jpeg,png,gif,webp"  # Allowed image formats
```

### Debug Settings
```env
DEBUG_MODE=true              # Enable debug mode (false for production)
LOG_LEVEL=info               # Log level: info, warning, error
```

## Environment Examples

### Development (.env)
```env
APP_ENV=development
SITE_URL="http://localhost/doniv/"
DB_TYPE=sqlite
DB_PATH="database/doniv_marble.db"
DEBUG_MODE=true
```

### Production (.env)
```env
APP_ENV=production
SITE_URL="https://yourdomain.com/"
DB_TYPE=mysql
DB_HOST=localhost
DB_NAME=doniv_marble_prod
DB_USER=prod_user
DB_PASS=secure_password_here
DEBUG_MODE=false
UPLOAD_MAX_SIZE=10485760
```

## Migration Guide

### From Static Config to Environment Variables

The following constants are now loaded from environment variables:

| Old Constant | Environment Variable | Default |
|-------------|---------------------|---------|
| SITE_URL | SITE_URL | http://localhost/doniv/ |
| ADMIN_URL | ADMIN_URL | http://localhost/doniv/admin/ |
| Database path | DB_PATH | database/doniv_marble.db |
| Upload directories | *_UPLOAD_DIR | uploads/* |

### Database Migration

**From SQLite to MySQL:**
1. Export your SQLite data
2. Create MySQL database
3. Update .env with MySQL settings
4. Import your data
5. Test the connection

## Security Best Practices

1. **Never commit .env files** to version control
2. **Use strong passwords** for production databases
3. **Disable debug mode** in production
4. **Use HTTPS** in production
5. **Restrict file permissions** on .env files (600)
6. **Use environment-specific settings** for each deployment

## Troubleshooting

### Common Issues

1. **"Environment file not found"**
   - Copy `.env.example` to `.env`
   - Check file permissions

2. **Database connection failed**
   - Verify database credentials in .env
   - Check database server is running
   - Test connection manually

3. **Upload directory errors**
   - Check directory permissions (755)
   - Verify paths in .env file
   - Ensure directories exist

4. **Configuration not loading**
   - Check .env file syntax (no spaces around =)
   - Verify file encoding (UTF-8)
   - Test with `test_config.php`

### Testing Configuration

Visit `test_config.php` to verify:
- Environment variables are loaded
- Database connection works
- Upload directories exist and are writable
- All constants are properly set

## File Structure

```
project/
├── .env                    # Your local environment config
├── .env.example           # Template file
├── .env.production        # Production example
├── .gitignore             # Excludes .env files
├── config/
│   ├── Environment.php    # Environment loader class
│   ├── config.php         # Main configuration
│   └── database.php       # Database setup
└── test_config.php        # Configuration tester
```

## Deployment

### Development Setup
1. Clone repository
2. Copy `.env.example` to `.env`
3. Configure local database settings
4. Test with `test_config.php`

### Production Deployment
1. Upload files (excluding .env)
2. Create `.env` with production settings
3. Set file permissions (600 for .env)
4. Configure web server
5. Test configuration
6. Run any necessary migrations

This environment system provides flexibility, security, and easy deployment across different environments.
