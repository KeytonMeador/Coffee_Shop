<?php
// Controller: At least one file containing functions for each route (home, menu, others). The controller should fetch data from the model and include the appropriate view.

require_once "Models/coffee-model.php";

$header = __DIR__ . '/../Partials/header.php';
$footer = __DIR__ . '/../Partials/footer.php';

function showHomePage()
{
    global $header;
    global $footer;
    $coffees = getAllCoffees();
    include $header;
    include "Views/home.php";
    include $footer;
}
function showMenu()
{
    global $header;
    global $footer;
    $coffees = getAllCoffees();

    // Filtering: ?available=1
    if (isset($_GET['available']) && $_GET['available'] === '1') {
        $coffees = array_filter($coffees, function ($c) {
            $a = $c['available'] ?? $c['status'] ?? '';
            return $a === '1' || strtolower($a) === 'available' || strtolower($a) === 'yes';
        });
    }

    // Sorting: ?sort=price or ?sort=price_desc
    if (isset($_GET['sort'])) {
        $sort = $_GET['sort'];
        if ($sort === 'price' || $sort === 'price_asc') {
            usort($coffees, function ($a, $b) {
                return (float)$a['price'] <=> (float)$b['price'];
            });
        } elseif ($sort === 'price_desc') {
            usort($coffees, function ($a, $b) {
                return (float)$b['price'] <=> (float)$a['price'];
            });
        }
    }
    include $header;
    include "Views/menu.php";
    include $footer;
}
function showAboutPage()
{
    global $header;
    global $footer;
    $coffees = getAllCoffees();
    include $header;
    include "Views/about.php";
    include $footer;
}

function showSpecials()
{
    global $header;
    global $footer;
    $coffees = getAllCoffees();
    include $header;
    include "Views/specials.php";
    include $footer;
}

function showLocations()
{
    // locations don't need DB, but we'll keep signature consistent
    global $header;
    global $footer;
    include $header;
    include "Views/locations.php";
    include $footer;
}
