<?php
$conn = mysqli_connect("localhost", "root", "", "travel_website");
$destination = $_GET["destination"] ?? "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $destination = $_POST["destination"];
    $sql = "INSERT INTO bookings (name, email, phone, destination) VALUES ('$name', '$email', '$phone', '$destination')";
    if(empty($name) || empty($email) || empty($phone)){
    echo "<div class='alert alert-danger text-center'>Please fill all fields.</div>";
}
else{
    mysqli_query($conn, $sql);
    echo "<div class='alert alert-success text-center'>Booking for $destination confirmed successfully!</div>";
    $name = "";
    $email = "";
    $phone = "";
    $destination = "";
} 
}  
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking</title>
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<body class="container mt-5" style="background-color:#f0f8ff;">
    <form method="post" class="w-75 mx-auto border rounded shadow p-4 bg-white">
    <h1 class="text-center">Book Your Trip</h1>
    <h4 class="text-center text-primary"><?php echo $destination; ?></h4>
    <p class="text-center">Complete the form below to reserve your trip.</p>
    <p class="text-center">Fill out the form below to book your next adventure.</p>
    <input type="text" name="name" placeholder="Enter your name" class="form-control" required>
    <br><br>
    <input type="email" name="email" placeholder="example@email.com" class="form-control" required>
    <br><br>
    <input type="tel" name="phone" placeholder="Enter your phone number" class="form-control" maxlength="10" required>
    <br><br>
    <input type="hidden" name="destination" value="<?php echo $destination; ?>">
    <button type="submit" class="btn btn-success w-100">Confirm Booking</button>
    <a href="index.php" class="btn w-100 mt-3">Back to Home</a>
</form>
</body>
</html>