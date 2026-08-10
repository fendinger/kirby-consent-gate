<?php

return function (string $contentType, array $data, string $html, Kirby\Cms\Page $page) {
  // Parse HTML and replace external resources with privacy gates
  $result = Fendinger\ConsentGate::parseHtml($html);
  $html = $result['html'];

  // Update the vendor registry for this page
  Fendinger\ConsentGate::registerVendors($page->id(), $page->modified(), $result['vendors']);

  // Inject CSS (only for standalone mode), banner, modal and JS inline
  $pluginRoot = dirname(__DIR__);
  $assets = '';
  if (option('fendinger.consent-gate.style') === 'css') {
    $assets .= '<style>' . file_get_contents($pluginRoot . '/assets/css/privacy.css') . '</style>';
  }
  $inject = snippet('plugin/consent-gate/modal', [], true) . snippet('plugin/consent-gate/banner', [], true) . '<script>' . file_get_contents($pluginRoot . '/assets/js/privacy.js') . '</script>';
  $html = str_replace('</head>', $assets . '</head>', $html);
  $html = str_replace('</body>', $inject . '</body>', $html);
  return $html;
};
