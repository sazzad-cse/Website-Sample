<?php
$langKey = 'php';
$langTitle = 'PHP';
$langDesc = 'Essential W3Schools-style PHP examples covering variables, associative arrays, and form handling.';
$examples = [
    [
        'title' => '1. Echo & Variables',
        'code'  => "<?php\n\$site = \"WP3 Portal\";\n\$year = 2026;\necho \"Welcome to \$site (\$year)!\";\n?>"
    ],
    [
        'title' => '2. Associative Array & Foreach',
        'code'  => "<?php\n\$languages = [\n    \"HTML\" => \"Structure\",\n    \"CSS\"  => \"Styling\",\n    \"PHP\"  => \"Backend\"\n];\nforeach (\$languages as \$lang => \$role) {\n    echo \"\$lang: \$role <br>\";\n}\n?>"
    ],
    [
        'title' => '3. Safe GET Parameter Handling',
        'code'  => "<?php\nif (isset(\$_GET['user'])) {\n    \$safeUser = htmlspecialchars(\$_GET['user'], ENT_QUOTES, 'UTF-8');\n    echo \"Hello, \" . \$safeUser;\n}\n?>"
    ],
];
include __DIR__ . '/_code_viewer.php';
