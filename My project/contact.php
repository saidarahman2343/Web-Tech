<?php
$nameErr = $emailErr = $websiteErr = $genderErr = "";
$name = $email = $website = $gender = $comment = "";

function cleanInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Name
 if (empty($_POST["name"])) {
      $nameErr = "Name is required";
    } else {
      $name = cleanInput($_POST["name"]);
     if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
         $nameErr = "Only letters and white space allowed";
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
    // Website (optional)
    $website = cleanInput($_POST["website"] ?? "");
    if (!empty($website) && !filter_var($website, FILTER_VALIDATE_URL)) {
        $websiteErr = "Invalid URL";
    }
    // Comment (optional)
    $comment = cleanInput($_POST["comment"] ?? "");
    // Gender
    if (empty($_POST["gender"])) {
        $genderErr = "Gender is required";
    } else {
        $gender = cleanInput($_POST["gender"]);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>  Contact Info </title>
 <style>
   body {
     font-family: Arial, sans-serif;
     margin: 30px;
      }

     h2 {
    margin-bottom: 5px;
     }

     .form-table {
     border-collapse: collapse;
     width: 600px;
  }

     .form-table td {
     padding: 8px 10px;
     vertical-align: top;
        }

     .form-table td:first-child {
      width: 100px;
     font-weight: bold;
     text-align: right;
     padding-top: 10px;
        }

        .form-table input[type="text"],
        .form-table textarea {
     width: 280px;
  padding: 5px 7px;
  border: 1px solid #ccc;
  border-radius: 3px;
     font-size: 14px;
     box-sizing: border-box;
        }

     .form-table textarea {
      resize: vertical;
        }

        .error {
      color: red;
     font-size: 13px;
     display: block;
     margin-top: 3px;
        }

        .required {
         color: red;
        }

  .form-table input[type="submit"] {
   padding: 7px 20px;
   background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 3px;
    cursor: pointer;
     font-size: 14px;
        }

     .form-table input[type="submit"]:hover {
     background-color: #45a049;
        }

     .result-table {
      border-collapse: collapse;
     width: 500px;
    margin-top: 10px;
        }

    .result-table td {
     padding: 7px 12px;
     border: 1px solid #ddd;
        }

    .result-table td:first-child {
     font-weight: bold;
     background-color: #f2f2f2;
     width: 120px;
        }
    </style>
</head>
<body>
  <nav>
    <a href="Index.html">Home</a> |
    <a href="Education.html">Education</a> |
    <a href="Exprience.html">Experience</a> |
    <a href="Projects.html">Projects</a>
</nav>

<hr>

<form method="post">
<fieldset>
 <legend>Contact Me Form</legend>

 <table>

 <tr>
 <td><label for="fname">First Name:</label></td>
<td><input type="text" id="fname" placeholder="Enter your name" name="fname" required>
<span class="error"><?= $nameErr ?></span></td>
 </tr>

 <tr>
 <td><label for="lname">Last Name:</label></td>
 <td><input type="text" id="lname" placeholder="Enter your name" name="lname" required>
 <span class="error"><?= $nameErr ?></span></td>
  </tr>

  <tr>
 <td>Gender:</td>
  <td>
 <input type="radio" name="gender" value="male"> Male
  <input type="radio" name="gender" value="female"> Female
<span class="error"><?= $genderErr ?></span></td>
 </tr>

  <tr>
  <td><label for="email">Email:</label></td>
<td><input type="email" id="email" placeholder="Enter your email" name="email" required>
<span class="error"><?= $emailErr ?></span></td>
 </tr>

<tr>
<td><label for="company">Company:</label></td>
<td><input type="text" id="company" placeholder="Enter your Company Name" name="company" required></td>
 </tr>

<tr>
<td>Reason for Contact:</td>
<td>
<input type="checkbox" id="project" name="reason" value="project">
<label for="project">Project</label>

<input type="checkbox" id="thesis" name="reason" value="thesis">
<label for="thesis">Thesis</label>

<input type="checkbox" id="job" name="reason" value="job">
<label for="job">Job</label>
</td>
 </tr>

<tr>
<td>Topics of Interest:</td>
<td>
<input type="checkbox" id="web" name="topics" value="web development">
<label for="web">Web Development</label>

<input type="checkbox" id="mobile" name="topics" value="mobile development">
<label for="mobile">Mobile Development</label>

<input type="checkbox" id="ai" name="topics" value="ai/ml development">
<label for="ai">AI/ML Development</label>
</td>
</tr>

<tr>
<td><label for="date">Consultation Date:</label></td>
<td><input type="date" id="date" name="date" required></td>
</tr>

<tr>
<td></td>
<td>
<input type="submit" value="Submit">
<input type="reset" value="Reset">
    </td>
 </tr>

    </table>

    </fieldset>
</form>

</body>
</html>

</body>