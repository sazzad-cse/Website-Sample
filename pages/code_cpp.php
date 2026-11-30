<?php
$langKey = 'cpp';
$langTitle = 'C++';
$langDesc = 'Essential W3Schools-style C++ examples covering I/O streams, loops, and classes/objects.';
$examples = [
    [
        'title' => '1. Basic Output & Variables',
        'code'  => "#include <iostream>\n#include <string>\nusing namespace std;\n\nint main() {\n    string course = \"Web Programming\";\n    cout << \"Course: \" << course << endl;\n    return 0;\n}"
    ],
    [
        'title' => '2. Arrays & For-Each Loop',
        'code'  => "#include <iostream>\nusing namespace std;\n\nint main() {\n    int nums[4] = {10, 20, 30, 40};\n    for (int n : nums) {\n        cout << n << \" \";\n    }\n    return 0;\n}"
    ],
    [
        'title' => '3. Class and Object (OOP)',
        'code'  => "#include <iostream>\nusing namespace std;\n\nclass Student {\npublic:\n    string name;\n    void greet() { cout << \"Hello, \" << name << endl; }\n};\n\nint main() {\n    Student s1;\n    s1.name = \"Alex\";\n    s1.greet();\n    return 0;\n}"
    ],
];
include __DIR__ . '/_code_viewer.php';
