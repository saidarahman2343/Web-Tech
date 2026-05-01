<?php
session_start();

$nameErr = $emailErr = $usernameErr = $passwordErr = $confirmErr = $genderErr = "";
$name = $email = $username = $gender = "";
$successMsg = "";

/* Clean Input */
function cleanInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

/* Form Submit */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Full Name
    if (empty($_POST["name"])) {
        $nameErr = "Full Name is required";
    } else {
        $name = cleanInput($_POST["name"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Only letters and spaces allowed";
        }
    }

    // Email
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = cleanInput($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    // Username
    if (empty($_POST["username"])) {
        $usernameErr = "Username is required";
    } else {
        $username = cleanInput($_POST["username"]);
        if (!preg_match("/^[a-zA-Z0-9_]*$/", $username)) {
            $usernameErr = "Only letters, numbers, underscore allowed";
        }
    }

    // Password
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        $password = cleanInput($_POST["password"]);

        if (strlen($password) < 8) {
            $passwordErr = "Minimum 8 characters required";
        } elseif (
            !preg_match("/[A-Z]/", $password) ||
            !preg_match("/[a-z]/", $password) ||
            !preg_match("/[0-9]/", $password)
        ) {
            $passwordErr = "Use uppercase, lowercase & number";
        }
    }

    // Confirm Password
    if (empty($_POST["confirm_password"])) {
        $confirmErr = "Confirm Password is required";
    } else {
        $confirmPassword = cleanInput($_POST["confirm_password"]);

        if ($_POST["password"] != $_POST["confirm_password"]) {
            $confirmErr = "Passwords do not match";
        }
    }

    // Gender
    if (empty($_POST["gender"])) {
        $genderErr = "Gender is required";
    } else {
        $gender = cleanInput($_POST["gender"]);
    }

    // Success
    if (
        !$nameErr &&
        !$emailErr &&
        !$usernameErr &&
        !$passwordErr &&
        !$confirmErr &&
        !$genderErr
    ) {
        $successMsg = "Registration Successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up Page</title>

    <style>
     body {
     font-family: Arial, sans-serif;
    background: #f4f6f9;
    }

    .signup-box {
    width: 500px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 0 12px rgba(0,0,0,0.12);
     }

    h2 {
    text-align: center;
    margin-bottom: 20px;
     }

    table {
    width: 100%;
     }

     td {
    padding: 8px;
    vertical-align: top;
    }

    td:first-child {
    width: 140px;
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

    .success {
    color: green;
    text-align: center;
    font-weight: bold;
    margin-bottom: 15px;
     }

    .required {
     color: red;
     }

    a {
    text-decoration: none;
    color: blue;
     }
</style>
</head>

<body>

<div class="signup-box">

<h2>Create Account</h2>

<?php if($successMsg): ?>
<div class="success"><?= $successMsg ?></div>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

<table>

<tr>
<td>Full Name <span class="required">*</span></td>
<td>
<input type="text" name="name" value="<?= $name ?>">
<div class="error"><?= $nameErr ?></div>
</td>
</tr>

<tr>
<td>Email <span class="required">*</span></td>
<td>
<input type="text" name="email" value="<?= $email ?>">
<div class="error"><?= $emailErr ?></div>
</td>
</tr>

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
<td>Confirm Password <span class="required">*</span></td>
<td>
<input type="password" name="confirm_password">
<div class="error"><?= $confirmErr ?></div>
</td>
</tr>

<tr>
<td>Gender <span class="required">*</span></td>
<td>
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
<input type="radio" name="gender" value="Other"> Other
<div class="error"><?= $genderErr ?></div>
</td>
</tr>

<tr>
<td></td>
<td>
<input type="checkbox" required> I agree Terms & Conditions
</td>
</tr>

<tr>
<td></td>
<td>
<input type="submit" value="Sign Up">
</td>
</tr>

<tr>
<td></td>
<td>
Already have account? <a href="login.php">Login</a>
</td>
</tr>

</table>

</form>

</div>

</body>
</html>