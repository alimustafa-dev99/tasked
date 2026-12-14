# TASKED — Mini Task Manager

TASKED is a simple, responsive task management web application built with Laravel and MySQL. Users can create an account, manage their tasks, update task statuses, and keep track of their work through a dashboard.

## Features

- User registration, login, and logout
- Create, view, edit, and delete tasks
- Add a title, description, status, and due date to each task
- Filter tasks by Pending, In Progress, and Completed
- Dashboard showing task counts by status
- Form validation and error messages
- Responsive layout for desktop and mobile
- User-specific task management

## Tech Stack

- **Backend:** PHP, Laravel
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript, Blade
- **Development Environment:** XAMPP

## Installation

### 1. Clone the repository

```bash
git clone YOUR_REPOSITORY_URL
cd tasked
```

Replace `YOUR_REPOSITORY_URL` with your GitHub repository URL.

### 2. Install dependencies

```bash
composer install
```

### 3. Configure the environment

```bash
copy .env.example .env
php artisan key:generate
```

### 4. Create the database

Start MySQL using XAMPP and create a database named `tasked_db`.

Update your `.env` file with your local database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tasked_db
DB_USERNAME=root
DB_PASSWORD=
```

Adjust the username and password if your MySQL configuration differs.

### 5. Run migrations

```bash
php artisan migrate
```

### 6. Start the application

```bash
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser and register an account to get started.

## Screenshots

Add screenshots of your actual application to the `screenshots` folder.

**Login Page**

![Login Page](screenshots/login.png)

**Dashboard**

![Dashboard](screenshots/dashboard.png)

**Task List**

![Task List](screenshots/task-list.png)

## Approach and Challenges

I used Laravel's MVC structure to organize routes, controllers, models, and views. MySQL stores user and task data, while Laravel handles authentication, validation, and task operations.

One of the main challenges was associating tasks with their users and ensuring users could manage only their own tasks. I also worked on status filtering and creating a responsive interface.

## Author

**Ali Mustafa**

- GitHub: https://github.com/alimustafa-dev99
- Portfolio: https://alimustafa-portfolio.epizy.com
