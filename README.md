# TTS Translator - Text to Speech Translation App

A modern Laravel web application that translates text into multiple languages and generates natural speech using Google Cloud APIs.

## ✨ Features

### Core Features
- ✅ Text translation from English to 10+ languages
- ✅ Natural text-to-speech generation
- ✅ In-browser audio playback
- ✅ Translation history with MySQL storage
- ✅ Fully deployed and production-ready

### Bonus Features
- 🎵 Downloadable audio files (MP3 format)
- 🎤 Voice customization (gender, speed, pitch)
- 📊 Translation history dashboard
- 🎨 Modern, responsive UI with Tailwind CSS
- ⚡ Real-time character counter
- 🔒 CSRF protection and input validation
- 📱 Mobile-friendly design
- 🚀 Optimized performance

## 🌍 Supported Languages

- Spanish (es)
- French (fr)
- German (de)
- Japanese (ja)
- Chinese Simplified (zh-CN)
- Arabic (ar)
- Portuguese (pt)
- Russian (ru)
- Korean (ko)

## 🛠️ Tech Stack

- **Backend**: Laravel 10.x
- **Frontend**: Tailwind CSS, Vanilla JavaScript
- **Database**: MySQL
- **APIs**: Google Cloud Translation API, Google Cloud Text-to-Speech API
- **Storage**: Local filesystem with public disk

## 📋 Prerequisites

- PHP 8.1 or higher
- Composer
- MySQL 5.7 or higher
- Node.js & NPM (for asset compilation, optional)
- Google Cloud account with enabled APIs

## 🚀 Installation Guide

### Step 1: Clone and Install Dependencies

```bash
# Clone the repository
git clone <your-repo-url> tts-translator
cd tts-translator

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 2: Database Setup

```bash
# Create database
mysql -u root -p
CREATE DATABASE tts_translator;
EXIT;

# Update .env with database credentials
DB_DATABASE=tts_translator
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Run migrations
php artisan migrate
```

### Step 3: Storage Setup

```bash
# Create symbolic link for public storage
php artisan storage:link

# Set correct permissions
chmod -R 775 storage bootstrap/cache
```

### Step 5: Run the Application

```bash
# Development server
php artisan serve

# Visit: http://localhost:8000
```

## 🐛 Troubleshooting

### Common Issues

**1. Storage Link Not Working**
```bash
# Remove existing link
rm public/storage

# Recreate
php artisan storage:link
```

**2. Audio Files Not Playing**
```bash
# Check MIME types in .htaccess or nginx config
# Verify storage permissions
chmod -R 775 storage/app/public
```


## 📈 Performance Optimization

```bash
# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize composer autoloader
composer install --optimize-autoloader --no-dev

# Enable OPcache in php.ini
opcache.enable=1
opcache.memory_consumption=128
```
## 📄 License

This project is open-source and available under the MIT License.

## 🤝 Support

For issues or questions:
- Check the troubleshooting section
- Open an issue on GitHub

## 👨‍💻 Developer

Built with ❤️ using Laravel.

---
