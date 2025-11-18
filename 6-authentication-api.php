<?php
/**
 * Authentication API
 * JWT-based authentication system
 */

header('Content-Type: application/json');

class AuthAPI {
    private $secretKey = 'your-secret-key-change-this';
    private $users = []; // In production, use database

    public function __construct() {
        // Sample users (in production, store hashed passwords in database)
        $this->users = [
            'john@example.com' => [
                'id' => 1,
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => password_hash('password123', PASSWORD_BCRYPT)
            ],
            'jane@example.com' => [
                'id' => 2,
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => password_hash('password456', PASSWORD_BCRYPT)
            ]
        ];
    }

    // Register new user
    public function register($data) {
        if (!isset($data['name']) || !isset($data['email']) || !isset($data['password'])) {
            return $this->error('Name, email and password are required', 400);
        }

        if (isset($this->users[$data['email']])) {
            return $this->error('Email already exists', 409);
        }

        $user = [
            'id' => count($this->users) + 1,
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT)
        ];

        $this->users[$data['email']] = $user;

        return $this->success([
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ], 'User registered successfully', 201);
    }

    // Login
    public function login($data) {
        if (!isset($data['email']) || !isset($data['password'])) {
            return $this->error('Email and password are required', 400);
        }

        if (!isset($this->users[$data['email']])) {
            return $this->error('Invalid credentials', 401);
        }

        $user = $this->users[$data['email']];

        if (!password_verify($data['password'], $user['password'])) {
            return $this->error('Invalid credentials', 401);
        }

        // Generate JWT token
        $token = $this->generateJWT([
            'id' => $user['id'],
            'email' => $user['email']
        ]);

        return $this->success([
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ], 'Login successful');
    }

    // Get current user (protected route)
    public function getCurrentUser() {
        $token = $this->getBearerToken();

        if (!$token) {
            return $this->error('No token provided', 401);
        }

        $payload = $this->verifyJWT($token);

        if (!$payload) {
            return $this->error('Invalid or expired token', 401);
        }

        if (!isset($this->users[$payload['email']])) {
            return $this->error('User not found', 404);
        }

        $user = $this->users[$payload['email']];

        return $this->success([
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email']
        ], 'User retrieved successfully');
    }

    // Generate JWT token (simplified version)
    private function generateJWT($payload) {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        
        $payload['iat'] = time();
        $payload['exp'] = time() + (60 * 60 * 24); // 24 hours
        
        $base64UrlHeader = $this->base64UrlEncode($header);
        $base64UrlPayload = $this->base64UrlEncode(json_encode($payload));
        
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, $this->secretKey, true);
        $base64UrlSignature = $this->base64UrlEncode($signature);
        
        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }

    // Verify JWT token
    private function verifyJWT($token) {
        $parts = explode('.', $token);
        
        if (count($parts) !== 3) {
            return false;
        }

        list($base64UrlHeader, $base64UrlPayload, $base64UrlSignature) = $parts;
        
        $signature = $this->base64UrlDecode($base64UrlSignature);
        $expectedSignature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, $this->secretKey, true);
        
        if (!hash_equals($signature, $expectedSignature)) {
            return false;
        }

        $payload = json_decode($this->base64UrlDecode($base64UrlPayload), true);
        
        if ($payload['exp'] < time()) {
            return false;
        }

        return $payload;
    }

    // Get Bearer token from Authorization header
    private function getBearerToken() {
        $headers = getallheaders();
        
        if (isset($headers['Authorization'])) {
            if (preg_match('/Bearer\s+(.*)$/i', $headers['Authorization'], $matches)) {
                return $matches[1];
            }
        }
        
        return null;
    }

    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }

    private function success($data, $message = 'Success', $code = 200) {
        http_response_code($code);
        return json_encode([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], JSON_PRETTY_PRINT);
    }

    private function error($message, $code = 400) {
        http_response_code($code);
        return json_encode([
            'success' => false,
            'message' => $message
        ], JSON_PRETTY_PRINT);
    }
}

// API Router
$auth = new AuthAPI();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

$input = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($action) {
    case 'register':
        if ($method === 'POST') {
            echo $auth->register($input);
        }
        break;

    case 'login':
        if ($method === 'POST') {
            echo $auth->login($input);
        }
        break;

    case 'me':
        if ($method === 'GET') {
            echo $auth->getCurrentUser();
        }
        break;

    default:
        echo json_encode([
            'success' => false,
            'message' => 'Available endpoints: /register, /login, /me',
            'examples' => [
                'register' => 'POST /6-authentication-api.php?action=register',
                'login' => 'POST /6-authentication-api.php?action=login',
                'me' => 'GET /6-authentication-api.php?action=me (requires Bearer token)'
            ]
        ], JSON_PRETTY_PRINT);
}

/*
Usage Examples:

1. Register:
   curl -X POST http://localhost/6-authentication-api.php?action=register \
   -H "Content-Type: application/json" \
   -d '{"name":"Test User","email":"test@example.com","password":"test123"}'

2. Login:
   curl -X POST http://localhost/6-authentication-api.php?action=login \
   -H "Content-Type: application/json" \
   -d '{"email":"john@example.com","password":"password123"}'

3. Get current user (protected):
   curl http://localhost/6-authentication-api.php?action=me \
   -H "Authorization: Bearer YOUR_JWT_TOKEN_HERE"
*/
?>
