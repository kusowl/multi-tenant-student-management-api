<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://laravel.com/img/logomark.min.svg" width="100" alt="Laravel Logo">
  </a>
</p>

---

# Laravel Project

A web application built with the [Laravel](https://laravel.com) framework — fast, elegant, and scalable PHP development.

---

## Features

- Built on **Laravel 10+**
- RESTful API structure
- Authentication (via Laravel Sanctum or Passport)
- Environment-based configuration
- Database migrations and seeders
- Clean folder structure and reusable components
- Ready for deployment via GitHub Actions to cPanel

---

## Tech Stack

| Component | Description |
|------------|-------------|
| **Framework** | Laravel |
| **Language** | PHP 8.2+ |
| **Database** | MySQL / MariaDB |
| **Frontend** | (Optional) React / Vue / Blade |
| **Deployment** | GitHub Actions + cPanel FTP |

---

## Installation

### Clone the repository
```bash
git clone https://github.com/yourusername/your-laravel-project.git
cd your-laravel-project
```

## API
Endpoint: `/api/[version-prefix]/endpoint`

### Version 1 
Prefix: v1

Auth endpoints

---
1. POST `/register` - registers an user

   parameters:

   1. email - string - required
   2. name - string - required
   3. password - string - required
   4. password_confirmation -string - required
---
2. POST `/login` - returns a token and User resource
    
    parameters:

    1. email - string - required
    2. password - string - required
---
3. POST `/email/verify` - checks and verifies email of user

    parameters:

    1. id - integer - required
   2. hash - string - required
   3. signature - string - required
   4. expires - integer - required
---
4. POST `email/verify/resend` - resends verification email 

    parameters:

    1. email - string - required
---
5. GET `/user` - returns a User resource

    parameters: none
    
    `requires bearer token`
---
6. DELETE `/logout` - logout the user

    parameters: none

    `requires bearer token`
---
