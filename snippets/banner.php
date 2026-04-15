<?php $tw = option('fendinger.consent-gate.style') === 'tailwind'; ?>
<dialog class="<?= $tw ? 'fixed bottom-0 p-3 m-auto bg-transparent max-w-screen z-9999' : 'privacy-banner' ?>" data-role="privacy-banner">
  <div class="<?= $tw ? 'relative max-w-full bg-white rounded-sm shadow-sm' : 'privacy-banner-inner' ?>">
    <div class="<?= $tw ? 'container relative max-w-full p-3 mx-auto lg:p-6' : 'privacy-banner-content' ?>">
      <div class="<?= $tw ? 'text-2xl font-bold text-black' : 'privacy-banner-title' ?>">
        <?= t('fendinger.consent-gate.title') ?>
      </div>
      <div class="<?= $tw ? 'h-4' : 'privacy-spacer' ?>"></div>
      <div class="<?= $tw ? 'pr-3 overflow-y-auto text-xs text-black max-h-16' : 'privacy-banner-text' ?>">
        <p><?= t('fendinger.consent-gate.banner.text') ?></p>
      </div>
      <div class="<?= $tw ? 'h-5' : 'privacy-spacer-lg' ?>"></div>
      <div class="<?= $tw ? 'grid gap-3 md:grid-cols-3' : 'privacy-banner-buttons' ?>">
        <button
          class="<?= $tw ? 'px-2 text-xs text-black bg-gray-300 rounded-md cursor-pointer text-nowrap hover:brightness-97 h-9' : 'privacy-btn' ?>"
          type="button"
          onClick="privacy.openModal();">
          <?= t('fendinger.consent-gate.banner.settings') ?>
        </button>
        <button
          class="<?= $tw ? 'px-2 text-xs text-black bg-gray-300 rounded-md cursor-pointer text-nowrap hover:brightness-97 h-9' : 'privacy-btn' ?>"
          type="button"
          onClick="privacy.rejectAll();">
          <?= t('fendinger.consent-gate.banner.reject') ?>
        </button>
        <button
          class="<?= $tw ? 'px-2 text-xs text-black bg-gray-300 rounded-md cursor-pointer text-nowrap hover:brightness-97 h-9' : 'privacy-btn' ?>"
          type="button"
          onClick="privacy.acceptAll();">
          <?= t('fendinger.consent-gate.banner.accept') ?>
        </button>
      </div>
    </div>
  </div>
</dialog>
