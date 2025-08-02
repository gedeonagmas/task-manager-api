<?php

require_once __DIR__ . '/../models/Task.php';

class TaskController
{
    private $task;
    
    public function __construct($pdo)
    {
        $this->task = new Task($pdo);
    }
    
    /**
     * Get all tasks with optional status filter
     */
    public function index($request)
    {
        $status = $_GET['status'] ?? null;
        $tasks = $this->task->getAll($status);
        
        $this->sendResponse([
            'success' => true,
            'data' => $tasks
        ]);
    }
    
    /**
     * Get a single task by ID
     */
    public function show($request)
    {
        $id = $request['id'] ?? null;
        
        if (!$id) {
            $this->sendError('Task ID is required', 400);
            return;
        }
        
        $task = $this->task->getById($id);
        
        if (!$task) {
            $this->sendError('Task not found', 404);
            return;
        }
        
        $this->sendResponse([
            'success' => true,
            'data' => $task
        ]);
    }
    
    /**
     * Create a new task
     */
    public function store($request)
    {
        $input = $this->getJsonInput();
        
        // Validate input
        $errors = $this->task->validate($input);
        if (!empty($errors)) {
            $this->sendError('Validation failed: ' . implode(', ', $errors), 400);
            return;
        }
        
        $task = $this->task->create($input);
        
        $this->sendResponse([
            'success' => true,
            'data' => $task
        ], 201);
    }
    
    /**
     * Update an existing task
     */
    public function update($request)
    {
        $id = $request['id'] ?? null;
        
        if (!$id) {
            $this->sendError('Task ID is required', 400);
            return;
        }
        
        // Check if task exists
        if (!$this->task->exists($id)) {
            $this->sendError('Task not found', 404);
            return;
        }
        
        $input = $this->getJsonInput();
        
        // Validate input
        $errors = $this->task->validate($input);
        if (!empty($errors)) {
            $this->sendError('Validation failed: ' . implode(', ', $errors), 400);
            return;
        }
        
        $task = $this->task->update($id, $input);
        
        $this->sendResponse([
            'success' => true,
            'data' => $task
        ]);
    }
    
    /**
     * Get JSON input from request body
     */
    private function getJsonInput()
    {
        $input = file_get_contents('php://input');
        return json_decode($input, true) ?? [];
    }
    
    /**
     * Send JSON response
     */
    private function sendResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT);
    }
    
    /**
     * Send error response
     */
    private function sendError($message, $statusCode = 400)
    {
        $this->sendResponse([
            'success' => false,
            'error' => $message,
            'code' => $statusCode
        ], $statusCode);
    }
} 