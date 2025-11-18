# PHP API Complete Reference Guide

## Table of Contents
1. [String APIs](#string-apis)
2. [Array APIs](#array-apis)
3. [File System APIs](#file-system-apis)
4. [Date & Time APIs](#date-time-apis)
5. [JSON APIs](#json-apis)
6. [Math APIs](#math-apis)
7. [Variable Handling APIs](#variable-handling-apis)
8. [Regular Expression APIs](#regular-expression-apis)
9. [URL & HTTP APIs](#url-http-apis)
10. [Hash & Encryption APIs](#hash-encryption-apis)
11. [Session APIs](#session-apis)
12. [Cookie APIs](#cookie-apis)
13. [Database APIs](#database-apis)
14. [cURL APIs](#curl-apis)
15. [Filter & Validation APIs](#filter-validation-apis)

---

## String APIs

### Basic String Functions
```php
strlen($string)                    // Get string length
strtoupper($string)                // Convert to uppercase
strtolower($string)                // Convert to lowercase
ucfirst($string)                   // Uppercase first character
ucwords($string)                   // Uppercase first character of each word
```

### String Manipulation
```php
str_replace($search, $replace, $subject)  // Replace text
substr($string, $start, $length)          // Extract substring
strpos($string, $needle)                  // Find position of first occurrence
strrpos($string, $needle)                 // Find position of last occurrence
str_repeat($string, $times)               // Repeat string
str_pad($string, $length, $pad, $type)    // Pad string
trim($string)                             // Remove whitespace
ltrim($string)                            // Remove left whitespace
rtrim($string)                            // Remove right whitespace
```

### String Splitting & Joining
```php
explode($delimiter, $string)       // Split string into array
implode($glue, $array)            // Join array into string
str_split($string, $length)       // Split string into array of characters
```

---

## Array APIs

### Array Creation & Manipulation
```php
count($array)                      // Count elements
array_push($array, $value)         // Add element to end
array_pop($array)                  // Remove last element
array_shift($array)                // Remove first element
array_unshift($array, $value)      // Add element to beginning
array_merge($array1, $array2)      // Merge arrays
array_slice($array, $offset, $length)  // Extract portion
```

### Array Search & Filter
```php
in_array($needle, $haystack)       // Check if value exists
array_search($needle, $haystack)   // Search for value
array_filter($array, $callback)    // Filter array
array_map($callback, $array)       // Apply callback to each element
array_reduce($array, $callback)    // Reduce array to single value
```

### Array Sorting
```php
sort($array)                       // Sort ascending
rsort($array)                      // Sort descending
asort($array)                      // Sort associative array by value
ksort($array)                      // Sort associative array by key
usort($array, $callback)           // Sort with custom function
```

### Array Utilities
```php
array_unique($array)               // Remove duplicates
array_reverse($array)              // Reverse array
array_sum($array)                  // Sum of values
array_keys($array)                 // Get all keys
array_values($array)               // Get all values
array_combine($keys, $values)      // Create array from keys and values
```

---

## File System APIs

### File Reading & Writing
```php
file_get_contents($filename)       // Read entire file
file_put_contents($filename, $data) // Write to file
fopen($filename, $mode)            // Open file
fread($handle, $length)            // Read from file
fwrite($handle, $data)             // Write to file
fclose($handle)                    // Close file
```

### File Information
```php
file_exists($filename)             // Check if file exists
is_file($filename)                 // Check if is file
is_dir($filename)                  // Check if is directory
filesize($filename)                // Get file size
filemtime($filename)               // Get last modified time
filetype($filename)                // Get file type
```

### Directory Operations
```php
mkdir($dirname)                    // Create directory
rmdir($dirname)                    // Remove directory
scandir($dirname)                  // List files in directory
opendir($dirname)                  // Open directory
readdir($handle)                   // Read directory entry
closedir($handle)                  // Close directory
```

### File Operations
```php
copy($source, $dest)               // Copy file
rename($old, $new)                 // Rename/move file
unlink($filename)                  // Delete file
chmod($filename, $mode)            // Change permissions
```

---

## Date & Time APIs

### Current Date & Time
```php
date($format)                      // Format current date/time
time()                             // Current Unix timestamp
microtime()                        // Current Unix timestamp with microseconds
```

### Date Formatting
```php
date('Y-m-d H:i:s')               // 2025-11-18 14:30:00
date('d/m/Y')                     // 18/11/2025
date('l, F j, Y')                 // Tuesday, November 18, 2025
```

### Date Manipulation
```php
strtotime($string)                 // Parse date string to timestamp
date_create($date)                 // Create DateTime object
date_diff($date1, $date2)          // Calculate difference
date_add($date, $interval)         // Add interval
date_sub($date, $interval)         // Subtract interval
```

---

## JSON APIs

```php
json_encode($value)                // Encode to JSON
json_decode($json, $assoc)         // Decode from JSON
json_last_error()                  // Get last error
json_last_error_msg()              // Get last error message
```

### JSON Options
```php
json_encode($data, JSON_PRETTY_PRINT)           // Pretty print
json_encode($data, JSON_UNESCAPED_UNICODE)      // Don't escape unicode
json_encode($data, JSON_UNESCAPED_SLASHES)      // Don't escape slashes
json_decode($json, true)                        // Return as array
```

---

## Math APIs

### Basic Math
```php
abs($number)                       // Absolute value
ceil($number)                      // Round up
floor($number)                     // Round down
round($number, $precision)         // Round
max($values)                       // Maximum value
min($values)                       // Minimum value
```

### Advanced Math
```php
pow($base, $exponent)              // Power
sqrt($number)                      // Square root
exp($number)                       // Exponential
log($number)                       // Natural logarithm
sin($number)                       // Sine
cos($number)                       // Cosine
tan($number)                       // Tangent
pi()                               // Pi constant
```

### Random Numbers
```php
rand($min, $max)                   // Random integer
mt_rand($min, $max)                // Better random integer
random_int($min, $max)             // Cryptographically secure random
```

---

## Variable Handling APIs

### Type Checking
```php
isset($var)                        // Check if variable is set
empty($var)                        // Check if variable is empty
is_null($var)                      // Check if null
is_string($var)                    // Check if string
is_int($var)                       // Check if integer
is_float($var)                     // Check if float
is_bool($var)                      // Check if boolean
is_array($var)                     // Check if array
is_object($var)                    // Check if object
```

### Type Conversion
```php
intval($var)                       // Convert to integer
floatval($var)                     // Convert to float
strval($var)                       // Convert to string
boolval($var)                      // Convert to boolean
```

### Variable Information
```php
gettype($var)                      // Get variable type
var_dump($var)                     // Dump variable information
print_r($var)                      // Print readable information
```

---

## Regular Expression APIs

### Pattern Matching
```php
preg_match($pattern, $subject, $matches)      // Match pattern
preg_match_all($pattern, $subject, $matches)  // Match all occurrences
preg_replace($pattern, $replacement, $subject) // Replace pattern
preg_split($pattern, $subject)                // Split by pattern
preg_grep($pattern, $array)                   // Filter array by pattern
```

### Common Patterns
```php
'/[0-9]+/'                         // Numbers
'/[a-zA-Z]+/'                      // Letters
'/^\w+@\w+\.\w+$/'                // Email (simple)
'/^https?:\/\//'                   // URL
'/^\d{3}-\d{3}-\d{4}$/'           // Phone (US)
```

---

## URL & HTTP APIs

### URL Parsing
```php
parse_url($url)                    // Parse URL into components
http_build_query($data)            // Build query string
urlencode($string)                 // Encode URL
urldecode($string)                 // Decode URL
rawurlencode($string)              // Raw URL encode
rawurldecode($string)              // Raw URL decode
```

### HTTP Headers
```php
header($string)                    // Send HTTP header
headers_sent()                     // Check if headers sent
http_response_code($code)          // Set/get response code
```

---

## Hash & Encryption APIs

### Hashing
```php
md5($string)                       // MD5 hash (not secure)
sha1($string)                      // SHA1 hash (not secure)
hash('sha256', $string)            // SHA256 hash
hash('sha512', $string)            // SHA512 hash
```

### Password Hashing
```php
password_hash($password, PASSWORD_DEFAULT)     // Hash password
password_verify($password, $hash)              // Verify password
password_needs_rehash($hash, PASSWORD_DEFAULT) // Check if rehash needed
```

### Encoding
```php
base64_encode($data)               // Base64 encode
base64_decode($data)               // Base64 decode
```

---

## Session APIs

### Session Management
```php
session_start()                    // Start session
session_destroy()                  // Destroy session
session_unset()                    // Unset all session variables
session_id()                       // Get/set session ID
session_name()                     // Get/set session name
session_regenerate_id()            // Regenerate session ID
```

### Session Usage
```php
$_SESSION['key'] = 'value'         // Set session variable
$value = $_SESSION['key']          // Get session variable
unset($_SESSION['key'])            // Unset session variable
```

---

## Cookie APIs

### Cookie Management
```php
setcookie($name, $value, $expire, $path, $domain, $secure, $httponly)
$_COOKIE['name']                   // Get cookie value
```

### Example
```php
// Set cookie for 1 hour
setcookie('user', 'John', time() + 3600, '/', '', true, true);

// Get cookie
$user = $_COOKIE['user'] ?? 'Guest';

// Delete cookie
setcookie('user', '', time() - 3600);
```

---

## Database APIs

### MySQLi (Procedural)
```php
mysqli_connect($host, $user, $pass, $db)       // Connect
mysqli_query($conn, $sql)                      // Execute query
mysqli_fetch_assoc($result)                    // Fetch as array
mysqli_fetch_array($result)                    // Fetch as array
mysqli_num_rows($result)                       // Number of rows
mysqli_affected_rows($conn)                    // Affected rows
mysqli_insert_id($conn)                        // Last insert ID
mysqli_real_escape_string($conn, $string)      // Escape string
mysqli_close($conn)                            // Close connection
```

### MySQLi (Object-Oriented)
```php
$mysqli = new mysqli($host, $user, $pass, $db);
$result = $mysqli->query($sql);
$row = $result->fetch_assoc();
$mysqli->close();
```

### PDO (PHP Data Objects)
```php
$pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
```

### Prepared Statements (MySQLi)
```php
$stmt = mysqli_prepare($conn, "INSERT INTO users (name, email) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $name, $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
```

---

## cURL APIs

### Basic cURL
```php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
```

### Common Options
```php
CURLOPT_URL                        // Set URL
CURLOPT_RETURNTRANSFER            // Return response as string
CURLOPT_POST                      // Use POST method
CURLOPT_POSTFIELDS                // POST data
CURLOPT_HTTPHEADER                // Set headers
CURLOPT_CUSTOMREQUEST             // Custom HTTP method
CURLOPT_FOLLOWLOCATION            // Follow redirects
CURLOPT_TIMEOUT                   // Timeout in seconds
CURLOPT_SSL_VERIFYPEER            // Verify SSL certificate
CURLOPT_USERAGENT                 // Set user agent
```

### POST Request
```php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
```

### Error Handling
```php
if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
}
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
```

---

## Filter & Validation APIs

### Validation Filters
```php
filter_var($email, FILTER_VALIDATE_EMAIL)      // Validate email
filter_var($url, FILTER_VALIDATE_URL)          // Validate URL
filter_var($ip, FILTER_VALIDATE_IP)            // Validate IP
filter_var($int, FILTER_VALIDATE_INT)          // Validate integer
filter_var($float, FILTER_VALIDATE_FLOAT)      // Validate float
filter_var($bool, FILTER_VALIDATE_BOOLEAN)     // Validate boolean
```

### Sanitization Filters
```php
filter_var($string, FILTER_SANITIZE_STRING)    // Sanitize string
filter_var($email, FILTER_SANITIZE_EMAIL)      // Sanitize email
filter_var($url, FILTER_SANITIZE_URL)          // Sanitize URL
filter_var($int, FILTER_SANITIZE_NUMBER_INT)   // Sanitize integer
```

### Input Filtering
```php
filter_input(INPUT_GET, 'name', FILTER_SANITIZE_STRING)
filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL)
filter_input_array(INPUT_POST, $filters)
```

---

## Best Practices

### Security
1. Always use prepared statements for database queries
2. Validate and sanitize all user input
3. Use `password_hash()` for passwords
4. Enable HTTPS for sensitive data
5. Use `htmlspecialchars()` to prevent XSS
6. Set `httponly` and `secure` flags on cookies
7. Implement CSRF protection
8. Keep PHP and libraries updated

### Performance
1. Use `===` instead of `==` when possible
2. Cache database queries when appropriate
3. Use `isset()` before accessing array keys
4. Close database connections when done
5. Use opcode caching (OPcache)
6. Minimize file I/O operations
7. Use lazy loading for large datasets

### Code Quality
1. Follow PSR coding standards
2. Use meaningful variable names
3. Add comments for complex logic
4. Handle errors properly
5. Use type declarations (PHP 7+)
6. Write unit tests
7. Use dependency injection
8. Follow SOLID principles

---

## Common Patterns

### API Response Format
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

### Database Connection Singleton
```php
class Database {
    private static $instance = null;
    private $conn;
    
    private function __construct() {
        $this->conn = new mysqli($host, $user, $pass, $db);
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->conn;
    }
}
```

### Input Validation
```php
function validateInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
```

---

## Resources

- Official PHP Documentation: https://www.php.net/docs.php
- PHP The Right Way: https://phptherightway.com/
- PSR Standards: https://www.php-fig.org/psr/
- Composer (Package Manager): https://getcomposer.org/

---

**Created: November 18, 2025**
**PHP Version: 8.4**
