<?php
include "../db.php";

$offset = (int)$_GET['offset'];

$result = $conn->query(
    "SELECT * FROM posts ORDER BY created_at DESC LIMIT 3 OFFSET $offset"
);

while ($row = $result->fetch_assoc()) {
    echo "
    <section class='blog-post'>
        <h2>{$row['title']}</h2>
        <p class='date'>Published: {$row['created_at']}</p>
        <p>" . substr($row['content'], 0, 150) . "...</p>
        <a href='single.php?id={$row['id']}'>Read More</a>
    </section>";
}
