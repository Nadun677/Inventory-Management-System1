<?php
$otp = rand(1111,(int) 99999);
require_once 'vendor/autoload.php';
$basic  = new \Vonage\Client\Credentials\Basic("123a5a3f", "WjBi7OI2q7CXRJhu");
$client = new \Vonage\Client($basic);

$response = $client->sms()->send(
    new \Vonage\SMS\Message\SMS("94766673957", 'Asana', 'Your OPT for Asana login is ' . $otp .' ')
);

$message = $response->current();

if ($message->getStatus() == 0) {
    echo "<script>alert('OTP was sent successfully')</script>";
} else {
    echo "<script>alert('The message failed with status: " . $message->getStatus() . "')</script>";
}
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
                        <h4>Enter OTP Here</h4>
                    </div>
                    <label for="">OTP</label>
                    <input id="otp" type="text" />
                </div>
                <div class="loginButtonContainer">
                    <button id="verify">Verify</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById("verify").addEventListener('click', function() {
            if ('<?php echo $otp ?>' != "" && document.getElementById('otp').value == '<?php echo $otp ?>') {
                location.href = "/login.php";
            } else {
                alert('Invalid OTP');
            }
        });
    </script>
</body>

</html>