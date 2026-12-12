<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?php
$site = $settings['site-settings'] ?? [];
$flash = session()->getFlashdata('successAlert') ?? session()->getFlashdata('errorAlert');
$flashOk = (bool) session()->getFlashdata('successAlert');
?>
<div class="container pt-page" style="max-width:48rem">
  <h1 class="h-page"><?= esc(lang('Site.contact_title')) ?></h1>
  <p class="muted" style="margin-top:0.5rem"><?= esc(lang('Site.contact_subtitle')) ?></p>
  <div style="margin-top:2.5rem;display:grid;gap:2.5rem">
    <div>
      <?php if ($flash): ?>
        <p class="alert <?= $flashOk ? 'ok' : '' ?>"><?= esc($flash) ?></p>
      <?php endif; ?>
      <form method="post" action="<?= base_url('api-form/send-contact-message') ?>">
        <input type="text" name="website2" style="display:none" tabindex="-1" autocomplete="off">
        <input type="hidden" name="return_url" value="<?= esc(current_url()) ?>">
        <input type="hidden" name="form_name" value="portfolio-contact">
        <div class="field"><label><?= esc(lang('Site.form_name')) ?></label><input type="text" name="name" required placeholder="<?= esc(lang('Site.form_name_ph')) ?>"></div>
        <div class="field"><label><?= esc(lang('Site.form_email')) ?></label><input type="email" name="email" required placeholder="<?= esc(lang('Site.form_email_ph')) ?>"></div>
        <div class="field"><label><?= esc(lang('Site.form_subject')) ?></label><input type="text" name="subject" placeholder="<?= esc(lang('Site.form_subject_ph')) ?>"></div>
        <div class="field"><label><?= esc(lang('Site.form_message')) ?></label><textarea name="message" rows="5" required placeholder="<?= esc(lang('Site.form_message_ph')) ?>"></textarea></div>
        <button type="submit" class="btn"><?= esc(lang('Site.form_send')) ?></button>
      </form>
    </div>
    <aside style="font-size:0.875rem">
      <?php if (!empty($site['email'])): ?>
        <div style="margin-bottom:1.25rem">
          <p class="mono muted" style="letter-spacing:0.1em">Email</p>
          <a href="mailto:<?= esc($site['email']) ?>" style="font-weight:500"><?= esc($site['email']) ?></a>
        </div>
      <?php endif; ?>
      <?php if (!empty($site['location'])): ?>
        <div>
          <p class="mono muted" style="letter-spacing:0.1em">Location</p>
          <p class="muted" style="margin-top:0.25rem"><?= esc($site['location'] ?? '') ?></p>
        </div>
      <?php endif; ?>
    </aside>
  </div>
</div>
<?= $this->endSection() ?>
