<?php
include "db.php";

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM posts WHERE id = $id");
$post = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $post['title']; ?></title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

<header>
    <h1>🩶 My Blog 🩶</h1>
    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<main>
    <section class="blog-post">
        <h2><?php echo $post['title']; ?></h2>

        <?php if (!empty($post['image'])) { ?>
            <img 
                src="Images/posts/<?= $post['image'] ?>" 
                class="single-post-image"
                alt="Blog image">
        <?php } ?>

        <p class="date">
            Published: <?php echo $post['created_at']; ?>
        </p>

        <p>
            <?php echo $post['content']; ?>
        </p>

        <br>
        <a href="index.php">← Back to Home</a>
    </section>
</main>

<footer>
    <p>&copy; 2026 My Blog</p>
</footer>

</body>
</html>
