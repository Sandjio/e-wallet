# E-Wallet Application

A simple E-wallet web application built with vanilla PHP, HTML, CSS, JavaScript, and MySQL, following Hexagonal Architecture and Test-Driven Development principles.

## Features

- User Registration
- User Login/Logout
- Wallet Dashboard
- Credit Wallet (using Orange Money)
- Debit Wallet (using Orange Money)
- Transaction History

## Technology Stack

- **Backend**: PHP 8.0+
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Database**: MySQL
- **Architecture**: Hexagonal Architecture (Ports & Adapters)
- **Testing**: PHPUnit

## Project Structure

```
e-wallet/
├── config/
│   └── database.php          # Database configuration
├── database/
│   └── schema.sql            # Database schema
├── public/
│   ├── index.php            # Entry point and routing
│   ├── login.php             # Login page
│   ├── register.php          # Registration page
│   ├── dashboard.php         # Dashboard page
│   ├── css/
│   │   └── style.css         # Stylesheet
│   └── .htaccess             # Apache rewrite rules
├── src/
│   ├── Bootstrap.php         # Dependency injection container
│   ├── Core/
│   │   ├── Application/      # Application services (use cases)
│   │   ├── Domain/           # Domain entities and value objects
│   │   └── Port/
│   │       ├── In/           # Inbound ports (use case interfaces)
│   │       └── Out/           # Outbound ports (repository interfaces)
│   └── Adapter/
│       ├── In/               # Inbound adapters (controllers)
│       └── Out/              # Outbound adapters (repositories)
└── tests/                    # Test files
```

## Setup Instructions

### Prerequisites

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Composer
- Apache/Nginx web server (or PHP built-in server)

### Installation

1. **Clone the repository** (if applicable) or navigate to the project directory

2. **Install dependencies**:
   ```bash
   composer install
   ```

3. **Configure the database**:
   - Edit `config/database.php` with your database credentials
   - Create the database and import the schema:
     ```bash
     mysql -u root -p < database/schema.sql
     ```
   Or manually:
     ```sql
     mysql -u root -p
     source database/schema.sql
     ```

4. **Configure web server**:
   
   **Option A: Using PHP built-in server** (for development):
   ```bash
   cd public
   php -S localhost:8000
   ```
   Then access: http://localhost:8000

   **Option B: Using Apache**:
   - Point your Apache document root to the `public` directory
   - Ensure mod_rewrite is enabled
   - Access via your configured domain

   **Option C: Using Nginx**:
   - Configure Nginx to point to the `public` directory
   - Set up proper rewrite rules for routing

5. **Set proper permissions** (if needed):
   ```bash
   chmod -R 755 public
   ```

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

