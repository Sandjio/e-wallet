# E-Wallet Application

A simple E-wallet web application built with vanilla PHP, HTML, CSS, JavaScript, and MySQL, following Hexagonal Architecture and Test-Driven Development principles.

## Features

- User Registration
- User Login/Logout
- Wallet Dashboard
- Credit Wallet (using Orange Money)
- Debit Wallet (using Orange Money)
- Transaction History

## Video Demo

[<video controls src="https://github.com/Sandjio/e-wallet/blob/main/demo/e-wallet-demo.mp4" title="https://github.com/user-attachments/assets/e-wallet-demo.mp4"></video>](https://youtu.be/S7Qt7vUiG04)

## Technology Stack

- **Backend**: PHP 8.0+
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Database**: MySQL
- **Architecture**: Hexagonal Architecture (Ports & Adapters)
- **Testing**: PHPUnit
- **Containerization**: Docker & Docker Compose
- **Environment Management**: PHP dotenv

## Project Structure

```
e-wallet/
├── config/
│   └── database.php          # Database configuration (uses .env)
├── database/
│   └── schema.sql            # Database schema
├── public/
│   ├── index.php             # Entry point
│   ├── router.php            # Routing logic
│   ├── login.php             # Login page
│   ├── register.php          # Registration page
│   ├── dashboard.php         # Dashboard page
│   ├── css/
│   │   └── style.css         # Stylesheet
│   ├── orange-money/
│   │   └── confirm.php       # Orange Money confirmation
│   ├── webhooks/
│   │   └── orange-money.php  # Orange Money webhook handler
│   └── .htaccess             # Apache rewrite rules
├── src/
│   ├── Bootstrap.php         # Dependency injection container
│   ├── Core/
│   │   ├── Application/      # Application services (use cases)
│   │   ├── Domain/           # Domain entities and value objects
│   │   └── Port/
│   │       ├── In/           # Inbound ports (use case interfaces)
│   │       └── Out/          # Outbound ports (repository interfaces)
│   └── Adapter/
│       ├── In/               # Inbound adapters (controllers)
│       └── Out/              # Outbound adapters (repositories)
├── tests/                    # Test files
├── vendor/                   # Composer dependencies
├── .env                      # Environment variables (not in git)
├── .env.example              # Environment template
├── docker-compose.yml        # Docker services configuration
├── Dockerfile                # Docker image definition
├── composer.json             # PHP dependencies
└── phpunit.xml               # PHPUnit configuration
```

## Setup Instructions

### Prerequisites

**Option A: Using Docker (Recommended)**
- Docker
- Docker Compose

**Option B: Manual Setup**
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Composer
- Apache/Nginx web server (or PHP built-in server)

### Installation

#### Option A: Docker Setup (Recommended)

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd e-wallet
   ```

2. **Configure environment**:
   ```bash
   cp .env.example .env
   ```
   Edit `.env` with your preferred database credentials

3. **Start Docker containers**:
   ```bash
   docker-compose up -d
   ```

4. **Install dependencies**:
   ```bash
   docker-compose exec app composer install
   ```

5. **Import database schema**:
   ```bash
   docker-compose exec db mysql -u ewallet_user -pewallet_password ewallet < database/schema.sql
   ```

6. **Access the application**:
   Open http://localhost:8000

#### Option B: Manual Setup

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd e-wallet
   ```

2. **Install dependencies**:
   ```bash
   composer install
   ```

3. **Configure environment**:
   ```bash
   cp .env.example .env
   ```
   Edit `.env` with your database credentials

4. **Create database and import schema**:
   ```bash
   mysql -u root -p < database/schema.sql
   ```

5. **Start the server**:
   
   **Using PHP built-in server**:
   ```bash
   cd public
   php -S localhost:8000
   ```
   
   **Using Apache/Nginx**: Point document root to the `public` directory

6. **Access the application**:
   Open http://localhost:8000

## Usage

1. **Register a new user**:
   - Navigate to `/register`
   - Fill in the registration form
   - Provide a valid Orange Money number (9-15 digits)

2. **Login**:
   - Navigate to `/login`
   - Enter your email and password

3. **Dashboard**:
   - After login, you'll be redirected to `/dashboard`
   - View your wallet balance
   - Credit or debit your wallet using Orange Money

## Database Schema

The application uses three main tables:

- **users**: Stores user information including Orange Money number
- **wallets**: Stores wallet balances for each user
- **transactions**: Stores all credit/debit transactions

## Architecture

This project follows **Hexagonal Architecture** (Ports & Adapters):

- **Core Domain**: Business logic and entities
- **Ports (Interfaces)**:
  - **Inbound Ports**: Define use cases (UserUseCase, WalletUseCase)
  - **Outbound Ports**: Define repository interfaces
- **Adapters**:
  - **Inbound Adapters**: HTTP controllers
  - **Outbound Adapters**: MySQL repositories

## Testing

Run tests using PHPUnit:

```bash
vendor/bin/phpunit tests
```

## Development Notes

- The application uses session-based authentication
- Passwords are hashed using PHP's `password_hash()` function
- Orange Money numbers are validated (9-15 digits)
- All monetary values are stored in FCFA (Central African CFA franc)

## Security Considerations

- Passwords are hashed using bcrypt
- SQL injection protection via prepared statements
- XSS protection via `htmlspecialchars()` in views
- Session-based authentication
- Input validation on all forms

## Future Enhancements

- Email verification
- Password reset functionality
- Two-factor authentication
- Real Orange Money API integration
- Transaction export
- Admin dashboard
- API endpoints for mobile apps

## License

This project is for educational purposes.

