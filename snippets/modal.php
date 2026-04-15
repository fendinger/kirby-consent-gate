<?php $tw = option('fendinger.consent-gate.style') === 'tailwind'; ?>
<dialog class="<?= $tw ? 'fixed top-0 bottom-0 left-0 right-0 w-full h-full overflow-hidden z-99999' : 'privacy-modal' ?>" data-role="privacy-modal">
  <div class="<?= $tw ? 'fixed top-0 bottom-0 left-0 right-0 inline-flex p-6 overflow-auto bg-black/60' : 'privacy-modal-overlay' ?>">
    <div class="<?= $tw ? 'max-w-screen-lg m-auto' : 'privacy-modal-container' ?>">
      <form class="<?= $tw ? 'relative bg-white rounded-sm shadow-sm' : 'privacy-modal-form' ?>" onSubmit="return privacy.submitModal(event)" method="post">
        <div class="<?= $tw ? 'p-6' : 'privacy-modal-body' ?>">

          <div class="<?= $tw ? 'text-2xl font-bold text-black' : 'privacy-modal-title' ?>">
            <?= t('fendinger.consent-gate.title') ?>
          </div>
          <?php if ($privacy = page(option('fendinger.consent-gate.privacyPage'))): ?>
            <div class="<?= $tw ? 'h-4' : 'privacy-spacer' ?>"></div>
            <div class="<?= $tw ? 'pr-3 overflow-y-auto text-xs text-black max-h-16' : 'privacy-modal-info' ?>">
              <?= t('fendinger.consent-gate.modal.privacy_page') ?> <a href="<?= $privacy->url() ?>" target="_blank" class="<?= $tw ? 'underline' : '' ?>"><?= $privacy->title() ?></a>
            </div>
          <?php endif ?>
          <?php foreach ($site->privacyDetectedVendors() as $vendorKey => $vendor): ?>
            <div class="<?= $tw ? 'h-5' : 'privacy-spacer-lg' ?>"></div>
            <hr class="<?= $tw ? 'border-t border-t-gray-200' : 'privacy-modal-hr' ?>">
            <div class="<?= $tw ? 'h-5' : 'privacy-spacer-lg' ?>"></div>
            <label for="<?= $vendorKey ?>" class="<?= $tw ? 'grid grid-cols-[4rem_1fr_4rem] gap-4' : 'privacy-modal-vendor' ?>">
              <div class="<?= $tw ? 'cursor-pointer' : 'privacy-modal-vendor-logo' ?>">
                <?= $vendor['logo'] ?>
              </div>
              <div>
                <div class="<?= $tw ? 'inline-block text-xs font-bold text-black uppercase cursor-pointer' : 'privacy-modal-vendor-name' ?>">
                  <?= $vendor['name'] ?>
                </div>
                <div class="<?= $tw ? 'h-1' : 'privacy-spacer-sm' ?>"></div>
                <div class="<?= $tw ? 'text-xs text-black' : 'privacy-modal-vendor-description' ?>">
                  <?= $vendor['description'][$kirby->language()?->code() ?? 'en'] ?? '' ?>
                </div>
                <?php if ($vendor['privacy']): ?>
                  <div class="<?= $tw ? 'h-1' : 'privacy-spacer-sm' ?>"></div>
                  <div class="<?= $tw ? 'text-xs text-black' : 'privacy-modal-vendor-description' ?>">
                    <?= t('fendinger.consent-gate.modal.vendor_privacy') ?>
                    <a href="<?= $vendor['privacy'] ?>" target="_blank" class="<?= $tw ? 'underline' : '' ?>">
                      <?= $vendor['privacy'] ?>
                    </a>
                  </div>
                <?php endif ?>
              </div>
              <div>
                <input type="checkbox" id="<?= $vendorKey ?>" value="checked" class="<?= $tw ? 'w-[32px] aspect-[1/2] relative overflow-hidden h-[16px] border-[1px] border-gray-400 appearance-none bg-white rounded-full shadow-sm cursor-pointer focus:outline-2 focus:outline-blue-400 focus:-outline-offset-1 after:absolute after:content-[\'\'] after:bg-gray-400 after:grid after:top-px after:right-px after:bottom-px after:left-px after:w-[.8rem] after:text-[7px] after:font-bold after:leading-none after:text-white after:rounded-full after:place-items-center after:text-center after:transition-[margin-inline-start_75ms_ease-in-out,background_.1s_ease-in-out] checked:after:bg-black checked:after:ms-[50%] checked:after:content-[\'✓\'] focus:checked:after:bg-blue-400' : 'privacy-toggle' ?>">
              </div>
            </label>
          <?php endforeach ?>
          <div class="<?= $tw ? 'h-5' : 'privacy-spacer-lg' ?>"></div>
          <hr class="<?= $tw ? 'border-t border-t-gray-200' : 'privacy-modal-hr' ?>">
          <div class="<?= $tw ? 'h-5' : 'privacy-spacer-lg' ?>"></div>
          <div class="<?= $tw ? 'flex justify-center gap-3' : 'privacy-modal-buttons' ?>">
            <button class="<?= $tw ? 'px-2 text-xs text-black bg-gray-200 rounded-md cursor-pointer text-nowrap hover:brightness-97 h-9' : 'privacy-btn privacy-btn-secondary' ?>" type="button" onClick="privacy.closeModal();">
              <?= t('fendinger.consent-gate.modal.cancel') ?>
            </button>
            <button class="<?= $tw ? 'px-2 text-xs text-black bg-gray-200 rounded-md cursor-pointer text-nowrap hover:brightness-97 h-9' : 'privacy-btn privacy-btn-secondary' ?>" type="submit">
              <?= t('fendinger.consent-gate.modal.save') ?>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</dialog>
