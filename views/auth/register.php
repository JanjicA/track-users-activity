<div class="panel">
  <h1>Register</h1>
  <p class="lead">Create an account with your email and password.</p>
  <form class="form" id="register-form" method="post" action="/register">
    <?php echo Csrf::field(); ?>
    <?php if ($csrfError): ?>
      <p class="form-error">This form is not valid. Refresh the page and try again.</p>
    <?php endif; ?>
    <?php if ($registerError): ?>
      <p class="form-error"><?php echo htmlspecialchars($registerError, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <div>
      <label for="email">Email</label>
      <input id="email" name="email" type="email" autocomplete="username" required>
    </div>
    <div>
      <label for="password">Password</label>
      <input id="password" name="password" type="password" autocomplete="new-password" required>
    </div>
    <div>
      <label for="password-confirm">Confirm password</label>
      <input id="password-confirm" name="password_confirm" type="password" autocomplete="new-password" required>
    </div>
    <p class="form-error" id="password-error" hidden>Passwords do not match.</p>
    <button class="button" type="submit">Register</button>
  </form>
  <p class="form-switch">Already have an account? <a href="/login">Login</a></p>
</div>
<script>
  document.getElementById('register-form').addEventListener('submit', function (event) {
    var password = document.getElementById('password').value;
    var confirmPassword = document.getElementById('password-confirm').value;
    var error = document.getElementById('password-error');
    var matches = password === confirmPassword;

    error.hidden = matches;

    if (!matches) {
      event.preventDefault();
    }
  });
</script>
