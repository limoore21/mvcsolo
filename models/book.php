<?php
function uploadImage($file) {
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = uniqid() . '.' . $extension;
move_uploaded_file($file['tmp_name'], 'uploads/' . $filename);
return $filename;
}

function getBooks() {
$pdo = new PDO('mysql:host=localhost;dbname=books_catalog', 'root', '');
$statement = $pdo->prepare("SELECT * FROM books");
$statement->execute();
return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function addBook($title, $author, $description, $cover) {
$pdo = new PDO('mysql:host=localhost;dbname=books_catalog', 'root', '');
$sql = "INSERT INTO books (title, author, description, cover) VALUES (:title, :author, :description, :cover)";
$statement = $pdo->prepare($sql);
$statement->execute([
'title'       => $title,
'author'      => $author,
'description' => $description,
'cover'       => $cover
]);
}