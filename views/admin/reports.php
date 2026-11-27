<?php

$labels = [];
$viewA = [];
$viewB = [];
$buyCow = [];
$download = [];

foreach ($reportRows as $row) {
    $labels[] = (new DateTimeImmutable((string) $row['day']))->format('Y-m-d');
    $viewA[] = (int) $row['view_a'];
    $viewB[] = (int) $row['view_b'];
    $buyCow[] = (int) $row['buy_cow'];
    $download[] = (int) $row['download_count'];
}

$reportChart = [
    'labels' => $labels,
    'viewA' => $viewA,
    'viewB' => $viewB,
    'buyCow' => $buyCow,
    'download' => $download,
];

?>
<div class="panel panel-wide">
  <h1>Reports</h1>
  <h2>Graph of counts by day</h2>
  <div class="chart-wrap">
    <canvas id="reports-chart"></canvas>
  </div>
  <hr>
  <h2>Counts by day</h2>
  <table class="activity-table reports-table">
    <thead>
      <tr>
        <th>Date</th>
        <th>Count page view A</th>
        <th>Count page view B</th>
        <th>Count click “Buy a cow”</th>
        <th>Count click "Download"</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($reportRows as $row): ?>
        <tr>
          <td><?= htmlspecialchars((new DateTimeImmutable((string) $row['day']))->format('Y-m-d')) ?></td>
          <td><?= (int) $row['view_a'] ?></td>
          <td><?= (int) $row['view_b'] ?></td>
          <td><?= (int) $row['buy_cow'] ?></td>
          <td><?= (int) $row['download_count'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>
<script>
  window.reportChart = <?= json_encode($reportChart, JSON_THROW_ON_ERROR) ?>;
</script>
<script src="/assets/js/reports.js"></script>
