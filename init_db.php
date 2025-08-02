<?php

// Database initialization script
// Creates the SQLite database and tasks table

$dbPath = __DIR__ . '/database/tasks.db';
$dbDir = dirname($dbPath);

// Create database directory if it doesn't exist
if (!is_dir($dbDir)) {
    mkdir($dbDir, 0755, true);
}

try {
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create tasks table
    $sql = "CREATE TABLE IF NOT EXISTS tasks (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        status VARCHAR(20) DEFAULT 'pending',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    
    echo "Database initialized successfully!\n";
    echo "Database file: $dbPath\n";
    
    // Insert some sample data
    $sampleTasks = [
        [
            'title' => 'Learn PHP',
            'description' => 'Study PHP fundamentals and OOP concepts',
            'status' => 'completed'
        ],
        [
            'title' => 'Build API',
            'description' => 'Create a REST API with vanilla PHP',
            'status' => 'in-progress'
        ],
        [
            'title' => 'Write Documentation',
            'description' => 'Document the API endpoints and usage',
            'status' => 'pending'
        ]
    ];
    
    $stmt = $pdo->prepare("INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)");
    
    foreach ($sampleTasks as $task) {
        $stmt->execute([$task['title'], $task['description'], $task['status']]);
    }
    
    echo "Sample tasks inserted successfully!\n";
    
} catch (PDOException $e) {
    echo "Database initialization failed: " . $e->getMessage() . "\n";
    exit(1);
} 