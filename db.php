<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'wp3_db';

if (file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
}

if (!defined('SMTP_HOST')) define('SMTP_HOST', 'smtp.gmail.com');
if (!defined('SMTP_PORT')) define('SMTP_PORT', 587);
if (!defined('SMTP_USER')) define('SMTP_USER', 'your_email@gmail.com');
if (!defined('SMTP_PASS')) define('SMTP_PASS', 'xxxx xxxx xxxx xxxx');

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

$conn->query("
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

$conn->query("
    CREATE TABLE IF NOT EXISTS news (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(200) NOT NULL,
        summary TEXT NOT NULL,
        extra_content TEXT,
        image_path VARCHAR(255) DEFAULT '',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

$adminEmail = 'sazzad8104@gmail.com';
$checkAdmin = $conn->prepare("SELECT id FROM users WHERE email = ?");
$checkAdmin->bind_param('s', $adminEmail);
$checkAdmin->execute();
if ($checkAdmin->get_result()->num_rows === 0) {
    $adminName = 'Anto';
    $adminHash = password_hash('Anto 1234', PASSWORD_DEFAULT);
    $adminRole = 'admin';
    $insertAdmin = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $insertAdmin->bind_param('ssss', $adminName, $adminEmail, $adminHash, $adminRole);
    $insertAdmin->execute();
}

$newsCount = $conn->query("SELECT COUNT(*) AS total FROM news")->fetch_assoc()['total'];
if ((int)$newsCount === 0) {
    $seedNews = [
        [
            'Importance of PHP in Web Programming',
            'PHP (Hypertext Preprocessor) remains one of the foundational pillars of server-side web programming, powering platforms like WordPress, Wikipedia, and Laravel. Because PHP runs on the server before sending HTML to the browser, it safely handles authentication, file uploads, and MySQL queries.',
            'PHP 8.x introduced Just-In-Time (JIT) compilation, strict typing, named arguments, and major speed boosts. It works seamlessly on LAMP/XAMPP stacks and pairs cleanly with JSON and AJAX endpoints.'
        ],
        [
            'Recent PHP Vulnerability Incident (CVE-2024-4577)',
            'One of the most critical recent PHP security incidents was CVE-2024-4577 (CVSS 9.8), a remote code execution flaw affecting PHP in CGI mode on Windows servers. Attackers abused character encoding behavior to inject command-line flags through query strings.',
            'Within 24 hours of disclosure, automated scanners targeted unpatched servers worldwide. Always keep PHP updated, prefer PHP-FPM or FastCGI over legacy CGI mode, sanitize user inputs, and block script execution inside upload directories.'
        ],
        [
            'WebAssembly (WASM): Running C & C++ Inside the Browser',
            'WebAssembly allows developers to compile C, C++, and Rust code into a compact binary format that executes at near-native speed directly inside modern web browsers alongside JavaScript.',
            'Tools like Emscripten let browser-based video editors, 3D engines, and online compilers run heavy C/C++ logic client-side without requiring plugins or constant server round-trips.'
        ],
        [
            'Modern SQL Injection Prevention with Prepared Statements',
            'SQL injection continues to rank among the top web security risks when developers concatenate user input directly into database queries. Switching to parameterized prepared statements in MySQLi or PDO eliminates the attack vector.',
            'Prepared statements separate SQL query structure from user data so malicious characters like quotes or semicolons are treated strictly as plain text rather than executable database commands.'
        ],
        [
            'Why Password Hashing & Email OTP Verification Matter',
            'Storing plain-text passwords in a database puts every user at risk if a server is compromised. Modern web apps combine bcrypt/Argon2 password hashing with SMTP email OTP verification during sign-up.',
            'PHP\'s password_hash() adds a unique random salt automatically, while email OTP verification blocks fake bot registrations and confirms that each user genuinely owns their email address.'
        ],
    ];

    $stmtNews = $conn->prepare("INSERT INTO news (title, summary, extra_content, image_path) VALUES (?, ?, ?, '')");
    foreach ($seedNews as $item) {
        $stmtNews->bind_param('sss', $item[0], $item[1], $item[2]);
        $stmtNews->execute();
    }
}

function readSmtp($socket) {
    $reply = '';
    while ($line = fgets($socket, 515)) {
        $reply .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }
    return $reply;
}

function sendSmtpEmail($toEmail, $subject, $body, &$errorMsg) {
    $host = SMTP_HOST;
    $port = SMTP_PORT;
    $user = SMTP_USER;
    $pass = str_replace(' ', '', SMTP_PASS);

    if ($pass === 'xxxxxxxxxxxxxxxx' || trim(SMTP_PASS) === 'xxxx xxxx xxxx xxxx') {
        $errorMsg = 'Copy config.example.php to config.php and add your Gmail App Password to send OTP emails.';
        return false;
    }

    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false
        ]
    ]);

    $socket = @stream_socket_client("tcp://$host:$port", $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
    if (!$socket) {
        $errorMsg = "SMTP connection failed: $errstr";
        return false;
    }

    if (substr(readSmtp($socket), 0, 3) !== '220') {
        $errorMsg = 'SMTP server greeting failed.';
        fclose($socket);
        return false;
    }

    fputs($socket, "EHLO localhost\r\n");
    if (substr(readSmtp($socket), 0, 3) !== '250') {
        $errorMsg = 'SMTP EHLO failed.';
        fclose($socket);
        return false;
    }

    fputs($socket, "STARTTLS\r\n");
    if (substr(readSmtp($socket), 0, 3) !== '220') {
        $errorMsg = 'SMTP STARTTLS failed.';
        fclose($socket);
        return false;
    }

    if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
        $errorMsg = 'TLS encryption failed.';
        fclose($socket);
        return false;
    }

    fputs($socket, "EHLO localhost\r\n");
    if (substr(readSmtp($socket), 0, 3) !== '250') {
        $errorMsg = 'SMTP EHLO after TLS failed.';
        fclose($socket);
        return false;
    }

    fputs($socket, "AUTH LOGIN\r\n");
    readSmtp($socket);
    fputs($socket, base64_encode($user) . "\r\n");
    readSmtp($socket);
    fputs($socket, base64_encode($pass) . "\r\n");

    if (substr(readSmtp($socket), 0, 3) !== '235') {
        $errorMsg = 'SMTP login failed. Check Gmail & App Password in config.php.';
        fclose($socket);
        return false;
    }

    fputs($socket, "MAIL FROM:<$user>\r\n");
    if (substr(readSmtp($socket), 0, 3) !== '250') {
        $errorMsg = 'SMTP rejected sender email.';
        fclose($socket);
        return false;
    }

    fputs($socket, "RCPT TO:<$toEmail>\r\n");
    if (substr(readSmtp($socket), 0, 3) !== '250') {
        $errorMsg = 'SMTP rejected receiver email.';
        fclose($socket);
        return false;
    }

    fputs($socket, "DATA\r\n");
    if (substr(readSmtp($socket), 0, 3) !== '354') {
        $errorMsg = 'SMTP DATA command failed.';
        fclose($socket);
        return false;
    }

    $headers  = 'Date: ' . date('r') . "\r\n";
    $headers .= "From: WP3 Portal <$user>\r\n";
    $headers .= "To: <$toEmail>\r\n";
    $headers .= "Subject: $subject\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";

    fputs($socket, $headers . $body . "\r\n.\r\n");
    if (substr(readSmtp($socket), 0, 3) !== '250') {
        $errorMsg = 'Failed to deliver OTP email.';
        fclose($socket);
        return false;
    }

    fputs($socket, "QUIT\r\n");
    fclose($socket);
    return true;
}