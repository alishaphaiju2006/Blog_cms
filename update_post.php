<?php
session_start();
include "db.php";

/* Protect page */
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = 0;
$title = "";
$content = "";
$currentImage = "";

/* ===== LOAD POST ===== */
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $result = $conn->query("SELECT * FROM posts WHERE id = $id");

    if ($result->num_rows === 0) {
        die("Post not found");
    }

    $post = $result->fetch_assoc();
    $title = $post['title'];
    $content = $post['content'];
    $currentImage = $post['image'];
}

/* ===== UPDATE POST ===== */
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    $imageSQL = "";

    // If a new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $newImage = time() . "_" . basename($_FILES['image']['name']);
        $targetPath = "Images/posts/" . $newImage;

        move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);

        $imageSQL = ", image = '$newImage'";
    }

    $conn->query(
        "UPDATE posts 
         SET title = '$title', content = '$content' $imageSQL
         WHERE id = $id"
    );

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Blog</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh; 
            background: #987070;
            font-family: Arial, sans-serif;
            justify-content: center;
            
        }

        .edit-box {
            background: #F1E5D1;
            width: 460px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            margin: 40px auto; 
        }

        h2 {
            text-align: center;
            color: #543310;
            margin-bottom: 20px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 150px;
        }

        .current-image {
            margin-bottom: 15px;
            text-align: center;
        }

        .current-image img {
            max-width: 100%;
            border-radius: 10px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #C39898;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }

        button:hover {
            background: #7E6363;
        }

        .back {
            text-align: center;
            margin-top: 15px;
        }

        .back a {
            text-decoration: none;
            color: #555;
        }
    </style>
</head>
<body>

<div class="edit-box">
    <h2>Edit Blog</h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $id ?>">

        <input type="text" name="title"
               value="<?= htmlspecialchars($title) ?>" required>

        <textarea name="content" rows="8" required><?= htmlspecialchars($content) ?></textarea>

        <?php if (!empty($currentImage)) { ?>
            <div class="current-image">
                <p>Current Image</p>
                <img src="Images/posts/<?= htmlspecialchars($currentImage) ?>">
            </div>
        <?php } ?>

        <input type="file" name="image" accept="image/*">

        <button type="submit" name="update">Update Blog</button>
    </form>

    <div class="back">
        <a href="index.php">← Back</a>
    </div>
</div>

</body>
</html>
