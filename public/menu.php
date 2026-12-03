<?php include 'partials/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bean There</title>
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="menu.php">Bean There</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#nav" aria-controls="nav" aria-expanded="false"
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="signin.php">Sign in</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
  <h1>Today's menu</h1>
  <p>Fresh coffee and tea, made to order.</p>
  <div class="row">
    <div class="col-md-4 mb-3">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Flat white</h5>
          <p class="card-text">Double shot, silky milk.</p>
          <p class="fw-bold">&pound;3.20</p>
        <a href="drink.php" class="btn btn-primary">View</a>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Mocha</h5>
          <p class="card-text">Espresso with chocolate.</p>
          <p class="fw-bold">&pound;3.80</p>
        <a href="drink.php" class="btn btn-primary">View</a>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Chai latte</h5>
          <p class="card-text">Spiced tea with steamed milk.</p>
          <p class="fw-bold">&pound;3.50</p>
        <a href="drink.php" class="btn btn-primary">View</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'partials/footer.php'; ?>
