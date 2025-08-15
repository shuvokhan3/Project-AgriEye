# AgriEye - Agricultural Monitoring System

![AgriEye Logo](public/images/logo.png)  
*Revolutionizing agricultural monitoring and management*

## 📋 Table of Contents
- [Project Overview](#-project-overview)
- [✨ Features](#-features)
- [🚀 Getting Started](#-getting-started)
  - [Prerequisites](#prerequisites)
  - [Installation](#installation)
  - [Configuration](#configuration)
  - [Running the Application](#running-the-application)
- [🛠️ Tech Stack](#%EF%B8%8F-tech-stack)
- [📂 Project Structure](#-project-structure)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)

## 🌱 Project Overview
AgriEye is a comprehensive agricultural monitoring system designed to help farmers and agricultural professionals monitor and manage their farms more efficiently. The system provides real-time monitoring, data analysis, and reporting capabilities to optimize agricultural operations.

## ✨ Features
- 🌦️ Weather monitoring and forecasting
- 🌱 Crop health analysis
- 💧 Soil moisture monitoring
- 📊 Data visualization and analytics
- 📱 Responsive design for all devices
- 🔐 Secure user authentication
- 📈 Real-time data updates

## 🚀 Getting Started

### Prerequisites
Before you begin, ensure you have the following installed:
- PHP 8.2 or higher
- Composer (Latest version)
- Node.js (v16 or higher) and NPM
- MySQL 8.0 or higher
- Git

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/agrieye.git
   cd agrieye
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Install NPM Dependencies**
   ```bash
   npm install
   ```

4. **Build Assets**
   ```bash
   npm run build
   ```

### Configuration

1. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

2. **Configure Database**
   - Create a new MySQL database
   - Update the `.env` file with your database credentials:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=agrieye
     DB_USERNAME=your_username
     DB_PASSWORD=your_password
     ```

3. **Run Migrations and Seeders**
   ```bash
   php artisan migrate --seed
   ```

### Running the Application

1. **Start the Development Server**
   ```bash
   php artisan serve
   ```

2. **Access the Application**
   Open your browser and navigate to:
   ```
   http://127.0.0.1:8000
   ```

3. **Default Admin Credentials**
   - Email: admin@agrieye.com
   - Password: password

## 🛠️ Tech Stack

### Backend
- **Framework**: Laravel 10.x
- **PHP**: 8.2+
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Sanctum
- **API**: RESTful API

### Frontend
- **CSS Framework**: Tailwind CSS
- **JavaScript**: ES6+
- **Build Tool**: Vite
- **Charts**: Chart.js

### Development Tools
- **Version Control**: Git
- **Package Manager**: Composer, NPM
- **Code Style**: Laravel Pint
- **Testing**: PHPUnit

## 📂 Project Structure

```
agrieye/
├── app/                 # Application core
├── bootstrap/           # Framework bootstrap files
├── config/              # Configuration files
├── database/            # Database migrations and seeders
├── public/              # Publicly accessible files
├── resources/           # Views, language files, and assets
├── routes/              # Application routes
├── storage/             # Storage for logs, cache, etc.
└── tests/               # Test files
```

## 🤝 Contributing

We welcome contributions from the community. To contribute to AgriEye, please follow these steps:

1. Fork the repository
2. Create a new branch (`git checkout -b feature/AmazingFeature`)
3. Make your changes
4. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
5. Push to the branch (`git push origin feature/AmazingFeature`)
6. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

<div align="center">
  Made with ❤️ by the AgriEye Team
</div>
