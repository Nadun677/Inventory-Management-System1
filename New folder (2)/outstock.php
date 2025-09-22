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
if(isset($_POST['submit'])){
  $sku=$_POST['sku'];
  $outqty=$_POST['outqty'];
  $outlet=$_POST['outlet'];
  $date=date("Y-m-d");

  $sql = "INSERT INTO outstock (sku, qty, pdate, outlet) VALUES (?, ?, ?, ?)";

  $sqll = "UPDATE products SET qty = qty - ? WHERE sku=?";

  $stmt1=$conn->prepare($sqll);
  $stmt1->bind_param("is",$outqty,$sku);

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("siss", $sku, $outqty, $date, $outlet);






  if ($stmt->execute()) {
      header ('Location:http://localhost/New%20folder%20(3)/outstock.php');
    } else {
      echo "Error adding product: " . $conn->error;
    }
    
    if ($stmt1->execute()) {
      header ('Location:http://localhost/New%20folder%20(3)/outstock.php');
    } else {
      echo "Error adding product: " . $conn->error;
    }

  

  $stmt->close();
  $conn->close();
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
	<link rel="stylesheet" href="outstock.css">

	<title>Ayuniya Warehouse</title>
</head>
<body>


	<!-- SIDEBAR -->
	<section id="sidebar">
	  <div id="home">
		<a href="#" class="brand">
			<i class='bx bxs-smile'></i>
			<span class="text">Ayuniya Warehouse</span>
		</a>
	  </div>
		
    <ul class="side-menu top">
			<li>
				<a href="http://localhost/New%20folder%20(3)/dashboard.php">
					<i class='bx bxs-dashboard' ></i>
					<span class="text">Dashboard</span>
				</a>
			
			</li>
			<li class="active">
				<a href="http://localhost/New%20folder%20(3)/inventory.html">
					<i class='bx bxs-shopping-bag-alt' ></i>
					<span class="text">Inventory</span>
				</a>
			</li>
			<li>
				<a href="outlet.html">
					<i class='bx bxs-user-plus'></i>
					<span class="text">Outlet</span>
				</a>
			</li>
			
			
		</ul>
	</section>
	<!-- SIDEBAR -->



	<!-- CONTENT -->
	<section id="content">
		<!-- NAVBAR -->
		<nav>
			<i class='bx bx-menu' ></i>
			
			<form action="#">
				<div class="form-input">
					<input type="search" placeholder="Search...">
					<button type="submit" class="search-btn"><i class='bx bx-search' ></i></button>
				</div>
			</form>
			<input type="checkbox" id="switch-mode" hidden>
			<label for="switch-mode" class="switch-mode"></label>
			<a href="#" class="notification">
				<i class='bx bxs-bell' ></i>
				<span class="num">8</span>
			</a>
			<a href="#" class="profile">
				<i class='bx bxs-user-circle'></i>
			</a>
		</nav>
		<!-- NAVBAR -->

		<!-- dashbord -->
	
		<main>
            <div class="container">
                <form id="contactForm" action="outstock.php" method="post">
                    <h2>Out Stock</h2>
        
                    <fieldset>
                        <legend>Out Stock Details</legend>
                        <label for="sku">SKU:</label>
                       <select name="sku" id="myDropdown">
                          <?php 
                          
                          $get_sku = mysqli_query($conn, "SELECT * FROM products");
                          if (mysqli_num_rows($get_sku) > 0) {
                            while ($row = mysqli_fetch_assoc($get_sku)) {
                              echo '<option value="'. $row['sku'] .'">'. $row['sku'] .'</option>';
                            }
                          }
                          
                          ?>
                       </select><br>

                        <label for="quantity">Quantity :</label>
                        <input type="quantity" id="quantity" name="outqty" required>

                        <label for="outlet">Outlet :</label>
                        <select name="outlet" id="myDropdown">
                          <?php 
                          
                          $get_sku = mysqli_query($conn, "SELECT * FROM outlets");
                          if (mysqli_num_rows($get_sku) > 0) {
                            while ($row = mysqli_fetch_assoc($get_sku)) {
                              echo '<option value="'. $row['outletname'] .'">'. $row['outletname'] .'</option>';
                            }
                          }
                          
                          ?>
                       </select><br>

                    </fieldset>
        
                    <button type="submit" name="submit">Insert</button>
                </form>
            </div>
			
		</main>

			
	</section>
		<!-- MAIN -->
	
	<!-- CONTENT -->
	

	<script src="outstock.js"></script>
</body>
</html>