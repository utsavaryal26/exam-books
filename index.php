<?php
require 'connect.php';

$error = '';

// Runs only when the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $pages = filter_var($_POST['pages'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 100) {
        $error = 'Enter a title of up to 100 characters.';
    } elseif ($pages === false || $pages < 1) {
        $error = 'Enter a whole number of pages.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO exam_books (title, pages) VALUES (?, ?)');
        $stmt->execute([$title, $pages]);
        header('Location: index.php');
        exit;
    }
}

// Read all rows into an array
$books = $pdo->query('SELECT * FROM exam_books ORDER BY bookID')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>My Books</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>My Books</h1>

<?php if ($error): ?>
  <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
  <label>Title: <input type="text" name="title" maxlength="100" required></label>
  <label>Pages: <input type="number" name="pages" min="1" required></label>
  <button type="submit">Add book</button>
</form>

<div class="book-list">
  <?php foreach ($books as $book): ?>
    <div class="card">
      <p>Book ID: <?= htmlspecialchars($book['bookID']) ?></p>
      <p>Title: <?= htmlspecialchars($book['title']) ?></p>
      <p>Pages: <?= htmlspecialchars($book['pages']) ?></p>
      <a href="edit.php?id=<?= (int) $book['bookID'] ?>">Edit</a>
      <a href="delete.php?id=<?= (int) $book['bookID'] ?>">Delete</a>
    </div>
  <?php endforeach; ?>
</div>
</body>
</html>