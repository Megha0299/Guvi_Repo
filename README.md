# GUVI Assignment - User Management Web App

A complete responsive web application for user registration, login, and profile management built with modern web technologies.

## Features

- User registration and login with JWT authentication
- Profile management with bio and email updates
- Responsive Bootstrap 5 UI
- Secure password hashing
- Token-based session management with Redis blacklist
- MySQL for user credentials, MongoDB for profile data

## Tech Stack

### Frontend
- HTML5
- Bootstrap 5
- jQuery 3.6.0
- Custom CSS with Inter font

### Backend
- PHP 7.4+
- MySQL (PDO with prepared statements)
- MongoDB
- Redis
- JWT authentication

## Project Structure

```
/
├── index.html              # Main HTML page
├── css/
│   └── styles.css          # Custom styles
├── js/
│   └── app.js              # Frontend JavaScript
├── PHP/
│   ├── config.php          # Database connections
│   ├── helpers.php         # JWT and utility functions
│   ├── register.php        # User registration API
│   ├── login.php           # User login API
│   ├── profile.php         # Profile management API
│   └── logout.php          # User logout API
├── sql/
│   └── schema.sql          # MySQL database schema
└── mongo/
    └── seed_profiles.json  # MongoDB sample data
```

## Local Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- MongoDB 4.0 or higher
- Redis 5.0 or higher
- Apache/Nginx web server

### 1. Clone and Setup Project
```bash
git clone <repository-url>
cd guvi-assignment
```

### 2. Setup MySQL Database
```bash
mysql -u root -p < sql/schema.sql
```

### 3. Configure Database Connections
Edit `PHP/config.php` and update the database credentials:
```php
define('MYSQL_HOST', 'localhost');
define('MYSQL_DB', 'guvi_db');
define('MYSQL_USER', 'your_mysql_user');
define('MYSQL_PASS', 'your_mysql_password');

define('MONGO_HOST', 'localhost');
define('MONGO_DB', 'guvi_mongo');

define('REDIS_HOST', 'localhost');
define('REDIS_PORT', 6379);
```

### 4. Install PHP Extensions
Ensure the following PHP extensions are installed and enabled:
- pdo_mysql
- mongodb
- redis

### 5. Start Services
```bash
# Start MySQL
sudo systemctl start mysql

# Start MongoDB
sudo systemctl start mongod

# Start Redis
sudo systemctl start redis-server

# Start Apache/Nginx
sudo systemctl start apache2  # or nginx
```

### 6. Access the Application
Open your browser and navigate to:
```
http://localhost/guvi-assignment/
```

## Deployment Instructions

### Heroku Deployment

1. **Install Heroku CLI**
   ```bash
   npm install -g heroku
   ```

2. **Login to Heroku**
   ```bash
   heroku login
   ```

3. **Create Heroku App**
   ```bash
   heroku create your-app-name
   ```

4. **Add Buildpacks**
   ```bash
   heroku buildpacks:add heroku/php
   heroku buildpacks:add https://github.com/heroku/heroku-buildpack-apt
   ```

5. **Add Environment Variables**
   ```bash
   heroku config:set MYSQL_HOST=your-mysql-host
   heroku config:set MYSQL_DB=your-db-name
   heroku config:set MYSQL_USER=your-db-user
   heroku config:set MYSQL_PASS=your-db-password
   heroku config:set MONGO_HOST=your-mongo-host
   heroku config:set MONGO_DB=your-mongo-db
   heroku config:set REDIS_HOST=your-redis-host
   heroku config:set REDIS_PORT=6379
   heroku config:set JWT_SECRET=your-jwt-secret
   ```

6. **Deploy**
   ```bash
   git push heroku main
   ```

### AWS Deployment

1. **Launch EC2 Instance**
   - Choose Ubuntu Server
   - Configure security groups for HTTP/HTTPS

2. **Install Dependencies**
   ```bash
   sudo apt update
   sudo apt install apache2 php mysql-server mongodb redis-server
   ```

3. **Configure Databases**
   - Setup MySQL database and user
   - Configure MongoDB
   - Setup Redis

4. **Deploy Code**
   ```bash
   git clone <repository-url> /var/www/html/guvi-assignment
   ```

5. **Configure Apache**
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

## Demo Login Credentials

For testing purposes, you can register new users or use the following demo data:

- **Username:** demo_user
- **Email:** demo@example.com
- **Password:** demo123

*Note: Create this user through the registration form or manually insert into database.*

## API Endpoints

### Authentication
- `POST /PHP/register.php` - User registration
- `POST /PHP/login.php` - User login (returns JWT)
- `POST /PHP/logout.php` - User logout

### Profile Management
- `GET /PHP/profile.php` - Get user profile
- `POST /PHP/profile.php` - Update user profile

## Security Features

- Password hashing with bcrypt
- JWT token authentication
- Token blacklist in Redis for logout
- Prepared statements for SQL queries
- Input sanitization
- CORS headers configured

## Submission Instructions

1. Ensure all files are properly structured as per the requirements
2. Test the application locally before submission
3. Verify all CRUD operations work correctly
4. Check responsive design on mobile devices
5. Ensure no PHP errors in logs
6. Submit the complete project folder or repository link

## Troubleshooting

### Common Issues

1. **Database Connection Errors**
   - Verify database credentials in `config.php`
   - Ensure databases are running

2. **PHP Extension Missing**
   - Install required extensions: `sudo apt install php-mysql php-mongodb php-redis`

3. **CORS Issues**
   - Check browser console for CORS errors
   - Ensure proper headers in PHP files

4. **JWT Token Issues**
   - Verify JWT_SECRET is set
   - Check token expiration (24 hours)

## License

This project is for educational purposes as part of GUVI assignment.