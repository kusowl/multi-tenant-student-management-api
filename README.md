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

1. POST `/register` - registers an user

   parameters:

       1. email - string - required
       2. name - string - required
       3. password - string - required
       4. password_confirmation -string - required

2. POST `/login` - returns a token and User resource
    
    parameters:

        1. email - string - required
        2. password - string - required

3. GET `/user` - returns a User resource

    parameters: none
    
        requires bearer token

4. DELETE `/logout` - logout the user

    parameters: none

        requires bearer token

5. POST `/otp/verify` — verifies the OTP sent to the user

    Checks whether the OTP is valid and marks the user as verified if correct.

    Parameters (JSON body):

        email — string — required
        The email address of the user.

        otp — string — required
        The 6-digit OTP sent to the user.

    Responses

        200 OK
        OTP verified successfully. User is now verified.

        422 Unprocessable Entity
        Missing or invalid input.

        429 Too Many Requests
        Throttle limit hit (max 6 attempts/min).

6. POST `/otp/resend` — resends a fresh OTP to the user

    Triggers sending a new OTP to the user’s email.

    Parameters (JSON body):

        email — string — required
        Email address where OTP will be sent.

    Responses

        200 OK
        A new OTP has been sent (even if email does not exist for security reasons).

        429 Too Many Requests
        Throttle limit hit (max 6 sends/min).
7. POST `user/profile/roles` -  assign a role to a user
    
    Parameters (JSON body):
        
        role - string - student/teacher/institute

8. GET `user/profile/students/{id}` - Gets Profile details of a Student
   
    Parameters:

        id - required - User id of student role.

9. POST `user/profile/students` - Completes profile details of Student role
    
    Parameters (JSON body):

        image — file — optional
        Must be an image. Maximum size: 2MB.

        dob — date — required
        Must be a valid date and must be before today.

        gender — string — required
        Allowed values: male, female, other.

        phone — string — required
        Maximum length: 20 characters.

        address — string — required
        Maximum length: 500 characters.

        grade — string — required
        Maximum length: 50 characters.

        school — string — required
        Maximum length: 255 characters.

        parentName — string — required
        Maximum length: 255 characters.

        parentPhone — string — required
        Maximum length: 20 characters. 
10. PATCH `user/profile/students` - Updates profile details of Student role

    Parameters (JSON body):

         image — file — optional
         Must be an image. Maximum size: 2MB.

         dob — date — optional  
         Must be a valid date and must be before today.

         gender — string — optional 
         Allowed values: male, female, other.

         phone — string — optional
         Maximum length: 20 characters.

         address — string — optional
         Maximum length: 500 characters.

         grade — string — optional
         Maximum length: 50 characters.

         school — string — optional
         Maximum length: 255 characters.

         parentName — string — optional
         Maximum length: 255 characters.

         parentPhone — string — optional
         Maximum length: 20 characters. 
11. DELETE `user/profile/students/{id}` - Delete Profile of a Student

    Parameters:

         id - required - User id of student role.

12. GET `user/profile/teachers/{id}` - Gets Profile details of a Teacher

    Parameters:

         id - required - User id of Teacher role.

13. POST `user/profile/teachers` - Completes profile details of Teacher role

    Parameters (JSON body):

        image — file — optional
        Must be an image file. Maximum size: 2MB.

        dob — date —required
        Must be a valid date and before today.

        gender — string —required
        Allowed values:

        male, female, other

        phone — string —required
        Maximum length: 20 characters.

        address — string —required
        Maximum length: 500 characters.

        subject — string —required
        Maximum length: 255 characters.

        experienceYears — integer —required
        Value must be between 0 and 80.

        qualification — string —required
        Maximum length: 255 characters.

        bio — string —required
        Maximum length: 1000 characters.
14. PATCH `user/profile/teachers` - Updates profile details of Teacher role

    Parameters (JSON body):

        image — file — optional
        Must be an image file. Maximum size: 2MB.

        dob — date — optional
        Must be a valid date and before today.

        gender — string — optional
        Allowed values:
        male, female, other

        phone — string — optional
        Maximum length: 20 characters.

        address — string — optional
        Maximum length: 500 characters.

        subject — string — optional
        Maximum length: 255 characters.

        experienceYears — integer — optional
        Value must be between 0 and 80.

        qualification — string — optional
        Maximum length: 255 characters.

        bio — string — optional
        Maximum length: 1000 characters 
15. DELETE `user/profile/teachers/{id}` - Delete Profile of a Teacher

    Parameters:

         id -required - User id of Teacher role.
16. GET `user/profile/institutes/{id}` - Gets Profile details of a Institute

    Parameters:

         id -required - User id of Institute role.

17. POST `user/profile/institutes` - Completes profile details of Institute role

    Parameters (JSON body):

        image — file — optional
        Must be an image file. Maximum size: 2MB.

        instituteName — string — required 
        Maximum length: 255 characters.

        registrationNumber — string — required 
        Maximum length: 100 characters.

        ownerName — string — required 
        Maximum length: 255 characters.

        phone — string — required 
        Maximum length: 20 characters.

        address — string — required 
        Maximum length: 500 characters.

        establishedYear — integer — required 
        Must be between:

        1800 (minimum)

        current year - current date - (maximum)

        website — string (URL) — optional
        Must be a valid URL. Maximum length: 255 characters.
18. PATCH `user/profile/institutes` - Updates profile details of Institute role

    Parameters (JSON body):

        image — file — optional
        Must be an image file. Maximum size: 2MB.

        instituteName — string — optional
        Maximum length: 255 characters.

        registrationNumber — string — optional
        Maximum length: 100 characters.

        ownerName — string — optional
        Maximum length: 255 characters.

        phone — string — optional
        Maximum length: 20 characters.

        address — string — optional
        Maximum length: 500 characters.

        establishedYear — integer — optional
        Must be between:

        1800 (minimum)

        current year - current date - (maximum)

        website — string (URL) — optional
        Must be a valid URL. Maximum length: 255 characters.
19. DELETE `user/profile/institutes/{id}` - Delete Profile of a Institute

    Parameters:

         id - optional - User id of Institute role
