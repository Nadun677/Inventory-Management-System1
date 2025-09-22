<?php 
    if(isset($_POST['getbtn'])){
        $sqldb="SELECT sku from products";
        $result_set=mysqli_query($conn,$sqldb);
        $skulist='';
        while($result=mysqli_fetch_assoc($result_set)){
         // $skulist .="<option value=\"{$result['sku']}\">{$result['sku']}</option>";
          echo '<option value="' . $row["value"] . '">' . $row["name"] . '</option>';
          echo str_replace("", $options, $html);
      
        }
      }
?>