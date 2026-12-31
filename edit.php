<?php
require 'connect.php';

// 1. Check the id in the URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// 2. Load that book
$stmt = $pdo->prepare('SELECT * FROM exam_books WHERE bookID = ?');
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) {
    exit('Book not found.');
}

// 3. Fill the form with the saved values
$title = $book['title'];
$pages = $book['pages'];
$error = '';

// 4. Save the changes when the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $pages = trim($_POST['pages'] ?? '');
    $pagesNumber = filter_var($pages, FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 100) {
        $error = 'Enter a title of up to 100 characters.';
    } elseif ($pagesNumber === false || $pagesNumber < 1) {
        $error = 'Enter a whole number of pages.';
    } else {
        $stmt = $pdo->prepare('UPDATE exam_books SET title = ?, pages = ? WHERE bookID = ?');
        $stmt->execute([$title, $pagesNumber, $id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Book</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Edit Book</h1>

<?php if ($error): ?>
  <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
  <label>Title: <input type="text" name="title" maxlength="100" required value="<?= htmlspecialchars($title) ?>"></label>
  <label>Pages: <input type="number" name="pages" min="1" required value="<?= htmlspecialchars($pages) ?>"></label>
  <button type="submit">Save</button>
</form>
<p><a href="index.php">Cancel</a></p>
</body>
</html>