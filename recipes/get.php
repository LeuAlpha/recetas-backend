<?php
header("Content-Type: application/json");
error_reporting(0);
require_once "../config/database.php";

$result = $conn->query("SELECT * FROM recipes ORDER BY id DESC");
$recipes = [];

while ($row = $result->fetch_assoc()) {
  $recipes[] = $row;
}

echo json_encode($recipes);
