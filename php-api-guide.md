# PHP APIs - Comprehensive Guide

## 1. Built-in PHP APIs

### File System APIs
- `fopen()`, `fread()`, `fwrite()`, `fclose()`
- `file_get_contents()`, `file_put_contents()`
- `scandir()`, `glob()`
- `mkdir()`, `rmdir()`, `unlink()`

### Database APIs
- **MySQLi** - MySQL Improved Extension
- **PDO** - PHP Data Objects (supports multiple databases)
- **MongoDB** - NoSQL database driver

### HTTP/Network APIs
- `file_get_contents()` with HTTP wrapper
- **cURL** - Client URL Library
- `stream_context_create()` for HTTP requests
- `fsockopen()` for socket connections

### JSON APIs
- `json_encode()` - Convert PHP to JSON
- `json_decode()` - Convert JSON to PHP

### XML APIs
- **SimpleXML** - Simple XML parser
- **DOMDocument** - DOM XML parser
- **XMLReader/XMLWriter** - Stream-based XML

### Session & Cookie APIs
- `session_start()`, `$_SESSION`
- `setcookie()`, `$_COOKIE`

### Encryption/Security APIs
- `password_hash()`, `password_verify()`
- `openssl_*` functions
- `hash()`, `hash_hmac()`

## 2. Popular Third-Party PHP APIs

### REST API Frameworks
- **Laravel** - Full-featured framework with API support
- **Slim** - Micro-framework for APIs
- **Lumen** - Laravel's micro-framework
- **Symfony** - Enterprise framework

### API Clients
- **Guzzle** - HTTP client
- **Stripe API** - Payment processing
- **Twilio API** - SMS/Voice
- **SendGrid API** - Email service
- **AWS SDK** - Amazon Web Services
- **Google APIs** - Google services

## 3. Common API Types in PHP

### RESTful APIs
- GET, POST, PUT, DELETE operations
- JSON responses
- HTTP status codes

### SOAP APIs
- XML-based protocol
- WSDL definitions
- `SoapClient` and `SoapServer` classes

### GraphQL APIs
- Query language for APIs
- Libraries: webonyx/graphql-php

## 4. API Authentication Methods

- **API Keys** - Simple token-based
- **OAuth 2.0** - Industry standard
- **JWT** - JSON Web Tokens
- **Basic Auth** - Username/password
- **Bearer Tokens** - Token in header
