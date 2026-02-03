<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'models/book.php';

$books = getBooks();

include 'view/index.view.show.php';