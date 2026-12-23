<?php
require "connect.php";

if (!isset($_GET['id'])){
	die("Book ID is missing!");
}

$id=$_GET['id'];

$sql="SELECT * FROM books WHERE book_id= :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$book = $stmt->fetch();

if (!$book){
	die("Book not found!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){

	$title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $published_year = $_POST['published_year'];
    $availability = $_POST['availability'];

    $sql = "UPDATE books SET 
    		title = :title,
    		author=:author,
    		category=:category,
    		published_year=:published_year,
    		availability=:availability
    		WHERE book_id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':title' => $title,
        ':author' => $author,
        ':category' => $category,
        ':published_year' => $published_year,
        ':availability' => $availability,
        ':id'=> $id
    ]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Edit book</h1>

    <form action="edit.php?id=<?= (int)$id ?>" method="POST">

        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title"
        value="<?= htmlspecialchars($book['title'],ENT_QUOTES,'UTF-8')?>"required>
        <br><br>

        <label for="author">Author:</label><br>
        <input type="text" id="author" name="author"
        value="<?= htmlspecialchars($book['author'],ENT_QUOTES,'UTF-8')?>" required>
        <br><br>

        <label for="category">Category:</label><br>

        <select name="category" id="category" required>
            <option value="">Select a category</option>
            <option value="storybook" <?= $book['category']=== 'storybook' ? 'selected' : ''?>>Storybook</option>
            <option value="novel" <?= $book['category'] === 'novel' ? 'selected' : ''?>>Novel</option>
            <option value="article" <?= $book['category'] === 'novel' ? 'selected' : ''?>>Article</option>
            <option value="magazine" <?= $book['category'] === 'novel' ? 'selected': ''?>>Magazine</option>
        </select>
        <br><br>

        <label for="published_year">Published Year:</label><br>
        <input type="number" id="published_year" name="published_year" required>
        <br><br>

        <label>Availability:</label><br>

        <input type="radio" id="yes" name="availability" value="yes" <?= $book['availability'] === 'yes' ? 'checked' : ''?>required>
        <label for="yes">Yes</label><br>

        <input type="radio" id="no" name="availability" value="no" <?= $book['availability'] === 'no' ? 'checked' : ''?> required>
        <label for="no">No</label>
        <br><br>

        <button type="submit">Edit</button>

    </form>

</body>
</html>