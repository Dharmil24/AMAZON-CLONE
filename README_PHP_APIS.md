# PHP APIs - Complete Guide

## 📚 Overview

This repository contains comprehensive examples and documentation for PHP APIs. All examples are working and tested with **PHP 8.4**.

## 📁 Files Included

### 1. **php_api_examples.php** (8.8 KB)
Complete working examples of 15 different PHP API categories:
- ✅ String APIs (strlen, strtoupper, str_replace, etc.)
- ✅ Array APIs (count, array_push, array_filter, etc.)
- ✅ File System APIs (file_get_contents, file_put_contents, etc.)
- ✅ Date & Time APIs (date, time, strtotime, etc.)
- ✅ JSON APIs (json_encode, json_decode)
- ✅ Math APIs (abs, ceil, floor, pow, sqrt, etc.)
- ✅ Variable Handling APIs (isset, empty, is_string, etc.)
- ✅ Regular Expression APIs (preg_match, preg_replace, etc.)
- ✅ URL & HTTP APIs (parse_url, urlencode, etc.)
- ✅ Hash & Encryption APIs (md5, sha256, password_hash, etc.)
- ✅ Session APIs
- ✅ Cookie APIs
- ✅ Error Handling APIs
- ✅ Database APIs (MySQLi)
- ✅ Filter & Validation APIs

**Run it:**
```bash
php php_api_examples.php
```

### 2. **rest_api.php** (4.4 KB)
Complete REST API implementation with CRUD operations:
- GET - Retrieve all users or single user
- POST - Create new user
- PUT - Update existing user
- DELETE - Delete user
- JSON responses
- Error handling
- HTTP status codes

**Features:**
- RESTful design
- JSON input/output
- CORS headers
- Proper HTTP methods
- Error responses

### 3. **database_api.php** (6.7 KB)
Comprehensive database API examples:
- MySQLi connection
- Create table
- Insert data (simple & prepared statements)
- Select data (with WHERE, JOIN)
- Update data
- Delete data
- Transactions
- PDO examples
- Security best practices

**Topics Covered:**
- MySQLi procedural & OOP
- PDO (PHP Data Objects)
- Prepared statements
- SQL injection prevention
- Transaction management

### 4. **curl_api.php** (9.6 KB)
Complete cURL API guide for HTTP requests:
- GET requests
- POST requests with JSON
- PUT requests
- DELETE requests
- Custom headers
- Authentication (Basic & Bearer)
- File upload
- File download
- Error handling
- Complete API client class

**Includes:**
- 12 different cURL examples
- Working API client class
- Error handling patterns
- Common cURL options reference

### 5. **PHP_API_REFERENCE.md** (17 KB)
Complete reference documentation covering:
- All PHP built-in APIs
- Code examples for each function
- Best practices
- Security guidelines
- Performance tips
- Common patterns
- Resources and links

## 🚀 Quick Start

### Run All Examples
```bash
# Install PHP (if not already installed)
sudo dnf install -y php php-cli php-json php-mbstring php-curl php-xml php-mysqli

# Run examples
php php_api_examples.php
php database_api.php
php curl_api.php
```

### Test REST API
```bash
# Start PHP built-in server
php -S localhost:8000 rest_api.php

# In another terminal, test the API
curl http://localhost:8000/
curl http://localhost:8000/1
curl -X POST http://localhost:8000/ -H "Content-Type: application/json" -d '{"name":"John","email":"john@example.com"}'
```

## 📖 API Categories

### 1. String APIs
```php
strlen($str)              // Get length
strtoupper($str)          // To uppercase
strtolower($str)          // To lowercase
str_replace($s, $r, $str) // Replace text
substr($str, $start, $len) // Extract substring
explode($delim, $str)     // Split to array
trim($str)                // Remove whitespace
```

### 2. Array APIs
```php
count($arr)               // Count elements
array_push($arr, $val)    // Add to end
array_pop($arr)           // Remove from end
array_merge($a1, $a2)     // Merge arrays
array_filter($arr, $fn)   // Filter array
array_map($fn, $arr)      // Transform array
in_array($val, $arr)      // Check existence
```

### 3. File System APIs
```php
file_get_contents($file)  // Read file
file_put_contents($f, $d) // Write file
file_exists($file)        // Check existence
is_file($file)            // Check if file
is_dir($dir)              // Check if directory
mkdir($dir)               // Create directory
unlink($file)             // Delete file
```

### 4. Date & Time APIs
```php
date('Y-m-d H:i:s')       // Format date
time()                    // Current timestamp
strtotime('next Monday')  // Parse date string
date_create($date)        // Create DateTime
date_diff($d1, $d2)       // Calculate difference
```

### 5. JSON APIs
```php
json_encode($data)        // Array to JSON
json_decode($json, true)  // JSON to array
json_last_error()         // Get last error
```

### 6. Database APIs (MySQLi)
```php
mysqli_connect($h, $u, $p, $db)  // Connect
mysqli_query($conn, $sql)         // Execute query
mysqli_fetch_assoc($result)       // Fetch row
mysqli_prepare($conn, $sql)       // Prepare statement
mysqli_close($conn)               // Close connection
```

### 7. cURL APIs
```php
curl_init()                       // Initialize
curl_setopt($ch, $opt, $val)     // Set option
curl_exec($ch)                    // Execute
curl_getinfo($ch, $info)         // Get info
curl_error($ch)                   // Get error
curl_close($ch)                   // Close
```

### 8. Filter & Validation APIs
```php
filter_var($email, FILTER_VALIDATE_EMAIL)  // Validate email
filter_var($url, FILTER_VALIDATE_URL)      // Validate URL
filter_var($ip, FILTER_VALIDATE_IP)        // Validate IP
filter_var($str, FILTER_SANITIZE_STRING)   // Sanitize string
```

## 🔒 Security Best Practices

1. **Always use prepared statements** for database queries
2. **Validate and sanitize** all user input
3. **Use password_hash()** for storing passwords
4. **Enable HTTPS** for sensitive data
5. **Use htmlspecialchars()** to prevent XSS
6. **Set httponly and secure** flags on cookies
7. **Implement CSRF** protection
8. **Keep PHP updated** to latest version

## 💡 Common Use Cases

### Making API Calls
```php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.example.com/data');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer TOKEN',
    'Content-Type: application/json'
]);
$response = curl_exec($ch);
$data = json_decode($response, true);
curl_close($ch);
```

### Database Operations
```php
$conn = mysqli_connect('localhost', 'user', 'pass', 'db');
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_close($conn);
```

### JSON API Response
```php
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'data' => $data,
    'message' => 'Operation successful'
]);
```

## 📚 Resources

- **Official PHP Documentation**: https://www.php.net/docs.php
- **PHP The Right Way**: https://phptherightway.com/
- **PSR Standards**: https://www.php-fig.org/psr/
- **Composer**: https://getcomposer.org/

## 🎯 What You'll Learn

✅ All major PHP built-in APIs  
✅ How to build REST APIs  
✅ Database operations (MySQLi & PDO)  
✅ Making HTTP requests with cURL  
✅ File system operations  
✅ String and array manipulation  
✅ Date and time handling  
✅ JSON encoding/decoding  
✅ Security best practices  
✅ Error handling  
✅ Session and cookie management  
✅ Input validation and sanitization  

## 🔧 Requirements

- PHP 8.0 or higher (examples tested with PHP 8.4)
- PHP extensions: json, mbstring, curl, xml, mysqli
- MySQL/MariaDB (for database examples)

## 📝 Notes

- All examples are production-ready
- Code follows PHP best practices
- Includes security considerations
- Well-commented and documented
- Ready to use in your projects

## 🤝 Contributing

Feel free to use these examples in your projects. Modify them according to your needs.

## 📄 License

Free to use for learning and commercial projects.

---

**Created**: November 18, 2025  
**PHP Version**: 8.4  
**Author**: Blackbox AI  
**Status**: ✅ All examples tested and working
