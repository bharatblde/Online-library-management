<?php
include "connection.php";
include "navbar.php";

// Start session only if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Login</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 
  
  <style type="text/css">
    section {
      margin-top: -20px;
    }
    .box1 {
      height: 500px;
      width: 400px;
      background-color: black;
      margin: 0 auto;
      opacity: 0.8;
      color: white;
      padding: 20px;
    }
    label {
      font-size: 18px;
      font-weight: 600;
    }
  </style>   
</head>
<body>
<section>
  <div class="log_img">
    <br>
    <div class="box1">
      <h1 style="text-align: center; font-size: 35px;font-family: Lucida Console;">Library Management System</h1>
      <h1 style="text-align: center; font-size: 25px;">User Login Form</h1><br>
      <form name="login" method="post">
        <b><p style="padding-left:50px; font-size: 15px; font-weight:700;">Login as:</p></b>
        <input style="margin-left: 50px; width: 18px;" type="radio" name="user" id="admin" value="admin" required>
        <label for="admin">Admin</label>
        <input style="margin-left: 50px; width: 18px;" type="radio" name="user" id="student" value="student" required>
        <label for="student">Student</label>
        
        <div class="login">
          <input class="form-control" type="text" name="identifier" placeholder="Username/USN" required> <br>
          <input class="form-control" type="password" name="password" placeholder="Password" required> <br>
          <input class="btn btn-default" type="submit" name="submit" value="Login" style="color: black; width: 70px; height: 30px"> 
        </div>
      
        <p style="color: white; padding-left: 15px;">
          <br><br>
          <a style="color: yellow; text-decoration: none;" href="update_password.php">Forgot password?</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          New to this website? <a style="color: yellow; text-decoration: none;" href="registration.php">&nbspSign Up</a>
        </p>
      </form>
    </div>
  </div>
</section>

<?php
if (isset($_POST['submit'])) {
    $userType = $_POST['user'] ?? null;
    $identifier = $_POST['identifier'] ?? null;
    $password = $_POST['password'] ?? null;

    if ($userType && $identifier && $password) {
        if ($userType === 'admin') {
            // Admin Login
            $res = mysqli_query($db, "SELECT * FROM admin WHERE username='$identifier' AND password='$password'");
            if (mysqli_num_rows($res) === 0) {
                echo '<div class="alert alert-warning" style="width: 700px; margin-left: 400px; background-color: #de1313; color: white; text-align: center;">
                    <strong>The username and password do not match.</strong>
                </div>';
            } else {
                $row = mysqli_fetch_assoc($res);
                $_SESSION['login_user'] = $row['username'];
                $_SESSION['pic'] = $row['pic'];
                echo '<script>window.location="Admin/profile.php"</script>';
            }
        } elseif ($userType === 'student') {
            // Student Login
            $res = mysqli_query($db, "SELECT * FROM student WHERE usn='$identifier' AND password='$password'");
            if (mysqli_num_rows($res) === 0) {
                echo '<div class="alert alert-danger" style="width: 600px; margin-left: 370px; background-color: #de1313; color: white;">
                    <strong>The USN and password do not match.</strong>
                </div>';
            } else {
                $row = mysqli_fetch_assoc($res);
                $_SESSION['login_user'] = $row['usn'];
                $_SESSION['pic'] = $row['pic'];
                echo '<script>window.location="Student/profile.php"</script>';
            }
        }
    } else {
        echo '<div class="alert alert-danger" style="width: 600px; margin-left: 370px; background-color: #de1313; color: white;">
            <strong>Please fill in all the required fields.</strong>
        </div>';
    }
}
?>
</body>
</html>
