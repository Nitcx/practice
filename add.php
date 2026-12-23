<?php
require "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $published_year = $_POST['published_year'];
    $availability = $_POST['availability'];

    $sql = "INSERT INTO books
            (title, author, category, published_year, availability)
            VALUES
            (:title, :author, :category, :published_year, :availability)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':title' => $title,
        ':author' => $author,
        ':category' => $category,
        ':published_year' => $published_year,
        ':availability' => $availability
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Library Management</h1>

    <form action="add.php" method="POST">

        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title" required>
        <br><br>

        <label for="author">Author:</label><br>
        <input type="text" id="author" name="author" required>
        <br><br>

        <label for="category">Category:</label><br>

        <select name="category" id="category" required>
            <option value="">Select a category</option>
            <option value="storybook">Storybook</option>
            <option value="novel">Novel</option>
            <option value="article">Article</option>
            <option value="magazine">Magazine</option>
        </select>
        <br><br>

        <label for="published_year">Published Year:</label><br>
        <input type="number" id="published_year" name="published_year" required>
        <br><br>

        <label>Availability:</label><br>

        <input type="radio" id="yes" name="availability" value="yes" required>
        <label for="yes">Yes</label><br>

        <input type="radio" id="no" name="availability" value="no">
        <label for="no">No</label>
        <br><br>

        <button type="submit">Add Book</button>

    </form>

</body>
</html>
