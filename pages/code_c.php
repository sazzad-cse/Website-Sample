<?php
$langKey = 'c';
$langTitle = 'C';
$langDesc = 'Essential W3Schools-style C programming examples covering output, variables, loops, and functions.';
$examples = [
    [
        'title' => '1. Hello World & Variables',
        'code'  => "#include <stdio.h>\n\nint main() {\n    int age = 22;\n    printf(\"Hello, World!\\n\");\n    printf(\"Age: %d\\n\", age);\n    return 0;\n}"
    ],
    [
        'title' => '2. For Loop & If Condition',
        'code'  => "#include <stdio.h>\n\nint main() {\n    for (int i = 1; i <= 5; i++) {\n        if (i % 2 == 0)\n            printf(\"%d is Even\\n\", i);\n        else\n            printf(\"%d is Odd\\n\", i);\n    }\n    return 0;\n}"
    ],
    [
        'title' => '3. Simple Function',
        'code'  => "#include <stdio.h>\n\nint add(int a, int b) {\n    return a + b;\n}\n\nint main() {\n    printf(\"Sum = %d\\n\", add(10, 25));\n    return 0;\n}"
    ],
];
include __DIR__ . '/_code_viewer.php';
