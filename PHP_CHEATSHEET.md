# PHP API Quick Reference Cheat Sheet

## 🔤 STRING APIs
```php
strlen($str)                          // Length
strtoupper($str) / strtolower($str)   // Case conversion
ucfirst($str) / ucwords($str)         // Capitalize
str_replace($find, $replace, $str)    // Replace
substr($str, $start, $length)         // Substring
strpos($str, $needle)                 // Find position
explode($delimiter, $str)             // Split to array
implode($glue, $array)                // Join array
trim($str) / ltrim() / rtrim()        // Remove whitespace
str_repeat($str, $times)              // Repeat
str_pad($str, $len, $pad)             // Pad string
```

## 📊 ARRAY APIs
```php
count($arr)                           // Count elements
array_push($arr, $val)                // Add to end
array_pop($arr)                       // Remove from end
array_shift($arr)                     // Remove from start
array_unshift($arr, $val)             // Add to start
array_merge($arr1, $arr2)             // Merge arrays
array_slice($arr, $offset, $length)   // Extract portion
in_array($needle, $arr)               // Check if exists
array_search($needle, $arr)           // Find key
array_filter($arr, $callback)         // Filter
array_map($callback, $arr)            // Transform
array_reduce($arr, $callback)         // Reduce
array_unique($arr)                    // Remove duplicates
array_reverse($arr)                   // Reverse
array_sum($arr)                       // Sum values
sort($arr) / rsort($arr)              // Sort
asort($arr) / ksort($arr)             // Sort assoc
```

## 📁 FILE SYSTEM APIs
```php
file_get_contents($file)              // Read file
file_put_contents($file, $data)       // Write file
file_exists($file)                    // Check exists
is_file($file) / is_dir($dir)         // Check type
filesize($file)                       // Get size
filemtime($file)                      // Last modified
copy($src, $dest)                     // Copy file
rename($old, $new)                    // Rename/move
unlink($file)                         // Delete file
mkdir($dir) / rmdir($dir)             // Create/remove dir
scandir($dir)                         // List files
```

## 📅 DATE & TIME APIs
```php
date('Y-m-d H:i:s')                   // Format date
time()                                // Current timestamp
strtotime('next Monday')              // Parse date
date_create($date)                    // Create DateTime
date_diff($date1, $date2)             // Difference
date_add($date, $interval)            // Add time
date_sub($date, $interval)            // Subtract time
```

## 🔢 MATH APIs
```php
abs($num)                             // Absolute value
ceil($num) / floor($num)              // Round up/down
round($num, $precision)               // Round
max($vals) / min($vals)               // Max/min
pow($base, $exp)                      // Power
sqrt($num)                            // Square root
rand($min, $max)                      // Random number
pi()                                  // Pi constant
```

## 🔍 VARIABLE APIs
```php
isset($var)                           // Is set?
empty($var)                           // Is empty?
is_null($var)                         // Is null?
is_string($var)                       // Is string?
is_int($var) / is_float($var)         // Is number?
is_bool($var)                         // Is boolean?
is_array($var)                        // Is array?
is_object($var)                       // Is object?
gettype($var)                         // Get type
var_dump($var)                        // Dump info
print_r($var)                         // Print readable
```

## 🎯 REGEX APIs
```php
preg_match($pattern, $str, $matches)  // Match once
preg_match_all($pattern, $str, $m)    // Match all
preg_replace($pattern, $rep, $str)    // Replace
preg_split($pattern, $str)            // Split
```

## 🌐 URL & HTTP APIs
```php
parse_url($url)                       // Parse URL
http_build_query($data)               // Build query
urlencode($str) / urldecode($str)     // Encode/decode
header($string)                       // Send header
http_response_code($code)             // Set status code
```

## 🔐 HASH & ENCRYPTION APIs
```php
md5($str)                             // MD5 hash
sha1($str)                            // SHA1 hash
hash('sha256', $str)                  // SHA256 hash
password_hash($pass, PASSWORD_DEFAULT) // Hash password
password_verify($pass, $hash)         // Verify password
base64_encode($data)                  // Base64 encode
base64_decode($data)                  // Base64 decode
```

## 📦 JSON APIs
```php
json_encode($data)                    // To JSON
json_decode($json, true)              // From JSON (array)
json_decode($json)                    // From JSON (object)
json_last_error()                     // Last error
json_last_error_msg()                 // Error message
```

## 🗄️ DATABASE APIs (MySQLi)
```php
// Connect
$conn = mysqli_connect($host, $user, $pass, $db);

// Query
$result = mysqli_query($conn, $sql);

// Fetch
$row = mysqli_fetch_assoc($result);
$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Prepared Statement
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Info
mysqli_num_rows($result)              // Row count
mysqli_affected_rows($conn)           // Affected rows
mysqli_insert_id($conn)               // Last insert ID
mysqli_error($conn)                   // Error message

// Close
mysqli_close($conn);
```

## 🗄️ DATABASE APIs (PDO)
```php
// Connect
$pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);

// Query
$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Prepared Statement
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Named Parameters
$stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (:name, :email)");
$stmt->execute(['name' => $name, 'email' => $email]);

// Last Insert ID
$id = $pdo->lastInsertId();
```

## 🌐 cURL APIs
```php
// Initialize
$ch = curl_init();

// Set options
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer TOKEN'
]);

// Execute
$response = curl_exec($ch);

// Get info
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);

// Close
curl_close($ch);
```

## ✅ FILTER & VALIDATION APIs
```php
filter_var($email, FILTER_VALIDATE_EMAIL)     // Validate email
filter_var($url, FILTER_VALIDATE_URL)         // Validate URL
filter_var($ip, FILTER_VALIDATE_IP)           // Validate IP
filter_var($int, FILTER_VALIDATE_INT)         // Validate int
filter_var($str, FILTER_SANITIZE_STRING)      // Sanitize string
filter_var($email, FILTER_SANITIZE_EMAIL)     // Sanitize email
filter_input(INPUT_GET, 'name', FILTER_SANITIZE_STRING)
filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL)
```

## 🍪 SESSION & COOKIE APIs
```php
// Session
session_start();                      // Start session
$_SESSION['key'] = 'value';           // Set
$value = $_SESSION['key'];            // Get
unset($_SESSION['key']);              // Unset
session_destroy();                    // Destroy

// Cookie
setcookie('name', 'value', time() + 3600, '/', '', true, true);
$value = $_COOKIE['name'];            // Get
setcookie('name', '', time() - 3600); // Delete
```

## 🚨 ERROR HANDLING
```php
// Try-Catch
try {
    // Code
} catch (Exception $e) {
    echo $e->getMessage();
}

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Custom Error Handler
set_error_handler(function($errno, $errstr) {
    // Handle error
});
```

## 📤 HTTP METHODS (REST API)
```php
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Get data
        break;
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        // Create data
        break;
    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);
        // Update data
        break;
    case 'DELETE':
        // Delete data
        break;
}
```

## 📨 COMMON HEADERS
```php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');
http_response_code(200);  // 200, 201, 400, 404, 500
```

## 🔒 SECURITY BEST PRACTICES
```php
// Sanitize Input
$clean = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
$clean = filter_var($input, FILTER_SANITIZE_STRING);

// Validate Email
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    // Valid
}

// Hash Password
$hash = password_hash($password, PASSWORD_DEFAULT);
if (password_verify($password, $hash)) {
    // Correct
}

// Prepared Statements (Always!)
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

// Escape Output
echo htmlspecialchars($userInput, ENT_QUOTES, 'UTF-8');
```

## 💡 COMMON PATTERNS

### JSON Response
```php
function jsonResponse($success, $data = null, $message = '') {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message
    ]);
    exit;
}
```

### Database Singleton
```php
class DB {
    private static $instance = null;
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new PDO("mysql:host=$h;dbname=$db", $u, $p);
        }
        return self::$instance;
    }
}
```

### API Client
```php
class API {
    private $baseUrl;
    
    public function get($endpoint) {
        $ch = curl_init($this->baseUrl . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true);
    }
}
```

---

## 📚 Quick Tips

✅ Always use prepared statements  
✅ Validate and sanitize all input  
✅ Use password_hash() for passwords  
✅ Enable error reporting in development  
✅ Use === instead of ==  
✅ Close database connections  
✅ Set proper HTTP headers  
✅ Use try-catch for error handling  
✅ Keep PHP updated  
✅ Follow PSR standards  

---

**PHP Version**: 8.4  
**Last Updated**: November 18, 2025
