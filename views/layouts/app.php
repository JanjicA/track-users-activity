<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Fast Corporation - Track Users Activity</title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <a class="logo" href="/">Fast Corporation - Track Users Activity</a>
    <nav>
      <?php if ($currentUser !== null): ?>
        <a href="/">Home</a>
        <a href="/page-a">Page A</a>
        <a href="/page-b">Page B</a>
        <?php if ($currentUser['role'] === 'admin'): ?>
          <a href="/admin/stats">Stats</a>
          <a href="/admin/reports">Reports</a>
        <?php endif; ?>
            <a href="/logout">Logout</a>
      <?php else: ?>
            <a href="/login">Login</a>
            <a href="/register">Register</a>
      <?php endif; ?>
    </nav>
  </header>
  <main>
    <?php require $content; ?>
  </main>
</body>
</html>
