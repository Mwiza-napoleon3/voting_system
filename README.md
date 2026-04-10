# Online Voting System

A complete online voting system with admin and voter portals built with PHP, MySQL, HTML, CSS, and JavaScript.

## Features

### Admin Portal
- Create and manage elections
- Add and manage candidates
- Manage registered voters
- View real-time election results
- Monitor voting statistics

### Voter Portal
- Secure login with email
- View active elections
- Cast votes for candidates
- View voting history
- One vote per election restriction

## Installation

1. **Database Setup**
   - Create a MySQL database named `voting_system`
   - Import the `database.sql` file to create tables and sample data
   ```bash
   mysql -u root -p voting_system < database.sql
   ```

2. **Configuration**
   - Update database credentials in `config.php` if needed
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'voting_system');
   ```

3. **Server Setup**
   - Place all files in your web server directory (e.g., `htdocs` for XAMPP)
   - Start Apache and MySQL services
   - Access the system at `http://localhost/voting_system/`

## Default Credentials

### Admin Login
- Username: `admin`
- Password: `admin123`

### Sample Voter Login
- Email: `john@example.com` or `jane@example.com`
- Password: `voter123`

## File Structure

```
/
├── admin/              # Admin portal files
│   ├── login.php
│   ├── dashboard.php
│   ├── elections.php
│   ├── create_election.php
│   ├── manage_candidates.php
│   ├── voters.php
│   ├── add_voter.php
│   ├── view_results.php
│   └── logout.php
├── voter/              # Voter portal files
│   ├── login.php
│   ├── dashboard.php
│   ├── vote.php
│   ├── my_votes.php
│   └── logout.php
├── css/                # Stylesheets
│   └── style.css
├── js/                 # JavaScript files
│   ├── vote.js
│   └── results.js
├── config.php          # Database configuration
├── index.php           # Homepage
└── database.sql        # Database schema
```

## Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection prevention with `mysqli_real_escape_string()`
- Session-based authentication
- One vote per election enforcement
- XSS protection with `htmlspecialchars()`

## Usage

1. **Admin**: Log in to create elections, add candidates, and manage voters
2. **Voters**: Log in with voter ID to view active elections and cast votes
3. **Results**: Admins can view real-time results with vote counts and percentages

## Requirements

- PHP 7.0 or higher
- MySQL 5.6 or higher
- Apache/Nginx web server
- Modern web browser

## License

This project is open source and available for educational purposes.
