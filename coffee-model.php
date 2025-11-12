<?php 
//Model: One function that returns all rows from the beverages table. Name files and functions your way (not copies of class examples).
require_once 'Models/db.php';
function getAllCoffees(){
    $pdo = getPDO();
    $stmt = $pdo->query("SELECT * FROM beverages");
    return $stmt->fetchAll();
}
?>