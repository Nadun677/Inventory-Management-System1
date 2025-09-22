<?php 
   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMS Login - Inventory Management System </title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    
    <div class="loginContainer">
        <div class="loginHeader">
            <h1>Inventory Management System</h1>
            
        </div>
        <div class="loginBody">

            <div class="mainLogo">
                
            </div>

            <form action="#" onsubmit="return false;">
                <div class="loginInputsContainer">
                    <div class="loginheading">
                        <h4>Login Here</h4>
                    </div>
                    <label for="">Username</label>
                    <input id="name" type="text" />
                </div>
                <div class="loginInputsContainer">    
                    <label for="">Password</label>
                    <input id="password" type="password" />
                </div>
                <div class="loginButtonContainer">    
                    <button id="login">Login</button>
                </div>
            </form>

            <script>
                document.getElementById("login").addEventListener('click', function() {
                    if (document.getElementById("name").value == "asana" && document.getElementById("password").value == "1234") {
                        location.href="/otp.php"; 
                    }
                    else {
                        alert('Invalid credintial');
                    }
                });
            </script>
        </div>
    </div>
</body>
</html>