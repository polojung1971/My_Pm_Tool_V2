<?php
/**
 * Tae Start Check Script (start_check.php)
 * 
 * Usage: php start_check.php
 * 
 * Verifies:
 * 1. Database Connection (using server_config.md)
 * 2. Deployment Paths (SiteGround)
 * 3. Configuration Files Integrity
 */

// Basic ANSI Color Codes for Terminal Output
$GREEN = "\033[0;32m";
$RED = "\033[0;31m";
$YELLOW = "\033[1;33m";
$BLUE = "\033[0;34m";
$RESET = "\033[0m";

// Symbols
$CHECK = "{$GREEN}✅{$RESET}";
$CROSS = "{$RED}❌{$RESET}";

echo "\n{$BLUE}========================================{$RESET}\n";
echo "{$BLUE}       🚀 TAE START CHECKUP 🚀       {$RESET}\n";
echo "{$BLUE}========================================{$RESET}\n\n";

// --- Load Config Function (Naive parsing of markdown for credentials) ---
function loadConfig($filePath)
{
    if (!file_exists($filePath)) {
        return false;
    }

    $content = file_get_contents($filePath);
    $config = [];

    // Regex to extract key-value pairs from server_config.md
    // Matches: Label... `Value`
    if (preg_match('/Database Name.*?`([^`]+)`/s', $content, $m))
        $config['db_name'] = $m[1];
    if (preg_match('/Username.*?`([^`]+)`/s', $content, $m))
        $config['db_user'] = $m[1];
    if (preg_match('/Password.*?`([^`]+)`/s', $content, $m))
        $config['db_pass'] = $m[1];
    if (preg_match('/Hostname.*?`([^`]+)`/s', $content, $m))
        $config['db_host'] = $m[1];

    return $config;
}

// 1. Check Configuration Files
echo "{$YELLOW}1. Checking Configuration Files...{$RESET}\n";
$filesToCheck = [
    'MD PHP web template/server_config.md' => 'Server Credentials',
    'MD PHP web template/design_guideline.md' => 'Design Guidelines',
    'MD PHP web template/coding_standards.md' => 'Coding Standards',
    'Instruction.md' => 'Instructions',
    'public/index.php' => 'Public Entry Point',
    'public/js' => 'JS Directory',
    'public/css' => 'CSS Directory',
    'public/api' => 'API Directory',
    'src/Security.php' => 'Security Class',
    'templates/master_layout.php' => 'Master Template',
];

$allFilesExist = true;
foreach ($filesToCheck as $file => $label) {
    if (file_exists($file)) {
        echo "  {$CHECK} Found {$label} ({$file})\n";
    }
    else {
        echo "  {$CROSS} Missing {$label} ({$file})\n";
        $allFilesExist = false;
    }
}
echo "\n";

// 2. Check Database Connection
echo "{$YELLOW}2. Checking Database Connection...{$RESET}\n";
$config = loadConfig('MD PHP web template/server_config.md');

if (!$config || empty($config['db_name'])) {
    echo "  {$CROSS} Could not parse `server_config.md`. Ensure format matches regular expressions.\n";
}
else {
    echo "  → Host: " . ($config['db_host'] ?? 'N/A') . "\n";
    echo "  → User: " . ($config['db_user'] ?? 'N/A') . "\n";
    echo "  → DB:   " . ($config['db_name'] ?? 'N/A') . "\n";

    try {
        // Adjust host for local connection if needed (e.g., if running locally but connecting remotely)
        // If typically connecting from outside, you need the remote IP. 
        // For this check, we assume standard mysqli connection.

        $mysqli = @new mysqli($config['db_host'], $config['db_user'], $config['db_pass'], $config['db_name']);

        if ($mysqli->connect_error) {
            throw new Exception($mysqli->connect_error);
        }

        echo "  {$CHECK} Database Connection Successful!\n";
        $mysqli->close();

    }
    catch (Exception $e) {
        echo "  {$CROSS} Database Connection FAILED: " . $e->getMessage() . "\n";
    }
}
echo "\n";

// 3. Deployment Path Check
echo "{$YELLOW}3. Checking Deployment Paths...{$RESET}\n";
$path_found = false;
$server_config_path = 'MD PHP web template/server_config.md';
$server_config_content = file_exists($server_config_path) ? file_get_contents($server_config_path) : '';
if (preg_match('/Deployment Paths/', $server_config_content)) {
    echo "  {$CHECK} Deployment Paths section found in `server_config.md`.\n";

    // Check if the user has updated the placeholder domain
    if (preg_match('/YOUR_NEW_DOMAIN/', $server_config_content)) {
        echo "  {$CROSS} WARNING: It looks like you haven't updated the Deployment Path domain in `server_config.md` yet.\n";
        echo "      (Found 'YOUR_NEW_DOMAIN' placeholder)\n";
    }
    else {
        echo "  {$CHECK} Deployment Path configurations look updated.\n";
    }
}
else {
    echo "  {$CROSS} Deployment Paths section NOT found in `server_config.md`.\n";
}
echo "\n";

// 4. GitHub Connection Check
echo "{$YELLOW}4. Checking GitHub Connection...{$RESET}\n";

// Check 4.1: Is Git Initialized?
if (file_exists('.git') && is_dir('.git')) {
    echo "  {$CHECK} Git Repository Initialized (.git found)\n";

    // Check 4.2: Is Remote Configured?
    $remotes = shell_exec('git remote -v');
    if ($remotes && strpos($remotes, 'github.com') !== false) {
        echo "  {$CHECK} GitHub Remote Configured\n";

        // Check 4.3: SSH Connection (Authenticity check)
        // We use -T to disable pseudo-terminal allocation, 2>&1 to capture stderr (where git speaks)
        $ssh_check = shell_exec('ssh -T -o StrictHostKeyChecking=no git@github.com 2>&1');

        // GitHub returns "Hi [user]! You've successfully authenticated..."
        if (strpos($ssh_check, 'successfully authenticated') !== false) {
            echo "  {$CHECK} SSH Connection to GitHub Successful\n";
        }
        else {
            // It might be a permission issue or key issue, but we report what we see
            echo "  {$YELLOW}⚠️  SSH Connection Warning: Could not verify 'successfully authenticated' message.\n";
            echo "      Output: " . trim($ssh_check) . "\n";
        }

    }
    else {
        echo "  {$CROSS} No GitHub remote found. Run `git remote add origin ...`\n";
    }
}
else {
    echo "  {$CROSS} Git not initialized. Run `git init` first.\n";
}

echo "\n{$BLUE}========================================{$RESET}\n";
echo "{$YELLOW}       END OF CHECKUP       {$RESET}\n";
echo "{$BLUE}========================================{$RESET}\n";
?>