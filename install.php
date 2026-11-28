<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/core/Database.php';

$message = '';
$error = '';
$managerPasswordReset = false;
$defaultCredentialsAvailable = false;
$initialPassword = '';
try {
    try {
        $pdo = Database::connection();
    } catch (PDOException $connectionError) {
        $server = new PDO(
            'mysql:host=' . DB_HOST . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $databaseName = str_replace('`', '``', DB_NAME);
        $server->exec("CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo = Database::connection();
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        email VARCHAR(150) NOT NULL UNIQUE,
        position VARCHAR(100) NULL DEFAULT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('manager','staff') NOT NULL DEFAULT 'manager',
        status ENUM('active','inactive') NOT NULL DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $userColumns = $pdo->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_COLUMN);
    $credentialsNeedRotation = !in_array('status', $userColumns, true);
    $roleColumn = $pdo->query("SHOW COLUMNS FROM users WHERE Field = 'role'")->fetch(PDO::FETCH_ASSOC);
    if ($roleColumn) {
        $pdo->exec("ALTER TABLE users MODIFY role ENUM('admin','manager','staff') NOT NULL DEFAULT 'manager'");
        $pdo->exec("UPDATE users SET role = 'manager' WHERE role = 'admin'");
        $pdo->exec("ALTER TABLE users MODIFY role ENUM('manager','staff') NOT NULL DEFAULT 'manager'");
    }
    if (!in_array('status', $userColumns, true)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN status ENUM('active','inactive') NOT NULL DEFAULT 'active'");
    }
    if (!in_array('position', $userColumns, true)) {
        $pdo->exec('ALTER TABLE users ADD COLUMN position VARCHAR(100) NULL DEFAULT NULL');
        $pdo->exec("UPDATE users SET position = 'Staff Member' WHERE role = 'staff'");
    }
    if (!in_array('password', $userColumns, true)) {
        $pdo->exec('ALTER TABLE users ADD COLUMN password VARCHAR(255) NULL');
        if (in_array('password_hash', $userColumns, true)) {
            $pdo->exec("UPDATE users SET password = password_hash WHERE password_hash IS NOT NULL AND password_hash <> ''");
        }
    }
    if (in_array('password', $userColumns, true) && in_array('password_hash', $userColumns, true)) {
        $pdo->exec("UPDATE users SET password = password_hash WHERE (password IS NULL OR password = '') AND password_hash IS NOT NULL AND password_hash <> ''");
    }
    $userColumns = $pdo->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_COLUMN);

    $pdo->exec("CREATE TABLE IF NOT EXISTS players (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(150) NOT NULL,
        position VARCHAR(50) NOT NULL,
        jersey_no INT NOT NULL,
        dob DATE NULL,
        phone VARCHAR(30) NULL,
        status ENUM('active','injured','inactive') NOT NULL DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS matches (
        id INT AUTO_INCREMENT PRIMARY KEY,
        opponent VARCHAR(150) NOT NULL,
        match_date DATETIME NOT NULL,
        venue VARCHAR(150) NOT NULL,
        competition VARCHAR(120) NULL,
        our_score INT NULL,
        opponent_score INT NULL,
        status ENUM('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS trainings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        training_date DATETIME NOT NULL,
        location VARCHAR(150) NOT NULL,
        coach VARCHAR(120) NULL,
        notes TEXT NULL,
        focus_area VARCHAR(255) NULL,
        attendance_count INT UNSIGNED NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS activity_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        actor_username VARCHAR(100) NOT NULL,
        activity VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_activity_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $trainingColumns = $pdo->query('SHOW COLUMNS FROM trainings')->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('focus_area', $trainingColumns, true)) {
        $pdo->exec('ALTER TABLE trainings ADD COLUMN focus_area VARCHAR(255) NULL');
    }
    if (!in_array('attendance_count', $trainingColumns, true)) {
        $pdo->exec('ALTER TABLE trainings ADD COLUMN attendance_count INT UNSIGNED NOT NULL DEFAULT 0');
    }

    $idColumn = in_array('id', $userColumns, true) ? 'id' : (in_array('user_id', $userColumns, true) ? 'user_id' : null);
    if ($idColumn === null) {
        throw new RuntimeException('The users table must have an id or user_id column.');
    }
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute(['Rutaganda Eric']);
    $manager = $stmt->fetch();
    if (!$manager) {
        $initialPassword = bin2hex(random_bytes(12));
        $hash = password_hash($initialPassword, PASSWORD_DEFAULT);
        if (in_array('password_hash', $userColumns, true)) {
            $stmt = $pdo->prepare("INSERT INTO users (username,email,password,password_hash,role,status) VALUES (?,?,?,?, 'manager','active')");
            $stmt->execute(['Rutaganda Eric', 'rutagandaeric22@gmail.com', $hash, $hash]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (username,email,password,role,status) VALUES (?,?,?, 'manager','active')");
            $stmt->execute(['Rutaganda Eric', 'rutagandaeric22@gmail.com', $hash]);
        }
        $defaultCredentialsAvailable = true;
    } elseif (!isset($manager['password']) || !is_string($manager['password']) || $manager['password'] === ''
        || $credentialsNeedRotation) {
        $initialPassword = bin2hex(random_bytes(12));
        $hash = password_hash($initialPassword, PASSWORD_DEFAULT);
        if (in_array('password_hash', $userColumns, true)) {
            $stmt = $pdo->prepare("UPDATE users SET password = ?, password_hash = ? WHERE {$idColumn} = ?");
            $stmt->execute([$hash, $hash, $manager[$idColumn]]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE {$idColumn} = ?");
            $stmt->execute([$hash, $manager[$idColumn]]);
        }
        $managerPasswordReset = true;
        $defaultCredentialsAvailable = true;
    }
    $message = 'Installation completed successfully. Your database tables and manager account are ready.';
} catch (Throwable $e) {
    error_log('Installation failed: ' . $e->getMessage());
    $error = APP_DEBUG
        ? 'Installation failed: ' . $e->getMessage()
        : 'Installation failed. Check the server error log and database settings.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Football Club Installer</title><link rel="stylesheet" href="public/css/style.css"></head>
<body class="auth-page"><main class="auth-card"><h1>Football Club Setup</h1>
<?php if ($message): ?>
<div class="alert success"><?= htmlspecialchars($message) ?></div>
<?php if ($defaultCredentialsAvailable): ?>
<?php if ($managerPasswordReset): ?><p class="muted">A new one-time password was generated for this manager account.</p><?php endif; ?>
<p><b>Username:</b> Rutaganda Eric<br><b>Password:</b> <?= htmlspecialchars($initialPassword, ENT_QUOTES, 'UTF-8') ?></p>
<p class="muted">Save this generated password now. The installer will not display it again.</p>
<?php else: ?>
<p class="muted">The existing manager account was preserved. Its password was not changed.</p>
<?php endif; ?>
<p><a class="btn" href="index.php">Go to login</a></p><p class="muted">For security, delete or rename install.php after installation.</p>
<?php else: ?>
<div class="alert danger"><?= htmlspecialchars($error) ?></div><p>Check your database settings in <code>config/config.php</code>.</p>
<?php endif; ?>
</main></body></html>
