<!DOCTYPE html>
<html>
<head>
    <title>Blog - All Posts</title>
</head>
<body>
    <h1>All Posts</h1>
    <ul>
        <?php foreach($posts as $post): ?>
            <li>
                <a href="/mvc-curd/index.php?url=post/show/<?php echo $post['id']; ?>">
                    <?php echo htmlspecialchars($post['title']); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
