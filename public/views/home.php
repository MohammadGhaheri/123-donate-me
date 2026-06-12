<?php require __DIR__ . '/layout-header.php'; ?>

<div class="donate-layout">
  <aside class="side-column">
    <section class="panel">
      <h2>بیشترین حمایت‌ها</h2>
      <?php if (empty($topDonations)): ?>
        <div class="empty-state">
          <div class="trophy">🏆</div>
          <strong>لیست حامیان خالی است</strong>
          <span>بعد از اولین پرداخت موفق، بیشترین حمایت‌ها اینجا نمایش داده می‌شود.</span>
        </div>
      <?php else: ?>
        <div class="support-list">
          <?php foreach ($topDonations as $item): ?>
            <div class="support-item">
              <strong><?= e(safe_public_name($item['donor_name'] ?? '', (bool)$item['show_name'])) ?></strong>
              <?php if ((int)$item['show_amount'] === 1): ?><span><?= e(format_money((int)$item['amount'])) ?></span><?php endif; ?>
              <?php if ((int)$item['show_message'] === 1 && !empty($item['message'])): ?><small><?= e($item['message']) ?></small><?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="panel">
      <h2>آخرین حمایت‌ها</h2>
      <?php if (empty($recentDonations)): ?>
        <div class="empty-state">
          <div class="trophy">💙</div>
          <strong>هنوز حمایتی ثبت نشده</strong>
          <span>بعد از پرداخت موفق، آخرین حمایت‌ها اینجا دیده می‌شود.</span>
        </div>
      <?php else: ?>
        <div class="support-list">
          <?php foreach ($recentDonations as $item): ?>
            <div class="support-item">
              <strong><?= e(safe_public_name($item['donor_name'] ?? '', (bool)$item['show_name'])) ?></strong>
              <?php if ((int)$item['show_amount'] === 1): ?><span><?= e(format_money((int)$item['amount'])) ?></span><?php endif; ?>
              <?php if ((int)$item['show_message'] === 1 && !empty($item['message'])): ?><small><?= e($item['message']) ?></small><?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="panel note-panel">
      <h2>این حمایت صرف چه می‌شود؟</h2>
      <p>رفع باگ، انتشار نسخه‌های جدید، مستندسازی، نگهداری GitHub و تولید آموزش‌های فارسی در حوزه داده، BI و ابزارهای کاربردی.</p>
    </section>
  </aside>

  <section class="donate-card">
    <form method="post" action="?action=pay" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

      <div class="form-header">
        <h2>حمایت مالی</h2>
        <p>مبلغ را انتخاب کنید یا مبلغ دلخواه وارد کنید.</p>
      </div>

      <div class="amount-hint">
        حداقل <?= e(format_money((int)config_value('donation.min_amount'))) ?> · حداکثر <?= e(format_money((int)config_value('donation.max_amount'))) ?>
      </div>

      <div class="amount-grid">
        <?php foreach (config_value('donation.default_amounts', []) as $amount): ?>
          <label class="amount-option">
            <input type="radio" name="amount" value="<?= (int)$amount ?>" <?= (int)$amount === (int)config_value('donation.default_selected_amount') ? 'checked' : '' ?>>
            <span><?= e(format_money((int)$amount)) ?></span>
          </label>
        <?php endforeach; ?>
        <label class="amount-option">
          <input type="radio" name="amount" value="0">
          <span>دلخواه</span>
        </label>
      </div>

      <label class="field">
        <span>مبلغ دلخواه</span>
        <input inputmode="numeric" name="amount_custom" placeholder="مثلاً 150000">
      </label>

      <label class="field">
        <span>نام شما</span>
        <input name="donor_name" maxlength="190" placeholder="اختیاری">
      </label>

      <div class="form-grid">
        <label class="field">
          <span>ایمیل شما</span>
          <input type="email" name="email" maxlength="190" placeholder="اختیاری">
        </label>
        <label class="field">
          <span>شماره همراه شما</span>
          <input name="mobile" maxlength="32" placeholder="اختیاری">
        </label>
      </div>

      <label class="field">
        <span>پروژه مورد حمایت</span>
        <select name="project">
          <?php foreach (config_value('donation.projects', []) as $project): ?>
            <option value="<?= e($project) ?>"><?= e($project) ?></option>
          <?php endforeach; ?>
        </select>
      </label>

      <label class="field">
        <span>پیام شما</span>
        <textarea name="message" rows="4" placeholder="اختیاری؛ اگر پیشنهادی برای پروژه‌ها داری بنویس."></textarea>
      </label>

      <div class="switches">
        <label><input type="checkbox" name="show_name" value="1" checked><span>نام من در لیست حامیان نمایش داده شود</span></label>
        <label><input type="checkbox" name="show_message" value="1" checked><span>پیام من در لیست حامیان نمایش داده شود</span></label>
        <label><input type="checkbox" name="show_amount" value="1" checked><span>مبلغ حمایت من نمایش داده شود</span></label>
        <label><input type="checkbox" name="accept_terms" value="1"><span>قوانین حمایت را می‌پذیرم و می‌دانم که اطلاعات کارت فقط در صفحه امن زرین‌پال وارد می‌شود.</span></label>
      </div>

      <button class="primary-btn" type="submit">تأیید و انتقال به درگاه پرداخت</button>
      <p class="secure-note">پرداخت از طریق درگاه امن زرین‌پال انجام می‌شود. اطلاعات کارت بانکی در این سایت ذخیره نمی‌شود.</p>
    </form>
  </section>
</div>

<?php require __DIR__ . '/layout-footer.php'; ?>
