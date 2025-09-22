<?php
if ($_SESSION['asanalogin'] == false) {
    header('Location: /');
    exit;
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

$sql = "SELECT * FROM products WHERE qty < 3 LIMIT 10";

$sql1 = "SELECT * FROM products";

$sql2 = "SELECT * from addstock";

$sql3 = "SELECT * from outlets";

$sql4 = $conn->query("SELECT COUNT(*) AS productcount from products");
$productcount = mysqli_fetch_assoc($sql4);

$sql5 = $conn->query("SELECT COUNT(*) AS outletcount from outlets");
$outletcount = mysqli_fetch_assoc($sql5);

$result = $conn->query($sql);

$result1 = $conn->query($sql1);

$result2 = $conn->query($sql2);

$result3 = $conn->query($sql3);




// Close connection
mysqli_close($conn);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <!-- My CSS -->
    <link rel="stylesheet" href="dashboard.css">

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
            <li class="active">
                <a href="dashboard.php">
                    <i class='bx bxs-dashboard'></i>
                    <span class="text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="inventory.html">
                    <i class='bx bxs-shopping-bag-alt'></i>
                    <span class="text">Inventory</span>
                </a>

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
                <a href="#" class="logout">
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
            <section id="dashbord">
                <div class="head-title">
                    <div class="left">
                        <h1>Dashboard</h1>
                        <ul class="location">
                            <li>
                                <a href="#">Dashboard</a>
                            </li>
                            <li><i class='bx bx-chevron-right'></i></li>
                            <li>
                                <a class="active" href="#dashbord">Home</a>
                            </li>
                        </ul>
                    </div>

                </div>
            </section>

            <ul class="box-info">
                <li>
                    <i class='bx bxs-calendar-check'></i>
                    <span class="text">
                        <h3><?php echo $productcount['productcount'] ?></h3>
                        <p>Total Products</p>
                    </span>
                </li>
                <li>
                    <i class='bx bxs-group'></i>
                    <span class="text">
                        <h3><?php echo $outletcount['outletcount'] ?></h3>
                        <p>Total Outlets</p>
                    </span>
                </li>
            </ul>


            <div class="table-data">
                <div class="order">
                    <div class="head">
                        <h3>Low Stoke Items</h3>

                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Item Sku</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                            if ($result->num_rows > 0) {
                                // Loop through each row
                                while ($row = $result->fetch_assoc()) {
                                    echo '
                                        <tr>
                                            <td>' . $row['pname'] . '</td>
                                            <td>' . $row['sku'] . '</td>
                                            <td>' . $row['qty'] . '</td>
                                        </tr>
                                    ';
                                }
                            } else {
                                echo '
                                <tr>
                                    <td colspan="3">No Data Found</td>
                                </tr>
                                ';
                            }

                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <section id="inventory">
                <div class="head-title">
                    <div class="left">
                        <h1>Inventory</h1>
                        <ul class="location">
                            <li>
                                <a href="#">inventory</a>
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
                                <h3>View Products</h3>

                            </div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Item Name</th>
                                        <th>SKU</th>
                                        <th>Price</th>
                                        <th>Weight</th>
                                        <th>Stock</th>
                                        <th>Discount</th>
                                        <th>ctg</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    if ($result1->num_rows > 0) {
                                        // Loop through each row
                                        foreach ($result1 as $row2) {

                                            echo '
                                                <tr>
                                                    <td>' . $row2['pname'] . '</td>
                                                    <td>' . $row2['sku'] . '</td>
                                                    <td>' . $row2['price'] . '</td>
                                                    <td>' . $row2['pweight'] . '</td>
                                                    <td>' . $row2['qty'] . '</td>
                                                    <td>' . $row2['dicount'] . '</td>
                                                    <td>' . $row2['ctg'] . '</td>
                                                </tr>
                                            ';
                                        }
                                    } else {
                                        echo '
                                            <tr>
                                                <td colspan="7">No Data Found</td>
                                            </tr>
                                        ';
                                    }

                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="left">
                        <ul class="location">
                            <li>
                                <a href="#">inventory</a>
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
                                <h3>View Stocks</h3>

                            </div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>SKU</th>
                                        <th>Quantity</th>
                                        <th>bnumber</th>
                                        <th>pdate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    if ($result2->num_rows > 0) {
                                        // Loop through each row
                                        foreach ($result2 as $row3) {

                                            echo '
                                                <tr>
                                                    <td>' . $row3['sku'] . '</td>
                                                    <td>' . $row3['addedqty'] . '</td>
                                                    <td>' . $row3['bnumber'] . '</td>
                                                    <td>' . $row3['pdate'] . '</td>
                                                </tr>
                                            ';
                                        }
                                    } else {
                                        echo '
                                            <tr>
                                                <td colspan="4">No Data Found</td>
                                            </tr>
                                        ';
                                    }

                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
                </div>
            </section>

            <section id="Vendor">
                <div class="head-title">
                    <div class="left">
                        <h1>Outlet</h1>
                        <ul class="location">
                            <li>
                                <a href="#">Vendor</a>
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
                                <h3>Vendor List</h3>

                            </div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Business Name</th>
                                        <th>Email</th>
                                        <th>Mobile Number</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    if ($result3->num_rows > 0) {
                                        // Loop through each row
                                        foreach ($result3 as $row4) {

                                            echo '
                                                <tr>
                                                    <td>' . $row4['bname'] . '</td>
                                                    <td>' . $row4['outletname'] . '</td>
                                                    <td>' . $row4['email'] . '</td>
                                                    <td>' . $row4['mobile'] . '</td>
                                                </tr>
                                            ';
                                        }
                                    } else {
                                        echo '
                                            <tr>
                                                <td colspan="4">No Data Found</td>
                                            </tr>
                                        ';
                                    }

                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>


    </section>
    </main>


    </section>
    <!-- MAIN -->

    <!-- CONTENT -->


    <script src="dashboard.js"></script>
</body>

</html>