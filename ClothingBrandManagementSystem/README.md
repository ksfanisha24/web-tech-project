# Clothing Brand Management System

A university Final Term project structured around the **MVC (Model-View-Controller)** architecture with role-based subfolders so four team members can develop their modules independentlyintegrate smoothly against one shared MySQL database.

> **Current Status:** Project skeletondocumentation only. No application logicdatabase connection codeSQL schema statementsHTML UICSS designsor JavaScript functionality have been implemented yet.

---

## 1. Project Overview

The **Clothing Brand Management System** supports four user roles:

1. **Admin** — Member 1
2. **Manager** — Member 2
3. **Customer** — Member 3
4. **Staff** — Member 4

Each role has dedicated subfolders under `Model/``View/``Controller/`and `assets/`while sharing a single MySQL database (`clothing_brand_db`)common authenticationand reusable layout components.

---

## 2. Technologies Used

- **Backend:** PHP (with MySQLi)
- **Database:** MySQL (`clothing_brand_db``utf8mb4` character set)
- **Frontend:** HTML5CSS3JavaScript
- **Architecture:** MVC (Model-View-Controller) with role-based subfolders

---

## 3. MVC Architecture

- **Model (`Model/`):** All database interactionqueriesand data access logic. Models must **not** contain HTML or presentation logic.
- **View (`View/`):** User interface pagesreusable layout partials (`Header.php``Navbar.php``Footer.php`). Views must **not** execute database queries.
- **Controller (`Controller/`):** Request handlingvalidationauthorization checkscalling modelsand selecting/rendering views.

---

## 4. Why MVC-FirstRole-Based Subfolders?

Keeping `Model/``View/`and `Controller/` at the top level with `Admin/``Manager/``Customer/`and `Staff/` subfolders inside each gives the team:

- **Clear separation of concerns** (strict MVC boundaries across the entire codebase).
- **Minimal merge conflicts** (each team member works primarily inside their own role subfolder).
- **Easy sharing** (common database configbase modelsauth controllersand layouts live directly in the MVC parent folders).
- **Simple scalability** (adding a new page or feature stays predictable for every member).

---

## 5. Directory Structure & Purpose

```text
ClothingBrandManagementSystem/
├── Model/
│   ├── Database.php               # Shared MySQLi DB configuration (clothing_brand_db)
│   ├── Database.php               # Shared database helper / wrapper
│   ├── UserModel.php              # Shared user queries (users table)
│   ├── ProductModel.php           # Shared product catalog queries
│   ├── OrderModel.php             # Shared order lookup queries
│   ├── Admin/                     # Member 1 models
│   ├── Manager/                   # Member 2 models
│   ├── Customer/                  # Member 3 models
│   └── Staff/                     # Member 4 models
│
├── View/
│   ├── Header.php                 # Shared HTML header & common CSS
│   ├── Footer.php                 # Shared footer & common JS
│   ├── Navbar.php                 # Shared role-aware navigation bar
│   ├── Admin/                     # Member 1 views
│   ├── Manager/                   # Member 2 views
│   ├── Customer/                  # Member 3 views
│   └── Staff/                     # Member 4 views
│
├── Controller/
│   ├── AuthController.php         # Shared loginregistration & role routing
│   ├── LogoutController.php       # Shared session termination
│   ├── Admin/                     # Member 1 controllers
│   ├── Manager/                   # Member 2 controllers
│   ├── Customer/                  # Member 3 controllers
│   └── Staff/                     # Member 4 controllers
│
├── assets/
│   ├── common/                    # Shared imagescommon.csscommon.js
│   │   ├── images/
│   │   │   ├── logo/
│   │   │   ├── icons/
│   │   │   ├── banners/
│   │   │   ├── backgrounds/
│   │   │   └── illustrations/
│   │   ├── css/common.css
│   │   └── js/common.js
│   ├── Admin/                     # Admin-specific imagesadmin.cssadmin.js
│   ├── Manager/                   # Manager-specific imagesmanager.cssmanager.js
│   ├── Customer/                  # Customer-specific imagescustomer.csscustomer.js
│   └── Staff/                     # Staff-specific imagesstaff.cssstaff.js
│
├── uploads/                       # Dynamically uploaded files (separate from assets)
│   ├── products/                  # Product images uploaded via the app
│   ├── profiles/                  # User profile pictures
│   └── categories/                # Category images
│
├── database/
│   └── clothing_brand.sql         # Shared MySQL schema placeholder
│
├── index.php                      # Root entry point / front router
└── README.md                      # Project documentation
```

---

## 6. How the Four Roles Share One Database

All four modules connect to **one shared MySQL database**: `clothing_brand_db`.

- Do **not** create separate databases or separate `Database.php` files for AdminManagerCustomeror Staff.
- Planned tables documented in `database/clothing_brand.sql`:
  - `users`
  - `categories`
  - `products`
  - `product_variants`
  - `cart`
  - `orders`
  - `order_items`
  - `order_notes`
  - `deliveries`

---

## 7. Reusing Common Files

- **Database:** Every model reuses `Model/Database.php``Model/Database.php`.
- **Authentication:** All four roles submit login/register forms to `Controller/Shared/AuthController.php`log out via `Controller/Shared/LogoutController.php`.
- **Layouts:** Every role view includes `View/Shared/Header.php``View/Shared/Navbar.php`and `View/Shared/Footer.php` instead of duplicating boilerplate HTML.
- **Static Assets:** Common logosiconsbannersbackgroundsillustrations`common.css`and `common.js` live in `assets/common/` to avoid duplication.

---

## 8. Team Member Responsibilities

| Member | Role | Module Responsibilities |
| :--- | :--- | :--- |
| **Member 1** | Admin | Registration/login integrationdashboardmanage usersmanage productsmanage categoriesprofile management |
| **Member 2** | Manager | Registration/login integrationdashboardinventory & stock managementsales reportsprofile management |
| **Member 3** | Customer | Registration/login integrationhomepageproduct browsing & detailsshopping cartcheckoutorder historyprofile management |
| **Member 4** | Staff | Registration/login integrationdashboardorder managementprocessing notesdelivery managementcompleted ordersprofile management |

---

## 9. Including Shared Dependencies with `require_once`

Always use `require_once` with relative paths rooted in `__DIR__` to prevent duplicate includesbroken relative links:

```php
// Example inside a role-specific model (e.g.Model/Admin/UserManagementModel.php)
require_once dirname(__DIR__) . '/Database.php';

// Example inside a role-specific controller (e.g.Controller/Admin/UserController.php)
require_once dirname(__DIR__2) . '/Model/Admin/UserManagementModel.php';
require_once dirname(__DIR__2) . '/Model/Database.php';

// Example inside a role-specific view (e.g.View/Admin/manage_users.php)
require_once dirname(__DIR__) . '/Header.php';
require_once dirname(__DIR__) . '/Navbar.php';
// ... page content ...
require_once dirname(__DIR__) . '/Footer.php';
```

---

## 10. Static Assets (`assets/`) vs. Dynamic Uploads (`uploads/`)

- **`assets/`** stores static files shipped with the source code (logosUI iconsbannersbackgroundsillustrationsCSSand JS).
- **`uploads/`** stores files uploaded dynamically by users at runtime (`products/``profiles/``categories/`).
- **Never** place user-uploaded images inside `assets/`.

### Upload Security Guidelines

When upload handling is implemented laterevery upload **must**:

1. Validate file MIME typeextension against an explicit allowlist (e.g.JPGPNGWebP).
2. Enforce a strict maximum file size.
3. Generate saferandomized filenames instead of trusting the original filename.
4. Never treat uploaded files as executable scripts (prevent script execution inside `uploads/`).

---

## 11. General Integration Guidelines

- Agree on the exact tablecolumn names in `database/clothing_brand.sql` before writing queries.
- Use prepared statements (MySQLi) for all SQL queries to prevent SQL injection.
- Hash passwords with `password_hash()`verify with `password_verify()`.
- Escape rendered output with `htmlspecialchars()` to prevent XSS.
- Keep your work inside your assigned role folders; coordinate with the team before modifying shared files (`Model/Database.php``Model/Database.php``Controller/Shared/AuthController.php``View/Shared/Header.php``View/Shared/Navbar.php``View/Shared/Footer.php``assets/common/`).

---

## 12. Suggested Implementation Order

1. **Database Schema:** Finalizeimport `database/clothing_brand.sql` into `clothing_brand_db`.
2. **Core Infrastructure:** Implement `Model/Database.php``Model/Database.php`and `Model/UserModel.php`.
3. **Authentication & Layouts:** Implement `Controller/Shared/AuthController.php``Controller/Shared/LogoutController.php``View/Shared/Header.php``View/Shared/Navbar.php``View/Shared/Footer.php`and `assets/common/`.
4. **Parallel Role Development:** Members 1–4 implement their respective AdminManagerCustomerand Staff modules independently.
5. **Integration & Testing:** Connect all modules via `index.php`verify end-to-end flows (Admin adds product → Manager sets stock → Customer places order → Staff processes & delivers → Manager views sales report).
