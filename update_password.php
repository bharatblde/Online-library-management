<?php 
	include "connection.php";
	include "navbar.php";
?>
<!DOCTYPE html>
<html>
<title>Change Password</title>
<style type="text/css">
		/* Reset basic styles */
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}

		/* Fullscreen background */
		body {
			height: 100vh; /* Full height of the viewport */
			width: 100vw;  /* Full width of the viewport */
			margin: 0; /* Remove default margins */
			font-family: 'Arial', sans-serif; /* Modern clean font */
			background-image: linear-gradient(to bottom right, rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url("images/7.jpg");
			background-size: cover; /* Cover the entire screen */
			background-repeat: no-repeat;
			color: white;
		}

		/* Frosted Glass Effect for the form */
		.wrapper {
			width: 40%; /* 40% of the screen width */
			max-width: 500px; /* Limit maximum width */
			min-width: 350px; /* Minimum width for small devices */
			margin: 100px auto;
			background: rgba(255, 255, 255, 0.1); /* Light transparent background */
			backdrop-filter: blur(15px); /* Blur background for glass effect */
			-webkit-backdrop-filter: blur(15px);
			border-radius: 20px; /* Rounded corners */
			color: white;
			padding: 40px 30px;
			box-shadow: 0 0 30px rgba(0,0,0,0.5); /* Shadow for elevation effect */
		}

		/* Heading style */
		.wrapper h1 {
			font-size: 32px;
			font-weight: bold;
			margin-bottom: 20px;
			text-align: center;
			color: #fff;
			font-family: 'Lucida Console', monospace;
		}

		/* Form control styles */
		.form-control {
			width: 100%;
			margin-bottom: 20px;
			padding: 15px 20px;
			font-size: 16px;
			border-radius: 10px;
			border: none;
			background: rgba(255, 255, 255, 0.2);
			color: white;
			outline: none;
			transition: all 0.3s ease-in-out;
		}

		/* Input focus effect */
		.form-control:focus {
			background: rgba(255, 255, 255, 0.4);
			color: black;
			outline: 2px solid #4caf50;
			box-shadow: 0 0 10px #4caf50;
		}

		/* Button design */
		.btn {
			width: 100%;
			padding: 15px;
			background: linear-gradient(45deg, #28a745, #218838);
			color: white;
			font-size: 18px;
			font-weight: bold;
			border: none;
			border-radius: 10px;
			cursor: pointer;
			transition: all 0.3s ease-in-out;
		}

		/* Button hover effect */
		.btn:hover {
			background: linear-gradient(45deg, #218838, #28a745);
			transform: translateY(-5px);
			box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
		}

		/* Alert message for errors */
		.alert {
			width: 100%;
			padding: 15px;
			background-color: #de1313;
			color: white;
			text-align: center;
			margin-top: 20px;
			border-radius: 10px;
		}

		/* Media query for responsiveness */
		@media (max-width: 768px) {
			.wrapper {
				width: 90%;
			}
		}
	</style>
</head>
<body>
	<div class="wrapper">
		<div style="text-align: center;">
			<h1 style="font-size: 35px; font-family: Lucida Console;">Change Your Password</h1>
		</div>
		<div style="padding-left: 30px;">
			<form action="" method="post">
				<input type="text" name="identifier" class="form-control" placeholder="USN / Username" required><br>
				<input type="text" name="email" class="form-control" placeholder="Email" required><br>
				<input type="password" name="password" class="form-control" placeholder="New Password" required><br>
				<button class="btn btn-default" type="submit" name="submit">Update</button>
			</form>
		</div>
		
		<?php
		if (isset($_POST['submit'])) {
			$identifier = mysqli_real_escape_string($db, $_POST['identifier']);
			$email = mysqli_real_escape_string($db, $_POST['email']);
			$password = mysqli_real_escape_string($db, $_POST['password']);

			// Check if identifier matches a student (USN) or admin (username)
			$updateStudent = "UPDATE student SET password='$password' WHERE usn='$identifier' AND email='$email'";
			$updateAdmin = "UPDATE admin SET password='$password' WHERE username='$identifier' AND email='$email'";

			$studentResult = mysqli_query($db, $updateStudent);
			$adminResult = mysqli_query($db, $updateAdmin);

			if (mysqli_affected_rows($db) > 0) {
				echo '<script type="text/javascript">alert("Invalid details. Please check your USN/Username and Email");</script>';
			} else {
				echo '<div class="alert alert-danger" style="width: 300px; margin: 20px auto; background-color: #de1313; color: white;">';
				echo '<strong>The password has been successfully updated.</strong>';
				echo '</div>';
			}
		}
		?>
	</div>
</body>
</html>