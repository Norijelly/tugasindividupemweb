<style>
@import url('https://fonts.googleapis.com/css2?family=Montserrat&display=swap');

.login-logo a {
  font-family: 'Montserrat', sans-serif !important;
}
</style>
<div class="d-flex justify-content-center align-items-center min-vh-100">
<div class="login-box">
  <div class="login-logo">
    <a href="#"><b>Books</b> Cloud</a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Log in to start your session</p>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
          <?= session()->getFlashdata('error') ?>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
          <?= session()->getFlashdata('success') ?>
        </div>
      <?php endif; ?>

      <form action="<?= base_url('login/authenticate') ?>" method="post">
        <?= csrf_field() ?>
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" value="<?= old('username') ?>" required>
          <div class="input-group-text">
            <span class="bi bi-person"></span>
          </div>
        </div>
        <?php if (isset($validation) && $validation->hasError('username')): ?>
          <div class="text-danger mb-2">
            <?= $validation->getError('username') ?>
          </div>
        <?php endif; ?>

        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-text">
            <span class="bi bi-lock"></span>
          </div>
        </div>
        <?php if (isset($validation) && $validation->hasError('password')): ?>
          <div class="text-danger mb-2">
            <?= $validation->getError('password') ?>
          </div>
        <?php endif; ?>

        <div class="row">
          <div class="col-8">
            <p class="mb-0">Don't have an account?</p>
            <a href="<?= base_url('register') ?>" class="text-center">Register</a>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Log In</button>
          </div>
          <!-- /.col -->
        </div> 
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
</div>
<!-- /.login-box -->
