# SEO Audit Service – Vanilla PHP

A lightweight, extensible SEO audit web application built with vanilla PHP, PostgreSQL, and a RESTful API.  
Provides user registration, website management, and automated SEO audits via API or web interface.

---

## Features

- User registration, login, and authentication
- Website CRUD (Create, Read, Update, Delete)
- Automated SEO audits (meta tags, robots.txt, broken links, etc.)
- REST API endpoints for integration
- JSON responses for all API calls
- PostgreSQL database integration
- Secure password hashing
- Environment variable support via `.env`
- Extensible architecture (add new audit types easily)

---

## Getting Started

### Prerequisites

- PHP >= 8.0
- Composer
- PostgreSQL
- [Optional] Docker (recommended for local development)

### Installation

1. **Clone the repository**
    ```sh
    git clone https://github.com/your-username/seo-audit-service.git
    cd seo-audit-service
    ```

2. **Install dependencies**
    ```sh
    composer install
    ```

3. **Copy and configure environment variables**
    ```sh
    cp .env.example .env
    # Edit .env to match your database settings
    ```

4. **Set up your database**
    - Create a PostgreSQL database and user
    - Import the schema (`schema.sql` or migrations if provided)

5. **Run locally**
    ```sh
    php -S localhost:8000 -t public
    # Or use Docker if provided
    ```

---

## API Documentation

### Authentication

All API endpoints require authentication via JWT or personal access token (to be implemented).

### Endpoints

| Method | Endpoint                | Description                   |
|--------|------------------------ |------------------------------|
| POST   | `/api/register`         | Register new user             |
| POST   | `/api/login`            | Login, receive token          |
| GET    | `/api/user`             | Get current user info         |
| GET    | `/api/websites`         | List user’s websites          |
| POST   | `/api/websites`         | Add a website                 |
| PUT    | `/api/websites/{id}`    | Update website info           |
| DELETE | `/api/websites/{id}`    | Delete website                |
| GET    | `/api/audits`           | List audits for a website     |
| POST   | `/api/audits/run`       | Run SEO audit on a website    |
| DELETE | `/api/audits/{id}`      | Delete audit                  |

**All requests/responses use JSON.**

#### Example: Register User

```http
POST /api/register
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "yourpassword"
}
```

#### Example: Run SEO Audit

```http
POST /api/audits/run
Authorization: Bearer <token>
Content-Type: application/json

{
  "url": "https://example.com"
}
```

---

## Configuration

Edit your `.env` file for database and environment settings:

```
DB_HOST=localhost
DB_PORT=5432
DB_NAME=your_db_name
DB_USER=your_db_user
DB_PASS=your_db_password
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

---

## Development & Testing

- **Code Style:** PSR-12 recommended
- **Testing:** Add PHPUnit tests in `/tests`
- **API Testing:** Use Postman or curl for endpoint testing

---

## Security

- All passwords are hashed (bcrypt)
- CSRF protection for web forms
- Input validation and sanitization
- Prepared statements for all DB queries

---

## Roadmap

See [`todo.txt`](zzAJ/docs/todo.txt) for planned features and improvements.

---

## License

MIT

---

## Contributing

Pull requests and issues are welcome!  
Please open an issue for major changes or feature requests.

---

## Author

AJ Javadi  
[amirjavadi25@gmail.com](mailto:amirjavadi25@gmail.com)
