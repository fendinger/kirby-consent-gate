<?php

namespace Fendinger;

class ConsentGate
{

	/**
	 * Parse rendered HTML and replace external resources with privacy gates.
	 * Uses DOMDocument for robust HTML parsing instead of fragile regex.
	 */
	public static function parseHtml(string $html): array
	{
		$siteHost = parse_url(kirby()->url(), PHP_URL_HOST);
		$allowlist = option('fendinger.consent-gate.allowlist', []);
		$gateElements = option('fendinger.consent-gate.gateElements', ['iframe', 'script', 'embed', 'object']);
		$gateUnknown = option('fendinger.consent-gate.gateUnknown', true);

		// Step 1: Process compound embeds (e.g. blockquote + script patterns)
		// before individual element parsing.
		$compoundResult = self::processCompoundEmbeds($html);
		$html = $compoundResult['html'];
		$detectedVendors = $compoundResult['vendors'];

		// Step 2: Parse remaining HTML for individual external elements
		$doc = new \DOMDocument();
		@$doc->loadHTML(
			'<meta http-equiv="Content-Type" content="text/html; charset=utf-8">' . $html,
			LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
		);

		$replacements = [];

		foreach ($gateElements as $tagName) {
			$elements = $doc->getElementsByTagName($tagName);

			for ($i = $elements->length - 1; $i >= 0; $i--) {
				$element = $elements->item($i);

				// Extract URL: src for most elements, data for <object>
				$url = $element->getAttribute('src');
				if (!$url && $tagName === 'object') {
					$url = $element->getAttribute('data');
				}
				if (!$url) continue;

				// Skip if already inside a privacy gate
				if (self::isInsideGate($element)) continue;

				// Check if URL is external
				$host = parse_url($url, PHP_URL_HOST);
				if (!$host) continue;
				if ($host === $siteHost || str_ends_with($host, '.' . $siteHost)) continue;

				// Match vendor
				$vendor = self::matchVendor($url);
				if (!$vendor && !$gateUnknown) continue;

				$resolvedVendor = $vendor ?: 'unknown:' . $host;

				// Check allowlist (by vendor key)
				if (in_array($resolvedVendor, $allowlist)) continue;

				// Get the original HTML of this element
				$outerHtml = $doc->saveHTML($element);

				$detectedVendors[$resolvedVendor] = true;

				$replacements[] = [
					'element' => $outerHtml,
					'vendor' => $resolvedVendor,
					'isScript' => ($tagName === 'script'),
				];
			}
		}

		// Apply replacements on original HTML to preserve formatting.
		foreach ($replacements as $r) {
			if ($r['isScript']) {
				// Scripts: neutralize with type="text/plain" and add data-privacy-vendor.
				// They stay in place (e.g. <head>) and get activated via JS on consent.
				$replacement = self::neutralizeScript($r['element'], $r['vendor']);
			} else {
				// Visual elements (iframe, embed, object): replace with gate UI.
				$replacement = snippet('plugin/consent-gate/gate', [
					'vendor' => $r['vendor'],
					'html' => $r['element'],
				], true);
			}

			// Try direct replacement first (works when DOMDocument didn't alter the markup)
			if (str_contains($html, $r['element'])) {
				$pos = strpos($html, $r['element']);
				$html = substr_replace($html, $replacement, $pos, strlen($r['element']));
				continue;
			}

			// Fallback: build a targeted regex from tag name and src URL
			// to find the element even if DOMDocument reordered attributes
			$tagName = '';
			if (preg_match('#^<(\w+)#', $r['element'], $m)) {
				$tagName = $m[1];
			}
			$srcUrl = '';
			if (preg_match('#\bsrc\s*=\s*["\']([^"\']+)#i', $r['element'], $m)) {
				$srcUrl = $m[1];
			} elseif (preg_match('#\bdata\s*=\s*["\']([^"\']+)#i', $r['element'], $m)) {
				$srcUrl = $m[1];
			}

			if ($tagName && $srcUrl) {
				$escapedTag = preg_quote($tagName, '#');
				$escapedUrl = preg_quote($srcUrl, '#');
				$fallbackPattern = '#(<' . $escapedTag . '\b[^>]*?' . $escapedUrl . '[^>]*>(?:.*?</' . $escapedTag . '\s*>)?)#is';
				$html = preg_replace($fallbackPattern, $replacement, $html, 1);
			}
		}

		return [
			'html' => $html,
			'vendors' => array_keys($detectedVendors),
		];
	}

	/**
	 * Process compound embeds: patterns where multiple HTML elements belong together
	 * (e.g. Twitter/X blockquote + script, Instagram blockquote + script).
	 * Reads compoundPattern from each vendor's config.
	 */
	private static function processCompoundEmbeds(string $html): array
	{
		$detectedVendors = [];
		$vendors = option('fendinger.consent-gate.vendors', []);
		$allowlist = option('fendinger.consent-gate.allowlist', []);

		foreach ($vendors as $key => $vendor) {
			if (empty($vendor['compoundPattern'])) continue;
			if (in_array($key, $allowlist)) continue;

			$pattern = '#(' . $vendor['compoundPattern'] . ')#is';
			$html = preg_replace_callback($pattern, function ($match) use ($key, &$detectedVendors) {
				$detectedVendors[$key] = true;
				return snippet('plugin/consent-gate/gate', [
					'vendor' => $key,
					'html' => $match[0],
				], true);
			}, $html);
		}

		return [
			'html' => $html,
			'vendors' => $detectedVendors,
		];
	}

	/**
	 * Neutralize a <script> tag by setting type="text/plain" and adding data-privacy-vendor.
	 * The script stays in place but won't execute until consent is given via JS.
	 */
	private static function neutralizeScript(string $scriptHtml, string $vendor): string
	{
		// Remove existing type attribute if present
		$result = preg_replace('#\btype\s*=\s*["\'][^"\']*["\']#i', '', $scriptHtml);

		// Add type="text/plain" and data-privacy-vendor after the opening <script
		$result = preg_replace(
			'#^(<script)\b#i',
			'$1 type="text/plain" data-privacy-vendor="' . $vendor . '" data-privacy-status="off"',
			$result
		);

		return $result;
	}

	/**
	 * Check if a DOM element is already inside a privacy gate container
	 */
	private static function isInsideGate(\DOMElement $element): bool
	{
		$parent = $element->parentNode;
		while ($parent instanceof \DOMElement) {
			if ($parent->getAttribute('data-privacy-vendor')) {
				return true;
			}
			$parent = $parent->parentNode;
		}
		return false;
	}

	/**
	 * Path to the vendor registry JSON file
	 */
	private static function registryPath(): string
	{
		return kirby()->root('cache') . '/consent-gate.json';
	}

	/**
	 * Read the full vendor registry
	 */
	private static function readRegistry(): array
	{
		$path = self::registryPath();
		if (!file_exists($path)) return [];
		$data = json_decode(file_get_contents($path), true);
		return is_array($data) ? $data : [];
	}

	/**
	 * Write the full vendor registry
	 */
	private static function writeRegistry(array $data): void
	{
		$dir = dirname(self::registryPath());
		if (!is_dir($dir)) mkdir($dir, 0755, true);
		file_put_contents(self::registryPath(), json_encode($data, JSON_PRETTY_PRINT));
	}

	/**
	 * Register detected vendors for a page.
	 * Uses the page's modified timestamp to detect stale entries.
	 */
	public static function registerVendors(string $pageId, int|string|false|null $modified, array $vendors): void
	{
		// Page::modified() is int|string|false|null on Kirby 5 and 6.
		$modified = is_numeric($modified) ? (int)$modified : 0;

		$registry = self::readRegistry();
		$entry = $registry[$pageId] ?? null;

		// Skip write if nothing changed
		if ($entry && $entry['modified'] === $modified && $entry['vendors'] === $vendors) {
			return;
		}

		$registry[$pageId] = [
			'modified' => $modified,
			'vendors' => $vendors,
		];

		// Clean up entries for pages that no longer exist
		foreach (array_keys($registry) as $id) {
			if (!page($id)) {
				unset($registry[$id]);
			}
		}

		self::writeRegistry($registry);
	}

	/**
	 * Render a page so its vendors are registered.
	 * Skipped for Panel and API requests: a template that calls go()
	 * exits the whole request and would redirect the Panel.
	 */
	public static function renderForRegistry(\Kirby\Cms\Page $page): void
	{
		if (self::isBackendRequest() === true) {
			return;
		}

		try {
			$page->render();
		} catch (\Throwable $e) {
		}
	}

	/**
	 * Whether the current request is the Panel or the API.
	 */
	private static function isBackendRequest(): bool
	{
		$kirby = kirby();
		$path  = $kirby->path();
		$api   = trim($kirby->option('api.slug', 'api'), '/');
		$panel = trim($kirby->option('panel.slug', 'panel'), '/');

		return $path === $api
			|| str_starts_with($path, $api . '/')
			|| $path === $panel
			|| str_starts_with($path, $panel . '/');
	}

	/**
	 * Remove a page from the vendor registry (e.g. on delete or slug change).
	 */
	public static function unregisterPage(string $pageId): void
	{
		$registry = self::readRegistry();
		if (!isset($registry[$pageId])) {
			return;
		}
		unset($registry[$pageId]);
		self::writeRegistry($registry);
	}

	/**
	 * Get all unique vendors detected across all pages
	 */
	public static function getRegisteredVendors(): array
	{
		$registry = self::readRegistry();
		$vendors = [];
		foreach ($registry as $entry) {
			foreach ($entry['vendors'] as $vendor) {
				$vendors[$vendor] = true;
			}
		}
		return array_keys($vendors);
	}

	/**
	 * Match a URL against vendor urlPatterns and return the vendor key, or null
	 */
	public static function matchVendor(string $url): ?string
	{
		$vendors = option('fendinger.consent-gate.vendors', []);

		foreach ($vendors as $key => $vendor) {
			if ($key === 'unknown') continue;
			if (empty($vendor['urlPatterns'])) continue;

			foreach ($vendor['urlPatterns'] as $pattern) {
				if (preg_match('#' . $pattern . '#i', $url)) {
					return $key;
				}
			}
		}

		return null;
	}

}