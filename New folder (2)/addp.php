<?php 
if ($_SESSION['asanalogin'] == false) {
  header('Location: /');
}
    $name=$_POST['itemname'];
    $ctg=$_POST['ctg'];
    $sku=$_POST['sku'];
    $price=$_POST['price'];
    $weight=$_POST['weight'];
    $quantity=$_POST['quantity'];
    $discount=$_POST['discount'];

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

$sql = "INSERT INTO products (pname, sku, price, pweight, qty, dicount, ctg) VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssddddi", $name, $sku, $price, $weight, $quantity, $discount, $ctg);

//id	pname	sku	price	weight	qty	dicount	ctg	


if ($stmt->execute()) {
    header ('Location:http://localhost/warehouse/addproduct.html');
  } else {
    echo "Error adding product: " . $conn->error;
  }
  
  

  $stmt->close();
  $conn->close();

?>