# CSCB688 Forum

## A web-based discussion forum application utilizing PHP, Bootstrap 5, and MySQL to practice MVC architecture and server-side web development

This is a university coursework project built for the CSCB688 web programming course at New Bulgarian University. The primary goal is to study and understand server-side web programming with PHP, session management, database interactions, and web application security. The application acts as a single-entry web project where all requests flow through [index.php](./index.php). It employs a custom-built Model-View-Controller (MVC) architecture to process actions, query data, and dynamically render views.

### Project Demonstration
![Forum Web Interface](path/to/demo_placeholder.png)

## End-User Guide

The forum features a web UI built with Bootstrap 5. Registered users and guests can interact with the system. Users can:

1. Register accounts and log in securely.
2. Browse discussion categories and topics.
3. Create new topics or post replies to existing ones.
4. Upvote or like posts.
5. Report posts to the admin team.
6. Receive notifications when other users reply to topics.
7. Send private messages to other users.
8. Access an administrative panel if the account has administrator permissions.

## Installation for Contributors

Here is how to set up the project locally for development and testing.

### Prerequisites
- Apache Web Server (e.g., XAMPP, MAMP, or local setup)
- PHP 8.1+
- MySQL Server 8.0+
- Node.js & NPM (optional, only for rebuilding SCSS styles)

### Step 1: Clone the repository
Move the project folder into the web server root directory (e.g., `htdocs` or `/var/www/html`):
```bash
cd /path/to/webserver/root
git clone https://github.com/your-username/CSCB688_Forum.git
cd CSCB688_Forum
```

### Step 2: Database Setup
1. Start the MySQL database server.
2. Import the database schema and seed data from [database.sql](./database.sql):
   ```bash
   mysql -u root -p < database.sql
   ```
   This command drops any existing database named `forum_db`, creates a new one, and populates it with categories, topics, posts, notifications, private messages, reports, and default mock users.

### Step 3: Configure Database Connection
Open the database configuration file:
[Database.php](./app/Config/Database.php)

Ensure that the host, database name, user, and password match the local MySQL database configuration. The default database name is `forum_db` with username `root` and password `1234`.

### Step 4: Run the Application
1. Start the Apache web server. Ensure that `mod_rewrite` is enabled so that [.htaccess](./.htaccess) rules can route requests.
2. Alternatively, run the built-in PHP development server from the project root:
   ```bash
   php -S localhost:8000
   ```
3. Open the browser and navigate to `http://localhost/CSCB688_Forum/` (if using Apache) or `http://localhost:8000/` (if using the PHP server).

### Step 5: (Optional) Compile Stylesheets
If changes are made to the SCSS files under the `scss` directory, install the dependencies and run the build script:
```bash
npm install
npm run build-css
```

## Architecture Details

The project relies on a custom MVC pattern combined with a front controller pattern:

- **Front Controller:** All incoming requests are handled by [index.php](./index.php). The router parses the request URI and maps it to the corresponding controller action.
- **Routing:** Handled by [Router.php](./app/Core/Router.php), routing requests dynamically.
- **Models:** Files under `app/Models` communicate with the database via the Singleton connection manager [Database.php](./app/Config/Database.php).
- **Controllers:** Controllers inside `app/Controllers` manage the application flow, process requests, validate inputs, and pass data to views.
- **Views:** Views under `app/Views` are server-rendered PHP templates utilizing Bootstrap 5.

## Known Issues

The application is fully functional, but it has some limitations:

- **Hardcoded Database Credentials:** Default MySQL configuration parameters are saved directly in [Database.php](./app/Config/Database.php), which is insecure.
- **Lack of Real-time Updates:** Notifications and private messages require manual page reloads because there is no WebSockets or AJAX polling implemented.
- **Limited File Uploads:** There is no profile picture upload system implemented yet. All user avatars are generated dynamically or left blank.
