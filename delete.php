<?php
require "connect.php";

if(!isset($_GET['id'])) {
	die("Book ID is missing!");
}

//Get book id
$id=$_GET['id'];

//delete book using prepared statement
$sql = "DELETE FROM books WHERE book_id = :id";

$stmt = $pdo ->prepare($sql);

$stmt->execute([
	':id'=>$id
]);
//Redirect to index page
header("location:index.php");
exit;
?>