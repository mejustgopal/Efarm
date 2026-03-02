# E-FARM - Advanced Agricultural Marketplace System

![Version](https://img.shields.io/badge/version-2.0.0-blue.svg) ![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4.svg) ![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1.svg) ![License](https://img.shields.io/badge/license-MIT-green.svg)

E-FARM is a robust, enterprise-grade web application designed to bridge the gap between farmers and buyers. It provides a seamless, secure, and modern digital marketplace for trading agricultural products, machinery, and tools. The system features a sophisticated Admin dashboard, a user-friendly Buyer/Farmer interface, and a persistent dark/light theme system.

---

## � Table of Contents
- [Key Features & Capabilities](#-key-features--capabilities)
- [System Architecture](#-system-architecture)
- [Tech Stack](#-tech-stack)
- [Database Schema](#-database-schema)
- [Installation & Setup](#-installation--setup)
- [Directory Structure](#-directory-structure)
- [User Roles & Permissions](#-user-roles--permissions)
- [Theme System](#-theme-system)

---

## 🚀 Key Features & Capabilities

### 🎨 Next-Gen User Interface
- **Glassmorphism Design Language**: Utilizes backdrop filters, translucent cards, and vivid gradients for a premium aesthetic.
- **Adaptive Theme Engine**: Built-in Dark/Light mode toggle with `localStorage` persistence and system preference detection.
- **Responsive Animations**: Smooth micro-interactions, hover effects, and transitions powered by CSS3 and JavaScript.
- **Mobile-First Layout**: Fully fluid grid system that adapts perfectly to desktops, tablets, and smartphones.

### 👤 User Module (Farmers/Buyers)
- **Secure Authentication**: Robust login/signup with session management and password hashing.
- **Advanced Product Search**: Real-time filtering by category, price, and keywords.
- **Smart Cart System**: Dynamic shopping cart with instant calculations and session persistence.
- **Wishlist Management**: Save products for future purchase.
- **Order Tracking**: Comprehensive history of all past transactions with status updates.
- **Profile Management**: Update personal details, shipping addresses, and security settings.

### 🛠️ Admin Module
- **Centralized Dashboard**: At-a-glance visualization of total users, products, and platform activity.
- **CRUD Operations**: Complete control to Create, Read, Update, and Delete users and products.
- **User Verification**: Tools to verify and manage user accounts securely.
- **Inventory Control**: Monitor stock levels and manage product categories (Fertilizers, Machinery, Seeds, etc.).

---

## 🏗️ System Architecture

E-FARM follows a modular **Model-View-Controller (MVC)** inspired architecture tailored for PHP:

- **Config Layer**: Centralized `config.php` for database connections and global constants.
- **Presentation Layer**: HTML5/CSS3 frontend with dynamic PHP injection.
- **Logic Layer**: PHP scripts handling form processing, session validation, and business logic.
- **Data Layer**: MySQL database with relational integrity.

---

## 💻 Tech Stack

| Component | Technology | Description |
|-----------|------------|-------------|
| **Frontend** | HTML5, CSS3 | Custom Design System with CSS Variables & Flexbox/Grid |
| **Scripting** | JavaScript (ES6+) | DOM Manipulation, Theme Logic, Animations |
| **Backend** | PHP 8.0+ | Server-side logic, Session Management |
| **Database** | MySQL / MariaDB | Relational Data Storage |
| **Server** | Apache | Web Server (via XAMPP/WAMP) |
| **Assets** | SVG, Google Fonts | Inter & Poppins Typography, Vector Icons |

---

## 🗄️ Database Schema

The system relies on a relational database structure designed for scalability:

### `users` Table
| Field | Type | Description |
|-------|------|-------------|
| `users_id` | INT (PK) | Unique User Identifier |
| `users_name` | VARCHAR | Full Name |
| `users_email` | VARCHAR | Email Address (Unique) |
| `users_password` | VARCHAR | Hashed Password |
| `users_mobile` | VARCHAR | Contact Number |
| `users_address` | TEXT | Shipping/Billing Address |

### `items` Table
| Field | Type | Description |
|-------|------|-------------|
| `items_id` | INT (PK) | Unique Product Identifier |
| `items_name` | VARCHAR | Product Name |
| `items_price` | DECIMAL | Unit Price |
| `items_description` | TEXT | Detailed Description |
| `items_category` | ENUM | Category (Fertilizer, Tool, etc.) |
| `image` | VARCHAR | Path to product image |

### `orders` Table
| Field | Type | Description |
|-------|------|-------------|
| `orders_id` | INT (PK) | Order Reference ID |
| `users_id` | INT (FK) | Buyer ID |
| `items_id` | INT (FK) | Purchased Product ID |
| `order_date` | DATETIME | Timestamp of purchase |
| `status` | ENUM | Order Status (Pending, Shipped) |

*(Note: Schema simplified for documentation purposes)*

---

## 🛠️ Installation & Setup

### Prerequisites
- [XAMPP](https://www.apachefriends.org/index.html) or any LAMP/WAMP stack.
- A modern web browser (Chrome, Firefox, Edge).

### Step-by-Step Guide

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/yourusername/Efarm.git
    cd Efarm
    ```

2.  **Deploy to Server**
    - Copy the `Efarm` folder to your server's root directory (e.g., `C:\xampp\htdocs\`).

3.  **Database Configuration**
    - Start **Apache** and **MySQL** via XAMPP Control Panel.
    - Go to [phpMyAdmin](http://localhost/phpmyadmin).
    - Create a database named `efarm`.
    - Import the provided `efarm.sql` script to structure your tables.

4.  **Connect Application**
    - Rename `config.example.php` to `config.php`.
    - Update credentials if necessary:
      ```php
      define('DB_SERVER', 'localhost');
      define('DB_USERNAME', 'root');
      define('DB_PASSWORD', ''); 
      define('DB_NAME', 'efarm');
      ```

5.  **Launch**
    - Visit: `http://localhost/Efarm/`

---

## 📂 Directory Structure

```plaintext
Efarm/
├── admin/              # Admin Module
│   ├── admin_home.php  # Dashboard
│   ├── insert_item.php # Product Addition
│   └── ...
├── css/                # Styling
│   ├── style.css       # Core Design System
│   └── dark-theme.css  # Dark Mode Overrides
├── js/                 # Client-side Logic
│   └── theme.js        # Theme Toggle Engine
├── img/                # Assets & Images
├── user/               # User Module
│   ├── user_home.php   # Dashboard
│   └── cart.php        # Shopping Cart
├── config.php          # Database Configuration
├── index.php           # Landing Page
└── README.md           # Documentation
```

---

## 🌗 Theme System Implementation

The application features a custom-built theme engine that ensures a consistent experience across all 30+ pages.

- **Storage**: User preference is stored in `localStorage` (`key: efarm-theme`).
- **Logic**: `js/theme.js` executes immediately on load to prevent flash of incorrect theme.
- **Styling**: `css/dark-theme.css` uses specific `[data-theme="dark"]` selectors to override CSS variables, ensuring clean separation of concerns.

> **Tip**: Toggle the theme using the floating button on the Login page or the Navbar icon on all other pages!

---

## 🛡️ Security Features

- **SQL Injection Protection**: Uses prepared statements for database queries.
- **Session Hijacking Prevention**: `session_start()` used securely with session regeneration.
- **Password Security**: All passwords are hashed before storage.
- **Input Sanitization**: User inputs are sanitized to prevent XSS attacks.

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---
*Documentation updated: February 2026*