# Tinder-Like Backend API - Laravel 12

Backend API for a Tinder-like application, built with **Laravel 12** and a relational database (MySQL/PostgreSQL).

---

## People Data

Each user (`Person`) has the following attributes:

-   `name` - string
-   `age` - integer
-   `pictures` - array/string (image URLs)
-   `location` - string

---

## Required Features

1. **List of Recommended People**

    - Display a list of recommended people
    - Supports **pagination**

2. **Like Person**

    - Users can like other people

3. **Dislike Person**

    - Users can dislike other people

4. **Liked People List**

    - Shows the list of people a user has liked
    - **API only**

5. **Cronjob Notification**
    - If a person receives more than 50 likes, an email is sent to the admin
    - Can use Laravel default mail (Mailtrap, SMTP, etc.)

---

## Infrastructure Conditions

-   Built with **PHP Laravel**
-   Uses a **Relational Database** (MySQL/PostgreSQL)
-   **Swagger** or **Scribe** for API documentation
    -   Documentation should be accessible and testable externally

---

## Project Setup

1. Clone the repository:

````bash
git clone https://github.com/USERNAME/REPO_NAME.git
cd REPO_NAME

## Install dependencies:
composer install

## Copy .env.example to .env and configure your database:
cp .env.example .env

## Run migrations:
php artisan migrate

## Start the development server:
php artisan serve


``` API Documentation

The API documentation has been generated using Scribe and is available at:

http://localhost:8000/docs

How to Access


# 1. Make sure the Laravel server is running:
php artisan serve

# 2. Open the link above in your browser.

# You will see a full list of available endpoints, request parameters, and example responses. The documentation is interactive, so you can try the endpoints directly from the page.
# For Remote Access (Optional)
# To allow someone else to access the documentation from another device in your network, run the server with:
php artisan serve --host=0.0.0.0 --port=8000

# Then give them your machine's IP address, e.g.:
http://192.168.1.10:8000/docs

# Database Schema (Example)
people
| Column     | Type      |
| ---------- | --------- |
| id         | bigint PK |
| name       | string    |
| age        | integer   |
| pictures   | text/json |
| location   | string    |
| created_at | timestamp |
| updated_at | timestamp |

likes
| Column     | Type                  |
| ---------- | --------------------- |
| id         | bigint PK             |
| person_id  | bigint FK (people.id) |
| liked_id   | bigint FK (people.id) |
| created_at | timestamp             |
| updated_at | timestamp             |


API Endpoints Examples
1. List Recommended People

Endpoint:

GET /api/people/recommended?page=1
Query Parameters:

| Parameter | Type | Description            |
| --------- | ---- | ---------------------- |
| page      | int  | Page number, default 1 |


Response Example (200 OK):
{
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "age": 25,
      "location": "New York",
      "pictures": ["https://example.com/img1.jpg", "https://example.com/img2.jpg"]
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 5
  }
}

2. Like a Person
POST /api/people/{person_id}/like
Path Parameter:

| Parameter | Type | Description              |
| --------- | ---- | ------------------------ |
| person_id | int  | ID of the person to like |

Response Example (200 OK):
{
  "message": "Person liked successfully."
}

3. Dislike a Person

Endpoint:

POST /api/people/{person_id}/dislike

Path Parameter:
| Parameter | Type | Description                 |
| --------- | ---- | --------------------------- |
| person_id | int  | ID of the person to dislike |

Response Example (200 OK):
{
  "message": "Person disliked successfully."
}

4. Liked People List

Endpoint:

GET /api/people/liked


Response Example (200 OK):

{
  "data": [
    {
      "id": 2,
      "name": "Jane Smith",
      "age": 23,
      "location": "Los Angeles",
      "pictures": ["https://example.com/img3.jpg"]
    }
  ]
}

5. Cronjob Notification

Checks if any person has received more than 50 likes.

Sends an email to the admin automatically.

Example schedule in app/Console/Kernel.php:

$schedule->call(function () {
    // check likes count > 50
    // send email to admin
})->daily();

````

![alt text](image.png)
![alt text](image1.png)
