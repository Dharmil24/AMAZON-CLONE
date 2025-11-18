<?php
/**
 * cURL API Examples - HTTP Requests in PHP
 * Demonstrates how to make API calls using cURL
 */

echo "=== cURL API EXAMPLES ===\n\n";

// ============================================
// 1. SIMPLE GET REQUEST
// ============================================
echo "1. SIMPLE GET REQUEST:\n";
echo "----------------------\n";

function simpleGetRequest() {
    $url = "https://jsonplaceholder.typicode.com/posts/1";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    curl_close($ch);
    
    echo "URL: $url\n";
    echo "HTTP Code: $httpCode\n";
    echo "Response: " . substr($response, 0, 100) . "...\n\n";
    
    return json_decode($response, true);
}

echo "Code Example:\n";
echo "\$ch = curl_init();\n";
echo "curl_setopt(\$ch, CURLOPT_URL, \$url);\n";
echo "curl_setopt(\$ch, CURLOPT_RETURNTRANSFER, true);\n";
echo "\$response = curl_exec(\$ch);\n";
echo "curl_close(\$ch);\n\n";

// ============================================
// 2. POST REQUEST WITH JSON
// ============================================
echo "2. POST REQUEST WITH JSON:\n";
echo "--------------------------\n";

function postRequest() {
    $url = "https://jsonplaceholder.typicode.com/posts";
    
    $data = [
        "title" => "Test Post",
        "body" => "This is a test post",
        "userId" => 1
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    curl_close($ch);
    
    echo "URL: $url\n";
    echo "HTTP Code: $httpCode\n";
    echo "Response: " . substr($response, 0, 100) . "...\n\n";
}

echo "Code Example:\n";
echo "\$data = ['title' => 'Test', 'body' => 'Content'];\n";
echo "curl_setopt(\$ch, CURLOPT_POST, true);\n";
echo "curl_setopt(\$ch, CURLOPT_POSTFIELDS, json_encode(\$data));\n";
echo "curl_setopt(\$ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);\n\n";

// ============================================
// 3. PUT REQUEST
// ============================================
echo "3. PUT REQUEST:\n";
echo "---------------\n";

function putRequest() {
    $url = "https://jsonplaceholder.typicode.com/posts/1";
    
    $data = [
        "id" => 1,
        "title" => "Updated Title",
        "body" => "Updated body",
        "userId" => 1
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    echo "URL: $url\n";
    echo "Method: PUT\n\n";
}

echo "Code Example:\n";
echo "curl_setopt(\$ch, CURLOPT_CUSTOMREQUEST, 'PUT');\n";
echo "curl_setopt(\$ch, CURLOPT_POSTFIELDS, json_encode(\$data));\n\n";

// ============================================
// 4. DELETE REQUEST
// ============================================
echo "4. DELETE REQUEST:\n";
echo "------------------\n";

function deleteRequest() {
    $url = "https://jsonplaceholder.typicode.com/posts/1";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    echo "URL: $url\n";
    echo "Method: DELETE\n\n";
}

echo "Code Example:\n";
echo "curl_setopt(\$ch, CURLOPT_CUSTOMREQUEST, 'DELETE');\n\n";

// ============================================
// 5. REQUEST WITH HEADERS
// ============================================
echo "5. REQUEST WITH CUSTOM HEADERS:\n";
echo "-------------------------------\n";

echo "Code Example:\n";
echo "\$headers = [\n";
echo "    'Authorization: Bearer YOUR_TOKEN',\n";
echo "    'Content-Type: application/json',\n";
echo "    'Accept: application/json',\n";
echo "    'User-Agent: MyApp/1.0'\n";
echo "];\n";
echo "curl_setopt(\$ch, CURLOPT_HTTPHEADER, \$headers);\n\n";

// ============================================
// 6. REQUEST WITH AUTHENTICATION
// ============================================
echo "6. REQUEST WITH AUTHENTICATION:\n";
echo "-------------------------------\n";

echo "Basic Auth:\n";
echo "curl_setopt(\$ch, CURLOPT_USERPWD, 'username:password');\n\n";

echo "Bearer Token:\n";
echo "\$headers = ['Authorization: Bearer YOUR_TOKEN'];\n";
echo "curl_setopt(\$ch, CURLOPT_HTTPHEADER, \$headers);\n\n";

// ============================================
// 7. FILE UPLOAD
// ============================================
echo "7. FILE UPLOAD:\n";
echo "---------------\n";

echo "Code Example:\n";
echo "\$file = new CURLFile('/path/to/file.jpg', 'image/jpeg', 'filename.jpg');\n";
echo "\$data = ['file' => \$file, 'description' => 'My file'];\n";
echo "curl_setopt(\$ch, CURLOPT_POST, true);\n";
echo "curl_setopt(\$ch, CURLOPT_POSTFIELDS, \$data);\n\n";

// ============================================
// 8. DOWNLOAD FILE
// ============================================
echo "8. DOWNLOAD FILE:\n";
echo "-----------------\n";

echo "Code Example:\n";
echo "\$fp = fopen('downloaded_file.jpg', 'w+');\n";
echo "curl_setopt(\$ch, CURLOPT_FILE, \$fp);\n";
echo "curl_exec(\$ch);\n";
echo "fclose(\$fp);\n\n";

// ============================================
// 9. GET REQUEST INFO
// ============================================
echo "9. GET REQUEST INFORMATION:\n";
echo "---------------------------\n";

echo "curl_getinfo(\$ch, CURLINFO_HTTP_CODE) - HTTP status code\n";
echo "curl_getinfo(\$ch, CURLINFO_TOTAL_TIME) - Total time\n";
echo "curl_getinfo(\$ch, CURLINFO_CONTENT_TYPE) - Content type\n";
echo "curl_getinfo(\$ch, CURLINFO_SIZE_DOWNLOAD) - Download size\n";
echo "curl_getinfo(\$ch) - All info as array\n\n";

// ============================================
// 10. ERROR HANDLING
// ============================================
echo "10. ERROR HANDLING:\n";
echo "-------------------\n";

echo "Code Example:\n";
echo "\$response = curl_exec(\$ch);\n";
echo "if (curl_errno(\$ch)) {\n";
echo "    echo 'Error: ' . curl_error(\$ch);\n";
echo "} else {\n";
echo "    \$httpCode = curl_getinfo(\$ch, CURLINFO_HTTP_CODE);\n";
echo "    if (\$httpCode >= 200 && \$httpCode < 300) {\n";
echo "        echo 'Success!';\n";
echo "    } else {\n";
echo "        echo 'HTTP Error: ' . \$httpCode;\n";
echo "    }\n";
echo "}\n\n";

// ============================================
// 11. COMMON CURL OPTIONS
// ============================================
echo "11. COMMON CURL OPTIONS:\n";
echo "------------------------\n";

echo "CURLOPT_URL - Set URL\n";
echo "CURLOPT_RETURNTRANSFER - Return response as string\n";
echo "CURLOPT_POST - Use POST method\n";
echo "CURLOPT_POSTFIELDS - POST data\n";
echo "CURLOPT_HTTPHEADER - Set headers\n";
echo "CURLOPT_CUSTOMREQUEST - Custom HTTP method\n";
echo "CURLOPT_FOLLOWLOCATION - Follow redirects\n";
echo "CURLOPT_TIMEOUT - Timeout in seconds\n";
echo "CURLOPT_SSL_VERIFYPEER - Verify SSL certificate\n";
echo "CURLOPT_USERAGENT - Set user agent\n";
echo "CURLOPT_VERBOSE - Enable verbose output\n\n";

// ============================================
// 12. COMPLETE EXAMPLE CLASS
// ============================================
echo "12. COMPLETE API CLIENT CLASS:\n";
echo "------------------------------\n";

class APIClient {
    private $baseUrl;
    private $headers = [];
    
    public function __construct($baseUrl) {
        $this->baseUrl = $baseUrl;
    }
    
    public function setHeader($key, $value) {
        $this->headers[] = "$key: $value";
    }
    
    public function get($endpoint) {
        return $this->request('GET', $endpoint);
    }
    
    public function post($endpoint, $data) {
        return $this->request('POST', $endpoint, $data);
    }
    
    public function put($endpoint, $data) {
        return $this->request('PUT', $endpoint, $data);
    }
    
    public function delete($endpoint) {
        return $this->request('DELETE', $endpoint);
    }
    
    private function request($method, $endpoint, $data = null) {
        $url = $this->baseUrl . $endpoint;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $this->headers);
        
        if ($method !== 'GET') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            if ($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        curl_close($ch);
        
        return [
            'success' => $httpCode >= 200 && $httpCode < 300,
            'status' => $httpCode,
            'data' => json_decode($response, true),
            'error' => $error
        ];
    }
}

echo "Usage:\n";
echo "\$api = new APIClient('https://api.example.com');\n";
echo "\$api->setHeader('Authorization', 'Bearer TOKEN');\n";
echo "\$api->setHeader('Content-Type', 'application/json');\n";
echo "\$response = \$api->get('/users');\n";
echo "\$response = \$api->post('/users', ['name' => 'John']);\n\n";

echo "=== END OF cURL EXAMPLES ===\n";
?>
