<?php
/**
 * cURL API Client Examples
 * Making HTTP requests to external APIs
 */

class ApiClient {
    private $baseUrl;
    private $headers = [];

    public function __construct($baseUrl) {
        $this->baseUrl = $baseUrl;
    }

    public function setHeaders($headers) {
        $this->headers = $headers;
    }

    // GET Request
    public function get($endpoint, $params = []) {
        $url = $this->baseUrl . $endpoint;
        
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $this->headers);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'status' => $httpCode,
            'data' => json_decode($response, true)
        ];
    }

    // POST Request
    public function post($endpoint, $data) {
        $url = $this->baseUrl . $endpoint;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge(
            $this->headers,
            ['Content-Type: application/json']
        ));
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'status' => $httpCode,
            'data' => json_decode($response, true)
        ];
    }

    // PUT Request
    public function put($endpoint, $data) {
        $url = $this->baseUrl . $endpoint;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge(
            $this->headers,
            ['Content-Type: application/json']
        ));
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'status' => $httpCode,
            'data' => json_decode($response, true)
        ];
    }

    // DELETE Request
    public function delete($endpoint) {
        $url = $this->baseUrl . $endpoint;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $this->headers);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'status' => $httpCode,
            'data' => json_decode($response, true)
        ];
    }
}

// Example Usage
echo "=== cURL API Client Examples ===\n\n";

// Example 1: JSONPlaceholder API
$client = new ApiClient('https://jsonplaceholder.typicode.com');

echo "1. GET Request - Fetch users:\n";
$response = $client->get('/users', ['_limit' => 3]);
echo "Status: " . $response['status'] . "\n";
echo "Data: " . json_encode($response['data'], JSON_PRETTY_PRINT) . "\n\n";

echo "2. POST Request - Create post:\n";
$newPost = [
    'title' => 'My New Post',
    'body' => 'This is the content of my post',
    'userId' => 1
];
$response = $client->post('/posts', $newPost);
echo "Status: " . $response['status'] . "\n";
echo "Data: " . json_encode($response['data'], JSON_PRETTY_PRINT) . "\n\n";

echo "3. GET Single Resource:\n";
$response = $client->get('/posts/1');
echo "Status: " . $response['status'] . "\n";
echo "Data: " . json_encode($response['data'], JSON_PRETTY_PRINT) . "\n\n";

// Example 2: With API Key Authentication
echo "4. API with Authentication Header:\n";
$authClient = new ApiClient('https://api.example.com');
$authClient->setHeaders([
    'Authorization: Bearer YOUR_API_KEY_HERE',
    'Accept: application/json'
]);
echo "Client configured with authentication headers\n";
?>
