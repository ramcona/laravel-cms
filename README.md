# Laravel CMS Boilerplate

This project is a Laravel Content Management System (CMS) boilerplate, developed with a focus on modularity, robust authentication, and efficient data management. It integrates various third-party packages for enhanced functionality and provides a foundation for building scalable web applications.

## Features

-   **User Management:** Full CRUD operations for users, including role and permission assignment, activation/deactivation, bulk operations, and import/export functionality.
-   **Role Management:** CRUD operations for roles, with the ability to assign permissions, view associated users, clone roles, and import/export.
-   **Permission Management:** CRUD operations for permissions, with bulk operations and import/export functionality.
-   **UPT Management:** CRUD operations for UPT (Unit Pelaksana Teknis) data, including image uploads, status management, and import/export.
-   **ULTG Management:** CRUD operations for ULTG (Unit Layanan Transaksi Gas) data, with UPT dropdown, image uploads, status management, bulk operations, and import/export.
-   **Bidang Management:** CRUD operations for Bidang data, with foreign key relationship to ULTG, and import/export.
-   **Employee Management:** Full CRUD operations for employees, including employee ID, phone number, relationship to Bidang and ULTG, employee type (STAFF, MANAGER, EMPLOYEE, SUPERVISOR, EXTERNAL), password management, profile image uploads, and import/export.
-   **Employee Mobile API:** RESTful API for mobile applications, including login, get profile, update profile (name, phone, image), change password, and logout.
-   **API Documentation:** Interactive API documentation using Swagger (OpenAPI).
-   **Authentication & Authorization:** Secure authentication system with Spatie Laravel Permission for role-based access control.
-   **Admin Dashboard:** A central dashboard for statistics and activity logs.
-   **Frontend Styling:** Modern and responsive UI built with Tailwind CSS.

## Project Structure

```
laravel-cms/
├── app/
│   ├── Exports/                  # Excel export classes
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/            # Admin panel controllers
│   │   │   └── Api/              # API controllers (e.g., EmployeeAuthController)
│   │   └── Middleware/           # Custom middleware
│   │   └── Requests/             # Form request validation
│   │       └── Api/              # API specific form requests (e.g., EmployeeLoginRequest)
│   ├── Imports/                  # Excel import classes
│   └── Models/                   # Eloquent models (User, UPT, ULTG, Bidang, Employee, etc.)
├── config/                       # Application configuration
├── database/
│   ├── migrations/               # Database migrations
│   └── seeders/                  # Database seeders
├── public/                       # Publicly accessible assets (compiled CSS/JS)
├── resources/
│   ├── css/                      # Tailwind CSS source files
│   ├── js/                       # JavaScript source files (Vue, admin.js)
│   └── views/
│       ├── admin/                # Admin panel Blade templates
│       │   ├── auth/             # Authentication views
│       │   ├── bidang/           # Bidang management views
│       │   ├── employees/        # Employee management views
│       │   ├── layouts/          # Admin layout
│       │   ├── partials/         # Reusable Blade partials (sidebar, navbar, modals)
│       │   ├── permissions/      # Permission management views
│       │   ├── roles/            # Role management views
│       │   ├── ultg/             # ULTG management views
│       │   └── upt/              # UPT management views
│       └── welcome.blade.php
├── routes/
│   ├── api.php                   # API routes (for mobile application)
│   ├── console.php
│   └── web.php                   # Web routes (for admin panel)
├── .env                          # Environment variables
├── .env.example                  # Example environment variables
├── composer.json                 # Composer dependencies
├── package.json                  # NPM dependencies
├── tailwind.config.js            # Tailwind CSS configuration
├── vite.config.js                # Vite configuration
└── ...
```

## Installation

Follow these steps to set up the project locally:

1.  **Clone the repository:**
    ```bash
    git clone <repository_url>
    cd laravel-cms
    ```

2.  **Install Composer dependencies:**
    ```bash
    composer install
    ```

3.  **Install NPM dependencies:**
    ```bash
    npm install # or yarn install or bun install
    ```

4.  **Create and configure `.env` file:**
    ```bash
    cp .env.example .env
    ```
    Update the `.env` file with your database credentials and other settings.

    **Database Configuration:**
    -   Driver: `pgsql`
    -   Host: `localhost`
    -   Port: `5432`
    -   Database: `app`
    -   Username: `app`
    -   Password: ``

5.  **Generate application key:**
    ```bash
    php artisan key:generate
    ```

6.  **Run database migrations:**
    ```bash
    php artisan migrate
    ```

7.  **Seed the database (optional, but recommended for initial setup):**
    ```bash
    php artisan db:seed --class=RolePermissionSeeder
    php artisan db:seed --class=RouteSeeder
    ```

8.  **Link storage:**
    ```bash
    php artisan storage:link
    ```

9.  **Compile assets:**
    ```bash
    bun run build # or npm run build or yarn build
    ```

## Running the Application

To run the development server:

```bash
php artisan serve
```

Access the admin panel at `http://127.0.0.1:8000/admin/login`.

## API Documentation (Swagger)

The mobile API documentation is generated using L5-Swagger and is accessible at:

```
http://127.0.0.1:8000/api/documentation
```

## Dependencies

### Composer Packages

-   `spatie/laravel-permission`: Role and Permission management.
-   `kreait/firebase-php`: Firebase integration.
-   `intervention/image`: Image manipulation.
-   `maatwebsite/excel`: Excel import/export.
-   `yajra/laravel-datatables-oracle`: Datatables integration.
-   `spatie/laravel-activitylog`: Activity logging.
-   `pragmarx/google2fa-laravel`: Google2FA (optional).
-   `laravel/sanctum`: API authentication.
-   `darkaonline/l5-swagger`: Swagger/OpenAPI documentation.

### NPM Packages

-   `bootstrap@5.3.0`: Frontend framework (used for some components, though Tailwind CSS is primary).
-   `@popperjs/core`: Popper.js for tooltips and popovers.
-   `datatables.net-bs5`: Datatables integration with Bootstrap 5 styling.
-   `chart.js`: Charting library.
-   `dropzone`: Drag and drop file uploads.
-   `select2`: Enhanced select box.
-   `tailwindcss`: Utility-first CSS framework.
-   `vite`: Frontend build tool.

## Contributing

Contributions are welcome! Please follow the existing code style and submit pull requests.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).