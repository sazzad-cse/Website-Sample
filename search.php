<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

$query = strtolower(trim($_GET['q'] ?? ''));

$index = [
    ['title' => 'About WP3 Web-Programming', 'summary' => 'Overview of Frontend, Backend, jQuery & AJAX', 'page' => 'about'],
    ['title' => 'C Programming Basic Code List', 'summary' => 'Variables, loops, functions & uploaded C files', 'page' => 'code_c'],
    ['title' => 'C++ Programming Basic Code List', 'summary' => 'OOP, classes, arrays & uploaded C++ files', 'page' => 'code_cpp'],
    ['title' => 'PHP Basic Code List', 'summary' => 'Syntax, arrays, forms & uploaded PHP files', 'page' => 'code_php'],
    ['title' => 'HTML Basic Code List', 'summary' => 'Elements, tables, forms & uploaded HTML files', 'page' => 'code_html'],
];

// Include live news articles from database
$newsRes = $conn->query("SELECT title, summary FROM news ORDER BY id DESC");
if ($newsRes) {
    while ($row = $newsRes->fetch_assoc()) {
        $index[] = [
            'title'   => $row['title'],
            'summary' => substr($row['summary'], 0, 80) . '...',
            'page'    => 'home'
        ];
    }
}

$matches = [];
if ($query !== '') {
    foreach ($index as $item) {
        if (
            str_contains(strtolower($item['title']), $query) ||
            str_contains(strtolower($item['summary']), $query)
        ) {
            $matches[] = $item;
        }
    }
}

echo json_encode($matches);