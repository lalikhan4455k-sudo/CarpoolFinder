<?php
require_once "config/db.php";
$pageTitle = "Find your next ride";
$featured = $pdo->query("SELECT r.*,u.name AS driver_name FROM rides r JOIN users u ON u.id=r.driver_id WHERE r.status='active' AND r.departure_at>NOW() AND r.seats_available>0 ORDER BY r.departure_at LIMIT 3")->fetchAll();
include "includes/header.php";
?>
<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <h1>Share the ride.<br>Make the journey better.</h1>
        <p class="mt-3 mb-4">Find affordable rides, connect with people going your way, and make every trip count.</p>
        <a href="find-rides.php" class="btn btn-light btn-lg fw-semibold text-primary px-4">Explore rides <i class="bi bi-arrow-right ms-2"></i></a>
      </div>
      <div class="col-lg-5 text-center">
        <div class="hero-visual"><img class="hero-car-image" src="assets/images/hero-car.png" alt="White car" width="1037" height="768" fetchpriority="high"></div>
      </div>
    </div>
  </div>
</section>

<div class="container">
  <form class="search-panel row g-3 align-items-end" action="find-rides.php" method="get" data-reveal>
    <div class="col-12"><div class="search-panel-title"><i class="bi bi-compass me-2 text-success" aria-hidden="true"></i>Where are you headed?</div></div>
    <div class="col-md-4">
      <label class="form-label" for="home-from">Leaving from</label>
      <input class="form-control" id="home-from" name="from" placeholder="e.g. Mingora" required>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="home-to">Going to</label>
      <input class="form-control" id="home-to" name="to" placeholder="e.g. Peshawar" required>
    </div>
    <div class="col-md-2">
      <label class="form-label" for="home-date">Travel date</label>
      <input class="form-control" id="home-date" type="date" name="date" min="<?= date('Y-m-d') ?>">
    </div>
    <div class="col-md-2 d-grid">
      <button class="btn btn-primary search-submit" type="submit">Find a ride</button>
    </div>
  </form>
</div>

<section class="container py-5">
  <div class="mb-4" data-reveal>
    <p class="section-kicker mb-1">Simple by design</p>
    <h2 class="section-title">A better way to plan a shared trip.</h2>
    <p class="muted mb-0">The important details stay clear from search to booking.</p>
  </div>
  <div class="row g-3">
    <div class="col-md-4" data-reveal>
      <div class="surface h-100">
        <div class="d-flex align-items-center justify-content-between mb-3"><div class="stat-icon"><i class="bi bi-signpost-2" aria-hidden="true"></i></div><span class="step-number">01</span></div>
        <h3 class="h5 fw-bold">Drivers share the details</h3>
        <p class="muted mb-0">Post your route, departure time, available seats, and price per seat in one place.</p>
      </div>
    </div>
    <div class="col-md-4" data-reveal>
      <div class="surface h-100">
        <div class="d-flex align-items-center justify-content-between mb-3"><div class="stat-icon"><i class="bi bi-search" aria-hidden="true"></i></div><span class="step-number">02</span></div>
        <h3 class="h5 fw-bold">Riders find a good match</h3>
        <p class="muted mb-0">Search by departure city, destination, and date. Review the ride details before booking seats.</p>
      </div>
    </div>
    <div class="col-md-4" data-reveal>
      <div class="surface h-100">
        <div class="d-flex align-items-center justify-content-between mb-3"><div class="stat-icon"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></div><span class="step-number">03</span></div>
        <h3 class="h5 fw-bold">Availability stays current</h3>
        <p class="muted mb-0">Seat counts update when bookings are made. Cancel an eligible booking to return seats to the ride.</p>
      </div>
    </div>
  </div>
</section>

<section class="container pb-5">
  <div class="d-flex justify-content-between align-items-end mb-3" data-reveal>
    <div><p class="section-kicker mb-1">Find your people</p><h2 class="section-title mb-0">Upcoming rides</h2></div>
    <a href="find-rides.php" class="text-decoration-none fw-bold">View all <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
  </div>
  <div class="row g-3">
    <?php if (!$featured): ?>
    <div class="col-12" data-reveal>
      <div class="surface empty-state">
        <i class="bi bi-car-front" aria-hidden="true"></i>
        <h3 class="h5 fw-bold mt-3">Your next journey starts here</h3>
        <p class="muted mb-3">There are no upcoming rides yet. Search again later or join as a driver to share your route.</p>
        <a href="find-rides.php" class="btn btn-primary empty-state-action">Find a ride</a>
      </div>
    </div>
    <?php endif; ?>
    <?php foreach ($featured as $ride): ?>
    <div class="col-md-4" data-reveal>
      <article class="ride-card">
        <div class="d-flex justify-content-between"><span class="badge badge-soft"><?= (int)$ride['seats_available'] ?> seats available</span><strong>Rs. <?= number_format($ride['price'], 0) ?></strong></div>
        <h3 class="h5 mt-3 fw-bold"><?= htmlspecialchars($ride['from_city']) ?> <i class="bi bi-arrow-right text-success" aria-hidden="true"></i> <?= htmlspecialchars($ride['to_city']) ?></h3>
        <p class="muted small mb-2"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i><?= date('d M Y, h:i A', strtotime($ride['departure_at'])) ?></p>
        <p class="muted small mb-0"><i class="bi bi-person-circle me-1" aria-hidden="true"></i><?= htmlspecialchars($ride['driver_name']) ?></p>
      </article>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include "includes/footer.php"; ?>
