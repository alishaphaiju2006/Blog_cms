<?php
include "db.php";

$search = isset($_GET['query']) ? $_GET['query'] : "";

$sql = "
    SELECT * FROM posts
    WHERE title LIKE '%$search%'
       OR content LIKE '%$search%'
    ORDER BY created_at DESC
";

$result = $conn->query($sql);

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

</section>
<?php } ?>
