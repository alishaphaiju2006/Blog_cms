<?php
session_start();
include "db.php";

$result = $conn->query(
    "SELECT * FROM posts ORDER BY created_at DESC LIMIT 3"
);

while ($row = $result->fetch_assoc()) {
?>
    <section class="blog-post">
        <h2><?= htmlspecialchars($row['title']) ?></h2>

        <p class="date">
            Published: <?= $row['created_at'] ?>
        </p>

        <p>
            <?= substr($row['content'], 0, 150) ?>...
        </p>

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
<?php
}
?>
