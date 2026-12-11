# Hot Wheels Treasure Hunt Market Tracker

A full-stack web application for Hot Wheels collectors to research, track, and manage **Treasure Hunt (TH)** and **Super Treasure Hunt (STH)** vehicles and their market prices.

The application was developed as a **COMP 10202 Capstone Project at Mohawk College**.

## Live Application

**Live Site:**  
https://hot-wheels-treasure-hunt-market-tracker.onrender.com

The production application is deployed on **Render** and uses a **PostgreSQL database hosted through Supabase**.

---

## Project Overview

The Hot Wheels Treasure Hunt Market Tracker provides collectors with a centralized system for researching Treasure Hunt and Super Treasure Hunt Hot Wheels vehicles.

Collectors can browse vehicle information, search and filter the catalog, save favorites, submit market pricing information, and view administrator-approved pricing data.

Administrators are provided with additional tools for managing vehicles, reviewing submitted pricing information, maintaining data accuracy, and reviewing application error logs.

The application supports both desktop and mobile devices and includes automated functional, API, security, and accessibility testing.

---

# Main Features

## Collector Features

Registered collectors can:

- Create an account
- Log in and log out
- Reset their password
- Update their username and email address
- Change their password
- Browse Hot Wheels vehicles
- Search vehicles by model name
- Search vehicles by series
- Filter vehicles by release year
- Filter vehicles by TH or STH category
- Sort vehicles by release year
- Sort vehicles by average approved market price
- View detailed vehicle information
- View administrator-approved pricing information
- Save vehicles to favorites
- Remove vehicles from favorites
- View saved favorites from their profile
- Submit market pricing information for administrator review

---

## Administrator Features

Administrator accounts can access all collector features in addition to:

- Administrator dashboard
- Add new Hot Wheels vehicles
- Edit existing vehicle information
- Delete vehicle records
- View pending pricing submissions
- Approve submitted prices
- Reject submitted prices
- View application error logs
- Maintain the official approved market pricing data

Administrative routes are protected using role-based middleware.

Collectors attempting to access administrator-only areas receive a **403 Forbidden** response.

---

# Vehicle Search, Filtering and Sorting

The vehicle catalog supports advanced searching and filtering.

Users can search or filter by:

- Model name
- Series name
- Release year
- Category
  - TH
  - STH

Vehicles can also be sorted by:

- Newest release year
- Oldest release year
- Lowest average approved price
- Highest average approved price

Average market price calculations use only pricing records that have been approved by an administrator.

---

# Pricing Workflow

Collectors can submit pricing information for a vehicle.

Each submission contains:

- Vehicle
- Price
- Currency
- Submission date
- Source type
- Submitting collector

New collector submissions are assigned a pending status until reviewed by an administrator.

Administrators can then:

1. View the pending submission
2. Approve the submission
3. Reject the submission

Approved pricing records become part of the market pricing information displayed to collectors.

The system validates pricing data to prevent:

- Negative prices
- Missing currency
- Future submission dates
- Duplicate pricing entries

---

# User Roles

The application contains two primary roles.

| Role | Access |
| --- | --- |
| Collector | Vehicle browsing, search, filters, favorites, profile management and pricing submissions |
| Administrator | All collector functionality plus vehicle CRUD, pricing moderation and error-log access |

Newly registered users automatically receive the **collector** role.

Administrator functionality is protected using custom Laravel middleware.

---

# Technology Stack

## Backend

- PHP 8.5
- Laravel 13
- Laravel Fortify
- Livewire 4
- Flux UI 2
- Blade
- Eloquent ORM

## Frontend

- HTML
- CSS
- JavaScript
- Tailwind CSS 4
- Livewire
- Flux UI
- Vite

## Database

### Development

- SQLite

### Production

- PostgreSQL
- Supabase

## Deployment

- Render
- Docker
- Apache
- Automatic HTTPS

## Testing

- PHPUnit / Laravel Testing
- Cypress
- Postman
- Newman
- OWASP ZAP
- Google Lighthouse / PageSpeed Insights

## Version Control

- Git
- GitHub

---

# Database Design

The project uses a relational database.

Important application tables include:

## Users

Stores registered collectors and administrators.

Important fields include:

- ID
- Username
- Email
- Password hash
- Role
- Email verification information

---

## Cars

Stores Hot Wheels vehicle information.

Each vehicle contains:

- Unique car ID
- Model name
- Series name
- Release year
- Category
- Description
- Image

Categories include:

```text
TH
STH
```

---

## Price Submissions

Stores pricing information submitted by collectors.

Each submission is associated with:

- A vehicle
- A submitting user
- Price
- Currency
- Submission date
- Source type
- Approval status

---

## Approved Prices

Stores pricing records that have been reviewed and accepted by an administrator.

Only approved pricing information is used for official market price calculations.

---

## Favorites

A many-to-many relationship connects users and vehicles.

This allows:

- One collector to favorite multiple vehicles
- One vehicle to be favorited by multiple collectors

---

## Administrative Actions

Administrator activity is recorded to support moderation accountability and pricing review.

---

# Security

Security controls were implemented as part of the project requirements.

## SQL Injection Protection

Database queries use Laravel's Eloquent ORM and query parameterization.

Automated tests verify that SQL injection payloads do not bypass vehicle search logic.

---

## Cross-Site Scripting Protection

Blade output escaping and application validation are used to prevent unsafe script execution.

Automated XSS tests verify that script payloads are escaped rather than executed.

---

## Password Security

Passwords are stored using Laravel's secure password hashing system.

Plain-text passwords are never stored in the database.

Automated tests verify that registered passwords are hashed.

---

## Login Rate Limiting

Repeated invalid authentication attempts are rate limited.

This reduces the risk of brute-force login attacks.

---

## Role-Based Authorization

Administrator functionality is protected using custom middleware.

Collectors cannot access administrator routes.

---

## HTTPS

The production application is served through HTTPS on Render.

Sensitive information is encrypted during transmission.

---

## Security Headers

The application sends additional HTTP security headers, including:

- Content-Security-Policy
- X-Frame-Options
- X-Content-Type-Options
- Referrer-Policy

---

## Error Handling

Application errors are handled without exposing internal stack traces or database information to users.

Errors are logged for administrative review.

---

## OWASP ZAP

OWASP ZAP was used to perform automated security scanning.

The project was tested for common web vulnerabilities including:

- SQL injection
- Cross-Site Scripting
- Insecure HTTP behavior
- Security header configuration

No successful SQL injection or XSS attack was identified during project security testing.

---

# Accessibility and Responsive Design

Accessibility testing was performed against the project's WCAG-related requirements.

The application supports:

- Desktop layouts
- Mobile layouts
- Responsive navigation
- Hamburger navigation on smaller displays
- 200% browser text resizing
- Accessible color contrast
- Responsive forms and cards

Final PageSpeed/Lighthouse results included:

| Category | Score |
| --- | ---: |
| Performance | 100 |
| Accessibility | 100 |
| Best Practices | 100 |
| SEO | 92 |

The interface was also manually verified at **200% browser zoom** without loss of required functionality.

---

# Automated Testing

Testing was performed throughout development rather than being postponed until the end of the project.

The final regression suite includes Laravel, Cypress and Newman tests.

## Laravel / PHPUnit

Run:

```bash
php artisan test
```

Final result:

```text
91 tests passed
233 assertions
0 failures
```

Laravel automated testing covers functionality including:

- Registration
- Login
- Logout
- Password reset
- Email validation
- Password hashing
- Profile management
- Password management
- User roles
- Administrator authorization
- Vehicle browsing
- Search
- Filtering
- Sorting
- Favorites
- Pricing submissions
- Pricing validation
- Pricing approval
- Pricing rejection
- Vehicle CRUD
- Database relationships
- Error handling
- Error logging
- SQL injection protection
- XSS protection
- Login rate limiting

---

## Cypress Front-End Testing

Cypress tests cover complete browser workflows from Milestones 1–3.

Run all Cypress tests:

```bash
npx cypress run
```

Final result:

```text
Milestone 1:  5 / 5 passed
Milestone 2: 10 / 10 passed
Milestone 3: 17 / 17 passed

Total: 32 / 32 passed
0 failures
```

Cypress testing includes:

- Collector login
- Invalid login
- Profile viewing
- Profile updating
- Favorites
- Vehicle searching
- Vehicle filtering
- Vehicle details
- Pricing submissions
- Administrator authorization
- Administrator dashboard
- Vehicle create/edit/delete
- Pricing approval
- Pricing rejection
- Security headers
- XSS protection
- Safe 404 handling
- Login rate limiting
- Advanced search
- Advanced filters
- Year sorting
- Price sorting
- Combined filters
- Clear-filter functionality

---

## Postman and Newman API Testing

Postman collections are stored in:

```text
tests/Postman/
```

The final Milestone 2 regression collection can be executed using:

```bash
npx newman run "tests/Postman/Hot Wheels Market Tracker - Milestone 2.postman_collection.json" \
-e "tests/Postman/Hot Wheels Local - Milestone 2.postman_environment.json" \
--env-var "base_url=http://127.0.0.1:8000"
```

Final Newman result:

```text
23 requests
23 test scripts
46 assertions
0 failures
```

The API regression workflow verifies:

- Collector registration
- Vehicle search
- Vehicle filtering
- Vehicle details
- Adding favorites
- Removing favorites
- Invalid pricing rejection
- Valid pricing submission
- Collector administrator-access restriction
- Collector logout
- Administrator login
- Administrator dashboard
- Pending pricing retrieval
- Pricing approval
- Pricing rejection
- Vehicle creation
- Vehicle editing
- Vehicle deletion
- Administrative error-log access

---

# Local Installation

## Requirements

Before running the application locally, install:

- PHP 8.3 or newer
- Composer
- Node.js
- npm
- SQLite or another supported Laravel database

---

## 1. Clone the Repository

```bash
git clone https://github.com/Rishyu/Hot-Wheels-Treasure-Hunt-Market-Tracker.git
```

Move into the project:

```bash
cd Hot-Wheels-Treasure-Hunt-Market-Tracker
```

---

## 2. Install PHP Dependencies

```bash
composer install
```

---

## 3. Install JavaScript Dependencies

```bash
npm install
```

---

## 4. Create the Environment File

```bash
cp .env.example .env
```

---

## 5. Generate the Laravel Application Key

```bash
php artisan key:generate
```

---

## 6. Configure the Database

For local SQLite development, ensure the SQLite database exists:

```bash
touch database/database.sqlite
```

Configure `.env` as required for the local database.

Then run:

```bash
php artisan migrate
```

Optional development data can be created using:

```bash
php artisan db:seed
```

---

## 7. Build Front-End Assets

For a production-style build:

```bash
npm run build
```

For frontend development:

```bash
npm run dev
```

---

## 8. Start Laravel

```bash
php artisan serve
```

The application will normally be available at:

```text
http://127.0.0.1:8000
```

---

# Running Tests Locally

## Laravel

```bash
php artisan test
```

---

## Cypress

Start Laravel first:

```bash
php artisan serve
```

Then in another terminal:

```bash
npx cypress run
```

To use the Cypress graphical interface:

```bash
npx cypress open
```

---

## Newman

```bash
npx newman run "tests/Postman/Hot Wheels Market Tracker - Milestone 2.postman_collection.json" \
-e "tests/Postman/Hot Wheels Local - Milestone 2.postman_environment.json" \
--env-var "base_url=http://127.0.0.1:8000"
```

---

# Production Deployment

The production application is deployed using **Render**.

Production architecture:

```text
GitHub
   |
   v
Render
   |
   +-- Docker
   |
   +-- Apache / PHP
   |
   +-- Laravel 13
   |
   v
Supabase PostgreSQL
```

The Docker production environment:

1. Installs frontend dependencies
2. Builds frontend assets
3. Installs production Composer dependencies
4. Configures PHP and Apache
5. Runs Laravel migrations
6. Optimizes Laravel
7. Starts the web server

The application is available at:

https://hot-wheels-treasure-hunt-market-tracker.onrender.com

---

# Important Environment Variables

Production credentials and secrets must **never** be committed to GitHub.

The application uses environment variables such as:

```text
APP_ENV
APP_KEY
APP_URL
APP_DEBUG

DB_CONNECTION
DB_HOST
DB_PORT
DB_DATABASE
DB_USERNAME
DB_PASSWORD
DB_SSLMODE

SESSION_SECURE_COOKIE
```

Sensitive values must only be configured through the local `.env` file or the production hosting environment.

---

# Important Project Structure

```text
app/
├── Actions/
├── Concerns/
├── Http/
│   ├── Controllers/
│   └── Middleware/
├── Models/
└── Providers/

bootstrap/
└── app.php

config/
└── livewire.php

database/
├── factories/
├── migrations/
└── seeders/

docker/
└── start.sh

public/
├── build/
└── images/

resources/
├── css/
├── js/
└── views/

routes/
├── web.php
└── settings.php

tests/
├── Feature/
├── Unit/
└── Postman/

cypress/
└── e2e/

Dockerfile
composer.json
package.json
README.md
```

---

# Main Application Routes

## Collector

```text
/dashboard
/cars
/cars/{car}
/profile
/settings/security
```

## Administrator

```text
/admin
/admin/cars
/admin/cars/create
/admin/pricing
/admin/logs
```

Administrator routes require an authenticated account with the administrator role.

---

# Project Requirements Status

The completed application includes the major functional and non-functional requirements proposed for the capstone project.

| Area | Status |
| --- | --- |
| User registration | ✅ Complete |
| Login / Logout | ✅ Complete |
| Password reset | ✅ Complete |
| Collector role | ✅ Complete |
| Administrator role | ✅ Complete |
| Role-based authorization | ✅ Complete |
| Profile management | ✅ Complete |
| Password management | ✅ Complete |
| Favorites | ✅ Complete |
| Relational database | ✅ Complete |
| Vehicle data management | ✅ Complete |
| Vehicle search | ✅ Complete |
| Series search | ✅ Complete |
| Year filtering | ✅ Complete |
| TH/STH filtering | ✅ Complete |
| Year sorting | ✅ Complete |
| Approved-price sorting | ✅ Complete |
| Vehicle details | ✅ Complete |
| Collector price submission | ✅ Complete |
| Pricing validation | ✅ Complete |
| Administrator pricing approval | ✅ Complete |
| Administrator pricing rejection | ✅ Complete |
| Administrator vehicle CRUD | ✅ Complete |
| Administrator error logs | ✅ Complete |
| SQL injection protection | ✅ Complete |
| XSS protection | ✅ Complete |
| Password hashing | ✅ Complete |
| HTTPS | ✅ Complete |
| Login rate limiting | ✅ Complete |
| Responsive mobile interface | ✅ Complete |
| WCAG contrast testing | ✅ Complete |
| 200% resize support | ✅ Complete |
| Automated Laravel testing | ✅ Complete |
| Automated Cypress testing | ✅ Complete |
| Automated Postman/Newman testing | ✅ Complete |
| OWASP ZAP security testing | ✅ Complete |
| Production deployment | ✅ Complete |

---

# Future Improvements

Possible future extensions include:

- Automated external marketplace price collection
- Additional historical pricing analytics
- Price trend charts
- Collector notifications and watchlists
- More detailed vehicle statistics
- Image upload and image-management tools
- Additional Hot Wheels categories
- Collector-to-collector data sharing
- More advanced reporting and analytics
- Dedicated automated CI/CD test workflows

These features are outside the required scope of the completed capstone project.

---

# Repository

GitHub:

https://github.com/Rishyu/Hot-Wheels-Treasure-Hunt-Market-Tracker

---

# Developer

**Rishyu Babariya**

Computer Systems Technology – Software Development  
Mohawk College

---

# Project Status

## ✅ Capstone Development Complete

The Hot Wheels Treasure Hunt Market Tracker has completed development, deployment, security testing, accessibility testing, and final automated regression testing.

Final verification results:

```text
Laravel / PHPUnit
91 tests passed
233 assertions

Cypress
32 / 32 tests passed

Postman / Newman
23 requests
46 assertions
0 failures

Lighthouse / PageSpeed
Performance: 100
Accessibility: 100
Best Practices: 100

Production Deployment
Live on Render
HTTPS enabled
PostgreSQL production database
```

---

## Disclaimer

This project is an educational capstone application and is not affiliated with, endorsed by, or sponsored by Mattel, Inc.

Hot Wheels, Treasure Hunt, Super Treasure Hunt, and related names and trademarks belong to their respective owners.