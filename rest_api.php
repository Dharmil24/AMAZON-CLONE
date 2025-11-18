<?php
/**
 * Simple REST API Example in PHP
 * Demonstrates CRUD operations
 */

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Sample data (in real app, this would be from database)
$users = [
    ["id" => 1, "name" => "John Doe", "email" => "john@example.com"],
    ["id" => 2, "name" => "Jane Smith", "email" => "jane@example.com"],
    ["id" => 3, "name" => "Bob Johnson", "email" => "bob@example.com"]
];

// Get request URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri_parts = explode('/', $uri);

// Get ID from URL if present
$id = isset($uri_parts[2]) ? intval($uri_parts[2]) : null;

// Handle different HTTP methods
switch ($method) {
    case 'GET':
        if ($id) {
            // Get single user
            $user = array_filter($users, fn($u) => $u['id'] === $id);
            if ($user) {
                echo json_encode([
                    "success" => true,
                    "data" => array_values($user)[0]
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    "success" => false,
                    "message" => "User not found"
                ]);
            }
        } else {
            // Get all users
            echo json_encode([
                "success" => true,
                "data" => $users,
                "count" => count($users)
            ]);
        }
        break;

    case 'POST':
        // Create new user
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (isset($input['name']) && isset($input['email'])) {
            $newUser = [
                "id" => count($users) + 1,
                "name" => $input['name'],
                "email" => $input['email']
            ];
            
            http_response_code(201);
            echo json_encode([
                "success" => true,
                "message" => "User created successfully",
                "data" => $newUser
            ]);
        } else {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Name and email are required"
            ]);
        }
        break;

    case 'PUT':
        // Update user
        if ($id) {
            $input = json_decode(file_get_contents('php://input'), true);
            
            $user = array_filter($users, fn($u) => $u['id'] === $id);
            if ($user) {
                $updatedUser = array_values($user)[0];
                $updatedUser['name'] = $input['name'] ?? $updatedUser['name'];
                $updatedUser['email'] = $input['email'] ?? $updatedUser['email'];
                
                echo json_encode([
                    "success" => true,
                    "message" => "User updated successfully",
                    "data" => $updatedUser
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    "success" => false,
                    "message" => "User not found"
                ]);
            }
        } else {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "User ID is required"
            ]);
        }
        break;

    case 'DELETE':
        // Delete user
        if ($id) {
            $user = array_filter($users, fn($u) => $u['id'] === $id);
            if ($user) {
                echo json_encode([
                    "success" => true,
                    "message" => "User deleted successfully"
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    "success" => false,
                    "message" => "User not found"
                ]);
            }
        } else {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "User ID is required"
            ]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode([
            "success" => false,
            "message" => "Method not allowed"
        ]);
        break;
}
?>
