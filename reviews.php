<?php
require 'connect.php';

$sql = 'SELECT exam_books.title, exam_reviews.comment
        FROM exam_books
        LEFT JOIN exam_reviews ON exam_reviews.bookID = exam_books.bookID
        ORDER BY exam_books.bookID';
$rows = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Book Reviews</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Book Reviews</h1>

<div class="book-list">
  <?php foreach ($rows as $row): ?>
    <div class="card">
      <p>Title: <?= htmlspecialchars($row['title']) ?></p>
      <p>Review: <?= htmlspecialchars($row['comment'] ?? 'No reviews yet') ?></p>
    </div>
  <?php endforeach; ?>
</div>
</body>
</html>