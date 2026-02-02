<?php
session_start();
include "db.php";

/* ===== PAGINATION SETUP ===== */
$limit = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capy Blog</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="CSS/style.css?v=4">
</head>
<body>

<header>
    <div class="header-title">
        <h1>Capy Blog</h1>
        <img src="Images/cop.png" class="header-capy" alt="Capy mascot">
    </div>

    <nav>
        <a href="index.php">Home</a>

        <?php if (isset($_SESSION['admin'])) { ?>
            <a href="add_post.php">Add Blog</a>
            <a href="logout.php">Logout</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
        <?php } ?>
    </nav>
</header>

<main>

    <img src="Images/bear.png" class="bear" alt="Bear">

    <!-- Search bar -->
    <div class="search-row">
        <input type="text" id="search" placeholder="Search blogs...">
        <img src="Images/cap.png" class="search-cap-outside" alt="Cap">
    </div>

    <div id="posts">
        <?php
        $result = $conn->query(
            "SELECT * FROM posts 
             ORDER BY created_at DESC 
             LIMIT $limit OFFSET $offset"
        );

        while ($row = $result->fetch_assoc()) {
        ?>
            <section class="blog-post">

                <?php if (!empty($row['image'])) { ?>
                    <img src="Images/posts/<?= htmlspecialchars($row['image']) ?>"
                         class="post-image"
                         alt="Blog image">
                <?php } ?>

                <h2><?= htmlspecialchars($row['title']) ?></h2>

                <p class="date"><?= $row['created_at'] ?></p>

                <div class="text">
                    <?= htmlspecialchars(substr($row['content'], 0, 120)) ?>...
                </div>

                <a href="single.php?id=<?= $row['id'] ?>">Read More</a>

                <?php if (isset($_SESSION['admin'])) { ?>
                    <div class="admin-actions">
                        <a href="update_post.php?id=<?= $row['id'] ?>">✏️ Edit</a>
                        <a href="delete_post.php?id=<?= $row['id'] ?>"
                           onclick="return confirm('Delete this blog?')"
                           class="delete-btn">🗑 Delete</a>
                    </div>
                <?php } ?>

            </section>
        <?php } ?>
    </div>

    <!-- Pagination -->
    <?php
    $countResult = $conn->query("SELECT COUNT(*) AS total FROM posts");
    $totalPosts = $countResult->fetch_assoc()['total'];
    $totalPages = ceil($totalPosts / $limit);
    ?>

    <?php if ($totalPages > 1) { ?>
        <div class="pagination">
            <?php if ($page > 1) { ?>
                <a href="?page=<?= $page - 1 ?>">Prev</a>
            <?php } ?>

            <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                <a href="?page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php } ?>

            <?php if ($page < $totalPages) { ?>
                <a href="?page=<?= $page + 1 ?>">Next</a>
            <?php } ?>
        </div>
    <?php } ?>

</main>

<footer>
    <p>&copy; 2026 My Blog</p>
</footer>

<script src="JS/script.js"></script>
</body>
</html>
