<?php
/**
 * JSON API Examples
 * Working with JSON data in PHP
 */

echo "=== JSON API Examples ===\n\n";

// 1. Encoding PHP to JSON
echo "1. PHP Array to JSON:\n";
$data = [
    'name' => 'John Doe',
    'age' => 30,
    'email' => 'john@example.com',
    'skills' => ['PHP', 'JavaScript', 'Python'],
    'address' => [
        'street' => '123 Main St',
        'city' => 'New York',
        'country' => 'USA'
    ]
];

$json = json_encode($data, JSON_PRETTY_PRINT);
echo $json . "\n\n";

// 2. Decoding JSON to PHP
echo "2. JSON to PHP Array:\n";
$jsonString = '{"name":"Jane Smith","age":25,"active":true}';
$decoded = json_decode($jsonString, true);
print_r($decoded);
echo "\n";

// 3. Decoding JSON to Object
echo "3. JSON to PHP Object:\n";
$decodedObj = json_decode($jsonString);
echo "Name: " . $decodedObj->name . "\n";
echo "Age: " . $decodedObj->age . "\n";
echo "Active: " . ($decodedObj->active ? 'Yes' : 'No') . "\n\n";

// 4. Handling JSON errors
echo "4. JSON Error Handling:\n";
$invalidJson = '{"name": "Test", "age": }';
$result = json_decode($invalidJson);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo "JSON Error: " . json_last_error_msg() . "\n";
} else {
    echo "JSON is valid\n";
}
echo "\n";

// 5. JSON API Response Builder
class JsonResponse {
    public static function success($data, $message = 'Success', $code = 200) {
        http_response_code($code);
        return json_encode([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_PRETTY_PRINT);
    }

    public static function error($message, $code = 400, $errors = []) {
        http_response_code($code);
        return json_encode([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_PRETTY_PRINT);
    }

    public static function paginated($data, $page, $perPage, $total) {
        return json_encode([
            'success' => true,
            'data' => $data,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => ceil($total / $perPage)
            ],
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_PRETTY_PRINT);
    }
}

echo "5. JSON Response Builder:\n";
echo "Success Response:\n";
echo JsonResponse::success(['id' => 1, 'name' => 'Test User'], 'User created') . "\n\n";

echo "Error Response:\n";
echo JsonResponse::error('Validation failed', 422, [
    'email' => 'Email is required',
    'password' => 'Password must be at least 8 characters'
]) . "\n\n";

echo "Paginated Response:\n";
$users = [
    ['id' => 1, 'name' => 'User 1'],
    ['id' => 2, 'name' => 'User 2'],
    ['id' => 3, 'name' => 'User 3']
];
echo JsonResponse::paginated($users, 1, 10, 50) . "\n\n";

// 6. Reading JSON from file
echo "6. Reading JSON from file:\n";
$jsonData = [
    'users' => [
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob']
    ]
];

file_put_contents('data.json', json_encode($jsonData, JSON_PRETTY_PRINT));
$fileContent = file_get_contents('data.json');
$parsedData = json_decode($fileContent, true);
echo "Users from file:\n";
print_r($parsedData['users']);
echo "\n";

// 7. JSON with special characters
echo "7. JSON with Unicode and special characters:\n";
$specialData = [
    'name' => 'José García',
    'message' => 'Hello 世界! 🌍',
    'price' => '€100'
];
echo json_encode($specialData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";

// Cleanup
unlink('data.json');
?>
