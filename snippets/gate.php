<?php
  $vendor ??= '';
  $html ??= '';
  $tw = option('fendinger.consent-gate.style') === 'tailwind';
  $isUnknown = str_starts_with($vendor, 'unknown:');
  if ($isUnknown) {
    $vendorConfig = option('fendinger.consent-gate.vendors')['unknown'];
    $vendorConfig['name'] = substr($vendor, 8); // strip 'unknown:' prefix to get hostname
  } else {
    $vendorConfig = option('fendinger.consent-gate.vendors')[$vendor];
  }
?>
<div class="<?= $tw ? 'group' : 'privacy-gate-wrap' ?>" data-privacy-vendor="<?= $vendor ?>" data-privacy-status="off" data-privacy-html="<?= base64_encode(rawurlencode($html)) ?>">
  <div>
    <div class="<?= $tw ? 'relative p-1' : 'privacy-gate' ?>">
      <div class="<?= $tw ? 'bg-white rounded-sm shadow-sm' : 'privacy-gate-inner' ?>">
        <div class="<?= $tw ? 'p-6' : 'privacy-gate-body' ?>">
          <div class="<?= $tw ? 'text-sm font-bold text-black' : 'privacy-gate-title' ?>"><?= t('fendinger.consent-gate.gate.title') ?></div>
          <div class="<?= $tw ? 'h-4' : 'privacy-spacer' ?>"></div>
          <div class="<?= $tw ? 'flex gap-5 items-center' : 'privacy-gate-vendor' ?>">
            <div class="<?= $tw ? '' : 'privacy-gate-vendor-logo' ?>"><?= $vendorConfig['logo'] ?></div>
            <div class="<?= $tw ? 'text-3xl font-bold text-black' : 'privacy-gate-vendor-name' ?>">
              <?= $vendorConfig['name'] ?>
            </div>
          </div>
          <div class="<?= $tw ? 'h-4' : 'privacy-spacer' ?>"></div>
          <div class="<?= $tw ? 'text-xs text-black' : 'privacy-gate-description' ?>">
            <?= $vendorConfig['description'][kirby()->language()?->code() ?? 'en'] ?? '' ?>
            <?= tt('fendinger.consent-gate.gate.consent', ['vendor' => $vendorConfig['name']]) ?>
          </div>
          <div class="<?= $tw ? 'h-4' : 'privacy-spacer' ?>"></div>
          <button class="<?= $tw ? 'flex items-center gap-3 cursor-pointer' : 'privacy-gate-toggle' ?>" onClick="privacy.accept(['<?= $vendor ?>']);">
            <span class="<?= $tw ? 'w-[32px] aspect-[1/2] relative h-[16px] border-[1px] border-gray-400 appearance-none bg-white rounded-full shadow-sm focus:outline-2 focus:outline-blue-400 focus:-outline-offset-1 after:absolute after:content-[\'\'] after:bg-gray-400 after:grid after:top-px after:right-px after:bottom-px after:left-px after:w-[.8rem] after:text-[7px] after:font-bold after:leading-none after:text-white after:rounded-full after:place-items-center after:text-center after:transition-[margin-inline-start_75ms_ease-in-out,background_.1s_ease-in-out]' : 'privacy-toggle' ?>"></span>
            <span class="<?= $tw ? 'text-lg font-bold text-black' : 'privacy-gate-toggle-label' ?>">
              <?= tt('fendinger.consent-gate.gate.toggle_on', ['vendor' => $vendorConfig['name']]) ?>
            </span>
          </button>
          <div class="<?= $tw ? 'h-4' : 'privacy-spacer' ?>"></div>
          <div class="<?= $tw ? 'text-xs text-black' : 'privacy-gate-agreement' ?>">
            <?= tt('fendinger.consent-gate.gate.agreement', ['vendor' => $vendorConfig['name']]) ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="<?= $tw ? 'hidden group-data-[privacy-status=on]:flex place-content-between mt-1' : 'privacy-gate-footer' ?>">
    <button
      class="<?= $tw ? 'text-xs text-black cursor-pointer' : '' ?>"
      type="button"
      onClick="privacy.reject(['<?= $vendor ?>']);">
        <?= tt('fendinger.consent-gate.gate.toggle_off', ['vendor' => $vendorConfig['name']]) ?>
    </button>
    <a href="<?= $vendorConfig['privacy'] ?>" target="_blank" class="<?= $tw ? 'text-xs text-black' : '' ?>"><?= tt('fendinger.consent-gate.gate.privacy', ['vendor' => $vendorConfig['name']]) ?></a>
  </div>
</div>
