# Task Manager API

A simple REST API for managing tasks built with vanilla PHP and SQLite.

## Features

- Create, read, update tasks
- Filter tasks by status
- Input validation and error handling
- SQLite database for simplicity
- Docker support for easy deployment

## API Endpoints

### Tasks

- `POST /tasks` - Create a new task
- `GET /tasks` - Retrieve all tasks
- `GET /tasks/{id}` - Retrieve a single task by ID
- `PUT /tasks/{id}` - Update a task
- `GET /tasks?status={status}` - Filter tasks by status (pending, in-progress, completed)

## Installation

### Option 1: Using Docker (Recommended)

1. Clone the repository:

```bash
git clone https://github.com/gedeonagmas/task-manager-api.git
cd task-manager-api
```

2. Run with Docker Compose:

```bash
docker-compose up -d
```

3. Initialize the database:

```bash
docker-compose exec app php init_db.php
```

The API will be available at `http://localhost:8000`

### Option 2: Local Development

1. Ensure you have PHP 8.0+ and SQLite installed
2. Clone the repository
3. Run the PHP built-in server:

```bash
php -S localhost:8000 -t public/
```

4. Initialize the database:

```bash
php init_db.php
```

## Database Schema

```sql
CREATE TABLE tasks (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status VARCHAR(20) DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

## API Examples

### Create a Task

```bash
curl -X POST http://localhost:8000/tasks \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Complete project documentation",
    "description": "Write comprehensive documentation for the API",
    "status": "pending"
  }'
```

**Response:**

```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Complete project documentation",
    "description": "Write comprehensive documentation for the API",
    "status": "pending",
    "created_at": "2024-01-15 10:30:00",
    "updated_at": "2024-01-15 10:30:00"
  }
}
```

### Get All Tasks

```bash
curl http://localhost:8000/tasks
```

### Get Task by ID

```bash
curl http://localhost:8000/tasks/1
```

### Update a Task

```bash
curl -X PUT http://localhost:8000/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Complete project documentation",
    "description": "Write comprehensive documentation for the API",
    "status": "in-progress"
  }'
```

### Filter Tasks by Status

```bash
curl http://localhost:8000/tasks?status=completed
```

## Error Responses

The API returns meaningful error messages:

```json
{
  "success": false,
  "error": "Task not found",
  "code": 404
}
```

## Project Structure

```
task-manager-api/
├── database/
│   └── tasks.db
├── models/
│   └── Task.php
├── controllers/
│   └── TaskController.php
├── routes/
│   └── Router.php
├── public/
│   └── index.php
├── init_db.php
├── Dockerfile
├── docker-compose.yml
└── README.md
```

## Development

- **PHP Version**: 8.0+
- **Database**: SQLite
- **Architecture**: MVC-like pattern
- **Dependencies**: None (vanilla PHP)

## Testing

You can test the API using the provided test script:

```bash
php test_api.php
```

Or use curl commands as shown in the examples above.
