<?php
require "connect.php";

$stmt=$pdo->query("SELECT * FROM books");

$books=$stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
<title>Library Management</title>
<meta charset="utf-8">
<link rel="stylesheet" type="text/css" href="style.css">
</head>

<a href="add.php">Add new books</a>
<body>

<h1>Library management</h1>

<table>
	<tr>
		<th>ID</th>
		<th>Title</th>
		<th>Author</th>
		<th>Category</th>
		<th>Published_year</th>
		<th>Availability</th>
	</tr>

	<?php foreach($books as $rows): ?>
	<tr>
		<td><?= htmlspecialchars($rows['book_id'],ENT_QUOTES,'UTF-8')?></td>
		<td><?=htmlspecialchars($rows['title'],ENT_QUOTES,'UTF-8')?></td>
		<td><?=htmlspecialchars($rows['author'],ENT_QUOTES,'UTF-8')?></td>
		<td><?=htmlspecialchars($rows['category'],ENT_QUOTES,'UTF-8')?></td>
		<td><?=htmlspecialchars($rows['published_year'],ENT_QUOTES,'UTF-8')?></td>
		<td><?=htmlspecialchars($rows['availability'],ENT_QUOTES,'UTF-8')?></td>
		<td>
			<a href="edit.php?id=<?= $rows['book_id'] ?>">Edit</a>
			<a href="delete.php?id=<?= $rows['book_id'] ?>"onclick="return confirm('Are you sure you want to delete this book?')">Delete</a>
		</td>
	</tr>
	<?php endforeach; ?>

</table>

</body>
</html>