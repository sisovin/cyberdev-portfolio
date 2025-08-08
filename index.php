<?php
session_start();

// Initialize dark mode
if (!isset($_SESSION['dark_mode'])) {
    $_SESSION['dark_mode'] = true;
}
if (isset($_GET['dark_mode'])) {
    $_SESSION['dark_mode'] = $_GET['dark_mode'] === '1';
}

// Get current page
$page = isset($_GET['page']) ? strtolower($_GET['page']) : 'home';
if (!in_array($page, ['home', 'about', 'projects', 'articles'])) {
    $page = 'home';
}

// Include components
require_once 'config/db.php';
require_once 'components/navbar.php';
require_once 'components/footer.php';
require_once 'components/homepage.php';
require_once 'components/aboutpage.php';
require_once 'components/projectspage.php';
require_once 'components/articlespage.php';

$dark_mode = $_SESSION['dark_mode'];
$body_class = $dark_mode ? 'dark' : '';

$page_content = '';
switch ($page) {
    case 'home':
        $page_content = render_homepage();
        break;
    case 'about':
        $page_content = render_aboutpage($pdo);
        break;
    case 'projects':
        $page_content = render_projectspage($pdo);
        break;
    case 'articles':
        $page_content = render_articlespage($pdo);
        break;
}
?>
<!DOCTYPE html>
<html lang="en" class="<?php echo $body_class; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CYBERDEV - Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="assets/css/custom.css" rel="stylesheet">
</head>
<body class="min-h-screen transition-colors duration-500 bg-gray-900 text-white">
    <?php echo render_navbar($page, $dark_mode); ?>
    <?php echo $page_content; ?>
    <?php echo render_footer(); ?>
</body>
</html>