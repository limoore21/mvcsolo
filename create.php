<!doctype html>
<html lang="кг">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    <title>Обложки книг и их авторы</title>
</head>
<body>
<form action="store.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Название" required><br>
    <input type="text" name="author" placeholder="Автор" required><br>
    <textarea name="description" placeholder="Описание"></textarea><br>
    <input type="file" name="cover" required><br>
    <button type="submit">Добавить книгу</button>
</form>
</form>
</body>
</html>
