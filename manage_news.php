<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

// Strict admin check
if (($_SESSION['role'] ?? '') !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Access denied. Only admin can manage news.']);
    exit;
}

$action = $_POST['action'] ?? '';

// ================= ADD NEWS =================
if ($action === 'add') {
    $title   = trim($_POST['title'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $extra   = trim($_POST['extra_content'] ?? '');

    if ($title === '' || $summary === '') {
        echo json_encode(['success' => false, 'message' => 'Title and main news paragraph are required.']);
        exit;
    }

    $imagePath = '';

    // Handle optional image upload
    if (isset($_FILES['news_image']) && $_FILES['news_image']['error'] === UPLOAD_ERR_OK) {
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $originalName = basename($_FILES['news_image']['name']);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExt, true)) {
            echo json_encode(['success' => false, 'message' => 'Allowed image types: JPG, PNG, GIF, WEBP.']);
            exit;
        }
        if ($_FILES['news_image']['size'] > 2 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'Image must be smaller than 2 MB.']);
            exit;
        }

        $uploadDir = __DIR__ . '/uploads/news';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newFileName = 'news_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destination = $uploadDir . '/' . $newFileName;

        if (!move_uploaded_file($_FILES['news_image']['tmp_name'], $destination)) {
            echo json_encode(['success' => false, 'message' => 'Failed to save uploaded image.']);
            exit;
        }

        $imagePath = 'uploads/news/' . $newFileName;
    }

    $stmt = $conn->prepare("INSERT INTO news (title, summary, extra_content, image_path) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $title, $summary, $extra, $imagePath);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'News article added successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error while adding news.']);
    }
    exit;
}

// ================= DELETE NEWS =================
if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid news ID.']);
        exit;
    }

    // Remove uploaded picture file if one exists
    $sel = $conn->prepare("SELECT image_path FROM news WHERE id = ?");
    $sel->bind_param('i', $id);
    $sel->execute();
    $row = $sel->get_result()->fetch_assoc();

    if ($row && !empty($row['image_path'])) {
        $fullPath = __DIR__ . '/' . $row['image_path'];
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    $del = $conn->prepare("DELETE FROM news WHERE id = ?");
    $del->bind_param('i', $id);

    if ($del->execute()) {
        echo json_encode(['success' => true, 'message' => 'News article deleted.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete news.']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action.']);
