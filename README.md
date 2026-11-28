# Eventure – Event Management System

## 1. Project Overview

Eventure is a web-based event management system developed using PHP and MySQL. It allows users to discover events, make bookings, manage tickets, and complete simulated payments.

The system supports three user roles: administrators, organizers, and customers.

## 2. Technologies Used

- PHP – Backend development and application logic
- MySQL – Database management and data persistence
- HTML, CSS, JavaScript – Frontend development
- Bootstrap – Responsive user interface
- PDO – Database connectivity
- JSON – Data exchange through the API
- MAMP – Local development environment

## 3. Main Features

- User registration, login, and role-based access.
- Event creation, editing, and management.
- Event browsing, searching, and filtering.
- Ticket availability and booking management.
- Simulated payment processing.
- Booking history.
- Personalized event recommendations.
- User interest preferences.
- Analytics dashboard for administrators and organizers.
- JSON API for event data.

## 4. Installation and Setup

### Requirements

- MAMP
- PHP
- MySQL
- Web browser

### Installation Steps

1. Install and start MAMP.
2. Place the Eventure project folder inside the MAMP `htdocs` directory.
3. Open phpMyAdmin.
4. Create a database named `eventure_db`.
5. Import the provided Eventure database SQL export.
6. Check the database connection settings in `config/database.php`.
7. Start Apache and MySQL through MAMP.

### Database Configuration

The default local development configuration is:

- Host: `localhost`
- Database: `eventure_db`
- Username: `root`
- Password: `root`
- MySQL Port: `3306`

Update these settings if your local environment uses different credentials.

## 5. Running the Application

Open the following URL in your browser:

`http://localhost/Eventure/public/`

The application should load through its public entry point.

## 6. JSON API

Eventure provides a JSON endpoint for retrieving event information.

API URL:

`http://localhost/Eventure/public/api/events.php`

The endpoint returns event data in JSON format.

## 7. Recommendation System

Eventure includes a rule-based recommendation system that suggests events based on customer interests, previous booking categories, and event popularity.

The recommendation score uses the following rules:

- +3 points for matching customer interests.
- +2 points for matching previous booking categories.
- +1 point for each booking received by an event.

The system prioritizes upcoming events and displays up to six recommendations.

## 8. Testing

Testing documentation is available in the `tests` directory:

- `BlackBoxTesting.md` – Documents functional testing using inputs and expected results.
- `WhiteBoxTesting.md` – Documents reviews of internal application logic and control flow.

## 9. Project Structure

The project follows a custom MVC architecture:

- `app/controllers/` – Handles application requests and business logic.
- `app/models/` – Handles database operations.
- `app/views/` – Contains application pages and layouts.
- `config/` – Contains database configuration.
- `public/` – Contains the application entry point, assets, and API.
- `routes/` – Defines application routes.
- `tests/` – Contains testing documentation.

## 10. Notes

Eventure uses simulated payment processing for demonstration purposes. No real financial transactions are performed.

This project was developed for academic purposes as part of the Programming for Business course.