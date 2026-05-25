#!/usr/bin/env php
<?php
/**
 * Smart SQL Database Server Manager & Initializer
 * 
 * Auto-detects, runs, and initializes the MySQL database server for the
 * Real Estate Valuation Management System.
 * Supported languages: Slovenian, English.
 */

declare(strict_types=1);

// Disable output buffering to ensure real-time terminal logging
while (ob_get_level()) {
    ob_end_flush();
}
ob_implicit_flush(true);

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "This script must be run from the command line:\n    php start_db.php\n");
    exit(1);
}

// Color support helper
function colorize(string $text, string $colorCode): string {
    // Check if terminal supports colors
    if (DIRECTORY_SEPARATOR === '\\' && !getenv('ANSICON') && getenv('TERM') !== 'xterm') {
        return $text; // Disable colors on Windows cmd unless supported
    }
    return "\033[{$colorCode}m{$text}\033[0m";
}

// Print bilingual messages
function logMsg(string $sl, string $en, string $type = 'info'): void {
    $prefix = '';
    switch ($type) {
        case 'success':
            $prefix = colorize('[OK] ', '32'); // Green
            break;
        case 'error':
            $prefix = colorize('[ERROR] ', '31'); // Red
            break;
        case 'warning':
            $prefix = colorize('[WARN] ', '33'); // Yellow
            break;
        case 'info':
        default:
            $prefix = colorize('[INFO] ', '36'); // Cyan
            break;
    }
    echo "{$prefix}{$en} / {$sl}\n";
}

logMsg("Zagon upravitelja zbirke podatkov...", "Starting database manager...", "info");

// 1. Require database configuration
$dbConfigPath = __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'db.php';
if (!file_exists($dbConfigPath)) {
    logMsg("Konfiguracijska datoteka includes/db.php ne obstaja!", "Configuration file includes/db.php does not exist!", "error");
    exit(1);
}

require_once $dbConfigPath;

$host = DB_HOST;
$port = DB_PORT;
$dbName = DB_NAME;
$user = DB_USER;
$pass = DB_PASS;
$charset = DB_CHARSET;

// 2. Check if MySQL is already running on the configured host & port using PDO
function isMySQLRunning(string $host, string $port, string $user, string $pass): bool {
    // Force IPv4 loopback on Windows to avoid IPv6 resolution delays/failures
    $connectHost = ($host === 'localhost') ? '127.0.0.1' : $host;
    $dsn = sprintf('mysql:host=%s;port=%s', $connectHost, $port);
    try {
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 2, // 2 second timeout
        ];
        $testPdo = new PDO($dsn, $user, $pass, $options);
        return true;
    } catch (PDOException $e) {
        // If the connection was actively refused (code 2002), the server is down
        if ($e->getCode() === 2002) {
            return false;
        }
        // Access denied (1045) or other database errors mean the server is running
        return true;
    }
}

if (isMySQLRunning($host, $port, $user, $pass)) {
    logMsg("MySQL strežnik že teče na vratih $port.", "MySQL server is already running on port $port.", "success");
} else {
    logMsg("MySQL strežnik ne teče. Poskušam zagnati MySQL...", "MySQL server is not running. Attempting to start MySQL...", "warning");
    
    // Check default XAMPP path on Windows
    $xamppMysqlPath = 'C:\\xampp\\mysql\\bin\\mysqld.exe';
    $xamppMyIniPath = 'C:\\xampp\\mysql\\bin\\my.ini';
    
    if (file_exists($xamppMysqlPath)) {
        logMsg("Zaznan XAMPP MySQL na poti: $xamppMysqlPath", "Detected XAMPP MySQL at: $xamppMysqlPath", "info");
        
        // Use wmic to spawn mysqld as a fully OS-owned process (not a child of PHP).
        // This guarantees mysqld keeps running after PHP exits.
        $logFile = __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'mysql_server.log';
        $mysqldExe  = 'C:\\xampp\\mysql\\bin\\mysqld.exe';
        $myIniPath  = 'C:\\xampp\\mysql\\bin\\my.ini';
        $workingDir = 'C:\\xampp';

        // wmic process call create "command", "working_directory"
        // The working directory arg makes mysqld resolve data/plugin paths correctly.
        $wmicCmd = sprintf(
            'wmic process call create "%s --defaults-file=%s --standalone", "%s"',
            $mysqldExe,
            $myIniPath,
            $workingDir
        );

        logMsg("Zaganjam MySQL strežnik v ozadju (wmic)...", "Launching MySQL server via wmic (fully detached)...", "info");
        shell_exec($wmicCmd);
        
        // Poll to check if port becomes active (wait up to 15 seconds)
        $maxAttempts = 15;
        $started = false;
        
        for ($i = 1; $i <= $maxAttempts; $i++) {
            echo ".";
            sleep(1);
            if (isMySQLRunning($host, $port, $user, $pass)) {
                echo "\n";
                $started = true;
                break;
            }
        }
        
        if ($started) {
            logMsg("MySQL strežnik se je uspešno zagnal v ozadju!", "MySQL server started successfully in the background!", "success");
        } else {
            echo "\n";
            logMsg(
                "MySQL se ni zagnal v roku 15 sekund. Preverite '$logFile' ali XAMPP nadzorno ploščo.",
                "MySQL did not start within 15 seconds. Check '$logFile' or XAMPP Control Panel.",
                "error"
            );
            exit(1);
        }
    } else {
        logMsg(
            "XAMPP MySQL ni bil najden na standardni lokaciji C:\\xampp.\nProsimo, zaženite MySQL ročno ali namestite XAMPP.",
            "XAMPP MySQL was not found at standard C:\\xampp location.\nPlease start MySQL manually or install XAMPP.",
            "error"
        );
        exit(1);
    }
}

// 3. Connect to MySQL and verify/initialize the database schema
try {
    $dsnWithoutDb = sprintf('mysql:host=%s;port=%s;charset=%s', $host, $port, $charset);
    $pdo = new PDO($dsnWithoutDb, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    
    logMsg("Uspešno povezan z MySQL strežnikom.", "Successfully connected to MySQL server.", "success");
    
    // Check if database exists
    $stmt = $pdo->prepare("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = :dbname");
    $stmt->execute(['dbname' => $dbName]);
    $dbExists = $stmt->fetch() !== false;
    
    $shouldSeed = false;
    
    if (!$dbExists) {
        logMsg("Podatkovna baza '$dbName' ne obstaja. Ustvarjam jo...", "Database '$dbName' does not exist. Creating it...", "warning");
        $pdo->exec(sprintf("CREATE DATABASE `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci", $dbName));
        $shouldSeed = true;
    } else {
        logMsg("Podatkovna baza '$dbName' že obstaja.", "Database '$dbName' already exists.", "info");
        
        // Select database
        $pdo->exec(sprintf("USE `%s`", $dbName));
        
        // Check if there are tables
        $tablesQuery = $pdo->query("SHOW TABLES");
        $tables = $tablesQuery->fetchAll();
        
        if (count($tables) === 0) {
            logMsg("Podatkovna baza je prazna (ni tabel). Začenjam uvoz sheme...", "Database is empty (no tables). Starting schema import...", "warning");
            $shouldSeed = true;
        } else {
            logMsg("Podatkovna baza že vsebuje tabele. Preskakujem uvoz sheme.", "Database already contains tables. Skipping schema import.", "success");
        }
    }
    
    if ($shouldSeed) {
        $sqlPath = __DIR__ . DIRECTORY_SEPARATOR . 'database.sql';
        if (!file_exists($sqlPath)) {
            logMsg("Datoteka z bazo podatkov database.sql ne obstaja!", "Database script database.sql does not exist!", "error");
            exit(1);
        }
        
        logMsg("Uvažam shemo in začetne podatke iz datoteke database.sql...", "Importing schema and seed data from database.sql...", "info");
        
        $sqlContent = file_get_contents($sqlPath);
        
        // Use the db
        $pdo->exec(sprintf("USE `%s`", $dbName));
        
        // Simple and robust query-by-query parser
        $lines = explode("\n", $sqlContent);
        $queries = [];
        $currentQuery = '';
        
        foreach ($lines as $line) {
            // Strip inline SQL comments (starts with -- or #)
            $commentPos = strpos($line, '--');
            if ($commentPos !== false) {
                $line = substr($line, 0, $commentPos);
            }
            $hashPos = strpos($line, '#');
            if ($hashPos !== false) {
                $line = substr($line, 0, $hashPos);
            }
            
            $line = trim($line);
            if ($line === '') {
                continue; // Skip empty lines and full comment lines
            }
            
            $currentQuery .= ' ' . $line;
            
            if (substr($line, -1) === ';') {
                $queries[] = trim($currentQuery);
                $currentQuery = '';
            }
        }
        
        $successCount = 0;
        foreach ($queries as $q) {
            try {
                // Skip database creation queries inside the script since we already handled it,
                // or just execute them as is. Note: database.sql has CREATE DATABASE IF NOT EXISTS,
                // so we can execute it safely.
                $pdo->exec($q);
                $successCount++;
            } catch (PDOException $ex) {
                logMsg("Napaka pri izvajanju poizvedbe: " . $ex->getMessage(), "Error executing query: " . $ex->getMessage(), "error");
                logMsg("Poizvedba: " . $q, "Query: " . $q, "error");
                exit(1);
            }
        }
        
        logMsg("Uspešno izvedenih $successCount SQL ukazov. Zbirka podatkov je pripravljena!", "Successfully executed $successCount SQL statements. Database is ready!", "success");
    }
    
    logMsg("Vse je pripravljeno za delo! Lahko zaženete aplikacijo.", "Everything is ready to go! You can now run the application.", "success");
    
} catch (PDOException $e) {
    logMsg("Napaka pri povezovanju z bazo: " . $e->getMessage(), "Database connection failure: " . $e->getMessage(), "error");
    exit(1);
}
