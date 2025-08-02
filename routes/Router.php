<?php

require_once __DIR__ . '/../controllers/TaskController.php';

class Router
{
    private $pdo;
    private $taskController;
    
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->taskController = new TaskController($pdo);
    }
    
    /**
     * Route the request to the appropriate controller method
     */
    public function route()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove trailing slash
        $uri = rtrim($uri, '/');
        
        // Handle CORS preflight requests
        if ($method === 'OPTIONS') {
            $this->handleCors();
            return;
        }
        
        // Set CORS headers for all responses
        $this->setCorsHeaders();
        
        // Parse the URI to extract path and parameters
        $pathParts = explode('/', trim($uri, '/'));
        
        // Route to tasks endpoints
        if ($pathParts[0] === 'tasks') {
            $this->handleTasksRoutes($method, $pathParts);
            return;
        }
        
        // Default route - API info
        if ($uri === '' || $uri === '/') {
            $this->sendApiInfo();
            return;
        }
        
        // 404 for unknown routes
        $this->sendError('Endpoint not found', 404);
    }
    
    /**
     * Handle task-related routes
     */
    private function handleTasksRoutes($method, $pathParts)
    {
        $id = $pathParts[1] ?? null;
        
        switch ($method) {
            case 'GET':
                if ($id) {
                    $this->taskController->show(['id' => $id]);
                } else {
                    $this->taskController->index([]);
                }
                break;
                
            case 'POST':
                if (!$id) {
                    $this->taskController->store([]);
                } else {
                    $this->sendError('Method not allowed', 405);
                }
                break;
                
            case 'PUT':
                if ($id) {
                    $this->taskController->update(['id' => $id]);
                } else {
                    $this->sendError('Task ID required for update', 400);
                }
                break;
                
            default:
                $this->sendError('Method not allowed', 405);
                break;
        }
    }
    
    /**
     * Send API information
     */
    private function sendApiInfo()
    {
        http_response_code(200);
        header('Content-Type: application/json');
        
        echo json_encode([
            'success' => true,
            'message' => 'Task Manager API',
            'version' => '1.0.0',
            'endpoints' => [
                'GET /tasks' => 'Get all tasks',
                'GET /tasks/{id}' => 'Get a specific task',
                'POST /tasks' => 'Create a new task',
                'PUT /tasks/{id}' => 'Update a task',
                'GET /tasks?status={status}' => 'Filter tasks by status'
            ],
            'status_values' => ['pending', 'in-progress', 'completed']
        ], JSON_PRETTY_PRINT);
    }
    
    /**
     * Set CORS headers
     */
    private function setCorsHeaders()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }
    
    /**
     * Handle CORS preflight requests
     */
    private function handleCors()
    {
        $this->setCorsHeaders();
        http_response_code(200);
    }
    
    /**
     * Send error response
     */
    private function sendError($message, $statusCode = 400)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        
        echo json_encode([
            'success' => false,
            'error' => $message,
            'code' => $statusCode
        ], JSON_PRETTY_PRINT);
    }
} 