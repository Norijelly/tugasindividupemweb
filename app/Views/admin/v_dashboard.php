<?= $this->extend('layout/v_wrapper') ?>

<?= $this->section('content') ?>
<section class="content">

  <div class="container-fluid">

    <!-- Title -->
    <div class="row mb-3">
      <div class="col-12">
        <h1 class="m-0">Dashboard</h1>
      </div>
    </div>

    <!-- Small boxes (Stat box) -->
    <div class="row">

      <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3>150</h3>
            <p>Total Books</p>
          </div>
          <div class="icon">
            <i class="fas fa-book"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>53</h3>
            <p>Borrowed</p>
          </div>
          <div class="icon">
            <i class="fas fa-book-reader"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>44</h3>
            <p>Members</p>
          </div>
          <div class="icon">
            <i class="fas fa-users"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3>10</h3>
            <p>Late Returns</p>
          </div>
          <div class="icon">
            <i class="fas fa-clock"></i>
          </div>
        </div>
      </div>

    </div>

    <!-- Chart + Table Row -->
    <div class="row">

      <!-- Example Chart Card -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Monthly Visitors</h3>
          </div>
          <div class="card-body">
            <p>Chart area — you can place Chart.js here.</p>
            <div style="height:250px; background:#f4f6f9; border-radius:4px;"></div>
          </div>
        </div>
      </div>

      <!-- Example Table Card -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Recent Borrowing</h3>
          </div>
          <div class="card-body p-0">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Member</th>
                  <th>Book</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <tr><td>Rani</td><td>Atomic Habits</td><td>2025-01-01</td></tr>
                <tr><td>Doni</td><td>Filosofi Teras</td><td>2025-01-02</td></tr>
                <tr><td>Nisa</td><td>Laskar Pelangi</td><td>2025-01-03</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>

  </div>

</section>
<?= $this->endSection() ?>
