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
    <div class="card">
      <div class="card-body login-card-body">
        <h3 class="text-center mb-4">Sign Up</h3>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
          </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach ?>
                </ul>
            </div>
        <?php endif; ?>
        <form action="/register" method="post" novalidate>
          <?= csrf_field() ?>
          <div class="input-group mb-3">
            <input id="username" type="text" name="username" class="form-control" placeholder="Username" value="<?= old('username') ?>" required>
            <div class="input-group-text">
              <span class="bi bi-person"></span>
            </div>
          </div>

          <div class="input-group mb-3">
            <input id="email" type="email" name="email" class="form-control" placeholder="Email" value="<?= old('email') ?>" required>
            <div class="input-group-text">
              <span class="bi bi-envelope"></span>
            </div>
          </div>

          <div class="input-group mb-3">
            <input id="password" type="password" name="password" class="form-control" placeholder="Password" required minlength="6">
            <div class="input-group-text">
              <span class="bi bi-lock"></span>
            </div>
          </div>

          <div class="input-group mb-3">
            <input id="confirm_password" type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
            <div class="input-group-text">
              <span class="bi bi-lock"></span>
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
          <p class="mt-3 mb-0 text-center">Already have an account? <a href="/login">Sign In</a></p>
        </form>
      </div>
    </div>
  </div>
</div>