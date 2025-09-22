<?php
if ($_SESSION['asanalogin'] == false) {
  header('Location: /');
}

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


if (isset($_POST['submit'])) {
  $sku = $_POST['sku'];
  $addedqty = $_POST['addedqty'];
  $bnumber = $_POST['bnumnber'];
  $date = $_POST['date'];


  $sql = "INSERT INTO addstock (sku, addedqty, bnumnber, pdate) VALUES (?, ?, ?, ?)";

  $sqll = "UPDATE products SET qty = qty + ? WHERE sku=?";

  $stmt1 = $conn->prepare($sqll);
  $stmt1->bind_param("is", $addedqty, $sku);

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sisd", $sku, $addedqty, $bnumber, $date);






  if ($stmt->execute()) {
    header('Location:http://localhost/warehouse/addproduct.html');
  } else {
    echo "Error adding product: " . $conn->error;
  }

  if ($stmt1->execute()) {
    header('Location:http://localhost/warehouse/addproduct.html');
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
  <link rel="stylesheet" href="addstock.css">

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
      </li>

      <li class="active">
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
      <li>
        <a href="report.php">
          <i class='bx bxs-report'></i>
          <span class="text">Report</span>
        </a>
      </li>

    </ul>
    <ul class="side-menu">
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
      <div class="container">
        <form id="contactForm" action="addstock.php" method="post">
          <h2>Add Stocks</h2>

          <fieldset>
            <legend>Add Stock Details</legend>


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
            </select>

            <br>

            <label for="price">Price :</label>
            <input type="price" id="price" name="price" required>

            <label for="addedqty">Quantity :</label>
            <input type="addedqty" id="addedqty" name="addedqty" required>

            <label for="bnumber">BNumber :</label>
            <input type="bnumber" id="bnumber" name="bnumber" required>

            <label for="pdate">Date :</label>
            <input type="pdate" id="pdate" name="pdate" required>
          </fieldset>

          <button type="submit">Insert</button>
        </form>
      </div>
    </main>


  </section>
  <!-- MAIN -->

  <!-- CONTENT -->


  <script src="addstock.js"></script>
</body>

</html>