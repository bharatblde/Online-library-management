<?php
session_start();
include "connection.php"; // Include database connection
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Library Management System</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style type="text/css">
        nav {
            float: right;
            word-spacing: 50px;
            padding: 20px;
        }

        nav li {
            display: inline-block;
            line-height: 80px;
        }

        .dashboard {
            display: flex;
            justify-content: space-around;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .dashboard-item {
            width: 30%;
            background-color: #f0f0f5;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .dashboard-item:hover {
            transform: translateY(-10px);
            box-shadow: 0px 12px 32px rgba(0, 0, 0, 0.2);
        }

        .dashboard-item h3 {
            font-size: 26px;
            color: #333;
            margin-bottom: 15px;
        }

        .dashboard-item p, 
        .dashboard-item ul li {
            font-size: 18px;
            color: #555;
            text-align: left;
        }

        .dashboard-item ul {
            padding: 0;
            list-style: none;
        }

        .dashboard-item ul li {
            margin: 10px 0;
            font-size: 16px;
        }

        .dashboard-item .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .dashboard-item .btn:hover {
            background-color: #0056b3;
        }

        /* Responsive Design */
        @media screen and (max-width: 768px) {
            .dashboard-item {
                width: 45%;
            }
        }

        /* Continuous Notification */
        .notification {
            width: 100vw;
            background-color: #ffecb3;
            padding: 15px 0;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .notification p {
            display: inline-block;
            font-size: 20px;
            font-weight: bold;
            color: #333;
            animation: scroll 10s linear infinite;
        }

        @keyframes scroll {
            0% {
                transform: translateX(100%);
            }
            100% {
                transform: translateX(-100%);
            }
        }

        @media screen and (max-width: 480px) {
            .dashboard-item {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <header>
            <div class="logo">
                <img src="5.png">
                <h1 style="color: white;">ONLINE LIBRARY MANAGEMENT SYSTEM</h1>
            </div>

            <?php
            if (isset($_SESSION['login_user'])) { ?>
                <nav>
                    <ul>
                        <li><a href="index.php">HOME</a></li>
                        <li><a href="books.php">BOOKS</a></li>
                        <li><a href="logout.php">LOGOUT</a></li>
                        <li><a href="admin_login.php">ADMIN-LOGIN</a></li>
                        <li><a href="feedback.php">FEEDBACK</a></li>
                    </ul>
                </nav>
            <?php } else { ?>
                <nav>
                    <ul>
                        <li><a href="index.php">HOME</a></li>
                        <li><a href="books.php">BOOKS</a></li>
                        <li><a href="login.php">STUDENT-LOGIN</a></li>
                        <li><a href="login.php">ADMIN-LOGIN</a></li>
                        <li><a href="feedback.php">FEEDBACK</a></li>
                    </ul>
                </nav>
            <?php } ?>
        </header>

        <section>
            <div class="sec_img">
                <br><br><br>
                <div class="box">
                    <br><br><br><br>
                    <h1 style="text-align: center; font-size: 35px;">Welcome to Library</h1><br><br>
                    <h1 style="text-align: center;font-size: 25px;">Opens at: 09:00 AM</h1><br>
                    <h1 style="text-align: center;font-size: 25px;">Closes at: 07:00 PM</h1><br>
                </div>
            </div>
        </section>

        <section>
            <h2 style="text-align: center; margin-top: 20px;">Library Dashboard</h2>
            <div class="dashboard">

                <div class="dashboard-item">
                    <h3>Books</h3>
                    <?php
                        $bookQuery = "SELECT COUNT(*) AS total_books FROM books";
                        $bookResult = mysqli_query($db, $bookQuery);
                        if ($bookResult) {
                            $bookData = mysqli_fetch_assoc($bookResult);
                            echo "<p>Total Books Available: " . $bookData['total_books'] . "</p>";
                        } else {
                            echo "<p>Error fetching book count.</p>";
                        }
                    ?>
                </div>

                <div class="dashboard-item">
                    <h3>Announcements</h3>
                    <?php
                        $announcementQuery = "SELECT message FROM announcements ORDER BY id DESC LIMIT 3";
                        $announcementResult = mysqli_query($db, $announcementQuery);
                        if ($announcementResult) {
                            echo "<ul>";
                            while ($row = mysqli_fetch_assoc($announcementResult)) {
                                echo "<li>" . $row['message'] . "</li>";
                            }
                            echo "</ul>";
                        } else {
                            echo "<p>Error fetching announcements.</p>";
                        }
                    ?>
                </div>

                <div class="dashboard-item">
                    <h3>Contact Us</h3>
                    <p>Email: Online.library@gmail.com</p>
                    <p>Mobile: 8792199613</p>
                </div>

            </div>
        </section>

        <div class="notification">
            <p>
                <?php
                    $quizQuery = "SELECT message FROM quiz_notifications ORDER BY id DESC LIMIT 1";
                    $quizResult = mysqli_query($db, $quizQuery);
                    if ($quizResult && $row = mysqli_fetch_assoc($quizResult)) {
                        echo $row['message'];
                    } else {
                        echo "No new quiz notifications at the moment.";
                    }
                ?>
            </p>
        </div>

        <footer>
            <p style="color:white; text-align: center;">
                <br><br>
                Email: Online.library@gmail.com <br>
                Mobile: 8792199613
            </p>
        </footer>
    </div>
</body>
</html>
