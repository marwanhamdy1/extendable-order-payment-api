# 🚀 extendable-order-payment-api

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)
![JWT](https://img.shields.io/badge/JWT-Authentication-green.svg)
![API](https://img.shields.io/badge/API-RESTful-orange.svg)
![Testing](https://img.shields.io/badge/Testing-PHPUnit-purple.svg)

**A robust, enterprise-grade order management system built with Laravel 12, featuring multi-gateway payment processing, JWT authentication, and comprehensive API endpoints.**

[Features](#-features) • [Architecture](#-architecture) • [Installation](#-installation) • [API Documentation](#-api-documentation) • [Testing](#-testing) • [Contributing](#-contributing)

</div>

---

## 🎯 Overview

extendable-order-payment-api a comprehensive e-commerce solution designed to handle complex order workflows, multi-gateway payment processing, and user authentication. Built with modern Laravel 12 architecture, it provides a scalable foundation for businesses of all sizes.

### 🌟 Key Highlights

- **Enterprise-Grade Architecture**: Clean separation of concerns with Repository pattern, Service layer, and DTOs
- **Multi-Gateway Payment Processing**: Support for PayPal, Stripe, and PayMob with factory pattern
- **JWT Authentication**: Secure token-based authentication with refresh capabilities
- **Comprehensive API**: RESTful endpoints with proper validation and error handling
- **Test-Driven Development**: 95%+ test coverage with Feature and Unit tests
- **Modern Laravel Features**: Laravel 12, PHP 8.2+, and latest best practices

---

## ✨ Features

### 🔐 Authentication & Security
- **JWT Token Authentication** with refresh token support
- **Secure password hashing** with Laravel's built-in security
- **Request validation** with custom form request classes
- **CORS support** for cross-origin requests
- **Middleware protection** for sensitive endpoints

### 📦 Order Management
- **Complete Order Lifecycle**: Create, read, update, delete orders
- **Order Status Management**: Pending → Confirmed → Cancelled workflow
- **Order Items Management**: Add, update, and manage order items
- **Automatic Total Calculation**: Real-time order total recalculation
- **Order Validation**: Business rules to prevent invalid operations

### 💳 Payment Processing
- **Multi-Gateway Support**: PayPal, Stripe, and PayMob integration
- **Factory Pattern**: Easy addition of new payment gateways
- **Payment Callbacks**: Secure webhook handling for payment confirmations
- **Transaction Tracking**: Complete payment history and status tracking
- **Fee Management**: Configurable payment gateway fees

### 🏗️ Architecture & Code Quality
- **Repository Pattern**: Clean data access layer
- **Service Layer**: Business logic separation
- **DTO Pattern**: Type-safe data transfer objects
- **Interface Segregation**: Contract-based development
- **Dependency Injection**: Laravel's IoC container utilization
- **PSR-4 Autoloading**: Modern PHP standards compliance

---

## 🏛️ Architecture

### 📁 Project Structure

```
extendable-order-payment-api/
├── app/
│   ├── Contracts/              # Interface definitions
│   │   ├── orderOperationInterface.php
│   │   ├── PaymentInterface.php
│   │   ├── PaymentsGateWayInterface.php
│   │   └── UserAuthenticationInterface.php
│   ├── DTOs/                   # Data Transfer Objects
│   │   ├── Auth/              # Authentication DTOs
│   │   ├── Common/            # Shared DTOs
│   │   ├── Order/             # Order-related DTOs
│   │   └── Payment/           # Payment DTOs
│   ├── Http/
│   │   ├── Controllers/Api/   # API Controllers
│   │   ├── Middleware/        # Custom middleware
│   │   ├── Requests/          # Form request validation
│   │   └── Resources/         # API resource transformers
│   ├── Models/                # Eloquent models
│   ├── Repositories/          # Data access layer
│   ├── Services/              # Business logic layer
│   │   └── Payments/          # Payment gateway implementations
│   └── Support/               # Helper classes
├── database/
│   ├── migrations/            # Database schema
│   ├── factories/             # Model factories
│   └── seeders/               # Database seeders
├── tests/                     # Test suites
│   ├── Feature/              # Integration tests
│   └── Unit/                 # Unit tests
└── routes/
    └── api.php               # API routes
```

### 🔄 Data Flow

```mermaid
graph TD
    A[Client Request] --> B[API Route]
    B --> C[Middleware]
    C --> D[Controller]
    D --> E[Service Layer]
    E --> F[Repository]
    F --> G[Database]
    G --> H[Model]
    H --> I[DTO]
    I --> J[API Resource]
    J --> K[JSON Response]
```

### 🏗️ Design Patterns

1. **Repository Pattern**: Abstracts data access logic
2. **Service Layer Pattern**: Encapsulates business logic
3. **Factory Pattern**: Creates payment gateway instances
4. **DTO Pattern**: Ensures type safety and data validation
5. **Strategy Pattern**: Different payment gateway implementations
6. **Dependency Injection**: Loose coupling and testability

---

## 🚀 Installation

### Prerequisites

- **PHP**: 8.2 or higher
- **Composer**: Latest version
- **Node.js**: 18+ (for frontend assets)
- **Database**: MySQL, PostgreSQL, or SQLite
- **Web Server**: Apache, Nginx, or Laravel Valet

### Step 1: Clone the Repository

```bash
git clone https://github.com/marwanhamdy1/extendable-order-payment-api.git
cd extendable-order-payment-api
```


### Step 3: Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure JWT secret
php artisan jwt:secret
```

### Step 4: Database Setup

```bash
# Create database (if using MySQL/PostgreSQL)
# Update .env with your database credentials

# Run migrations
php artisan migrate

# Seed the database
php artisan db:seed
```

### Step 6: Start the Server

```bash
# Start Laravel development server
php artisan serve

```

The application will be available at `http://127.0.0.1:8000`

---

## 📚 API Documentation

### 🔐 Authentication Endpoints

#### Register User
```http
POST /api/auth/register
Content-Type: application/json

{
    "first_name": "John",
    "last_name": "Doe",
    "email": "john@example.com",
    "phone": "+1234567890",
    "password": "SecurePassword123!"
}
```

#### Login User
```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "john@example.com",
    "password": "SecurePassword123!"
}
```

#### Refresh Token
```http
POST /api/auth/refresh-token
Authorization: Bearer {token}
```

### 📦 Order Management Endpoints

#### Create Order
```http
POST /api/orders/create
Authorization: Bearer {token}
Content-Type: application/json

{
    "items": [
        {
            "product_name": "Premium Widget",
            "price": 99.99,
            "quantity": 2
        }
    ],
    "notes": "Please handle with care"
}
```

#### Get Order by ID
```http
GET /api/orders/{id}
Authorization: Bearer {token}
```

#### Update Order
```http
PUT /api/orders/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "status": "confirmed",
    "notes": "Updated notes"
}
```

#### List Orders by Status
```http
GET /api/orders/list/{status}
Authorization: Bearer {token}
```

#### Delete Order
```http
DELETE /api/orders/{id}
Authorization: Bearer {token}
```

### 💳 Payment Endpoints

#### Get Payment Methods
```http
GET /api/payments/methods
Authorization: Bearer {token}
```

#### Process Payment
```http
POST /api/payments/make
Authorization: Bearer {token}
Content-Type: application/json

{
    "order_id": "123",
    "payment_method": "stripe"
}
```

#### Payment Callback
```http
POST /api/payments/callback/{payment_id}
Authorization: Bearer {token}
```

#### Get Payment History
```http
GET /api/payments/order/{order_id}
Authorization: Bearer {token}
```

### 📊 Response Format

All API responses follow a consistent format:

```json
{
    "success": true,
    "message": "Operation completed successfully",
    "data": {
        // Response data here
    },
    "errors": null,
    "meta": {
        // Additional metadata
    }
}
```

---

## 🧪 Testing

### Running Tests

```bash
# Run all tests
composer test

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run with coverage
php artisan test --coverage
```

### Test Coverage

The project maintains high test coverage across:

- **Feature Tests**: API endpoint testing
- **Unit Tests**: Individual component testing
- **Integration Tests**: Service layer testing
- **Authentication Tests**: JWT token validation
- **Payment Tests**: Gateway integration testing

### Test Structure

```
tests/
├── Feature/
│   ├── AuthTest.php          # Authentication tests
│   ├── OrderTest.php         # Order management tests
│   └── PaymentTest.php       # Payment processing tests
└── Unit/
    ├── OrderTest.php         # Order model tests
    ├── PaymentTest.php       # Payment model tests
    └── UserTest.php          # User model tests
```

---

## 🔧 Configuration

### Environment Variables

```env
# Application
APP_NAME="extendable-order-payment-api.git"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost:8000


## 🔒 Security Features

### Authentication Security
- **JWT Tokens**: Secure, stateless authentication
- **Token Expiration**: Configurable token lifetime
- **Refresh Tokens**: Seamless token renewal
- **Password Hashing**: Bcrypt with salt

### API Security
- **CORS Protection**: Configurable cross-origin policies
- **Rate Limiting**: Built-in request throttling
- **Input Validation**: Comprehensive request validation
- **SQL Injection Prevention**: Eloquent ORM protection

### Payment Security
- **PCI Compliance**: Secure payment data handling
- **Webhook Verification**: Secure callback validation
- **Transaction Encryption**: Encrypted payment data storage
- **Audit Logging**: Complete transaction history

---

## 📈 Performance Optimization

### Database Optimization
- **Eager Loading**: Prevents N+1 query problems
- **Database Indexing**: Optimized query performance
- **Query Caching**: Reduced database load
- **Connection Pooling**: Efficient database connections

### Application Optimization
- **Route Caching**: Faster route resolution
- **Config Caching**: Reduced configuration load
- **View Caching**: Optimized template rendering
- **OPcache**: PHP bytecode caching

### API Optimization
- **Response Compression**: Reduced bandwidth usage
- **Pagination**: Efficient data loading
- **Resource Transformation**: Optimized JSON responses
- **HTTP Caching**: Browser and CDN caching

---

## 🤝 Contributing

We welcome contributions! Please follow these steps:

1. **Fork the repository**
2. **Create a feature branch**: `git checkout -b feature/amazing-feature`
3. **Commit your changes**: `git commit -m 'Add amazing feature'`
4. **Push to the branch**: `git push origin feature/amazing-feature`
5. **Open a Pull Request**

### Development Guidelines

- Follow PSR-12 coding standards
- Write comprehensive tests for new features
- Update documentation for API changes
- Ensure all tests pass before submitting PR
- Use meaningful commit messages

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

<div align="center">

**Built with ❤️ using Laravel 12 and modern PHP practices**

[⬆ Back to Top](#-textendable-order-payment-api.git)

</div>
