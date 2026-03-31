# AltinButiku - PHP + MySQL Setup

## Quick Start

### 1. Database Setup
- Open **phpMyAdmin** (http://localhost/phpmyadmin)
- Create a new database named `altinbutiku`, or run the schema:
- Import `database/schema.sql` to create all tables and sample data

Or via command line:
```bash
mysql -u root < database/schema.sql
```

### 2. Configuration
Edit `config/database.php` if needed (default: localhost, root, no password).

### 3. Access the Site

| Page | URL |
|------|-----|
| **Store (Homepage)** | http://localhost/AltinButiku/ButikuTini/index.php |
| **Shop** | http://localhost/AltinButiku/ButikuTini/shop.php |
| **Login (Store)** | http://localhost/AltinButiku/ButikuTini/login.php |
| **Register** | http://localhost/AltinButiku/ButikuTini/register.php |
| **Admin Login** | http://localhost/AltinButiku/admin/login.php |
| **Admin Dashboard** | http://localhost/AltinButiku/admin/index.php |

### 4. Default Admin Credentials
- **Email:** admin@altinbutiku.com
- **Password:** password  
**Change this immediately after first login!**

### 5. User Roles
- **Admin** – Full access to admin panel (products, orders, users, categories)
- **Client** – Store access only (shop, account, checkout)

Both use the same login. Role determines redirect:
- Admin → `/admin/`
- Client → `/ButikuTini/`

## File Structure

```
AltinButiku/
├── config/          # database.php, config.php
├── database/        # schema.sql
├── includes/        # functions.php (shared)
├── ButikuTini/      # Storefront
│   ├── index.php, shop.php, product.php
│   ├── login.php, register.php, logout.php
│   ├── account.php, newsletter.php
│   └── includes/    # header.php, footer.php
├── admin/           # Admin panel
│   ├── index.php    # Dashboard
│   ├── login.php, logout.php
│   ├── products.php, categories.php
│   ├── orders.php, users.php
└── dashtreme-master/  # Admin template assets
```

## Adding Product Images
Place product images in `ButikuTini/images/`. The schema uses: item1.jpg, item2.jpg, item3.jpg, item4.jpg, category1.jpg, category2.jpg, category3.jpg, banner-img1.jpg, background-img.jpg, logo.png, logo-dark.png.
