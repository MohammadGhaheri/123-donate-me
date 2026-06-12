<?php require __DIR__ . '/layout-header.php'; ?>
<section class="result result-<?= e($type ?? 'info') ?>">
  <div class="result-icon"><?= ($type ?? '') === 'success' ? '✓' : (($type ?? '') === 'warning' ? '!' : '×') ?></div>
  <h2><?= e($title ?? '') ?></h2>
  <p><?= e($message ?? '') ?></p>

  <?php if (!empty($receipt)): ?>
    <div class="receipt">
      <div><span>شماره سفارش</span><strong><?= e($receipt['order_id']) ?></strong></div>
      <div><span>کد پیگیری زرین‌پال</span><strong><?= e($receipt['ref_id']) ?></strong></div>
      <div><span>مبلغ</span><strong><?= e($receipt['amount']) ?></strong></div>
    </div>
  <?php endif; ?>

  <?php if (!empty($details)): ?>
    <pre class="details"><?= e($details) ?></pre>
  <?php endif; ?>

  <a class="secondary-btn" href="<?= e(base_url()) ?>">بازگشت به صفحه حمایت</a>
</section>
<?php require __DIR__ . '/layout-footer.php'; ?>
