<!DOCTYPE html>
<html>
<head>
  <style>
.nav-link:hover{
    color:white !important;
}
</style>
    <title>India</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container">
    <a class="navbar-brand" href="#">New Reach</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
       <li class="nav-item"><a class="nav-link" href="#countries">Destinations</a></li>
        <li class="nav-item"><a class="nav-link" href="#">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-5">
<h1 class="mb-3">India</h1>

<p>Explore diverse cultures, historic monuments, vibrant traditions, and breathtaking landscapes.Experience colorful festivals, rich heritage, delicious cuisine, and unforgettable journeys across India.</p>
<div id="indiaCarousel" class="carousel slide mb-3" data-bs-ride="carousel" data-bs-interval="4000">
  <div class="carousel-inner">

    <div class="carousel-item active">
      <img src="images/india.jpg" class="d-block w-100 rounded" style="max-height:400px;">
    </div>

    <div class="carousel-item">
      <img src="images/india1.jpg" class="d-block w-100 rounded" style="max-height:400px;">
    </div>

    <div class="carousel-item">
      <img src="images/india2.jpg" class="d-block w-100 rounded" style="max-height:400px;">
    </div>

  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#indiaCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#indiaCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>
<h3>Discover Incredible India</h3>
<p>Experience the rich heritage of India through its magnificent monuments, vibrant festivals, and diverse traditions. Visit iconic landmarks such as Charminar, Taj Mahal, and Gateway of India while enjoying unforgettable cultural experiences. Explore breathtaking landscapes, delicious cuisine, and historic destinations across the country.
Best Time to Visit: October to March.</p>
<h3 class="mt-4">Packages</h3>
<div class="row text-center">
    <div class="col-md-4">
        <div class="card p-2">
            <h6 class="text-warning">Classic</h6>
            <p>₹25,000</p>
            <a href="booking.php?destination=India&package=Classic" class="btn btn-warning d-block mx-auto" style="width:90px;">Book</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-2">
            <h6 class="text-info">Premium</h6>
            <p>₹50,000</p>
            <a href="booking.php?destination=India&package=Premium" class="btn btn-warning d-block mx-auto" style="width:90px;">Book</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-2">
            <h6 class="text-primary">Luxury</h6>
            <p>₹90,000</p>
            <a href="booking.php?destination=India&package=Luxury" class="btn btn-warning d-block mx-auto" style="width:90px;">Book</a>
        </div>
    </div>
</div>
<div class="text-center mt-3">
    <a href="index.php" class="btn btn-dark">Back</a>
</div>
<div style="margin-bottom:150px;">
</div>
</div>
</body>
</html>