<?php
/**
 * Simple REST API Example
 * Handles GET, POST, PUT, DELETE requests
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Sample data (in real app, this would be from database)
$users = [
    ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'],
    ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com'],
    ['id' => 3, 'name' => 'Bob Johnson', 'email' => 'bob@example.com']
];

// Handle different HTTP methods
switch ($method) {
    case 'GET':
        // Get all users or specific user
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $user = array_filter($users, fn($u) => $u['id'] === $id);
            echo json_encode([
                'success' => true,
                'data' => array_values($user)[0] ?? null
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'data' => $users,
                'count' => count($users)
            ]);
        }
        break;

    case 'POST':
        // Create new user
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['name']) || !isset($input['email'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Name and email are required'
            ]);
            break;
        }

        $newUser = [
            'id' => count($users) + 1,
            'name' => $input['name'],
            'email' => $input['email']
        ];

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'User created successfully',
            'data' => $newUser
        ]);
        break;

    case 'PUT':
        // Update user
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['id'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'User ID is required'
            ]);
            break;
        }

        echo json_encode([
            'success' => true,
            'message' => 'User updated successfully',
            'data' => $input
        ]);
        break;

    case 'DELETE':
        // Delete user
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            echo json_encode([
                'success' => true,
                'message' => "User with ID $id deleted successfully"
            ]);
        } else {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'User ID is required'
            ]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed'
        ]);
        break;
}
?>
