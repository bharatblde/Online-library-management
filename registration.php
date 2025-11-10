<?php
  include "connection.php";
  include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Registration</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

  <style type="text/css">
    section {
      margin-top: -20px;
      height: 700px;
      width: 1550px;
      background-image: url("images/11.jpg");
      background-repeat: no-repeat;
    }

    .box {
      height: 400px;
      width: 450px;
      background-color: black;
      margin: 0 auto;
      opacity: .8;
      color: white;
      padding: 20px;
      padding-top: 150px;
    }

    label1 {
      font-weight: 600;
      font-size: 18px;
    }
  </style>
</head>
<body>
<section> 
  <div class="box">
    <form name="signup" action="" method="post">
      <b><p style="padding-left: 50px; font-size: 15px; font-weight: 700;">Sign up as :</p></b>
      
      <!-- Ensure both radio buttons have the same 'name' attribute -->
      <input style="margin-left: 50px; width:18px;" type="radio" name="user" id="admin" value="admin">
      <label for="admin">Admin</label>
      <input style="margin-left:50px; width:18px;" type="radio" name="user" id="student" value="student" checked>
      <label for="student">Student</label>&nbsp;&nbsp;&nbsp;&nbsp;

      <button class="btn btn-default" type="submit" name="submit1" style="color: black; font-weight: 700; width:70px;height: 30px;">OK</button>
    </form>
  </div>

  <?php
  if(isset($_POST['submit1'])) {
    if(isset($_POST['user'])) { 
      if($_POST['user'] == 'admin') {
        ?>
        <script type="text/javascript">
          window.location = "admin/registration.php";
        </script>
        <?php
      } else if($_POST['user'] == 'student') {
        ?>
        <script type="text/javascript">
          window.location = "student/registration.php";
        </script>
        <?php
      }
    } else {
      echo "<p style='color: red; text-align: center;'>Please select an option.</p>";
    }
  }
  ?>

</section>
</body>
</html>
