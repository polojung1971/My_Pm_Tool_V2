<?php
/**
 * Public Entry Point
 * All web requests should be directed here.
 */

// Define project root constant
define('PROJECT_ROOT', dirname(__DIR__));

// Require the Security class (Autoloading would be better in future, but manual require is fine for now)
require_once PROJECT_ROOT . '/src/Security.php';

// Initialize Security
$security = new Security();
// $csrf_token = $security->getToken(); // Usage example

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antigravity Project</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        .center-screen {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }
    </style>
</head>

<body class="center-screen">
    <h1 class="text-4xl font-bold mb-4 text-slate-800">🚀 Project Ready</h1>
    <p class="text-lg text-slate-600 mb-8">Structure verified. Public root is working.</p>

    <div class="space-x-4">
        <a href="templates/master_layout.php"
            class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">View Master
            Template</a>
        <!-- Note: accessing templates directly via URL is usually bad practice in full MVC, 
             but for this template structure it serves as a quick reference link. 
             Ideally, you'd route /template to include the file. -->
    </div>

    <p class="mt-8 text-sm text-slate-400">Time:
        <?php echo date('Y-m-d H:i:s'); ?>
    </p>
</body>

</html>