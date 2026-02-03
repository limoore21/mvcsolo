
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<a href="create.php" class="btn btn-primary mb-4">Добавить пост</a>

<?php foreach ($books as $book): ?>
    <div class="card mb-3 p-3">
        <h2><?= htmlspecialchars($book['title']) ?></h2>
        <p><strong>Автор:</strong> <?= htmlspecialchars($book['author']) ?></p>
        <p><?= htmlspecialchars($book['description']) ?></p>
        <?php if ($book['cover']): ?>
            <img src="uploads/<?= $book['cover'] ?>" alt="Обложка" width="200">
        <?php endif; ?>
    </div>
<?php endforeach; ?>
</body>
</html>