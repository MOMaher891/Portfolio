# Project Rules & Guidelines

## Deployment & Server Configuration
- **Always ensure a root `.htaccess` file exists**: Every Laravel project in this environment must have a root `.htaccess` file that safely redirects all incoming requests to `/public/` while protecting sensitive files like `.env`, `composer.json`, and hidden directories.
