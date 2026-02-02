<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query(
        "SELECT * FROM users WHERE email='$email' AND password='$password'"
    );

    if ($result->num_rows === 1) {
        $_SESSION['admin'] = true;
        header("Location: add_post.php");
        exit();
    } else {
        $error = "Invalid Login";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #543310, #74512D);
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            background: #F8F4E1;
            padding: 35px;
            width: 360px;
            text-align: center;
            border-radius: 18px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        h2 {
            margin-bottom: 25px;
            color: #6F4E37;
        }

        input {
            width: 95%;
            padding: 14px;
            margin-bottom: 15px;
            border-radius: 100px;
            border: 1px solid #f1c6d8;
            background: #fff7fb;
            font-size: 14px;
        }

        button {
            width: 30%;
            padding: 14px;
            margin-top: 10px;
            background: linear-gradient(135deg, #DBB5B5, #987070);
            color: white;
            border: none;
            border-radius: 100px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        button:hover {
            opacity: 0.8;
        }

        .error {
            color: #d63384;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .bear {
            width: 100px;
            max-width: 100%;
            display: block;
            margin: 40px auto; 
        }

        .Welcome {
            font-weight: bold;
            font-size: 20px;
            margin-left: 30px;
        }
  
    </style>
</head>
<body>

<div class="login-card">
    <h2> Admin Login</h2>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder=" Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <img src="Images/bear.png" class="bear">
    <p class="Welcome">Hello Welcome!!</p>
</div>

</body>
</html>
