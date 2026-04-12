<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Tylko metoda POST']);
    exit;
}

$name        = trim($_POST['name'] ?? '');
$category    = trim($_POST['category'] ?? '');
$muscle      = trim($_POST['muscle_group'] ?? '');
$description = trim($_POST['description'] ?? '');
$difficulty  = trim($_POST['difficulty'] ?? 'sredni');
$image_url   = trim($_POST['image_url'] ?? '');
$video_url   = trim($_POST['video_url'] ?? '');

if (empty($name) || empty($category)) {
    echo json_encode(['error' => 'Nazwa i kategoria są wymagane']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO exercises (name, category, muscle_group, description, difficulty, image_url, video_url)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$name, $category, $muscle, $description, $difficulty, $image_url, $video_url]);
    $id = $pdo->lastInsertId();
    echo json_encode(['success' => true, 'id' => $id, 'message' => "Dodano ćwiczenie: $name"]);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>