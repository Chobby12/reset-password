<?php
include 'server.php';

$message = "";

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $newPassword = mysqli_real_escape_string($db, $_POST['password']);

    // Check if email exists
    $checkEmail = "SELECT * FROM tbl_member WHERE email='$email'";
    $result = mysqli_query($db, $checkEmail);

    if (mysqli_num_rows($result) > 0) {

        // OPTIONAL BUT RECOMMENDED: hash password
        // $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $update = "UPDATE tbl_member 
                   SET password='$newPassword' 
                   WHERE email='$email'";

        if (mysqli_query($db, $update)) {
            $message = "<span style='color:green;'>Password updated successfully.</span>";
        } else {
            $message = "<span style='color:red;'>Failed to update password.</span>";
        }

    } else {
        $message = "<span style='color:red;'>Email address not found.</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set New Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #fff;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        p {
            font-size: 14px;
            color: #555;
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #1e90ff;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #187bcd;
        }

        .message {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Set New Password</h2>

    <form method="post">
        <label>Email Address</label>
        <input type="email" name="email" required placeholder="example@email.com">

        <label>New Password</label>
        <input type="password" name="password" required placeholder="Enter new password">

        <button type="submit" name="submit">Update Password</button>
    </form>

    <div class="message">
        <?php echo $message; ?>
    </div>
</div>

</body>
</html>
