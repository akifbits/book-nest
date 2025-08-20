# 📚 BookNest - Personal Book Collection Manager

A simple PHP web application that demonstrates Google Books API integration with a cozy coffee shop-inspired design.

## Features

- **Book Search**: Search millions of books using Google Books API
- **User Accounts**: Register and login system
- **Favorites**: Save books to personal collection
- **Reviews**: Rate and review books (1-5 stars)
- **Search History**: Track your search queries
- **Responsive Design**: Light pastel brown theme

## Setup Instructions

### 1. Database Setup
- Create a MySQL database named `booknest`
- Import the `database.sql` file to create tables
- Update database credentials in `config.php`

### 2. Google Books API (Optional)
- Get a free API key from [Google Cloud Console](https://console.cloud.google.com/)
- Enable the Books API
- Replace `YOUR_API_KEY_HERE` in `config.php` with your actual key
- The app works without an API key but with rate limits

### 3. Web Server
- Place files in your web server directory
- Ensure PHP 7.4+ and MySQL are installed
- Access via `http://localhost/book-nest/public/`

### 4. File Permissions
- Ensure web server can read all files
- No special write permissions needed

## Project Structure

```
book-nest/
├── app/
│   ├── controllers/     # Handle user requests
│   ├── models/         # Database and API interactions
│   ├── views/          # HTML templates
│   └── core/           # Base MVC classes
├── public/
│   ├── index.php       # Entry point
│   └── css/           # Stylesheets
├── config.php         # Configuration
└── database.sql       # Database schema
```

## Technologies Used

- **Backend**: PHP (MVC pattern)
- **Database**: MySQL with PDO
- **API**: Google Books API
- **Frontend**: HTML, CSS (no frameworks)
- **Design**: Light pastel brown theme

## Key Learning Points

This project demonstrates:
- MVC architecture implementation
- REST API integration
- User authentication
- CRUD operations
- Responsive web design
- Database relationships

## Usage

1. **Search Books**: Enter keywords on the home page
2. **View Details**: Click any book for full information
3. **Create Account**: Register to access personal features
4. **Add Favorites**: Save interesting books to your collection
5. **Write Reviews**: Share your thoughts and ratings
6. **Track History**: View your search patterns in profile

## Database Schema

- `users` - User accounts
- `favorites` - Saved books per user
- `reviews` - Book ratings and reviews
- `search_history` - Search tracking
- `categories` - Book categorization (optional)

## Notes

This is a beginner-friendly project showcasing API integration skills. The code is intentionally simple and well-commented for educational purposes.
