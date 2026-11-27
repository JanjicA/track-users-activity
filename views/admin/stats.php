<div class="panel panel-wide">
  <h1>Statistics</h1>
  <form class="filters" method="get" action="/admin/stats">
    <div class="filters-fields">
    <label>
      User
      <select name="user">
        <option value="">All users</option>
        <?php foreach ($users as $user): ?>
          <option value="<?= (int) $user['id'] ?>" <?= (string) ($_GET['user'] ?? '') === (string) $user['id'] ? 'selected' : '' ?>>
            <?= (string) $user['email'] ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>
      Action
      <select name="action">
        <option value="">All actions</option>
        <?php foreach ($actions as $action): ?>
          <option value="<?= (string) $action ?>" <?= ($_GET['action'] ?? '') === (string) $action ? 'selected' : '' ?>>
            <?= (string) $action ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>
      Date
      <input type="date" name="date" value="<?= (string) ($_GET['date'] ?? '') ?>">
    </label>
    </div>
    <div class="filters-actions">
      <button class="button" type="submit">Filter</button>
      <a class="button" href="/admin/stats">Reset</a>
    </div>
  </form>
  <?php if ($result === []): ?>
    <p class="thanks">No activity yet.</p>
  <?php else: ?>
    <table class="activity-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>User</th>
          <th>Action</th>
          <th>Target</th>
          <th>Date and time</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($result as $row): ?>
          <tr>
            <td><?= (string) $row['id'] ?></td>
            <td><?= (string) $row['email'] ?></td>
            <td><?= (string) $row['action'] ?></td>
            <td><?= ($row['target'] ?? '') !== '' ? (string) $row['target'] : '/' ?></td>
            <td><?= (string) $row['created_at'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
