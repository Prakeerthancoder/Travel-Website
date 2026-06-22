<?php
$conn = mysqli_connect("localhost","root","","travel_website");
$result = mysqli_query($conn,"SELECT * FROM bookings");
?>

<!DOCTYPE html>
<html>
<head>
<title>Bookings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>All Bookings</h2>

<table class="table table-bordered">
<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Destination</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
echo "<tr>
<td>".$row['name']."</td>
<td>".$row['email']."</td>
<td>".$row['phone']."</td>
<td>".$row['destination']."</td>
</tr>";
}
?>

</table>

</body>
</html>