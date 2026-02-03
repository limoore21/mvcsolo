<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require("models/book.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filename = uploadImage($_FILES['cover']);
    addBook($_POST['title'], $_POST['author'], $_POST['description'], $filename);

    header('Location: index.php');
    exit();
}