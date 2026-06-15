# AgriConnect SL

**A Digital Public Good for Agricultural Information, Market Access, and Farmer Support in Sierra Leone**

> DLAW207 - I.T Law and IPR Legal Issues | Final Project | Limkokwing University of Creative Technology

## Overview

AgriConnect SL is a web-based platform that helps Sierra Leone farmers access market prices, farming tips, grant opportunities, and direct connections with buyers. It aligns with SDGs 1, 2, 8, 9, and 17.

## Features

| Feature | Description |
|---------|-------------|
| User Registration & Login | Farmers, buyers, and admin with role-based access |
| Product Management | Farmers add, edit, delete agricultural products |
| Market Prices | Admin-managed commodity prices (public access) |
| Farming Tips | Crop management, pest control, irrigation, harvesting |
| Grant Opportunities | Browse and apply for agricultural grants |
| Feedback System | Submit suggestions and report issues |
| Open Data API | JSON export for interoperability |
| Privacy Policy | Data protection and legal compliance |

## Tech Stack

- **Backend:** PHP 8+ with PDO
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5
- **License:** MIT License

## Installation (XAMPP)

1. **Install XAMPP** from [https://www.apachefriends.org](https://www.apachefriends.org)
2. **Copy project** to `C:\xampp\htdocs\Brightbasic`
3. **Start** Apache and MySQL in XAMPP Control Panel
4. **Run setup:** Open `http://localhost/Brightbasic/install.php`
5. **Enter** database credentials (default: root, no password)
6. **Delete** `install.php` after successful setup
7. **Open** `http://localhost/Brightbasic/`

### Manual Database Setup

Alternatively, import `database/schema.sql` via phpMyAdmin, then update `config/database.php`.

## Default Admin Login

| Field | Value |
|-------|-------|
| Email | admin@agriconnect.sl |
| Password | admin123 (set during install) |

## User Roles

| Role | Permissions |
|------|-------------|
| **Admin** | Approve farmers, manage prices, grants, tips, view feedback |
| **Farmer** | List products, apply for grants (requires approval) |
| **Buyer** | Browse products, contact farmers |

## Project Structure

```
Brightbasic/
├── index.php              # Home page
├── register.php           # Registration
├── login.php              # Login
├── dashboard.php          # User dashboard
├── products.php           # Product management
├── market-prices.php      # Market prices
├── grants.php             # Grant opportunities
├── feedback.php           # Feedback form
├── tips.php               # Farming tips
├── database-tables.php    # Schema documentation
├── privacy.php            # Privacy policy
├── api/export.php         # Open JSON data API
├── config/database.php    # DB configuration
├── includes/              # Header, footer, auth
├── assets/css/style.css   # Custom styles
├── database/schema.sql    # MySQL schema
├── uploads/products/      # Product images
├── LICENSE                # MIT License
└── README.md
```

## Open Data API (Interoperability)

Export data in JSON format:

- All data: `api/export.php`
- Market prices: `api/export.php?type=market_prices`
- Products: `api/export.php?type=products`
- Grants: `api/export.php?type=grants`
- Tips: `api/export.php?type=tips`

## SDGs Alignment

- **SDG 1** – Poverty reduction through market access
- **SDG 2** – Zero hunger via farming information
- **SDG 8** – Decent work and economic growth
- **SDG 9** – Industry, innovation, and infrastructure
- **SDG 17** – Partnerships connecting farmers, buyers, NGOs

## Privacy & Security

- Passwords hashed with bcrypt
- Prepared statements (SQL injection prevention)
- Input sanitization (XSS prevention)
- Role-based access control
- Privacy policy at `privacy.php`

## License

This project is licensed under the **MIT License** – see [LICENSE](LICENSE) file.

## Authors

Limkokwing University of Creative Technology – Faculty of ICT  
Module: DLAW207 I.T Law and IPR Legal Issues
