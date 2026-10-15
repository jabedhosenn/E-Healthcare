# E-Healthcare

A web-based healthcare management application developed as my **University Final-Year Project** using Laravel and PHP. The project aims to organize healthcare-related workflows through a centralized platform.

## Overview

The E-Healthcare Management System is designed to support the digital management of healthcare services. It uses Laravel's MVC architecture and a database-driven backend to organize application logic, user access, and healthcare-related information as my final year project at university. It connects patients and doctors online and includes role-based access and Zoom video meetings.

This project demonstrates my practical knowledge of full-stack web development, backend development, authentication, access control, database integration, and application architecture.

## Key Features

- **User Authentication** — Manage authenticated access to the application.
- **Role-Based Access Control** — Support permission-based access using Spatie Laravel Permission.
- **Healthcare Management** — Organize healthcare-related information and workflows.
- **API Authentication** — Use Laravel Sanctum and JWT-related packages for authentication needs.
- **Video Consultation Integration** — Includes the Zoom integration package for supported video consultation workflows.

*Note: Confirm that each feature is implemented and working in the application before publishing this list.*

## Technology Stack

| Category | Technologies |
|---|---|
| Backend | PHP 8.1+, Laravel 10 |
| Frontend | Blade, JavaScript, Tailwind CSS, CSS, HTML |
| Database | MySQL |
| Authentication | Laravel Sanctum, JWT package |
| Access Control | Spatie Laravel Permission |
| Video Integration | Zoom Laravel package |
| Dependency Management | Composer, npm |
| Development Tools | Git, GitHub, Visual Studio Code |

## Installation and Setup

### Prerequisites

Install the following tools before setting up the project:

- PHP 8.1 or compatible version
- Composer
- Node.js and npm
- MySQL
- Git

### 1. Clone the Repository

```bash
git clone https://github.com/jabedhosenn/E-Healthcare.git
cd E-Healthcare
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Configure Environment Variables

Create your environment file:

```bash
cp .env.example .env
```

On Windows Command Prompt, you can use:

```cmd
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure the Database

Create a database in MySQL and update the database settings in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

Replace the example values with your local database credentials.

### 5. Run Database Migrations

```bash
php artisan migrate
```

If the project requires seed data, run the appropriate seeders after reviewing the database seeding files.

### 6. Build Frontend Assets

For development:

```bash
npm run dev
```

Alternatively, create a production build:

```bash
npm run build
```

### 7. Start the Application

Open a separate terminal and run:

```bash
php artisan serve
```

Visit the local URL displayed in the terminal, usually `http://127.0.0.1:8000`.

> **Configuration note:** Check the project's `.env.example`, migrations, seeders, and service configuration before running the application. Zoom credentials or other external service settings may be required if those integrations are enabled.

## Project Structure

```text
E-Healthcare/
├── app/          # Application logic, models and controllers
├── bootstrap/    # Framework bootstrapping
├── config/       # Application configuration
├── database/     # Migrations, factories and seeders
├── public/       # Public assets and application entry point
├── resources/    # Views and frontend resources
├── routes/       # Application routes
├── storage/      # Logs and generated application files
├── tests/        # Automated tests
├── composer.json # PHP dependencies and scripts
└── package.json  # Frontend dependencies and scripts
```

## Learning Outcomes

Through this final-year project, I worked with concepts related to:

- Laravel MVC application development
- Backend logic and database integration
- Authentication and permission management
- Third-party package integration
- Environment configuration and dependency management
- Git-based version control

## Future Improvements

- Improve automated testing and error handling.
- Strengthen access control and data validation.
- Improve responsive UI and accessibility.
- Expand healthcare workflow automation and reporting.

## Author

**Jabed Hosen**

- GitHub: [@jabedhosenn](https://github.com/jabedhosenn)
- Project Repository: [E-Healthcare](https://github.com/jabedhosenn/E-Healthcare)

---

*Developed as a University Final-Year Project.*
