<?php
session_start();
include "connection.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Online Library Management System</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

  <style>
    #highlight-timer {
      color: #ff1503;
      background-color: #f7f7f7;
      padding: 5px 10px;
      border-radius: 5px;
      font-size: 16px;
      font-weight: bold;
    }
  </style>
</head>
<body>
<?php
$timer = null;
if (isset($_SESSION['login_user'])) {
    // Fetch the nearest return date for the user
    $b = mysqli_query($db, "SELECT * FROM issue_book WHERE usn='$_SESSION[login_user]' AND approve='yes' ORDER BY `return` ASC LIMIT 1;");
    $bid = mysqli_fetch_assoc($b);

    if ($bid && isset($bid['bid'])) {
        // Fetch the corresponding timer
        $t = mysqli_query($db, "SELECT * FROM `timer` WHERE usn='$_SESSION[login_user]' AND bid='$bid[bid]';");
        $res = mysqli_fetch_assoc($t);
        $timer = isset($res['tm']) ? $res['tm'] : null;
    }
}
?>

<nav class="navbar navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
      <a class="navbar-brand active">ONLINE LIBRARY MANAGEMENT SYSTEM</a>
    </div>
    <ul class="nav navbar-nav">
      <li><a href="index.php">HOME</a></li>
      <li><a href="books.php">BOOKS</a></li>
      <li><a href="feedback.php">FEEDBACK</a></li>
    </ul>

    <?php if (isset($_SESSION['login_user'])) { ?>
      <ul class="nav navbar-nav navbar-right">
        <?php if ($timer) { ?>
          <!-- Timer Display -->
          <li>
            <a href="#">
              <span id="highlight-timer">
                <!-- Dynamic Timer -->
                <script>
                  var countDownDate = new Date("<?php echo $timer; ?>").getTime();

                  var x = setInterval(function () {
                    var now = new Date().getTime();
                    var distance = countDownDate - now;

                    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    if (distance >= 0) {
                      document.getElementById("highlight-timer").innerHTML =
                        days + "d " + hours + "h " + minutes + "m " + seconds + "s";
                    } else {
                      clearInterval(x);
                      document.getElementById("highlight-timer").innerHTML = "EXPIRED";
                    }
                  }, 1000);
                </script>
              </span>
            </a>
          </li>
        <?php } ?>
        <li>
          <a href="">
            <div style="color: white;">
              <?php
              echo "<img class='img-circle profile_img' height=30 width=30 src='images/" . $_SESSION['pic'] . "'>";
              echo " " . $_SESSION['login_user'];
              ?>
            </div>
          </a>
        </li>
        <li><a href="logout.php"><span class="glyphicon glyphicon-log-out"> LOGOUT</span></a></li>
      </ul>
    <?php } else { ?>
      <ul class="nav navbar-nav navbar-right">
        <li><a href="login.php"><span class="glyphicon glyphicon-log-in"> LOGIN</span></a></li>
        <li><a href="registration.php"><span class="glyphicon glyphicon-user"> SIGN UP</span></a></li>
      </ul>
    <?php } ?>
  </div>
</nav>

<?php
if (isset($_SESSION['login_user'])) {
    $day = 0;
    $exp = '<p style="color:yellow; background-color:red;">EXPIRED</p>';
    $res = mysqli_query($db, "SELECT * FROM `issue_book` WHERE usn='$_SESSION[login_user]' AND approve='$exp';");

    while ($row = mysqli_fetch_assoc($res)) {
        $d = strtotime($row['return']);
        $c = strtotime(date("Y-m-d"));
        $diff = $c - $d;

        if ($diff >= 0) {
            $day += floor($diff / (60 * 60 * 24));
        }
    }
    $_SESSION['fine'] = $day * 0.10;
}
?>
</body>
</html>
