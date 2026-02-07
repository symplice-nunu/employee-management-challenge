# Employee Management System

A comprehensive Laravel-based API for managing employees, attendance tracking, and generating reports.

## Features

- 🔐 **Authentication System** (Register, Login, Logout, Forgot/Reset Password)
- 👥 **Employee CRUD** with unique identifiers
- ⏰ **Attendance Management** (Clock-in/Clock-out)
- 📧 **Email Notifications** using queues
- 📊 **Report Generation** (PDF & Excel)
- 📚 **OpenAPI Documentation**
- 🧪 **Comprehensive Test Coverage**

## Tech Stack

- Laravel 12
- PHP 8.2+
- MySQL
- Redis (for caching and queues)
- Laravel Sanctum (API Authentication)
- Laravel Sail (Docker development environment)
- Laravel Snappy (PDF generation)
- Laravel Excel (Excel reports)
- Mailpit (Email testing)
- Pest/PHPUnit (Testing)

## Prerequisites

- Docker & Docker Compose
- PHP 8.2+ (if not using Sail)
- Composer
- Node.js & NPM (optional)

## Quick Start with Laravel Sail

### 1. Clone the repository

```bash
git clone <repository-url>
cd employee-management


Services
API Server: http://localhost:8000

API Documentation: http://localhost:8000/api/documentation

Mailpit (Email Testing): http://localhost:8025

Database: localhost:3306 (username: sail, password: password)

Redis: localhost:6379

API Endpoints
Authentication
POST /api/auth/register - Register new employee

POST /api/auth/login - Login employee

POST /api/auth/logout - Logout employee

POST /api/auth/forgot-password - Request password reset

POST /api/auth/reset-password - Reset password

Employees
GET /api/employees - List all employees

POST /api/employees - Create new employee

GET /api/employees/{id} - Get employee details

PUT /api/employees/{id} - Update employee

DELETE /api/employees/{id} - Delete employee

Attendance
GET /api/attendances - List attendance records

POST /api/attendances/clock - Clock in/out

GET /api/attendances/{employee}/status - Get current status

GET /api/attendances/report/pdf - Generate PDF report

GET /api/attendances/report/excel - Generate Excel report