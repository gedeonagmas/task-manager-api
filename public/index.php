<?php

// Main entry point for the Task Manager API

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('UTC');

// Database configuration
$dbPath = __DIR__ . '/../database/tasks.db';

try {
    // Create PDO connection to SQLite
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Include the router
    require_once __DIR__ . '/../routes/Router.php';
    
    // Create router instance and route the request
    $router = new Router($pdo);
    $router->route();
    
} catch (PDOException $e) {
    // Database connection error
    http_response_code(500);
    header('Content-Type: application/json');
    
    echo json_encode([
        'success' => false,
        'error' => 'Database connection failed',
        'message' => $e->getMessage(),
        'code' => 500
    ], JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    // General error handling
    http_response_code(500);
    header('Content-Type: application/json');
    
    echo json_encode([
        'success' => false,
        'error' => 'Internal server error',
        'message' => $e->getMessage(),
        'code' => 500
    ], JSON_PRETTY_PRINT);
} 