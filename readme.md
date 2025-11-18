# Device Sandbox Simulator

<div align="center">

![React](https://img.shields.io/badge/React-18+-61DAFB?style=for-the-badge&logo=react&logoColor=black)
![TypeScript](https://img.shields.io/badge/TypeScript-5.0+-3178C6?style=for-the-badge&logo=typescript&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

**A modern, full-stack smart device simulator with real-time control and visual feedback**

[🌐 Live Demo](https://device-sandbox-simulator-fe.vercel.app/) • [📖 API Docs](https://documenter.getpostman.com/view/49925411/2sB3Wwrxu8) • [📺 Video Tutorial](https://youtu.be/X3tND2GWQMw) • [📄 Documentation](https://drive.google.com/file/d/1PjJR1cgfZQJHQF9XFy7yn9DcEU0uUCjM/view?usp=sharing)

</div>

---

## Table of Contents

- [Overview](#-overview)
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Quick Start](#-quick-start)
  - [Frontend Setup](#frontend-setup)
  - [Backend Setup](#backend-setup)
- [Project Structure](#-project-structure)
- [API Endpoints](#-api-endpoints)
- [Usage Guide](#-usage-guide)
- [Contributing](#-contributing)
- [License](#-license)

---

## Overview

Device Sandbox Simulator is a full-stack web application for controlling and visualizing smart home devices. Built with React + TypeScript on the frontend and PHP + MySQL on the backend, it provides an intuitive interface for managing lights, fans, and custom device presets.

### Why This Project?

```
 Real-time device control with visual feedback
 Interactive drag-and-drop canvas interface
 Save and load custom device configurations
 Fully responsive design (mobile, tablet, desktop)
 High-performance architecture
 Secure RESTful API
```

### Architecture

```
┌─────────────────────────────────────┐
│   Frontend (React + TypeScript)     │
│   - Redux state management          │
│   - Interactive UI components       │
│   - Real-time visualizations        │
└──────────────┬──────────────────────┘
               │ REST API (JSON)
┌──────────────▼──────────────────────┐
│    Backend (PHP + MySQL)            │
│    - RESTful API                    │
│    - Device & Preset management     │
│    - Database operations            │
└─────────────────────────────────────┘
```

---

## Features

### 🎛️ Device Control

- **Light Controller**: Brightness (0-100%), color temperature (warm/cool), power toggle
- **Fan Controller**: Speed levels (Low/Medium/High), smooth speed adjustment
- **Real-time Updates**: Instant visual feedback on device changes

### 💾 Preset System

- Save custom device configurations
- Load presets with one click
- Manage multiple presets
- Persistent storage across sessions

### Interactive Canvas

- Drag-and-drop device positioning
- Visual device representations
- Real-time state synchronization
- Multi-device testing environment

### 📱 Responsive Design

- Mobile-first approach
- Touch-optimized controls
- Adaptive layouts for all screen sizes

---

## Tech Stack

### Frontend

| Technology    | Purpose                       |
| ------------- | ----------------------------- |
| React 18+     | UI framework                  |
| TypeScript    | Type safety                   |
| Redux Toolkit | State management              |
| Vite          | Build tool                    |
| Raw CSS       | Performance-optimized styling |

### Backend

| Technology | Purpose              |
| ---------- | -------------------- |
| PHP 7.4+   | Server-side logic    |
| MySQL 8.0+ | Database             |
| PDO        | Database abstraction |
| Apache     | Web server           |

---

## Quick Start

### Prerequisites

**Frontend:**

- Node.js 16+
- npm or yarn

**Backend:**

- XAMPP (for Linux/Windows)
- PHP 7.4+
- MySQL 8.0+

---

## Frontend Setup

### 1. Clone the Repository

```bash
git clone https://github.com/mdrianislam0or1/device-sandbox-simulator-fe.git
cd device-sandbox-simulator-fe
```

### 2. Install Dependencies

```bash
npm install
# or
yarn install
```

### 3. Configure Environment

Create `.env` file:

```env
VITE_API_URL=http://localhost/device-simulator-backend/index.php
```

### 4. Start Development Server

```bash
npm run dev
# or
yarn dev
```

Visit: **http://localhost:5173**

### 5. Build for Production

```bash
npm run build
npm run preview
```

---

## Backend Setup

### 1. Install XAMPP

**For Ubuntu 22.04:**

```bash
# Download XAMPP
wget https://sourceforge.net/projects/xampp/files/XAMPP%20Linux/8.2.12/xampp-linux-x64-8.2.12-0-installer.run

# Make executable
chmod +x xampp-linux-x64-8.2.12-0-installer.run

# Install
sudo ./xampp-linux-x64-8.2.12-0-installer.run
```

### 2. Clone Backend Repository

```bash
cd /opt/lampp/htdocs
sudo git clone https://github.com/mdrianislam0or1/device-sandbox-simulator-be.git device-simulator-backend

# Set permissions
sudo chmod -R 755 device-simulator-backend
sudo chown -R $USER:$USER device-simulator-backend
```

### 3. Start XAMPP

```bash
# Start services
sudo /opt/lampp/lampp start

# Stop services
sudo /opt/lampp/lampp stop
```

### 4. Setup Database

1. Open **phpMyAdmin**: http://localhost/phpmyadmin
2. Click **"SQL"** tab
3. Copy and paste contents from `database/schema.sql`
4. Click **"Go"** to execute

**Or via MySQL CLI:**

```bash
sudo /opt/lampp/bin/mysql -u root -p
source /opt/lampp/htdocs/device-simulator-backend/database/schema.sql
exit;
```

### 5. Configure Database Connection

Edit `config/database.php`:

```php
$host = "localhost";
$db_name = "device_simulator";
$username = "root";
$password = "";  // Change if you set MySQL password
```

### 6. Test API

```bash
# Test endpoint
curl http://localhost/device-simulator-backend/index.php

# Or open in browser:
# http://localhost/device-simulator-backend/index.php?resource=devices
```

## 🤝 Contributing

Contributions are welcome! Here's how:

1. **Fork the repositories**

   - Frontend: https://github.com/mdrianislam0or1/device-sandbox-simulator-fe
   - Backend: https://github.com/mdrianislam0or1/device-sandbox-simulator-be

2. **Create feature branch**

   ```bash
   git checkout -b feature/amazing-feature
   ```

3. **Make changes**

   - Follow existing code style
   - Add tests if applicable
   - Update documentation

4. **Commit changes**

   ```bash
   git commit -m "feat: add amazing feature"
   ```

5. **Push and create PR**
   ```bash
   git push origin feature/amazing-feature
   ```

### Commit Convention

```
feat: new feature
fix: bug fix
docs: documentation
style: formatting
refactor: code restructuring
test: adding tests
chore: maintenance
```

---

## Resources

### Documentation

- **API Documentation**: [Postman Collection](https://documenter.getpostman.com/view/49925411/2sB3Wwrxu8)
- **Video Tutorial**: [YouTube](https://youtu.be/X3tND2GWQMw)
- **Project Documentation**: [Google Drive](https://drive.google.com/file/d/1PjJR1cgfZQJHQF9XFy7yn9DcEU0uUCjM/view?usp=sharing)

### Repositories

- **Frontend**: [GitHub Repository](https://github.com/mdrianislam0or1/device-sandbox-simulator-fe)
- **Backend**: [GitHub Repository](https://github.com/mdrianislam0or1/device-sandbox-simulator-be)

### Live Application

- **Production**: [Vercel Deployment](https://device-sandbox-simulator-fe.vercel.app/)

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
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/mdrianislam)

</div>

---

## 🙏 Acknowledgments

- React and Redux teams for excellent frameworks
- PHP and MySQL communities for robust backend tools
- XAMPP for seamless development environment
- Vercel for hosting and deployment
- Open source community for inspiration

---

## 📞 Support

Need help? We're here!

- **GitHub Issues**:
- [Frontend Issues](https://github.com/mdrianislam0or1/device-sandbox-simulator-fe/issues)
- [Backend Issues](https://github.com/mdrianislam0or1/device-sandbox-simulator-be/issues)
- **Tutorial**: [YouTube Guide](https://youtu.be/X3tND2GWQMw)
- **Documentation**: [Google Drive](https://drive.google.com/file/d/1PjJR1cgfZQJHQF9XFy7yn9DcEU0uUCjM/view?usp=sharing)
- **API Docs**: [Postman Collection](https://documenter.getpostman.com/view/49925411/2sB3Wwrxu8)

---

<div align="center">

### Star this project if you find it helpful!

**Made with ❤️ by [Md Rian Islam](https://github.com/mdrianislam0or1)**

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![Status](https://img.shields.io/badge/status-active-success.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)

**Full-Stack Device Simulator | React + TypeScript + PHP + MySQL**

[Live Demo](https://device-sandbox-simulator-fe.vercel.app/) | [Watch Tutorial](https://youtu.be/X3tND2GWQMw) | [Read Docs](https://drive.google.com/file/d/1PjJR1cgfZQJHQF9XFy7yn9DcEU0uUCjM/view?usp=sharing)

</div>
