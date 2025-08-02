@echo off
echo 🚀 Setting up Task Manager API...

REM Check if Docker is installed
docker --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Docker is not installed. Please install Docker first.
    pause
    exit /b 1
)

REM Check if Docker Compose is installed
docker-compose --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Docker Compose is not installed. Please install Docker Compose first.
    pause
    exit /b 1
)

echo 📦 Building and starting containers...
docker-compose up -d --build

echo ⏳ Waiting for containers to start...
timeout /t 5 /nobreak >nul

echo 🗄️  Initializing database...
docker-compose exec app php init_db.php

echo ✅ Setup complete!
echo.
echo 🌐 API is now running at: http://localhost:8000
echo.
echo 📋 Available endpoints:
echo   GET  /                    - API information
echo   GET  /tasks               - Get all tasks
echo   GET  /tasks/{id}          - Get specific task
echo   POST /tasks               - Create new task
echo   PUT  /tasks/{id}          - Update task
echo   GET  /tasks?status={status} - Filter tasks by status
echo.
echo 🧪 Run tests with: php test_api.php
echo 🛑 Stop the API with: docker-compose down
pause 