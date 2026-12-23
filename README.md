# Laravel Task Management Application

A simple and responsive task management web application built using Laravel and MySQL. It allows users to create and manage projects, organize tasks, and prioritize them using drag-and-drop functionality.

## Features

### Task Management
- Create new tasks.
- Edit existing tasks.
- Delete tasks.
- Assign tasks to projects.
- Store task creation and update timestamps.
- Automatically assign task priorities.

### Task Prioritization
- Reorder tasks using drag-and-drop functionality.
- Automatically update task priorities based on their position.
- Maintain separate task priorities for each project.
- Persist task ordering in the MySQL database.

### Project Management
- Create and delete projects.
- View all available projects.
- Assign tasks to specific projects.
- Filter tasks by project.
- View unassigned tasks separately.

## Technology Stack

- **Backend:** PHP 8.3+
- **Framework:** Laravel 11+
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript, Bootstrap
- **Drag and Drop:** SortableJS
- **ORM:** Laravel Eloquent

## System Requirements

Make sure the following tools are installed:

- PHP 8.3 or higher
- Composer
- MySQL 8.0 or compatible version
- Laravel 11 or higher

## Installation and Setup

Follow these steps to run the application locally.

### 1. Clone or Extract the Project

If using Git:

```bash
git clone https://github.com/monika-wadhwani/task-management-application
cd task-management-application
```

Alternatively, extract the provided ZIP file and open the project directory in your terminal.

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure Environment Variables

Copy the example environment file:

```bash
cp .env.example .env
```

On Windows, you can also manually copy `.env.example` and rename the copy to `.env`.

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure MySQL Database

Create a new MySQL database, for example:

`task_management`

Update the following database settings in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=
```

Update the username and password according to your local MySQL configuration.

### 5. Run Database Migrations

Run the following command to create the required database tables:

```bash
php artisan migrate
```

### 6. Start the Application

Run the Laravel development server:

```bash
php artisan serve
```

Open the application in your browser:

http://127.0.0.1:8000

## Usage

1. Open the application dashboard.
2. Navigate to Projects and create a new project.
3. Navigate to Tasks and create a task.
4. Assign the task to an existing project or leave it unassigned.
5. Edit or delete tasks whenever required.
6. Select a specific project from the dropdown to view its associated tasks.
7. Drag and drop tasks to change their order.
8. Task priorities are automatically updated and saved in the database.

## Database Structure

The application uses two main database tables:

### Projects
Stores project information.

- `id`
- `name`
- `created_at`
- `updated_at`

### Tasks
Stores task information and project associations.

- `id`
- `project_id` (nullable foreign key)
- `name`
- `priority`
- `created_at`
- `updated_at`

The `project_id` field is nullable to support tasks that are not assigned to any project.

## Deployment Instructions

The application can be deployed to a PHP-compatible hosting environment or VPS.

### Deployment Steps

1. Upload the project files to the hosting environment.
2. Configure the document root to point to the Laravel `public` directory.
3. Install dependencies:

```bash
composer install --no-dev --optimize-autoloader
```

4. Configure the production `.env` file with the correct database credentials.
5. Generate the application key if one has not already been generated:

```bash
php artisan key:generate
```

6. Run database migrations:

```bash
php artisan migrate --force
```

7. Set the appropriate permissions for Laravel's `storage` and `bootstrap/cache` directories.
8. Configure the web server to serve the Laravel `public/index.php` entry point.
9. Set the following production environment settings:

```env
APP_ENV=production
APP_DEBUG=false
```

10. Clear and rebuild the application caches:

```bash
php artisan optimize
```

## Testing

Run the application's automated tests using:

```bash
php artisan test
```

## Security Notes

- Keep database credentials in the `.env` file.
- Never commit the production `.env` file to version control.
- Keep `APP_DEBUG=false` in production.
- Use Laravel's validation and CSRF protection for form submissions.
- Configure appropriate file and directory permissions.

## License

This project was developed as part of a Laravel Task Management technical assessment.