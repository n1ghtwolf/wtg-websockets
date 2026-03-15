# Laravel WebSocket Chat Application

This repository contains a test assignment implementation of a real-time chat application using Laravel WebSockets.

## Task Description
The goal of this assignment is to implement a basic user registration and authentication system with a real-time chat feature.

**Key Requirements:**
- Access to functionality is restricted to authenticated users only.
- Upon logging in, users can view a list of all registered users.
- Users can send private messages to each other.
- Messages must be stored in the database with the following details: Sender, Receiver, Message text, and Creation time.
- Authenticated users must connect to WebSockets to listen for events addressed specifically to them.

**Tech Stack Requirements:**
- PHP 8.3+
- Laravel Framework 11+
- Redis for Broadcasting
- MySQL 8+
- Laravel Reverb for WebSockets

---

## Stack
- **Backend:** Laravel 12, PHP 8.2 FPM
- **Frontend:** Laravel Blade + Alpine.js + TailwindCSS + Laravel Echo
- **WebSockets:** Laravel Reverb (exposed on port 8181)
- **Broadcasting:** Redis
- **Database:** MySQL 8.0
- **Infrastructure:** Docker, Docker Compose, Makefile

##  Setup Instructions

### 1. Clone the repository
```bash
git clone <repository_url>
cd wtg-websockets
```

### 2. Configure Environment
Copy the example environment file:
```bash
cp .env.example .env
```

### 3. Start Containers
Spin up all infrastructure components in the background:
```bash
make up
```

### 4. Install Dependencies & Setup Database
Install PHP dependencies, generate the application key, and run database migrations:
```bash
make install
make artisan CMD="key:generate"
make migrate
```

### 5. Build Frontend Assets
Compile TailwindCSS and JavaScript files:
```bash
make npm-install
make npm-build
```

### 6. Usage
The application is available at: http://localhost:8001
- Register two different users using two separate browsers (or an incognito window).
- You will be redirected to the Chat interface.
- Select a user from the sidebar and start chatting in real-time.

## 📋 Available Make Commands
- `make up` - Start all docker containers (detached mode)
- `make down` - Stop and remove containers
- `make build` - Rebuild docker images
- `make bash` - Enter the bash shell of the `app` container
- `make artisan CMD="..."` - Execute an artisan command
- `make migrate` - Run database migrations
- `make seed` - Run database seeders
- `make test` - Run PHPUnit/Pest tests
- `make install` - Run composer install
- `make npm-install` - Run npm install inside the `npm` container
- `make npm-build` - Build production frontend assets
