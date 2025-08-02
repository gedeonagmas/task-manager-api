#!/bin/bash

echo "🚀 Setting up Task Manager API..."

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo "❌ Docker is not installed. Please install Docker first."
    exit 1
fi

# Check if Docker Compose is installed
if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose is not installed. Please install Docker Compose first."
    exit 1
fi

echo "📦 Building and starting containers..."
docker-compose up -d --build

echo "⏳ Waiting for containers to start..."
sleep 5

echo "🗄️  Initializing database..."
docker-compose exec app php init_db.php

echo "✅ Setup complete!"
echo ""
echo "🌐 API is now running at: http://localhost:8000"
echo ""
echo "📋 Available endpoints:"
echo "  GET  /                    - API information"
echo "  GET  /tasks               - Get all tasks"
echo "  GET  /tasks/{id}          - Get specific task"
echo "  POST /tasks               - Create new task"
echo "  PUT  /tasks/{id}          - Update task"
echo "  GET  /tasks?status={status} - Filter tasks by status"
echo ""
echo "🧪 Run tests with: php test_api.php"
echo "🛑 Stop the API with: docker-compose down" 