<?php
session_start();

$usernameErr = $passwordErr = $loginErr = "";
$username = $password = "";

/* Demo User Data */
$validUsername = "admin";
$validPassword = "Admin123"; // Minimum 8 characters

/* Clean Input Function */
function cleanInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

/* Form Submit */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

// Username Validation
 if (empty($_POST["username"])) {
 $usernameErr = "Username is required";
} else {
$username = cleanInput($_POST["username"]);
if (!preg_match("/^[a-zA-Z0-9_ ]*$/", $username)) {
$usernameErr = "Only letters, numbers and underscore allowed";
     }
    }

// Password Validation
if (empty($_POST["password"])) {
$passwordErr = "Password is required";
 } else {
 $password = cleanInput($_POST["password"]);

 if (strlen($password) < 8) {
$passwordErr = "Password must be at least 8 characters";
 }
    }

// Login Check
 if (!$usernameErr && !$passwordErr) {
if ($username == $validUsername && $password == $validPassword) {
$_SESSION["username"] = $username;
 header("Location: dashboard.php");
 exit();
 } else {
$loginErr = "Invalid username or password";
 }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
 <title>Login Page</title>

<style>
 body {
 font-family: Arial, sans-serif;
background: #f4f6f9;
 }

 .login-box {
 width: 420px;
 margin: 70px auto;
 background: white;
 padding: 30px;
 border-radius: 8px;
box-shadow: 0 0 12px rgba(0,0,0,0.12);
 }

 h2 {
text-align: center;
margin-bottom: 25px;
  }

table {
width: 100%;
 }

 td {
 padding: 8px;
 }

 td:first-child {
 width: 110px;
 font-weight: bold;
}

input[type="text"],
input[type="password"] {
 width: 95%;
 padding: 8px;
border: 1px solid #ccc;
border-radius: 4px;
 }

 input[type="submit"] {
 background: #28a745;
 color: white;
 border: none;
padding: 10px 18px;
 border-radius: 4px;
cursor: pointer;
 }

 input[type="submit"]:hover {
 background: #218838;
 }

.error {
 color: red;
 font-size: 13px;
  }

.required {
 color: red;
 }

.center {
 text-align: center;
 }

 a {
 text-decoration: none;
color: blue;
        }
</style>
</head>

<body>

<div class="login-box">

 <h2>User Login</h2>
 <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

 <table>
 <tr>
<td>Username <span class="required">*</span></td>
<td>
<input type="text" name="username" value="<?= $username ?>">
<div class="error"><?= $usernameErr ?></div>
</td>
</tr>

<tr>
<td>Password <span class="required">*</span></td>
<td>
<input type="password" name="password">
<div class="error"><?= $passwordErr ?></div>
</td>
</tr>

<tr>
<td></td>
<td>
<input type="checkbox"> Remember Me
</td>
</tr>

<tr>
<td></td>
<td>
<input type="submit" value="Login">
</td>
</tr>

<tr>
<td></td>
<td class="error"><?= $loginErr ?></td>
</tr>

<tr>
<td></td>
<td>
<a href="#">Forgot Password?</a>
</td>
</tr>

<tr>
<td></td>
<td>
 Don't have account? <a href="signup.php">Sign Up</a>
</td>
</tr>

</table>

</form>

</div>

</body>
</html>