<?php

class Task
{
    private $pdo;
    
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }
    
    /**
     * Get all tasks with optional status filter
     */
    public function getAll($status = null)
    {
        $sql = "SELECT * FROM tasks";
        $params = [];
        
        if ($status) {
            $sql .= " WHERE status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get a single task by ID
     */
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Create a new task
     */
    public function create($data)
    {
        $sql = "INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        
        $title = $data['title'] ?? '';
        $description = $data['description'] ?? '';
        $status = $data['status'] ?? 'pending';
        
        $stmt->execute([$title, $description, $status]);
        
        $id = $this->pdo->lastInsertId();
        return $this->getById($id);
    }
    
    /**
     * Update an existing task
     */
    public function update($id, $data)
    {
        $sql = "UPDATE tasks SET title = ?, description = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        
        $title = $data['title'] ?? '';
        $description = $data['description'] ?? '';
        $status = $data['status'] ?? 'pending';
        
        $stmt->execute([$title, $description, $status, $id]);
        
        return $this->getById($id);
    }
    
    /**
     * Check if a task exists
     */
    public function exists($id)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Validate task data
     */
    public function validate($data)
    {
        $errors = [];
        
        if (empty($data['title'])) {
            $errors[] = 'Title is required';
        }
        
        if (isset($data['status']) && !in_array($data['status'], ['pending', 'in-progress', 'completed'])) {
            $errors[] = 'Status must be one of: pending, in-progress, completed';
        }
        
        return $errors;
    }
} 