<?php
//Router: index.php is your front controller. It reads $_GET['route'] and loads the correct controller function.
require_once 'Controllers/coffee-controller.php';

# Get the route from query param or from the PATH_INFO-style value
$route = $_GET['route'] ?? trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), "/");
// normalize empty to home
$route = $route === '' ? 'home' : $route;

switch ($route) {
    case 'home':
        showHomePage();
        break;
    case 'menu':
        showMenu();
        break;
    case 'about':
        showAboutPage();
        break;
    case 'specials':
        showSpecials();
        break;
    case 'locations':
        showLocations();
        break;
    default:
        http_response_code(404);
        echo "<h1>404 Not Found</h1>";
        echo "<p>Route '" . htmlspecialchars($route) . "' not found.</p>";
        break;
}
