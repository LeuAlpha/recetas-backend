<?php
require_once "../config/database.php";

$id = $_POST['id'];
$title = $_POST['title'];
$ingredients = $_POST['ingredients'];
$instructions = $_POST['instructions'];

$imagePath = null;

if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
  $uploadDir = "../uploads/";
  if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

  $fileName = uniqid() . "_" . basename($_FILES["image"]["name"]);
  $targetFile = $uploadDir . $fileName;
  move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
  $imagePath = "uploads/" . $fileName;
}

if ($imagePath) {
  $stmt = $conn->prepare("UPDATE recipes SET title=?, ingredients=?, instructions=?, image=? WHERE id=?");
  $stmt->bind_param("ssssi", $title, $ingredients, $instructions, $imagePath, $id);
} else {
  $stmt = $conn->prepare("UPDATE recipes SET title=?, ingredients=?, instructions=? WHERE id=?");
  $stmt->bind_param("sssi", $title, $ingredients, $instructions, $id);
}

$stmt->execute();

echo json_encode(["success" => true]);
