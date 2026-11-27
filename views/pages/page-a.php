<div class="panel">
  <h1>Buy a cow</h1>
  <p class="lead">Click the button below to buy a cow.</p>
  <?php if ($thanks !== ''): ?>
    <p class="thanks" style="background-color: lightgreen; border-radius: 5px; padding: 10px; width: 50%; margin: 0 auto;"><?= (string) $thanks ?></p>
  <?php else: ?>
    <a class="button" href="/buy-cow">Buy a cow</a>
  <?php endif; ?>
</div>
