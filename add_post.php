<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = "Admin";

    $imageName = "";

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $target = "Images/posts/" . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $stmt = $conn->prepare(
        "INSERT INTO posts (title, content, image, author) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $title, $content, $imageName, $author);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Blog</title>

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #A67B5B;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            background: #FFDBB5;
            padding: 35px;
            width: 480px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #6C4E31;
        }

        input, textarea {
            width: 95%;
            padding: 14px;
            margin-bottom: 15px;
            border-radius: 12px;
            border: 1px solid #f1c6d8;
            font-size: 14px;
            background: #fff7fb;
        }

        input[type="file"] {
            padding: 5px;
            background: white;
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 30%;
            padding: 14px;
            background: linear-gradient(135deg, #503C3C, #7E6363);
            color: white;
            border: none;
            font-size: 15px;
            border-radius: 14px;
            cursor: pointer;
            font-weight: bold;
            margin-left: 170px;
        }

        button:hover {
            opacity: 0.7;
        }

        .logout {
            text-align: center;
            margin-top: 18px;
        }

        .logout a {
            text-decoration: none;
            color: #888;
            font-size: 14px;
        }

        .logout a:hover {
            color: #d63384;
        }

        /* Title + image layout */
        .title-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            margin-bottom: 25px;
        }

        /* Keep your h2 styling */
        .title-row h2 {
            margin: 0;
        }

        /* Image beside the title */
        .pugu-title {
            width: 70px;       /* make bigger/smaller here */
            height: auto;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="title-row">
        <h2>Add a New Blog</h2>
        <img src="Images/pugu.png" class="pugu-title" alt="Pugu">
    </div>

    <!-- enctype is REQUIRED for image upload -->
    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="title" placeholder="✨ Blog title" required>

        <textarea name="content" rows="8" placeholder="💭 Write your thoughts here..." required></textarea>

        <input type="file" name="image" accept="image/*">

        <button name="submit">Save Blog</button>
    </form>

    <div class="logout">
        <a href="logout.php">Logout</a>
    </div>
</div>

</body>
</html>

