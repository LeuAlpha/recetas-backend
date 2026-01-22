<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST");

require_once("../config/database.php");

$method = $_POST["_method"] ?? $_SERVER["REQUEST_METHOD"];

switch ($method) {

  // ================= GET =================
  case "GET":
    if (isset($_GET["id"])) {
      $stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
      $stmt->execute([$_GET["id"]]);
      echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    } else {
      $stmt = $pdo->query("SELECT * FROM recipes ORDER BY created_at DESC");
      echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    break;

  // ================= POST (CREATE) =================
  case "POST":
    $title = $_POST["title"] ?? "";
    $ingredients = $_POST["ingredients"] ?? "";
    $instructions = $_POST["instructions"] ?? "";
    $imagePath = null;

    if (!empty($_FILES["image"])) {
      $uploadDir = "../uploads/";
      if (!is_dir($uploadDir)) mkdir($uploadDir);

      $fileName = uniqid() . "_" . basename($_FILES["image"]["name"]);
      $targetPath = $uploadDir . $fileName;

      if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath)) {
        $imagePath = "uploads/" . $fileName;
      }
    }

    $stmt = $pdo->prepare(
      "INSERT INTO recipes (title, ingredients, instructions, image) VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$title, $ingredients, $instructions, $imagePath]);

    echo json_encode(["message" => "Receta creada"]);
    break;

  // ================= PUT (UPDATE) =================
  case "PUT":
    $id = $_GET["id"] ?? null;
    if (!$id) {
      http_response_code(400);
      echo json_encode(["error" => "ID requerido"]);
      exit;
    }

    $title = $_POST["title"] ?? "";
    $ingredients = $_POST["ingredients"] ?? "";
    $instructions = $_POST["instructions"] ?? "";

    $stmt = $pdo->prepare(
      "UPDATE recipes SET title=?, ingredients=?, instructions=? WHERE id=?"
    );
    $stmt->execute([$title, $ingredients, $instructions, $id]);

    echo json_encode(["message" => "Receta actualizada"]);
    break;

  // ================= DELETE =================
  case "DELETE":
    $id = $_GET["id"] ?? null;
    if (!$id) {
      http_response_code(400);
      echo json_encode(["error" => "ID requerido"]);
      exit;
    }

    $stmt = $pdo->prepare("DELETE FROM recipes WHERE id=?");
    $stmt->execute([$id]);

    echo json_encode(["message" => "Receta eliminada"]);
    break;

  default:
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido"]);
}
