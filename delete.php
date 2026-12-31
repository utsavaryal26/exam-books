<?php
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM exam_books WHERE bookID = ?');
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) {
    exit('Book not found.');
}

// Delete only when the button is pressed, never from the link itself
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM exam_books WHERE bookID = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Delete Book</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Delete Book</h1>
<p>Are you sure you want to delete <strong><?= htmlspecialchars($book['title']) ?></strong>?</p>
<form method="post">
  <button type="submit">Yes, delete</button>
  <a href="index.php">Cancel</a>
</form>
</body>
</html>