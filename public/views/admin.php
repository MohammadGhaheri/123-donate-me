<?php require __DIR__ . '/layout-header.php'; ?>
<section class="admin-panel">
  <h2>گزارش حمایت‌ها</h2>

  <div class="stats">
    <div><span>کل تراکنش‌ها</span><strong><?= e($stats['total_count'] ?? 0) ?></strong></div>
    <div><span>پرداخت موفق</span><strong><?= e($stats['paid_count'] ?? 0) ?></strong></div>
    <div><span>مجموع موفق</span><strong><?= e(format_money((int)($stats['paid_amount'] ?? 0))) ?></strong></div>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>سفارش</th>
          <th>نام</th>
          <th>ایمیل</th>
          <th>موبایل</th>
          <th>پروژه</th>
          <th>مبلغ</th>
          <th>وضعیت</th>
          <th>Ref ID</th>
          <th>ایجاد</th>
          <th>پرداخت</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td><?= e($row['id']) ?></td>
            <td><?= e($row['order_id']) ?></td>
            <td><?= e($row['donor_name']) ?></td>
            <td><?= e($row['email']) ?></td>
            <td><?= e($row['mobile']) ?></td>
            <td><?= e($row['project']) ?></td>
            <td><?= e(format_money((int)$row['amount'])) ?></td>
            <td><span class="status status-<?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
            <td><?= e($row['ref_id']) ?></td>
            <td><?= e($row['created_at']) ?></td>
            <td><?= e($row['paid_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/layout-footer.php'; ?>
