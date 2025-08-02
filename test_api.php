<?php

/**
 * Test script for Task Manager API
 * This script demonstrates all API endpoints
 */

class ApiTester
{
    private $baseUrl;
    
    public function __construct($baseUrl = 'http://localhost:8000')
    {
        $this->baseUrl = $baseUrl;
    }
    
    /**
     * Make HTTP request
     */
    private function makeRequest($method, $url, $data = null)
    {
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, $this->baseUrl . $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json'
            ]);
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return [
            'code' => $httpCode,
            'response' => json_decode($response, true)
        ];
    }
    
    /**
     * Test API info endpoint
     */
    public function testApiInfo()
    {
        echo "=== Testing API Info ===\n";
        $result = $this->makeRequest('GET', '/');
        echo "Status Code: " . $result['code'] . "\n";
        echo "Response: " . json_encode($result['response'], JSON_PRETTY_PRINT) . "\n\n";
    }
    
    /**
     * Test getting all tasks
     */
    public function testGetAllTasks()
    {
        echo "=== Testing Get All Tasks ===\n";
        $result = $this->makeRequest('GET', '/tasks');
        echo "Status Code: " . $result['code'] . "\n";
        echo "Response: " . json_encode($result['response'], JSON_PRETTY_PRINT) . "\n\n";
    }
    
    /**
     * Test creating a new task
     */
    public function testCreateTask()
    {
        echo "=== Testing Create Task ===\n";
        $taskData = [
            'title' => 'Test Task from API',
            'description' => 'This is a test task created via API',
            'status' => 'pending'
        ];
        
        $result = $this->makeRequest('POST', '/tasks', $taskData);
        echo "Status Code: " . $result['code'] . "\n";
        echo "Response: " . json_encode($result['response'], JSON_PRETTY_PRINT) . "\n\n";
        
        return $result['response']['data']['id'] ?? null;
    }
    
    /**
     * Test getting a specific task
     */
    public function testGetTask($taskId)
    {
        echo "=== Testing Get Task by ID ===\n";
        $result = $this->makeRequest('GET', "/tasks/$taskId");
        echo "Status Code: " . $result['code'] . "\n";
        echo "Response: " . json_encode($result['response'], JSON_PRETTY_PRINT) . "\n\n";
    }
    
    /**
     * Test updating a task
     */
    public function testUpdateTask($taskId)
    {
        echo "=== Testing Update Task ===\n";
        $taskData = [
            'title' => 'Updated Test Task',
            'description' => 'This task has been updated via API',
            'status' => 'in-progress'
        ];
        
        $result = $this->makeRequest('PUT', "/tasks/$taskId", $taskData);
        echo "Status Code: " . $result['code'] . "\n";
        echo "Response: " . json_encode($result['response'], JSON_PRETTY_PRINT) . "\n\n";
    }
    
    /**
     * Test filtering tasks by status
     */
    public function testFilterTasks()
    {
        echo "=== Testing Filter Tasks by Status ===\n";
        $result = $this->makeRequest('GET', '/tasks?status=completed');
        echo "Status Code: " . $result['code'] . "\n";
        echo "Response: " . json_encode($result['response'], JSON_PRETTY_PRINT) . "\n\n";
    }
    
    /**
     * Test error handling
     */
    public function testErrorHandling()
    {
        echo "=== Testing Error Handling ===\n";
        
        // Test non-existent task
        $result = $this->makeRequest('GET', '/tasks/999');
        echo "Non-existent task (404): " . $result['code'] . "\n";
        echo "Response: " . json_encode($result['response'], JSON_PRETTY_PRINT) . "\n\n";
        
        // Test invalid task creation
        $invalidData = [
            'description' => 'Missing title'
        ];
        $result = $this->makeRequest('POST', '/tasks', $invalidData);
        echo "Invalid task creation (400): " . $result['code'] . "\n";
        echo "Response: " . json_encode($result['response'], JSON_PRETTY_PRINT) . "\n\n";
    }
    
    /**
     * Run all tests
     */
    public function runAllTests()
    {
        echo "🚀 Starting API Tests\n";
        echo "Base URL: " . $this->baseUrl . "\n\n";
        
        $this->testApiInfo();
        $this->testGetAllTasks();
        $taskId = $this->testCreateTask();
        
        if ($taskId) {
            $this->testGetTask($taskId);
            $this->testUpdateTask($taskId);
        }
        
        $this->testFilterTasks();
        $this->testErrorHandling();
        
        echo "✅ All tests completed!\n";
    }
}

// Run tests if script is executed directly
if (php_sapi_name() === 'cli') {
    $tester = new ApiTester();
    $tester->runAllTests();
} 