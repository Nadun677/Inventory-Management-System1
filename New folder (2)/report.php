<?php
if ($_SESSION['asanalogin'] == false) {
    header('Location: /');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<!-- Boxicons -->
	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<!-- My CSS -->
	<link rel="stylesheet" href="report.css">

	<title>ASANA</title>
</head>

<body>


	<!-- SIDEBAR -->
	<section id="sidebar">
		<div id="home">
			<a href="#" class="brand">
				<i class='bx bxs-smile'></i>
				<span class="text">ASANA</span>
			</a>
		</div>
		<ul class="side-menu top">
			<li>
				<a href="dashboard.php">
					<i class='bx bxs-dashboard'></i>
					<span class="text">Dashboard</span>
				</a>

			<li>
				<a href="inventory.html">
					<i class='bx bxs-shopping-bag-alt'></i>
					<span class="text">Inventory</span>
				</a>
			</li>
			<li>
				<a href="outlet.html">
					<i class='bx bxs-user-plus'></i>
					<span class="text">Outlet</span>
				</a>
			</li>

			<li class="active">
				<a href="report.php">
					<i class='bx bxs-report'></i>
					<span class="text">Report</span>
				</a>
			</li>
			</li>

		</ul>
		<ul class="side-menu">
			<li>
				<a href="settings.html">
					<i class='bx bxs-cog'></i>
					<span class="text">Settings</span>
				</a>
			</li>
			<li>
				<a href="Logout.html" class="logout">
					<i class='bx bxs-log-out-circle'></i>
					<span class="text">Logout</span>
				</a>
			</li>
		</ul>
	</section>
	<!-- SIDEBAR -->



	<!-- CONTENT -->
	<section id="content">
		<!-- NAVBAR -->
		<nav>
			<i class='bx bx-menu'></i>

			<form action="#">
				<div class="form-input">
					<input type="search" placeholder="Search...">
					<button type="submit" class="search-btn"><i class='bx bx-search'></i></button>
				</div>
			</form>
			<input type="checkbox" id="switch-mode" hidden>
			<label for="switch-mode" class="switch-mode"></label>
			<a href="#" class="notification">
				<i class='bx bxs-bell'></i>
				<span class="num">8</span>
			</a>
			<a href="#" class="profile">
				<i class='bx bxs-user-circle'></i>
			</a>
		</nav>
		<!-- NAVBAR -->

		<!-- dashbord -->

		<main>

			<section id="Report">
				<div class="head-title">
					<div class="left">
						<h1>Report</h1>
						<ul class="location">
							<li>
								<a href="#">Report</a>
							</li>
							<li><i class='bx bx-chevron-right'></i></li>
							<li>
								<a class="active" href="#dashbord">Home</a>
							</li>
						</ul>
					</div>
					<div class="table-data">
						<div class="order">
							<div class="head">
								<h3>Report</h3>
							</div>
							<table>
								<thead>
									<tr>
										<th>Sku</th>
										<th>Quantity</th>
										<th>Outlet ID</th>
										<th>Date</th>
									</tr>
								</thead>
								<tbody>

									<?php

									$servername = 'localhost';
									$username = 'root';
									$password = '';
									$dbname = 'warehouse';

									// Create connection

									$conn = mysqli_connect($servername, $username, $password, $dbname);

									// Check connection

									if (!$conn) {
										die("Connection failed: " . mysqli_connect_error());
									}


									$sql = mysqli_query($conn, "SELECT * FROM outstock");
									if (mysqli_num_rows($sql)) {
										while ($row = mysqli_fetch_assoc($sql)) {
									?>

									<tr>
										<td><?php echo $row['sku'] ?></td>
										<td><?php echo $row['qty'] ?></td>
										<td><?php echo $row['outlet'] ?></td>
										<td><?php echo $row['pdate'] ?></td>
									</tr>

									<?php
										}
									}

									?>
								</tbody>
							</table>
						</div>
					</div>

				</div>
			</section>
		</main>


	</section>
	<!-- MAIN -->

	<!-- CONTENT -->


	<script src="report.js"></script>
</body>

</html>