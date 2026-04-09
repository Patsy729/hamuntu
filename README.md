# HAMUNTU

HAMUNTU is a PHP + MySQL event community system with three roles:
- Admin
- Organizer
- Client

Included features in this starter build:
- Login and registration
- Organizer creates events
- Admin approves organizer events
- Client views approved events
- Client comments and joins events
- Community chatbox
- Simple AI support panel
- Mobile-friendly Bootstrap layout for Android browsers

## Requirements
- XAMPP or any PHP/MySQL stack
- PHP 8+
- MySQL / MariaDB
- Browser on desktop or Android

## Setup Instructions

### 1. Copy the project folder
Extract the ZIP file and place the `hamuntu` folder inside:
`C:\xampp\htdocs\`

So the path becomes:
`C:\xampp\htdocs\hamuntu`

### 2. Start Apache and MySQL
Open XAMPP and start:
- Apache
- MySQL

### 3. Create the database
Open phpMyAdmin.
Import the file:
`sql/hamuntu.sql`

This will create:
- database: `hamuntu_db`
- tables for users, events, comments, joins, chat, and logs

### 4. Default admin account
Use these credentials:
- Email: `admin@hamuntu.com`
- Password: `admin123`

### 5. Open the system
Visit:
`http://localhost/hamuntu/`

## Modules

### Admin
- Dashboard
- View created accounts
- Approve or reject events
- View logs history

### Organizer
- Dashboard
- Create event
- View my events

### Client
- Dashboard
- View approved events
- View event details
- Comment on events
- Accept / join events

### Chat + AI
- Community chat
- Simple built-in rule-based AI helper

## Android Support
This project uses Bootstrap 5 so it adjusts to Android phones.
You can open it in:
- Chrome on Android
- Android WebView app later
- PWA upgrade later

## Important Notes
- This is a starter working system.
- The AI support is currently rule-based, not connected to an external AI API.
- Image uploads, advanced moderation, push notifications, and real-time sockets are not yet added.

## Suggested Next Upgrades
- Event image upload
- Organizer edit/delete events
- Admin chat moderation
- Event search and filters
- Better AI integration using API
- PWA support for install/installable Android app
- Notification system

## Database Configuration
If your MySQL credentials are different, update:
`config/database.php`

Default current settings:
- host: `127.0.0.1`
- database: `hamuntu_db`
- user: `root`
- password: empty

## File Notes
Main entry pages:
- `index.php`
- `register.php`
- `admin/dashboard.php`
- `organizer/create_event.php`
- `client/events.php`
- `chat/community_chat.php`

