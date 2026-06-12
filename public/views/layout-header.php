<?php $profile = config_value('profile'); ?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(config_value('app.name')) ?></title>
  <meta name="description" content="<?= e(config_value('app.tagline')) ?>">
  <link rel="stylesheet" href="<?= e(base_url('public/assets/style.css')) ?>?v=final-1">
</head>
<body>
  <main class="page-shell">
    <section class="profile-hero">
      <?php $avatarImage = trim((string)config_value('profile.avatar_image', '')); ?>
      <?php if ($avatarImage !== ''): ?>
        <?php
          $avatarSrc = preg_match('/^https?:\/\//i', $avatarImage) ? $avatarImage : base_url($avatarImage);
        ?>
        <div class="avatar avatar-image">
          <img src="<?= e($avatarSrc) ?>" alt="<?= e(config_value('profile.name', 'Mohammad Ghaheri')) ?>">
        </div>
      <?php else: ?>
        <div class="avatar"><?= e(config_value('profile.avatar_text', 'MG')) ?></div>
      <?php endif; ?>
      <h1><?= e(config_value('app.name')) ?></h1>
      <p><?= e(config_value('app.tagline')) ?></p>
      <div class="profile-links social-links" aria-label="Profile links">
        <a class="social-link social-github" href="<?= e($profile['github']) ?>" target="_blank" rel="noopener" aria-label="GitHub">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 .5A11.5 11.5 0 0 0 .5 12.3c0 5.2 3.4 9.6 8.1 11.1.6.1.8-.3.8-.6v-2c-3.3.7-4-1.4-4-1.4-.5-1.3-1.2-1.7-1.2-1.7-1-.7.1-.7.1-.7 1.1.1 1.7 1.2 1.7 1.2 1 .1.6 2.1 3.4 1.5.1-.7.4-1.2.7-1.5-2.6-.3-5.4-1.3-5.4-5.9 0-1.3.5-2.4 1.2-3.2-.1-.3-.5-1.6.1-3.2 0 0 1-.3 3.3 1.2a11.2 11.2 0 0 1 6 0c2.3-1.5 3.3-1.2 3.3-1.2.6 1.6.2 2.9.1 3.2.7.8 1.2 1.9 1.2 3.2 0 4.6-2.8 5.6-5.4 5.9.4.4.8 1.1.8 2.2v3.3c0 .3.2.7.8.6a11.8 11.8 0 0 0 8.1-11.1A11.5 11.5 0 0 0 12 .5Z"/></svg>
          <span>GitHub</span>
        </a>
        <a class="social-link social-linkedin" href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener" aria-label="LinkedIn">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.13 1.44-2.13 2.94v5.67H9.35V9h3.42v1.56h.05c.48-.91 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13ZM7.12 20.45H3.56V9h3.56v11.45ZM22.23 0H1.77C.8 0 0 .77 0 1.72v20.56C0 23.23.8 24 1.77 24h20.46c.98 0 1.77-.77 1.77-1.72V1.72C24 .77 23.2 0 22.23 0Z"/></svg>
          <span>LinkedIn</span>
        </a>
        <a class="social-link social-youtube" href="<?= e($profile['youtube_fa']) ?>" target="_blank" rel="noopener" aria-label="YouTube فارسی">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.5 6.2s-.23-1.65-.95-2.37c-.91-.95-1.93-.96-2.4-1.01C16.8 2.58 12 2.58 12 2.58h-.01s-4.8 0-8.15.24c-.47.05-1.49.06-2.4 1.01C.72 4.55.5 6.2.5 6.2S.26 8.14.26 10.1v1.82c0 1.95.24 3.9.24 3.9s.23 1.64.95 2.36c.91.95 2.1.92 2.63 1.02 1.91.18 7.92.24 7.92.24s4.8-.01 8.15-.25c.47-.05 1.49-.06 2.4-1.01.72-.72.95-2.37.95-2.37s.24-1.94.24-3.9v-1.82c0-1.95-.24-3.9-.24-3.9ZM9.76 14.12V7.35l6.18 3.39-6.18 3.38Z"/></svg>
          <span>YouTube FA</span>
        </a>
        <a class="social-link social-youtube" href="<?= e($profile['youtube_en']) ?>" target="_blank" rel="noopener" aria-label="YouTube English">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.5 6.2s-.23-1.65-.95-2.37c-.91-.95-1.93-.96-2.4-1.01C16.8 2.58 12 2.58 12 2.58h-.01s-4.8 0-8.15.24c-.47.05-1.49.06-2.4 1.01C.72 4.55.5 6.2.5 6.2S.26 8.14.26 10.1v1.82c0 1.95.24 3.9.24 3.9s.23 1.64.95 2.36c.91.95 2.1.92 2.63 1.02 1.91.18 7.92.24 7.92.24s4.8-.01 8.15-.25c.47-.05 1.49-.06 2.4-1.01.72-.72.95-2.37.95-2.37s.24-1.94.24-3.9v-1.82c0-1.95-.24-3.9-.24-3.9ZM9.76 14.12V7.35l6.18 3.39-6.18 3.38Z"/></svg>
          <span>YouTube EN</span>
        </a>
        <a class="social-link social-website" href="<?= e($profile['website']) ?>" target="_blank" rel="noopener" aria-label="Website">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm7.93 9h-3.31a15.5 15.5 0 0 0-1.34-5.13A8.04 8.04 0 0 1 19.93 11ZM12 4.04c.83 1.2 1.55 3.22 1.82 6.96H10.2C10.47 7.26 11.18 5.24 12 4.04ZM4.07 13h3.31c.2 1.95.66 3.72 1.34 5.13A8.04 8.04 0 0 1 4.07 13Zm3.31-2H4.07a8.04 8.04 0 0 1 4.65-5.13A15.5 15.5 0 0 0 7.38 11ZM12 19.96c-.82-1.2-1.53-3.22-1.8-6.96h3.6c-.27 3.74-.98 5.76-1.8 6.96Zm2.72-1.83c.68-1.41 1.14-3.18 1.34-5.13h3.87a8.04 8.04 0 0 1-5.21 5.13Z"/></svg>
          <span><?= e(parse_url($profile['website'], PHP_URL_HOST) ?: 'Website') ?></span>
        </a>
        <?php if (!empty($profile['project_github'])): ?>
          <a class="social-link social-source" href="<?= e($profile['project_github']) ?>" target="_blank" rel="noopener" aria-label="Source Code">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.4 16.6 4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4Zm5.2 0L19.2 12l-4.6-4.6L16 6l6 6-6 6-1.4-1.4ZM13.1 3.3 9.2 21h1.7l3.9-17.7h-1.7Z"/></svg>
            <span>Source Code</span>
          </a>
        <?php endif; ?>
      </div>
    </section>
