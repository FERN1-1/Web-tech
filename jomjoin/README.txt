JOMJOIN - Member 1 : Module 1 (User Authentication) + Module 2 (User & Role Management)
=========================================================================================

SETUP (XAMPP)
1. Unzip so the folder is:  C:\xampp\htdocs\jomjoin\
2. Start Apache and MySQL in XAMPP.
3. phpMyAdmin (http://localhost/phpmyadmin) > Import > choose schema.sql > Go
   (creates database "jomjoin" + table "users" + 3 sample accounts)
4. Copy banner.jpg and logo.jpg from Lab 02 into assets/img/
5. Open http://localhost/jomjoin/

If you rename the folder or database, edit config.php:
   $projectFolder = '/jomjoin';     $databaseName = 'jomjoin';

TEST ACCOUNTS (password for all: Admin@123)
   admin@jomjoin.com         Admin
   organizer@jomjoin.com     Organizer
   participant@jomjoin.com   Participant

FILES AND AUTHORSHIP (all by Member 1)
 Shared (other members use these):
   config.php                 paths + database connection
   schema.sql                 database (other members append their tables at the bottom)
   include/auth_check.php     session, require_login(), require_role([...]), e(), flash messages
   include/head.php, topNav.php, hero.php, footer.php   page layout pieces
   assets/css/style.css, admin.css
   index.php                  home page + event listing
   admin/index.php, admin/include/*   admin layout, sidebar, dashboard

 MODULE 1 - User Authentication   (folder: auth/)
   1.1 Registration     register.php, register_action.php
   1.2 Login / Logout   login.php, login_action.php, logout.php
   1.3 Forgot password  forgot_password.php, forgot_action.php, reset_password.php, reset_action.php
   1.4 Profile          profile.php, profile_action.php

 MODULE 2 - User & Role Management   (folder: admin/users/)
   2.1 View user list (search, filter, pagination)   manage.php
   2.2 Edit user information                          edit.php, edit_action.php
   2.3 Deactivate / Delete user                       status_action.php, delete_action.php
   2.4 Assign role (Admin / Organizer / Participant)  role_action.php

HOW OTHER MEMBERS PROTECT THEIR PAGES
   require_once __DIR__ . '/../config.php';
   require_once ROOT_PATH . '/include/auth_check.php';
   require_role(['Organizer', 'Admin']);       // or require_login();
   // logged-in user: $_SESSION['user_id'], $_SESSION['name'], $_SESSION['role']
   // page layout:    include head.php, topNav.php, hero.php ... footer.php (see auth/login.php)
   // admin pages:    include ROOT_PATH_ADMIN.'include/adminTop.php' ... adminBottom.php
   // add your admin menu links in admin/include/sidebar.php

SECURITY FEATURES TO MENTION IN THE PRESENTATION (Lab 06)
   - Prepared statements on every query          -> stops SQL injection
   - password_hash() / password_verify()         -> no plain-text passwords
   - e() = htmlspecialchars on all output        -> stops XSS
   - session_regenerate_id() at login, HttpOnly cookie, browser fingerprint check,
     account re-checked on every request          -> session hijacking / fixation
   - Role checked on the server (require_role)   -> not only hidden menu links
   - Register form can never set the role; admins cannot change/delete themselves
   - Reset token: random, stored as SHA-256 hash, expires in 15 minutes, single use
   - Admin actions are POST only

FORGOT PASSWORD NOTE
   XAMPP cannot send email, so the reset link is shown on screen (DEMO_SHOW_RESET_LINK in config.php).
   Set it to false if you configure a mail server later.

BEFORE SUBMISSION: set DEBUG_MODE to false in config.php.
