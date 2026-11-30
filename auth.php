<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

// ================= 1. LOGIN =================
if ($action === 'login') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email and password.']);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user || !password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
        exit;
    }

    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['role']       = $user['role'];

    echo json_encode(['success' => true, 'redirect' => 'main.php?page=home']);
    exit;
}

// ================= 2. REGISTER (SEND SMTP OTP) =================
if ($action === 'register_send_otp') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[a-zA-Z\s.]{2,50}$/', $name)) {
        echo json_encode(['success' => false, 'message' => 'Enter a valid name (letters and spaces only).']);
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
        exit;
    }
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters.']);
        exit;
    }

    // Check if email already registered
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param('s', $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'This email is already registered. Please log in.']);
        exit;
    }

    $otp = strval(random_int(100000, 999999));
    $subject = 'WP3 Registration Email Verification OTP';
    $body = "Hello $name,\n\nYour 6-digit verification code for WP3 is: $otp\n\nThis code expires in 5 minutes.";

    $errorMsg = '';
    if (!sendSmtpEmail($email, $subject, $body, $errorMsg)) {
        echo json_encode(['success' => false, 'message' => $errorMsg]);
        exit;
    }

    // Store pending registration in session until OTP is verified
    $_SESSION['pending_reg'] = [
        'name'     => $name,
        'email'    => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'otp'      => $otp,
        'time'     => time()
    ];

    echo json_encode(['success' => true, 'message' => "A 6-digit OTP was sent to $email."]);
    exit;
}

// ================= 3. VERIFY OTP & SAVE USER TO DATABASE =================
if ($action === 'register_verify_otp') {
    $userOtp = trim($_POST['otp'] ?? '');

    if (!isset($_SESSION['pending_reg'])) {
        echo json_encode(['success' => false, 'message' => 'Registration session expired. Please register again.']);
        exit;
    }

    $pending = $_SESSION['pending_reg'];

    if (time() - $pending['time'] > 300) {
        unset($_SESSION['pending_reg']);
        echo json_encode(['success' => false, 'message' => 'OTP expired. Please register again.']);
        exit;
    }

    if ($userOtp !== $pending['otp']) {
        echo json_encode(['success' => false, 'message' => 'Wrong OTP. Please check your email and try again.']);
        exit;
    }

    // Save verified user into MySQL database
    $role = 'user';
    $insert = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $insert->bind_param('ssss', $pending['name'], $pending['email'], $pending['password'], $role);

    if ($insert->execute()) {
        $verifiedEmail = $pending['email'];
        unset($_SESSION['pending_reg']);
        echo json_encode([
            'success' => true,
            'email'   => $verifiedEmail,
            'message' => 'Email verified and account saved! You can now log in.'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Could not save user. Email may already exist.']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
