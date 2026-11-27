<div class="panel">
  <h1>Welcome<?php if ($welcomeEmail !== ''): ?>: <?= (string) $welcomeEmail ?><?php endif; ?></h1>
  <p class="lead">This is your home page.</p>
  <div class="dashboard">
    <a class="button" href="/page-a">Page A</a>
    <a class="button" href="/page-b">Page B</a>
  </div>
</div>
