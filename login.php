<?php
session_start();

$usernameBenar = "admin";
$passwordBenar = "123";

if (isset($_POST['login'])) {
    if ($_POST['username'] == $usernameBenar && $_POST['password'] == $passwordBenar) {
        $_SESSION['login'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Login gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login SIAKAD MINI</h2>

<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button name="login">Login</button>
</form>

</body>
</html>