<?php
// includes/db.php
// This connection file uses SQLite which stores the whole database in a singular file 'database.sqlite'.
// We use this because it's incredibly easy to set up - no manual database creation needed!

$db_file = __DIR__ . '/../database.sqlite';
$db_exists = file_exists($db_file);

try {
    // Create connection
    $pdo = new PDO("sqlite:" . $db_file);
    // Set the PDO error mode to exception to make debugging easier
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // If database was just created, build our essential tables
    if (!$db_exists) {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                sound_pref INTEGER DEFAULT 1,
                vib_pref INTEGER DEFAULT 1
            );
            
            CREATE TABLE IF NOT EXISTS medicines (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                name TEXT NOT NULL,
                dosage TEXT NOT NULL,
                type TEXT NOT NULL,
                notes TEXT,
                FOREIGN KEY (user_id) REFERENCES users(id)
            );
            
            CREATE TABLE IF NOT EXISTS schedules (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                medicine_id INTEGER NOT NULL,
                user_id INTEGER NOT NULL,
                time TEXT NOT NULL,
                days TEXT NOT NULL, -- Stored as JSON or comma separated e.g., 'Mon,Tue'
                FOREIGN KEY (medicine_id) REFERENCES medicines(id),
                FOREIGN KEY (user_id) REFERENCES users(id)
            );
            
            CREATE TABLE IF NOT EXISTS logs (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                schedule_id INTEGER,
                user_id INTEGER NOT NULL,
                medicine_name TEXT, -- Stored locally in case medicine is deleted
                status TEXT NOT NULL, -- e.g. 'Taken', 'Missed', 'Snoozed'
                log_time DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (schedule_id) REFERENCES schedules(id),
                FOREIGN KEY (user_id) REFERENCES users(id)
            );
        ");
    }
} catch(PDOException $e) {
    // If something goes wrong, break the script and show the error
    die("Database Connection failed: " . $e->getMessage() . " - Please ensure PHP has the pdo_sqlite extension enabled.");
}

// Helper function to easily check if user is logged in
session_start();
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}
?>
