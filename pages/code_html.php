<?php
$langKey = 'html';
$langTitle = 'HTML';
$langDesc = 'Essential W3Schools-style HTML5 templates covering document structure, tables, and forms.';
$examples = [
    [
        'title' => '1. Basic HTML5 Document',
        'code'  => "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n  <meta charset=\"UTF-8\">\n  <title>My First Page</title>\n</head>\n<body>\n  <h1>Hello World</h1>\n  <p>This is a basic HTML5 page.</p>\n</body>\n</html>"
    ],
    [
        'title' => '2. HTML Table',
        'code'  => "<table border=\"1\">\n  <tr>\n    <th>Language</th>\n    <th>Type</th>\n  </tr>\n  <tr>\n    <td>HTML</td>\n    <td>Markup</td>\n  </tr>\n  <tr>\n    <td>PHP</td>\n    <td>Server-Side</td>\n  </tr>\n</table>"
    ],
    [
        'title' => '3. HTML Form',
        'code'  => "<form action=\"submit.php\" method=\"POST\">\n  <label for=\"email\">Email:</label>\n  <input type=\"email\" id=\"email\" name=\"email\" required>\n  <button type=\"submit\">Send</button>\n</form>"
    ],
];
include __DIR__ . '/_code_viewer.php';
