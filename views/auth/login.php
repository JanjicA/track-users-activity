<div class="panel">
  <h1>Login</h1>
  <p class="lead">Sign in with your email and password.</p>
  <form class="form" id="login-form" method="post" action="/login">
    <?php echo Csrf::field(); ?>
    <?php if ($csrfError): ?>
      <p class="form-error">This form is not valid. Refresh the page and try again.</p>
    <?php endif; ?>
    <?php if ($loginError): ?>
      <p class="form-error"><?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <div>
      <label for="email">Email</label>
      <input id="email" name="email" type="email" autocomplete="username" required>
    </div>
    <div>
      <label for="password">Password</label>
      <input id="password" name="password" type="password" autocomplete="current-password" required>
    </div>
    <button class="button" type="submit">Login</button>
  </form>
  <p class="form-switch">No account? <a href="/register">Register</a></p>
</div>
