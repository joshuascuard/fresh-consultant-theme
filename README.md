# Fresh Consultant – WordPress Theme

A modern, responsive, and custom-built WordPress theme developed for **PT Fresh Galang Mandiri (Fresh Consultant)**.

This project provides a professional website experience for training and consulting services, featuring dynamic training programs, detailed course information, and an online registration system.

## ✨ Features

- Modern and responsive user interface
- Dynamic training program listings
- Training search and filtering system
- Detailed training information
- Multi-step online registration form
- Server-side and browser-side form validation
- AJAX form submission
- Registration management through WordPress Dashboard
- Email notifications for new registrations
- Customizable company information
- Mobile-friendly navigation
- Built-in security and spam protection
- Additional company pages, including About, Articles, Activities, and Contact

## 🛠️ Tech Stack

- **PHP** – Backend development
- **WordPress** – Content management system
- **HTML5** – Website structure
- **CSS3** – Styling and responsive layout
- **JavaScript** – Interactive functionality
- **MySQL / MariaDB** – WordPress database support
- **Apache** – Web server in the WordPress Docker container
- **Docker / CasaOS** – Self-hosted deployment environment
- **Cloudflare** – Public HTTPS access through the configured domain

## 📸 Main Sections

### 1. Training Programs
Browse, search, and filter available training programs based on categories, methods, certification, and location.

### 2. Training Details
View complete training information, including descriptions, modules, schedules, requirements, facilities, and related programs.

### 3. Online Registration
A multi-step registration form designed to make the training registration process easier and more convenient.

### 4. Company Information Pages
The website also includes supporting pages such as About Us, Articles, Activities, and Contact.

## 🚀 Installation

1. Download or clone this repository.
2. Prepare a WordPress installation.
3. Copy the theme folder into `wp-content/themes/`.
4. Open WordPress Dashboard.
5. Navigate to **Appearance → Themes**.
6. Activate **Fresh Consultant**.
7. Create and publish the website pages required by the theme, then assign the expected page slugs.
8. Configure the WordPress permalink structure as **Post name** under **Settings → Permalinks**.

Alternatively, compress the theme folder into a ZIP file and upload it through **Appearance → Themes → Add New → Upload Theme**.

> Activating a theme does not automatically create every WordPress page. Pages such as About Us, Contact, and other informational pages must exist as published WordPress pages, unless the theme explicitly provides an automatic page-creation feature.

## 🌐 Hosting & Deployment

This project has been deployed and tested in a self-hosted environment using **CasaOS**, **Docker**, **WordPress**, **Apache**, and a domain served through Cloudflare.

### Deployment Environment

The current tested deployment uses:

- CasaOS to manage the self-hosted applications.
- A Docker WordPress application based on the `wordpress:6.9.4` image.
- A MySQL 5.7 database container for WordPress.
- The WordPress container exposed on host port `8000` and container port `80`.
- Apache running inside the WordPress container.
- Cloudflare for public HTTPS access at `https://web.josephscrd.my.id`.

Container names and port mappings may differ on another installation.

### Apache Rewrite Configuration

During deployment, the WordPress container's Apache configuration was checked and updated so WordPress could use `.htaccess` rewrite rules.

The Apache `rewrite` module was already enabled. The following directory configuration was added to the container's active virtual-host configuration (`/etc/apache2/sites-available/000-default.conf`):

```apache
<Directory /var/www/html>
    Options FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```

The configuration was validated with:

```bash
apache2ctl configtest
```

After the result returned `Syntax OK`, Apache was gracefully reloaded:

```bash
apache2ctl -k graceful
```

### WordPress Permalink Configuration

The WordPress permalink setting was configured to **Post name** through:

**WordPress Dashboard → Settings → Permalinks → Post name → Save Changes**

This generated the WordPress rewrite rules in `/var/www/html/.htaccess`. The resulting rules include:

```apache
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
RewriteBase /
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
```

### Deployment Verification

The deployment was verified by testing the WordPress REST API and a published page directly against the WordPress container:

```bash
curl -I -H "Host: web.josephscrd.my.id" http://127.0.0.1:8000/wp-json/
curl -I -H "Host: web.josephscrd.my.id" http://127.0.0.1:8000/tentang-kami/
```

Both endpoints returned **HTTP 200 OK** in the successful local container tests.

The public domain was also tested after deployment. The website and its page URLs were confirmed accessible.

**Deployment status: Successfully tested on CasaOS with Docker-based WordPress and public HTTPS access.**

### Important Notes for Container Re-creation

The Apache virtual-host change described above was made inside the running WordPress container. Changes made directly inside a container can be lost if the container is removed and recreated from its image.

For a durable deployment, keep the Apache configuration change in a persistent custom image, mounted configuration file, or the deployment's supported Docker Compose configuration. Back up the WordPress files and database before changing or recreating containers.

The host machine's Apache configuration is separate from the Apache service running inside the WordPress container. The WordPress deployment described here uses the Docker-published WordPress service; do not assume that editing the host's `/etc/apache2/sites-enabled/000-default.conf` changes the container's Apache configuration.

## ⚙️ Requirements

- WordPress 6.3 or newer
- PHP 7.4 or newer
- MySQL or MariaDB
- Apache or another compatible web server with URL rewriting enabled
- `AllowOverride All` (or equivalent rewrite configuration) for the WordPress directory when using Apache `.htaccess`
- Internet connection for Google Fonts

No additional WordPress plugins are required for the theme's core functionality.

## 🧪 Testing

The project has undergone development and deployment checks, including:

- PHP syntax validation
- JavaScript syntax validation
- WordPress theme activation
- Responsive layout testing
- Training search and filtering
- Pagination functionality
- Registration form validation
- AJAX form submission
- Registration data storage
- WordPress REST API endpoint test (`/wp-json/`)
- Pretty permalink test (`/tentang-kami/`)
- Apache configuration validation (`apache2ctl configtest`)
- Apache rewrite and `.htaccess` configuration
- CasaOS and Docker deployment test
- Public HTTPS website access test

Testing on other hosting environments and production servers may require additional verification.

## 🤖 Development & AI Assistance

This project was developed with assistance from **Claude (Anthropic)**.

AI assistance was used for:
- Analyzing website design references
- Developing WordPress theme structure
- Implementing PHP functionality
- Creating responsive layouts
- Developing interactive JavaScript features
- Debugging and testing

## 📂 Project Structure

```text
fresh-consultant/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── inc/
├── template-parts/
├── functions.php
├── style.css
├── header.php
├── footer.php
├── front-page.php
├── archive-pelatihan.php
├── single-pelatihan.php
└── page-pendaftaran.php
```

The exact files and templates may vary by theme version.

## 🔧 Future Improvements

- Further UI/UX improvements
- Performance optimization
- Enhanced SEO implementation
- Additional website sections
- Make the Apache rewrite configuration persistent across Docker container recreation
- Further production environment testing

## 📄 License

GNU General Public License v2.0 or later.

---

**Fresh Consultant – PT Fresh Galang Mandiri**

*Designed and developed with modern web technologies.*
