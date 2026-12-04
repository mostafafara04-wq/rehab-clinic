# Rehab Clinic Management System

A comprehensive clinic management system built with Laravel and PHP, designed to automate and streamline the daily operations of physical therapy and rehabilitation clinics.

The system provides an integrated platform for managing patients, appointments, treatment sessions, subscriptions, therapists, inventory, financial transactions, and reports.

## Overview

Rehab Clinic Management System aims to replace traditional manual clinic management processes with a centralized application that improves operational efficiency, data accuracy, and financial control.

The application handles the complete patient workflow, starting from patient registration and subscription management to appointment scheduling, session completion, payment processing, and financial reporting.

It also provides a flexible role-based access control system to ensure that each user can access only the features permitted by their assigned role.

## Features

### Patient Management
- Register and manage patient records.
- Search and retrieve patient information.
- Track patient appointments and treatment history.
- Manage patient subscriptions.

### Appointment Management
- Create and manage appointments.
- Support multiple treatment sessions within a single appointment.
- Assign therapists to treatment sessions.
- Prevent scheduling conflicts.
- Track appointment statuses.
- Maintain appointment history.
- Automatically process session consumption upon completion.

### Subscription Management
- Create individual subscriptions and treatment packages.
- Configure included treatment sessions and quantities.
- Track total, used, and remaining sessions.
- Freeze and reactivate subscriptions.
- Manage subscription statuses.
- Handle subscription refunds.

### Treatment Session Management
- Create and manage treatment types.
- Configure session prices and durations.
- Organize sessions by categories.
- Support individual and subscription-based sessions.
- Track completed treatment sessions.

### Therapist Management
- Manage therapist profiles and specializations.
- Configure commission percentages.
- Assign therapists to appointments.
- Calculate commissions based on completed sessions.
- Track commission balances and payouts.

### Financial Management
- Record and manage payments.
- Manage subscription installment payments.
- Register clinic expenses.
- Process refunds.
- Track therapist commission payouts.
- Calculate the current cashbox balance.
- Prevent transactions that exceed the available balance.

### Inventory Management
- Manage clinic products and pricing.
- Track product quantities.
- Monitor low-stock products.
- Record product consumption during completed appointments.

### Reports and Analytics
- Daily financial reports.
- Weekly and monthly reports.
- Custom date-range reports.
- Patient statistics.
- Appointment statistics.
- Subscription statistics.
- Financial summaries.

### Call Management
- Record incoming and outgoing calls.
- Store caller information.
- Document call summaries.
- Record reported injuries.

### Authentication and Authorization
- User authentication.
- Role-based access control.
- Granular permissions.
- Role and permission management.
- Protected application routes.

### Notifications
- Low inventory alerts.
- Overdue installment notifications.
- Cashbox notifications.
- Individual notification dismissal.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend Development |
| Laravel | Application Framework |
| MySQL | Relational Database |
| Eloquent ORM | Database Interaction |
| Spatie Laravel Permission | Authorization |
| JavaScript | Frontend Interactions |
| jQuery | DOM Manipulation |
| Select2 | Enhanced Select Components |
| Bootstrap Icons | Interface Icons |
| mPDF | PDF Report Generation |
| NativePHP | Desktop Application Integration |

## Architecture

The application follows the Model-View-Controller (MVC) architectural pattern provided by Laravel.

- Models handle database entities, relationships, and data operations.
- Views are responsible for rendering the user interface using Blade.
- Controllers handle HTTP requests and application workflows.
- Middleware handles authentication and authorization.
- Eloquent ORM manages relationships between application entities.

Database transactions are used in critical business operations to maintain data consistency and prevent partial updates.

## Installation

### Requirements

- PHP 8.2 or higher.
- Composer.
- MySQL 8.0 or higher.
- Node.js and NPM.

### 1. Clone the Repository

```bash
git clone https://github.com/mostafafara04-wq/rehab-clinic.git

cd rehab-clinic
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Frontend Dependencies

```bash
npm install
```

### 4. Configure Environment Variables

```bash
cp .env.example .env
```

Configure your database connection inside the `.env` file:

```env
APP_NAME="Rehab Clinic"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rehab_clinic
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Database Migrations

Create a MySQL database named `rehab_clinic`, then execute:

```bash
php artisan migrate
```

### 7. Build Frontend Assets

```bash
npm run build
```

### 8. Start the Development Server

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

## Desktop Application

The project includes NativePHP Desktop integration to support running the application as a Windows desktop application.

The intended deployment environment is a local, single-computer clinic setup.

To build the Windows application:

```bash
php artisan native:build win x64
```

## Security and Data Integrity

The system implements several mechanisms to protect application data and maintain business consistency:

- Authentication-protected routes.
- Role-based authorization.
- Server-side request validation.
- Database transactions for critical operations.
- Controlled financial operations.
- Subscription session tracking.
- Environment-based configuration.

## Business Logic Highlights

Some of the core business rules implemented in the application include:

- Automatically deducting subscription sessions when appointments are completed.
- Calculating therapist commissions based on completed eligible treatment sessions.
- Separating treatment categories with different commission rules.
- Tracking subscription balances and remaining sessions.
- Calculating the cashbox balance based on payments, refunds, expenses, and therapist payouts.
- Preventing financial operations when the available cash balance is insufficient.
- Managing product consumption during completed appointments.
- Preventing conflicting therapist appointments.

## Project Goals

- Digitize physical therapy clinic operations.
- Reduce administrative workload.
- Improve appointment scheduling and resource management.
- Automate subscription and treatment tracking.
- Improve financial accuracy and transparency.
- Provide centralized clinic management.
- Support local desktop deployment.

## Developer

Mostafa Faragalla

Backend Developer | PHP & Laravel

GitHub: https://github.com/mostafafara04-wq

## License

This project is developed as a clinic management solution. All rights reserved unless otherwise specified.
