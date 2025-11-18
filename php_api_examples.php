<?php
/**
 * PHP API Examples - Complete Guide
 * This file demonstrates various PHP APIs and their usage
 */

echo "=== PHP API EXAMPLES ===\n\n";

// ============================================
// 1. STRING APIs
// ============================================
echo "1. STRING APIs:\n";
echo "---------------\n";

$text = "Hello World";
echo "Original: $text\n";
echo "strlen(): " . strlen($text) . "\n";
echo "strtoupper(): " . strtoupper($text) . "\n";
echo "strtolower(): " . strtolower($text) . "\n";
echo "str_replace(): " . str_replace("World", "PHP", $text) . "\n";
echo "substr(): " . substr($text, 0, 5) . "\n";
echo "strpos(): " . strpos($text, "World") . "\n";
echo "explode(): " . print_r(explode(" ", $text), true) . "\n";
echo "trim(): '" . trim("  spaces  ") . "'\n";
echo "str_repeat(): " . str_repeat("*", 5) . "\n";
echo "str_pad(): " . str_pad("PHP", 10, "-", STR_PAD_BOTH) . "\n\n";

// ============================================
// 2. ARRAY APIs
// ============================================
echo "2. ARRAY APIs:\n";
echo "---------------\n";

$numbers = [1, 2, 3, 4, 5];
$fruits = ["apple", "banana", "orange"];

echo "count(): " . count($numbers) . "\n";
echo "array_push(): ";
array_push($fruits, "mango");
print_r($fruits);

echo "array_pop(): " . array_pop($fruits) . "\n";
echo "array_merge(): ";
print_r(array_merge($numbers, [6, 7, 8]));

echo "array_slice(): ";
print_r(array_slice($numbers, 1, 3));

echo "array_sum(): " . array_sum($numbers) . "\n";
echo "array_reverse(): ";
print_r(array_reverse($numbers));

echo "in_array(): " . (in_array(3, $numbers) ? "true" : "false") . "\n";
echo "array_search(): " . array_search("banana", $fruits) . "\n";
echo "array_unique(): ";
print_r(array_unique([1, 2, 2, 3, 3, 4]));

echo "array_filter(): ";
print_r(array_filter($numbers, fn($n) => $n > 2));

echo "array_map(): ";
print_r(array_map(fn($n) => $n * 2, $numbers));

echo "\n";

// ============================================
// 3. FILE SYSTEM APIs
// ============================================
echo "3. FILE SYSTEM APIs:\n";
echo "--------------------\n";

$filename = "test_file.txt";
$content = "This is a test file created by PHP.";

// Write to file
file_put_contents($filename, $content);
echo "file_put_contents(): File created\n";

// Read from file
echo "file_get_contents(): " . file_get_contents($filename) . "\n";

// Check if file exists
echo "file_exists(): " . (file_exists($filename) ? "true" : "false") . "\n";

// Get file size
echo "filesize(): " . filesize($filename) . " bytes\n";

// Check if is file
echo "is_file(): " . (is_file($filename) ? "true" : "false") . "\n";

// Check if is directory
echo "is_dir(): " . (is_dir(".") ? "true" : "false") . "\n";

// Delete file
unlink($filename);
echo "unlink(): File deleted\n\n";

// ============================================
// 4. DATE & TIME APIs
// ============================================
echo "4. DATE & TIME APIs:\n";
echo "--------------------\n";

echo "date(): " . date("Y-m-d H:i:s") . "\n";
echo "time(): " . time() . "\n";
echo "strtotime(): " . strtotime("next Monday") . "\n";
echo "date_create(): " . date_create("2025-11-18")->format("Y-m-d") . "\n";
echo "date_diff(): ";
$date1 = date_create("2025-01-01");
$date2 = date_create("2025-11-18");
$diff = date_diff($date1, $date2);
echo $diff->format("%a days") . "\n\n";

// ============================================
// 5. JSON APIs
// ============================================
echo "5. JSON APIs:\n";
echo "-------------\n";

$data = [
    "name" => "John Doe",
    "age" => 30,
    "city" => "New York"
];

$json = json_encode($data);
echo "json_encode(): $json\n";

$decoded = json_decode($json, true);
echo "json_decode(): ";
print_r($decoded);
echo "\n";

// ============================================
// 6. MATH APIs
// ============================================
echo "6. MATH APIs:\n";
echo "-------------\n";

echo "abs(): " . abs(-10) . "\n";
echo "ceil(): " . ceil(4.3) . "\n";
echo "floor(): " . floor(4.7) . "\n";
echo "round(): " . round(4.5) . "\n";
echo "max(): " . max(1, 5, 3, 9, 2) . "\n";
echo "min(): " . min(1, 5, 3, 9, 2) . "\n";
echo "pow(): " . pow(2, 3) . "\n";
echo "sqrt(): " . sqrt(16) . "\n";
echo "rand(): " . rand(1, 100) . "\n";
echo "pi(): " . pi() . "\n\n";

// ============================================
// 7. VARIABLE HANDLING APIs
// ============================================
echo "7. VARIABLE HANDLING APIs:\n";
echo "--------------------------\n";

$var = "Hello";
echo "isset(): " . (isset($var) ? "true" : "false") . "\n";
echo "empty(): " . (empty($var) ? "true" : "false") . "\n";
echo "is_string(): " . (is_string($var) ? "true" : "false") . "\n";
echo "is_int(): " . (is_int(123) ? "true" : "false") . "\n";
echo "is_array(): " . (is_array([1, 2, 3]) ? "true" : "false") . "\n";
echo "is_null(): " . (is_null(null) ? "true" : "false") . "\n";
echo "gettype(): " . gettype($var) . "\n";
echo "var_dump(): ";
var_dump($var);
echo "\n";

// ============================================
// 8. REGULAR EXPRESSION APIs
// ============================================
echo "8. REGULAR EXPRESSION APIs:\n";
echo "---------------------------\n";

$pattern = "/[0-9]+/";
$subject = "There are 123 apples";

echo "preg_match(): " . preg_match($pattern, $subject, $matches) . "\n";
echo "Matches: " . print_r($matches, true) . "\n";

echo "preg_replace(): " . preg_replace($pattern, "XXX", $subject) . "\n";

echo "preg_split(): ";
print_r(preg_split("/\s+/", "Hello World PHP"));
echo "\n";

// ============================================
// 9. URL & HTTP APIs
// ============================================
echo "9. URL & HTTP APIs:\n";
echo "-------------------\n";

$url = "https://example.com/page?name=John&age=30";
echo "parse_url(): ";
print_r(parse_url($url));

echo "urlencode(): " . urlencode("Hello World!") . "\n";
echo "urldecode(): " . urldecode("Hello+World%21") . "\n";

echo "http_build_query(): " . http_build_query(["name" => "John", "age" => 30]) . "\n\n";

// ============================================
// 10. HASH & ENCRYPTION APIs
// ============================================
echo "10. HASH & ENCRYPTION APIs:\n";
echo "---------------------------\n";

$password = "mypassword";
echo "md5(): " . md5($password) . "\n";
echo "sha1(): " . sha1($password) . "\n";
echo "hash('sha256'): " . hash('sha256', $password) . "\n";
echo "password_hash(): " . password_hash($password, PASSWORD_DEFAULT) . "\n";
echo "base64_encode(): " . base64_encode($password) . "\n";
echo "base64_decode(): " . base64_decode(base64_encode($password)) . "\n\n";

// ============================================
// 11. SESSION APIs
// ============================================
echo "11. SESSION APIs:\n";
echo "-----------------\n";

// Note: Sessions require headers not sent
echo "session_start() - Starts a session\n";
echo "session_id() - Gets/sets session ID\n";
echo "\$_SESSION['key'] = 'value' - Set session variable\n";
echo "session_destroy() - Destroys session\n";
echo "session_unset() - Unsets all session variables\n\n";

// ============================================
// 12. COOKIE APIs
// ============================================
echo "12. COOKIE APIs:\n";
echo "----------------\n";

echo "setcookie() - Sets a cookie\n";
echo "\$_COOKIE['name'] - Gets cookie value\n";
echo "Example: setcookie('user', 'John', time() + 3600)\n\n";

// ============================================
// 13. ERROR HANDLING APIs
// ============================================
echo "13. ERROR HANDLING APIs:\n";
echo "------------------------\n";

echo "error_reporting() - Sets error reporting level\n";
echo "set_error_handler() - Sets custom error handler\n";
echo "trigger_error() - Triggers user error\n";
echo "try/catch - Exception handling\n\n";

// ============================================
// 14. DATABASE APIs (MySQLi)
// ============================================
echo "14. DATABASE APIs (MySQLi):\n";
echo "---------------------------\n";

echo "mysqli_connect() - Connect to database\n";
echo "mysqli_query() - Execute query\n";
echo "mysqli_fetch_assoc() - Fetch result as associative array\n";
echo "mysqli_close() - Close connection\n";
echo "mysqli_real_escape_string() - Escape special characters\n\n";

// ============================================
// 15. FILTER & VALIDATION APIs
// ============================================
echo "15. FILTER & VALIDATION APIs:\n";
echo "-----------------------------\n";

$email = "test@example.com";
echo "filter_var(FILTER_VALIDATE_EMAIL): " . 
     (filter_var($email, FILTER_VALIDATE_EMAIL) ? "Valid" : "Invalid") . "\n";

$url = "https://example.com";
echo "filter_var(FILTER_VALIDATE_URL): " . 
     (filter_var($url, FILTER_VALIDATE_URL) ? "Valid" : "Invalid") . "\n";

$ip = "192.168.1.1";
echo "filter_var(FILTER_VALIDATE_IP): " . 
     (filter_var($ip, FILTER_VALIDATE_IP) ? "Valid" : "Invalid") . "\n\n";

echo "=== END OF EXAMPLES ===\n";
?>
