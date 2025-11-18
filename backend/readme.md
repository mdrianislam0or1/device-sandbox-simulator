# 🔧 Device Sandbox Simulator - Backend API

<div align="center">

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-Latest-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)
![REST API](https://img.shields.io/badge/REST-API-009688?style=for-the-badge&logo=fastapi&logoColor=white)

**A robust RESTful API backend for the Device Sandbox Simulator built with pure PHP and MySQL**

[API Documentation](https://documenter.getpostman.com/view/49925411/2sB3Wwrxu8) • [Frontend Repository](https://github.com/mdrianislam0or1/device-sandbox-simulator-fe) • [Live Demo](https://device-sandbox-simulator-fe.vercel.app/)

</div>

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Prerequisites](#-prerequisites)
- [Installation & Setup](#-installation--setup)
- [Project Structure](#-project-structure)
- [API Endpoints](#-api-endpoints)
- [Database Schema](#-database-schema)
- [Usage Examples](#-usage-examples)
- [Development Guide](#-development-guide)
- [Troubleshooting](#-troubleshooting)
- [Contributing](#-contributing)
- [License](#-license)

---

## 🌟 Overview

The Device Sandbox Simulator Backend is a lightweight, high-performance RESTful API built with **pure PHP** (no frameworks) and **MySQL**. It provides comprehensive device and preset management for smart home simulation, featuring a clean MVC architecture and robust error handling.

### Why This Backend?

- **🚀 Pure PHP**: No framework overhead, maximum performance
- **🏗️ Clean Architecture**: MVC pattern with separation of concerns
- **🔒 Secure**: PDO prepared statements, input validation, and sanitization
- **📊 RESTful**: Standard HTTP methods and JSON responses
- **🎯 CORS Enabled**: Ready for frontend integration
- **📝 Well Documented**: Comprehensive API documentation via Postman

### Key Highlights

```
✨ RESTful API with JSON responses
🔐 Secure database operations with PDO
🎛️ Device management (Light & Fan controllers)
💾 Preset system for quick configurations
🌐 CORS-enabled for cross-origin requests
📈 Scalable MVC architecture
🛡️ Input validation and error handling
```

---

## ✨ Features

### Device Management

- **CRUD Operations**: Create, Read, Update, Delete devices
- **Device Types**: Support for Light and Fan devices
- **Real-time Control**: Instant state updates
- **Position Tracking**: Store device canvas positions
- **Settings Storage**: JSON-based flexible settings

### Preset System

- **Save Configurations**: Store multiple device states
- **Quick Load**: Instant preset application
- **Description Support**: Add context to presets
- **Unique Names**: Prevent duplicate presets
- **Bulk Operations**: Manage multiple devices at once

### API Features

- **RESTful Design**: Standard HTTP methods
- **JSON Responses**: Consistent data format
- **Error Handling**: Comprehensive error messages
- **CORS Support**: Cross-origin resource sharing
- **Validation**: Input validation and sanitization
- **Database Connection Pooling**: Efficient connections

---

## 🛠️ Tech Stack

### Core Technologies

| Technology | Version  | Purpose                 |
| ---------- | -------- | ----------------------- |
| **PHP**    | 7.4+     | Server-side scripting   |
| **MySQL**  | 8.0+     | Database management     |
| **XAMPP**  | Latest   | Development environment |
| **PDO**    | Built-in | Database abstraction    |
| **Apache** | 2.4+     | Web server              |

### Architecture Pattern

```
┌─────────────────────────────────────┐
│         REST API Client             │
└──────────────┬──────────────────────┘
               │ HTTP/JSON
┌──────────────▼──────────────────────┐
│         index.php (Router)          │
└──────────────┬──────────────────────┘
               │
        ┌──────┴──────┐
        │             │
┌───────▼──────┐ ┌───▼────────────┐
│ Controllers  │ │  Controllers   │
│  (Device)    │ │  (Preset)      │
└───────┬──────┘ └───┬────────────┘
        │            │
┌───────▼──────┐ ┌───▼────────────┐
│  Services    │ │   Services     │
│  (Business)  │ │   (Business)   │
└───────┬──────┘ └───┬────────────┘
        │            │
        └──────┬─────┘
               │
┌──────────────▼──────────────────────┐
│         Models (Database)           │
└──────────────┬──────────────────────┘
               │
┌──────────────▼──────────────────────┐
│         MySQL Database              │
└─────────────────────────────────────┘
```

---

## 📦 Prerequisites

Before you begin, ensure you have the following installed on your Ubuntu 22.04 system:

### System Requirements

```bash
# Check PHP version
php -v  # Should be 7.4 or higher

# Check MySQL version
mysql --version  # Should be 8.0 or higher
```

### Required Software

- **XAMPP for Linux**: Download from [Apache Friends](https://www.apachefriends.org/download.html)
- **Git**: For cloning the repository
- **Postman** (Optional): For API testing

---

## 🚀 Installation & Setup

### Step 1: Install XAMPP

```bash
# Download XAMPP installer (replace version as needed)
wget https://sourceforge.net/projects/xampp/files/XAMPP%20Linux/8.2.12/xampp-linux-x64-8.2.12-0-installer.run

# Make installer executable
chmod +x xampp-linux-x64-8.2.12-0-installer.run

# Run installer with sudo
sudo ./xampp-linux-x64-8.2.12-0-installer.run
```

### Step 2: Clone the Repository

```bash
# Navigate to XAMPP htdocs directory
cd /opt/lampp/htdocs

# Clone the backend repository
sudo git clone https://github.com/mdrianislam0or1/device-sandbox-simulator-be.git device-simulator-backend

# Set proper permissions
sudo chmod -R 755 device-simulator-backend
sudo chown -R $USER:$USER device-simulator-backend
```

### Step 3: Start XAMPP Services

```bash
# Start XAMPP (Apache + MySQL)
sudo /opt/lampp/lampp start

# Expected output:
# Starting XAMPP for Linux...
# XAMPP: Starting Apache...ok.
# XAMPP: Starting MySQL...ok.
```

**Verify Services:**

- Apache: http://localhost
- phpMyAdmin: http://localhost/phpmyadmin

### Step 4: Create Database

#### Option A: Using phpMyAdmin (Recommended)

1. Open http://localhost/phpmyadmin
2. Click "SQL" tab
3. Copy and paste the contents of `database/schema.sql`
4. Click "Go" to execute

#### Option B: Using MySQL CLI

```bash
# Access MySQL via XAMPP
sudo /opt/lampp/bin/mysql -u root -p

# Run the schema file
source /opt/lampp/htdocs/device-simulator-backend/database/schema.sql

# Exit MySQL
exit;
```

### Step 5: Configure Database Connection

Edit `config/database.php`:

```php
<?php
function get_db_connection() {
    $host = "localhost";
    $db_name = "device_simulator";
    $username = "root";
    $password = "";  // Change if you set a MySQL password

    try {
        $conn = new PDO(
            "mysql:host=$host;dbname=$db_name;charset=utf8mb4",
            $username,
            $password
        );

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $conn;
    } catch(PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        return null;
    }
}
?>
```

### Step 6: Test the API

```bash
# Test API endpoint
curl http://localhost/device-simulator-backend/index.php

# Or open in browser:
# http://localhost/device-simulator-backend/index.php
```

**Expected Response:**

```json
{
  "success": true,
  "message": "API is running",
  "data": {
    "message": "Device Simulator API",
    "version": "1.0.0",
    "endpoints": {...}
  }
}
```

---

## 📁 Project Structure

```
device-simulator-backend/
│
├── 📂 config/
│   └── database.php              # Database connection
│
├── 📂 controllers/
│   ├── device_controller.php     # Device request handlers
│   └── preset_controller.php     # Preset request handlers
│
├── 📂 services/
│   ├── device_service.php        # Device business logic
│   └── preset_service.php        # Preset business logic
│
├── 📂 models/
│   ├── device_model.php          # Device database operations
│   └── preset_model.php          # Preset database operations
│
├── 📂 utils/
│   ├── response.php              # JSON response helpers
│   └── validation.php            # Input validation
│
├── 📂 database/
│   └── schema.sql                # Database schema & seed data
│
├── 📄 index.php                  # Main API router
├── 📄 .htaccess                  # Apache configuration
└── 📄 README.md                  # This file
```

## 🌐 API Endpoints

### Base URL

```
http://localhost/device-simulator-backend/index.php
```

### 🎛️ Device Endpoints

#### Get All Devices

```http
GET /index.php?resource=devices
```

**Response:**

```json
{
  "success": true,
  "message": "Devices retrieved successfully",
  "data": [
    {
      "id": 1,
      "type": "light",
      "name": "Living Room Light",
      "position_x": 300,
      "position_y": 200,
      "settings": {
        "power": true,
        "brightness": 75,
        "temperature": "warm"
      },
      "created_at": "2025-11-19 10:30:00",
      "updated_at": "2025-11-19 10:30:00"
    }
  ]
}
```

#### Get Single Device

```http
GET /index.php?resource=devices&id=1
```

#### Create Device

```http
POST /index.php?resource=devices
Content-Type: application/json

{
  "type": "light",
  "name": "Bedroom Light",
  "position_x": 400,
  "position_y": 250,
  "settings": {
    "power": true,
    "brightness": 50,
    "temperature": "neutral"
  }
}
```

#### Update Device

```http
PUT /index.php?resource=devices&id=1
Content-Type: application/json

{
  "settings": {
    "power": true,
    "brightness": 80,
    "temperature": "cool"
  },
  "position_x": 350,
  "position_y": 220
}
```

#### Delete Device

```http
DELETE /index.php?resource=devices&id=1
```

### 💾 Preset Endpoints

#### Get All Presets

```http
GET /index.php?resource=presets
```

**Response:**

```json
{
  "success": true,
  "message": "Presets retrieved successfully",
  "data": [
    {
      "id": 1,
      "name": "Evening Mode",
      "description": "Comfortable evening ambiance",
      "devices": [
        {
          "type": "light",
          "name": "Living Room",
          "settings": {
            "power": true,
            "brightness": 50,
            "temperature": "warm"
          },
          "position": { "x": 300, "y": 200 }
        }
      ],
      "created_at": "2025-11-19 10:30:00",
      "updated_at": "2025-11-19 10:30:00"
    }
  ]
}
```

#### Get Single Preset

```http
GET /index.php?resource=presets&id=1
```

#### Create Preset

```http
POST /index.php?resource=presets
Content-Type: application/json

{
  "name": "Movie Night",
  "description": "Perfect for watching movies",
  "devices": [
    {
      "type": "light",
      "name": "Living Room",
      "settings": {
        "power": true,
        "brightness": 20,
        "temperature": "warm"
      },
      "position": {"x": 300, "y": 200}
    }
  ]
}
```

#### Update Preset

```http
PUT /index.php?resource=presets&id=1
Content-Type: application/json

{
  "name": "Updated Evening Mode",
  "description": "New description",
  "devices": [...]
}
```

#### Delete Preset

```http
DELETE /index.php?resource=presets&id=1
```

---

## 🗄️ Database Schema

### Devices Table

```sql
CREATE TABLE devices (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type ENUM('light', 'fan') NOT NULL,
    name VARCHAR(100) NOT NULL,
    position_x INT DEFAULT 0,
    position_y INT DEFAULT 0,
    settings JSON NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_type (type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Fields:**

- `id`: Unique device identifier
- `type`: Device type (light or fan)
- `name`: Device display name
- `position_x`: Canvas X coordinate
- `position_y`: Canvas Y coordinate
- `settings`: JSON object with device-specific settings
- `created_at`: Creation timestamp
- `updated_at`: Last update timestamp

### Presets Table

```sql
CREATE TABLE presets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    devices JSON NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Fields:**

- `id`: Unique preset identifier
- `name`: Unique preset name
- `description`: Optional description
- `devices`: JSON array of device configurations
- `created_at`: Creation timestamp
- `updated_at`: Last update timestamp

---

## 💻 Usage Examples

### Using cURL

#### Get All Devices

```bash
curl -X GET "http://localhost/device-simulator-backend/index.php?resource=devices"
```

#### Create a Light Device

```bash
curl -X POST "http://localhost/device-simulator-backend/index.php?resource=devices" \
  -H "Content-Type: application/json" \
  -d '{
    "type": "light",
    "name": "Kitchen Light",
    "position_x": 500,
    "position_y": 300,
    "settings": {
      "power": true,
      "brightness": 70,
      "temperature": "cool"
    }
  }'
```

#### Update Device

```bash
curl -X PUT "http://localhost/device-simulator-backend/index.php?resource=devices&id=1" \
  -H "Content-Type: application/json" \
  -d '{
    "settings": {
      "power": false,
      "brightness": 0,
      "temperature": "warm"
    },
    "position_x": 400,
    "position_y": 250
  }'
```

#### Delete Device

```bash
curl -X DELETE "http://localhost/device-simulator-backend/index.php?resource=devices&id=1"
```

### Using Postman

Import the API collection from:
**[Postman Documentation](https://documenter.getpostman.com/view/49925411/2sB3Wwrxu8)**

---

## 🔧 Development Guide

### Starting Development Server

```bash
# Start XAMPP services
sudo /opt/lampp/lampp start

# View Apache error logs
sudo tail -f /opt/lampp/logs/error_log

# View PHP error logs
sudo tail -f /opt/lampp/logs/php_error_log
```

### Stopping Development Server

```bash
# Stop all XAMPP services
sudo /opt/lampp/lampp stop

# Stop only Apache
sudo /opt/lampp/lampp stopapache

# Stop only MySQL
sudo /opt/lampp/lampp stopmysql
```

### Testing API

```bash
# Check if API is running
curl http://localhost/device-simulator-backend/index.php

# Test with verbose output
curl -v http://localhost/device-simulator-backend/index.php?resource=devices

# Test POST request
curl -X POST http://localhost/device-simulator-backend/index.php?resource=devices \
  -H "Content-Type: application/json" \
  -d '{"type":"light","name":"Test","position_x":0,"position_y":0,"settings":{"power":true,"brightness":50,"temperature":"warm"}}'
```

### Debugging

Enable error reporting in `index.php`:

```php
error_reporting(E_ALL);
ini_set('display_errors', 1);  // Change from 0 to 1
ini_set('log_errors', 1);
```

### Database Management

```bash
# Access MySQL CLI
sudo /opt/lampp/bin/mysql -u root -p

# Common commands:
USE device_simulator;
SHOW TABLES;
DESCRIBE devices;
SELECT * FROM devices;
SELECT * FROM presets;

# Reset database
DROP DATABASE device_simulator;
CREATE DATABASE device_simulator;
SOURCE /path/to/schema.sql;
```

---

## 🐛 Troubleshooting

### Common Issues & Solutions

#### 1. Cannot Connect to Database

**Error:** `Database Error: Connection failed`

**Solutions:**

```bash
# Check if MySQL is running
sudo /opt/lampp/lampp status

# Restart MySQL
sudo /opt/lampp/lampp reloadmysql

# Check MySQL error log
sudo tail -f /opt/lampp/logs/mysql_error.log
```

#### 2. Permission Denied

**Error:** `Permission denied: /opt/lampp/htdocs`

**Solution:**

```bash
# Fix ownership
sudo chown -R $USER:$USER /opt/lampp/htdocs/device-simulator-backend

# Fix permissions
sudo chmod -R 755 /opt/lampp/htdocs/device-simulator-backend
```

#### 3. 404 Not Found

**Error:** `404 Not Found`

**Solutions:**

- Verify XAMPP is running: `sudo /opt/lampp/lampp status`
- Check file path: `/opt/lampp/htdocs/device-simulator-backend/index.php`
- Verify Apache is listening on port 80: `sudo netstat -tlnp | grep :80`

#### 4. CORS Errors

**Error:** `Access-Control-Allow-Origin header`

**Solution:**
Already configured in `index.php`. If issues persist:

```php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
```

#### 5. JSON Parse Error

**Error:** `Invalid JSON in request body`

**Solution:**

- Ensure Content-Type header: `Content-Type: application/json`
- Validate JSON format using [JSONLint](https://jsonlint.com/)
- Check for trailing commas in JSON

#### 6. Port 80 Already in Use

**Error:** `Port 80 is already in use`

**Solution:**

```bash
# Find process using port 80
sudo lsof -i :80

# Kill the process (if safe)
sudo kill -9 <PID>

# Or change XAMPP Apache port in:
# /opt/lampp/etc/httpd.conf
```

---

## 📊 Performance Optimization

### Database Indexing

```sql
-- Already created in schema.sql
CREATE INDEX idx_type ON devices(type);
CREATE INDEX idx_created_at ON devices(created_at);
CREATE INDEX idx_name ON presets(name);
```

### Caching Strategies

```php
// Example: Add basic caching
$cache_file = 'cache/devices.json';
$cache_time = 300; // 5 minutes

if (file_exists($cache_file) && (time() - filemtime($cache_file) < $cache_time)) {
    $devices = json_decode(file_get_contents($cache_file), true);
} else {
    $devices = get_all_devices();
    file_put_contents($cache_file, json_encode($devices));
}
```

---

## 🔒 Security Best Practices

### 1. Input Validation

```php
// Always validate and sanitize input
function validate_device_input($data) {
    $data['name'] = sanitize_string($data['name']);
    $data['type'] = in_array($data['type'], ['light', 'fan']) ? $data['type'] : 'light';
    return $data;
}
```

### 2. Prepared Statements

```php
// Use PDO prepared statements (already implemented)
$stmt = $conn->prepare("SELECT * FROM devices WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
```

### 3. Error Handling

```php
// Don't expose sensitive info in production
error_reporting(E_ALL);
ini_set('display_errors', 0);  // Production
ini_set('log_errors', 1);
```

---

## 📚 Additional Resources

### Documentation

- **API Documentation**: [Postman Collection](https://documenter.getpostman.com/view/49925411/2sB3Wwrxu8)
- **Video Tutorial**: [YouTube](https://youtu.be/X3tND2GWQMw)
- **Project Docs**: [Google Drive](https://drive.google.com/file/d/1PjJR1cgfZQJHQF9XFy7yn9DcEU0uUCjM/view?usp=sharing)

### Repositories

- **Frontend**: [GitHub](https://github.com/mdrianislam0or1/device-sandbox-simulator-fe)
- **Backend**: [GitHub](https://github.com/mdrianislam0or1/device-sandbox-simulator-be)
- **Live Demo**: [Vercel](https://device-sandbox-simulator-fe.vercel.app/)

---

## 🤝 Contributing

Contributions are welcome! Follow these steps:

1. **Fork the Repository**

```bash
git clone https://github.com/mdrianislam0or1/device-sandbox-simulator-be.git
```

2. **Create Feature Branch**

```bash
git checkout -b feature/amazing-feature
```

3. **Make Changes**

- Follow existing code style
- Add comments for complex logic
- Update documentation

4. **Test Thoroughly**

```bash
# Test all endpoints
curl http://localhost/device-simulator-backend/index.php?resource=devices
```

5. **Commit Changes**

```bash
git commit -m "feat: add amazing feature"
```

6. **Push & Create PR**

```bash
git push origin feature/amazing-feature
```

---

## 📄 License

This project is licensed under the **MIT License**.

```
MIT License - Copyright (c) 2025 Md Rian Islam
```

---

## 👨‍💻 Author

<div align="center">

**Md Rian Islam**

[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/mdrianislam0or1)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/mdrianislam0or1)

</div>

---

## 🙏 Acknowledgments

- PHP community for excellent documentation
- XAMPP team for the development environment
- MySQL for reliable database management
- Postman for API testing tools

---

## 📞 Support

Need help? Reach out!

- 📧 **GitHub Issues**: [Report Issue](https://github.com/mdrianislam0or1/device-sandbox-simulator-be/issues)
- 📺 **Video Guide**: [YouTube Tutorial](https://youtu.be/X3tND2GWQMw)
- 📖 **Documentation**: [Google Drive](https://drive.google.com/file/d/1PjJR1cgfZQJHQF9XFy7yn9DcEU0uUCjM/view?usp=sharing)

---

<div align="center">

### ⭐ Star this repository if you find it helpful!

**Made with ❤️ using Pure PHP & MySQL**

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4.svg)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1.svg)
![Status](https://img.shields.io/badge/status-active-success.svg)

**Backend for [Device Sandbox Simulator](https://device-sandbox-simulator-fe.vercel.app/)**

</div>
