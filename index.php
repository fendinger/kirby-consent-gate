<?php

load([
  'fendinger\\consentgate' => 'src/consentgate.php',
], __DIR__);

Kirby::plugin('fendinger/consent-gate', [
  'options' => [
    'style' => 'css',
    'allowlist' => [],
    'gateUnknown' => true,
    'gateElements' => ['iframe', 'script', 'embed', 'object'],
    'privacyPage' => 'datenschutz',
    'vendors' => [
      'bluesky' => [
        'name' => 'Bluesky',
        'urlPatterns' => ['bsky\.app', 'bsky\.social'],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><g transform="matrix(0.0827581,0,0,0.0827581,-0.8273,2.06949)"><path d="M135.72,44.03C202.216,93.951 273.74,195.17 300,249.49C326.262,195.174 397.782,93.95 464.28,44.03C512.26,8.009 590,-19.862 590,68.825C590,86.537 579.845,217.615 573.889,238.895C553.186,312.879 477.745,331.749 410.639,320.328C527.939,340.292 557.779,406.42 493.336,472.548C370.946,598.138 317.426,441.037 303.706,400.782C301.192,393.402 300.016,389.95 299.998,392.886C299.981,389.95 298.805,393.402 296.291,400.782C282.577,441.037 229.058,598.142 106.661,472.548C42.217,406.42 72.056,340.288 189.358,320.328C122.25,331.749 46.808,312.879 26.108,238.895C20.151,217.613 9.997,86.535 9.997,68.825C9.997,-19.862 87.739,8.009 135.717,44.03L135.72,44.03Z" style="fill:rgb(17,133,254);fill-rule:nonzero;"/></g></svg>',
        'description' => [
          'en' => '<p>Bluesky posts are integrated into our website in order to offer you relevant, editorially selected content from this network.</p><p>If you access a subpage that contains such third-party content, your IP address will be transmitted to Bluesky to enable the display of the content or function. Any personal data that you enter will be processed by Bluesky for the purposes of the requested content or the processing of your input.</p>',
          'de' => '<p>Auf unserer Website werden „Bluesky-Posts“ eingebunden, um Ihnen relevante, redaktionell ausgewählte Inhalte aus diesem Netzwerk anzubieten.</p><p>Wenn Sie eine Unterseite aufrufen, die einen solchen fremden Inhalt enthält, wird Ihre IP-Adresse an Bluesky zur Ermöglichung der Darstellung des Inhalts bzw. der Funktion übermittelt. Etwaige personenbezogene Daten, die Sie darüber hinaus hierbei eingeben, werden für Zwecke des angeforderten Inhalts bzw. der Bearbeitung Ihrer Eingabe durch Bluesky verarbeitet.</p>',
        ],
        'privacy' => 'https://bsky.social/about/support/privacy-policy',
      ],
      'facebook' => [
        'name' => 'Facebook',
        'urlPatterns' => ['facebook\.com', 'fbcdn\.net'],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" version="1.1" xmlns="http://www.w3.org/2000/svg"><rect x="0" y="0" width="48" height="48" fill="#3B5998"/><path d="M41.193,22.047L40.456,29.02L34.881,29.02L34.881,49.255L26.508,49.255L26.508,29.021L22.333,29.021L22.333,22.048L26.508,22.048L26.508,17.849C26.508,12.177 28.865,8.788 35.569,8.788L41.144,8.788L41.144,15.761L37.657,15.761C35.055,15.761 34.883,16.743 34.883,18.561L34.883,22.048L41.193,22.048L41.193,22.047Z" fill="#ffffff"/></svg>',
        'description' => [
          'en' => '<p>Facebook posts are incorporated into our website in order to offer you relevant content from this network, selected by our editorial staff.</p><p>If you open a subpage that contains this kind of third-party content, your IP address will be transmitted to Facebook in order to allow the content to be displayed and/or the feature to be used. Facebook will use any additional personal data that you enter in the process for the purposes of retrieving the requested content and/or processing your input.</p>',
          'de' => '<p>Auf unserer Website werden „Facebook-Posts“ eingebunden, um Ihnen relevante, redaktionell ausgewählte Inhalte aus diesem Netzwerk anzubieten.</p><p>Wenn Sie eine Unterseite aufrufen, die einen solchen fremden Inhalt enthält, wird Ihre IP-Adresse an Facebook zur Ermöglichung der Darstellung des Inhalts bzw. der Funktion übermittelt. Etwaige personenbezogene Daten, die Sie darüber hinaus hierbei eingeben, werden für Zwecke des angeforderten Inhalts bzw. der Bearbeitung Ihrer Eingabe durch Facebook verarbeitet.</p>',
        ],
        'privacy' => 'https://www.facebook.com/privacy',
      ],
      'flickr' => [
        'name' => 'Flickr',
        'urlPatterns' => ['flickr\.com', 'staticflickr\.com'],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><g transform="matrix(0.165369,0,0,0.165369,-15.9781,-4.93597)"><path d="M108.245,244.994L96.621,244.994L96.621,230.287L108.573,230.287L108.573,226.553C108.573,208.462 116.578,202.159 132.369,202.159C136.646,202.159 139.935,202.859 142.457,203.327L141.251,217.799C139.607,217.216 137.962,216.865 135.001,216.865C129.957,216.865 127.983,220.6 127.983,226.553L127.983,230.288L142.019,230.288L142.019,244.994L127.983,244.994L127.983,291.095L108.245,291.095L108.245,244.994ZM152.325,291.094L152.325,203.56L172.063,203.56L172.063,291.094L152.325,291.094ZM188.95,220.367L188.95,204.961L208.689,204.961L208.689,220.367L188.95,220.367ZM188.95,291.094L188.95,230.287L208.689,230.287L208.689,291.094L188.95,291.094ZM268.013,247.677C264.394,245.344 260.776,244.293 256.06,244.293C247.507,244.293 240.928,250.595 240.928,261.1C240.928,270.788 248.604,277.089 257.157,277.089C261.653,277.089 266.15,276.04 269.439,274.172L269.877,289.811C264.942,291.563 259.022,292.496 253.758,292.496C234.896,292.496 220.532,280.825 220.532,260.75C220.532,240.559 234.896,228.888 253.758,228.888C259.68,228.888 264.942,229.938 269.439,232.272L268.013,247.677ZM278.103,203.56L297.84,203.56L297.84,255.848L298.06,255.848L314.508,230.287L336.11,230.287L316.262,258.181L337.755,291.094L313.849,291.094L298.06,260.983L297.84,260.983L297.84,291.094L278.103,291.094L278.103,203.56ZM225.537,107.469C225.689,134.844 203.831,157.156 176.715,157.304C149.598,157.452 127.493,135.38 127.34,108.005C127.187,80.63 149.046,58.319 176.162,58.171C203.278,58.023 225.384,80.095 225.537,107.469Z" style="fill:rgb(0,99,219);"/></g><g transform="matrix(0.118538,0,0,0.118538,-2.92856,-2.24506)"><path d="M385.166,126.237C385.379,164.426 354.885,195.553 317.056,195.759C279.227,195.966 248.388,165.174 248.175,126.984C247.962,88.794 278.456,57.668 316.285,57.461C354.114,57.255 384.953,88.047 385.166,126.237ZM428.261,322.012C425.201,321.036 422.141,321.036 418.93,321.036C406.08,321.036 398.889,330.967 398.889,347.576L398.889,383.396L371.354,383.396L371.354,298.566L396.441,298.566L396.441,314.197L396.748,314.197C401.489,303.45 408.374,296.612 420.307,296.612C423.517,296.612 426.883,297.1 429.639,297.588L428.261,322.012Z" style="fill:rgb(255,0,132);"/></g></svg>',
        'description' => [
          'en' => '<p>Content from Flickr is integrated on our website in order to offer you relevant, editorially selected content from this network.</p><p>If you call up a sub-page that contains such third-party content, your IP address will be transmitted to Flickr to enable the display of the content or function. Any additional personal data that you enter will be processed by Flickr for the purposes of the requested content or the processing of your input.</p>',
          'de' => '<p>Auf unserer Website werden Inhalte von Flickr eingebunden, um Ihnen relevante, redaktionell ausgewählte Inhalte aus diesem Netzwerk anzubieten.</p><p>Wenn Sie eine Unterseite aufrufen, die einen solchen fremden Inhalt enthält, wird Ihre IP-Adresse an Flickr zur Ermöglichung der Darstellung des Inhalts bzw. der Funktion übermittelt. Etwaige personenbezogene Daten, die Sie darüber hinaus hierbei eingeben, werden für Zwecke des angeforderten Inhalts bzw. der Bearbeitung Ihrer Eingabe durch Flickr verarbeitet.</p>',
        ],
        'privacy' => 'https://www.flickr.com/help/privacy',
      ],
      'github' => [
        'name' => 'GitHub',
        'urlPatterns' => ['github\.com', 'githubusercontent\.com'],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><path d="M24.005,0C10.755,0 0.012,10.743 0.012,23.996C0.012,34.596 6.885,43.59 16.422,46.764C17.622,46.983 18,46.272 18,45.636C18,45.066 18.012,43.473 18,41.471C11.326,42.921 9.943,38.31 9.943,38.31C8.853,35.538 7.281,34.8 7.281,34.8C5.103,33.312 7.444,33.341 7.444,33.341C9.852,33.51 11.121,35.814 11.121,35.814C13.261,39.479 16.735,38.42 18.102,37.808C18.321,36.257 18.942,35.199 19.627,34.599C14.299,33.993 8.698,31.935 8.698,22.74C8.698,20.12 9.633,17.979 11.167,16.302C10.92,15.696 10.095,13.256 11.403,9.951C11.403,9.951 13.418,9.306 18,12.413C19.914,11.88 21.968,11.615 24.008,11.605C26.046,11.615 28.098,11.88 30.015,12.413C34.597,9.308 36.609,9.951 36.609,9.951C37.917,13.256 37.094,15.696 36.847,16.302C38.382,17.979 39.313,20.12 39.313,22.74C39.313,31.959 33.703,33.987 28.357,34.58C29.219,35.322 30,36.762 30,39L30,45.642C30,46.284 30.387,46.994 31.605,46.761C41.133,43.582 48,34.593 48,23.996C48,10.743 37.257,0 24.005,0Z" fill="#181616"/></svg>',
        'description' => [
          'en' => '<p>Content from GitHub is integrated into our website in order to display code snippets, repositories or other developer resources.</p><p>If you access a subpage that contains such third-party content, your IP address will be transmitted to GitHub to enable the display of the content or function. Any personal data that you enter will be processed by GitHub for the purposes of the requested content or the processing of your input.</p>',
          'de' => '<p>Auf unserer Website werden Inhalte von GitHub eingebunden, um Code-Beispiele, Repositories oder andere Entwicklerressourcen darzustellen.</p><p>Wenn Sie eine Unterseite aufrufen, die einen solchen fremden Inhalt enthält, wird Ihre IP-Adresse an GitHub zur Ermöglichung der Darstellung des Inhalts bzw. der Funktion übermittelt. Etwaige personenbezogene Daten, die Sie darüber hinaus hierbei eingeben, werden für Zwecke des angeforderten Inhalts bzw. der Bearbeitung Ihrer Eingabe durch GitHub verarbeitet.</p>',
        ],
        'privacy' => 'https://docs.github.com/site-policy/privacy-policies/github-general-privacy-statement',
      ],
      'googleanalytics' => [
        'name' => 'Google Analytics',
        'urlPatterns' => ['googletagmanager\.com', 'google-analytics\.com'],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><path d="M42,36.61a6,6,0,1,1-6.09-9,5.89,5.89,0,0,1,3.09.87l.12.07V6.87A2.88,2.88,0,0,0,36.25,4H5.88A2.88,2.88,0,0,0,3,6.87V37.13A2.88,2.88,0,0,0,5.88,40H33.68A5.91,5.91,0,0,1,33,37.09,6,6,0,0,1,42,36.61Z" fill="#F9AB00"/><path d="M39,44a6,6,0,1,0-6-6A6,6,0,0,0,39,44Z" fill="#E37400"/></svg>',
        'description' => [
          'en' => '<p>We use Google Analytics to analyze the use of our website. The data obtained from this is used to optimize our website and advertising.</p><p>Google Analytics is a service provided by Google LLC. The data processing takes place in the USA. If you give your consent, your IP address will be transmitted to Google.</p>',
          'de' => '<p>Wir verwenden Google Analytics, um die Nutzung unserer Website zu analysieren. Die daraus gewonnenen Daten werden zur Optimierung unserer Website und Werbemaßnahmen genutzt.</p><p>Google Analytics ist ein Dienst der Google LLC. Die Datenverarbeitung findet in den USA statt. Wenn Sie Ihre Einwilligung geben, wird Ihre IP-Adresse an Google übermittelt.</p>',
        ],
        'privacy' => 'https://policies.google.com/privacy',
      ],
      'googlemaps' => [
        'name' => 'Google Maps',
        'urlPatterns' => ['google\.[a-z.]+/maps/'],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><path d="M42.357,22.457L42.357,42.862L35.944,41.675L33.117,38.284L21.205,25.041L31.319,17.855C36.385,24.542 36.545,22.912 36.545,22.912C36.545,22.912 39.047,19.176 42.257,22.386L42.357,22.457Z" fill="#CCCCCC"/><path d="M17.879,20.916L38.908,47.981C38.786,47.993 38.662,48 38.537,48L4.156,48L17.879,20.916Z" fill="#128EF8"/><path d="M31.319,17.855L0.042,44.18L0.042,9.505C0.042,7.395 1.753,5.685 3.862,5.685L26.671,5.685C25.691,7.368 29.323,8.449 29.323,10.536C29.323,12.638 30.328,16.164 31.319,17.855Z" fill="#04B446"/><path d="M42.357,42.862L42.357,44.18C42.357,46.164 40.844,47.795 38.908,47.981L21.311,30.616L25.57,26.299L35.402,36L35.944,36.536L42.357,42.862Z" fill="#F2F2F2"/><path d="M30.236,21.571L25.57,26.299L21.311,30.616L4.156,48L3.862,48C1.753,48 0.042,46.289 0.042,44.18L26.691,17.174C27.19,18.028 30.622,17.163 31.319,17.855L32.601,19.503C33.226,20.17 29.698,20.863 30.236,21.571Z" fill="#FFD837"/><path d="M10.022,21.354C6.665,21.354 3.934,18.623 3.934,15.266C3.934,11.909 6.665,9.178 10.022,9.178C11.647,9.178 13.176,9.811 14.326,10.962L12.915,12.373C12.141,11.6 11.114,11.174 10.022,11.174C7.766,11.174 5.93,13.01 5.93,15.266C5.93,17.522 7.766,19.358 10.022,19.358C11.934,19.358 13.545,18.039 13.991,16.264L10.022,16.264L10.022,14.268L16.11,14.268L16.11,15.266C16.11,18.623 13.379,21.354 10.022,21.354Z" fill="#ffffff"/><path d="M26.671,5.685C28.647,2.286 32.329,0 36.545,0C42.848,0 47.958,5.11 47.958,11.413C47.958,12.994 47.636,14.499 47.056,15.869C46.474,17.238 45.633,18.47 44.595,19.503C43.73,20.422 42.955,21.394 42.257,22.386C37.689,28.895 36.545,36.326 36.545,36.326C36.545,36.326 35.302,28.258 30.236,21.571C29.698,20.863 29.118,20.169 28.492,19.503L28.494,19.503C27.796,18.811 27.19,18.028 26.691,17.174C25.699,15.483 25.131,13.515 25.131,11.413C25.131,9.326 25.691,7.368 26.671,5.685Z" fill="#F14336"/><path d="M36.545,5.339C39.899,5.339 42.618,8.059 42.618,11.414C42.618,14.768 39.899,17.487 36.545,17.487C33.19,17.487 30.47,14.768 30.47,11.414C30.47,8.059 33.19,5.339 36.545,5.339Z" fill="#7E2D25"/></svg>',
        'description' => [
          'en' => '<p>We use Google Maps for the location search in order to display geographic information visually.</p><p>When you use Google Maps, Google also collects, processes and uses data about the use of Maps features by users of the websites. More detailed information about Google’s data processing is available in Google’s privacy policy. You can adjust your settings in the “Privacy center” there in order to manage and protect your data.</p>',
          'de' => '<p>Für die Dienststellensuche verwenden wir Google Maps, um geographische Informationen visuell darzustellen.</p><p>Bei der Nutzung von Google Maps werden von Google auch Daten über die Nutzung der Maps-Funktionen durch Besucherinnen und Besucher der Webseiten erhoben, verarbeitet und genutzt. Nähere Informationen über die Datenverarbeitung durch Google können Sie den Datenschutzhinweisen von Google entnehmen. Dort können Sie im Datenschutzcenter auch Ihre Einstellungen verändern, sodass Sie Ihre Daten verwalten und schützen können.</p>',
        ],
        'privacy' => 'https://policies.google.com/privacy',
      ],
      'instagram' => [
        'name' => 'Instagram',
        'urlPatterns' => ['instagram\.com', 'cdninstagram\.com'],
        'compoundPattern' => '<blockquote[^>]*class="[^"]*instagram-media[^"]*"[^>]*>.*?</blockquote>\s*<script[^>]*src="[^"]*instagram\.com/embed\.js[^"]*"[^>]*>\s*</script>',
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><g transform="matrix(0.533333,0,0,0.533333,0,0)"><path d="M89.729,26.447C89.51,21.657 88.749,18.386 87.637,15.524C86.507,12.521 84.736,9.801 82.447,7.553C80.2,5.264 77.479,3.491 74.476,2.361C71.614,1.25 68.343,0.49 63.553,0.272C58.754,0.053 57.221,0 45,0C32.779,0 31.246,0.053 26.447,0.271C21.657,0.49 18.386,1.251 15.524,2.363C12.521,3.493 9.801,5.264 7.553,7.553C5.264,9.8 3.491,12.52 2.361,15.523C1.25,18.386 0.49,21.657 0.272,26.446C0.052,31.246 0,32.779 0,45C0,57.222 0.052,58.755 0.272,63.554C0.49,68.343 1.251,71.615 2.364,74.477C3.494,77.479 5.265,80.2 7.554,82.447C9.801,84.736 12.522,86.508 15.525,87.637C18.387,88.75 21.658,89.51 26.448,89.729C31.247,89.948 32.78,90 45.001,90C57.222,90 58.755,89.949 63.554,89.729C68.344,89.51 71.615,88.75 74.477,87.637C80.522,85.3 85.3,80.521 87.637,74.477C88.75,71.614 89.51,68.343 89.729,63.554C89.948,58.754 90,57.221 90,45C90,32.779 89.948,31.246 89.729,26.447ZM81.629,63.185C81.429,67.573 80.696,69.955 80.08,71.541C78.566,75.466 75.464,78.567 71.54,80.081C69.955,80.697 67.572,81.43 63.184,81.63C58.44,81.847 57.016,81.892 45,81.892C32.983,81.892 31.56,81.847 26.816,81.63C22.429,81.43 20.046,80.697 18.46,80.081C16.506,79.359 14.738,78.209 13.286,76.714C11.791,75.262 10.641,73.495 9.919,71.54C9.303,69.955 8.57,67.572 8.37,63.184C8.154,58.439 8.108,57.016 8.108,45C8.108,32.984 8.154,31.561 8.37,26.816C8.571,22.428 9.303,20.046 9.919,18.46C10.641,16.505 11.791,14.737 13.286,13.285C14.738,11.79 16.506,10.64 18.461,9.919C20.046,9.302 22.429,8.57 26.817,8.369C31.561,8.154 32.984,8.108 45,8.108L44.999,8.108C57.015,8.108 58.438,8.154 63.183,8.371C67.571,8.571 69.953,9.304 71.539,9.92C73.493,10.642 75.261,11.792 76.713,13.286C78.208,14.738 79.358,16.506 80.079,18.461C80.696,20.046 81.429,22.429 81.629,26.817C81.845,31.562 81.891,32.985 81.891,45.001C81.891,57.017 81.846,58.439 81.629,63.185Z" style="fill:url(#_Instagram1);fill-rule:nonzero;"/></g><g transform="matrix(0.533333,0,0,0.533333,0,0)"><path d="M44.999,21.892C32.237,21.892 21.891,32.238 21.891,45C21.891,57.762 32.237,68.108 44.999,68.108C57.762,68.108 68.107,57.762 68.107,45C68.107,32.238 57.762,21.892 44.999,21.892ZM44.999,60C36.716,59.999 30,53.284 30,45C30,36.716 36.715,30 45,30C53.284,30.001 60,36.716 60,45C60,53.284 53.284,60 44.999,60Z" style="fill:url(#_Instagram2);fill-rule:nonzero;"/></g><g transform="matrix(0.533333,0,0,0.533333,0,0)"><path d="M74.421,20.979C74.421,23.961 72.003,26.379 69.021,26.379C66.038,26.379 63.621,23.961 63.621,20.979C63.621,17.996 66.039,15.579 69.021,15.579C72.003,15.579 74.421,17.997 74.421,20.979Z" style="fill:url(#_Instagram3);fill-rule:nonzero;"/></g><defs><linearGradient id="_Instagram1" x1="0" y1="0" x2="1" y2="0" gradientUnits="userSpaceOnUse" gradientTransform="matrix(74.8945,-74.8944,74.8944,74.8945,7.5528,82.4469)"><stop offset="0" style="stop-color:rgb(255,214,0);stop-opacity:1"/><stop offset="0.5" style="stop-color:rgb(255,1,0);stop-opacity:1"/><stop offset="1" style="stop-color:rgb(216,0,185);stop-opacity:1"/></linearGradient><linearGradient id="_Instagram2" x1="0" y1="0" x2="1" y2="0" gradientUnits="userSpaceOnUse" gradientTransform="matrix(32.6796,-32.6797,32.6797,32.6796,28.6598,61.34)"><stop offset="0" style="stop-color:rgb(255,100,0);stop-opacity:1"/><stop offset="0.5" style="stop-color:rgb(255,1,0);stop-opacity:1"/><stop offset="1" style="stop-color:rgb(253,0,86);stop-opacity:1"/></linearGradient><linearGradient id="_Instagram3" x1="0" y1="0" x2="1" y2="0" gradientUnits="userSpaceOnUse" gradientTransform="matrix(7.637,-7.637,7.637,7.637,65.2021,24.7976)"><stop offset="0" style="stop-color:rgb(243,0,114);stop-opacity:1"/><stop offset="1" style="stop-color:rgb(229,0,151);stop-opacity:1"/></linearGradient></defs></svg>',
        'description' => [
          'en' => '<p>Instagram posts are incorporated into our website in order to offer you relevant content from this network, selected by our editorial staff.</p><p>If you open a subpage that contains this kind of third-party content, your IP address will be transmitted to Instagram in order to allow the content to be displayed and/or the feature to be used. Instagram will use any additional personal data that you enter in the process for the purposes of retrieving the requested content and/or processing your input.</p>',
          'de' => '<p>Auf unserer Website werden „Instagram-Beiträge“ eingebunden, um Ihnen relevante, redaktionell ausgewählte Inhalte aus diesem Netzwerk anzubieten.</p><p>Wenn Sie eine Unterseite aufrufen, die einen solchen fremden Inhalt enthält, wird Ihre IP-Adresse an Instagram zur Ermöglichung der Darstellung des Inhalts bzw. der Funktion übermittelt. Etwaige personenbezogene Daten, die Sie darüber hinaus hierbei eingeben, werden für Zwecke des angeforderten Inhalts bzw. der Bearbeitung Ihrer Eingabe durch Instagram verarbeitet.</p>',
        ],
        'privacy' => 'https://privacycenter.instagram.com/policy',
      ],
      'kaltura' => [
        'name' => 'Kaltura',
        'urlPatterns' => ['kaltura\.com', 'kaltura\.org'],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><g transform="matrix(1.26378,0,0,1.26378,0,-0.654915)"><path d="M18.99,11.383C18.128,11.383 17.428,10.518 17.428,9.657L17.428,2.245C17.428,1.382 18.128,0.518 18.99,0.518C19.851,0.518 20.553,1.382 20.553,2.245L20.553,9.647C20.553,10.509 19.853,11.383 18.99,11.383Z" style="fill:rgb(255,61,35);"/></g><g transform="matrix(1.26378,0,0,1.26378,0,-0.654915)"><path d="M13.238,13.756C12.629,14.367 11.522,14.25 10.913,13.639L5.678,8.413C5.069,7.802 4.952,6.697 5.563,6.086C6.173,5.475 7.278,5.592 7.887,6.203L13.123,11.437C13.732,12.041 13.849,13.145 13.238,13.756Z" style="fill:rgb(255,211,87);"/></g><g transform="matrix(1.26378,0,0,1.26378,0,-0.654915)"><path d="M10.856,19.508C10.856,20.371 9.992,21.071 9.129,21.071L1.727,21.071C0.863,21.071 0,20.371 0,19.508C0,18.645 0.863,17.947 1.727,17.947L9.129,17.947C9.992,17.947 10.856,18.645 10.856,19.508Z" style="fill:rgb(180,220,0);"/></g><g transform="matrix(1.26378,0,0,1.26378,0,-0.654915)"><path d="M13.238,25.26C13.849,25.871 13.732,26.975 13.123,27.586L7.887,32.82C7.278,33.431 6.171,33.548 5.563,32.937C4.954,32.326 5.069,31.221 5.678,30.611L10.913,25.377C11.522,24.766 12.629,24.651 13.238,25.26Z" style="fill:rgb(65,190,255);"/></g><g transform="matrix(1.26378,0,0,1.26378,0,-0.654915)"><path d="M18.99,27.644C19.853,27.644 20.553,28.507 20.553,29.37L20.553,36.773C20.553,37.636 19.853,38.5 18.99,38.5C18.126,38.5 17.428,37.636 17.428,36.773L17.428,29.37C17.428,28.507 18.128,27.644 18.99,27.644Z" style="fill:rgb(0,110,250);"/></g><g transform="matrix(1.26378,0,0,1.26378,0,-0.654915)"><path d="M24.742,25.26C25.352,24.651 26.457,24.766 27.068,25.377L32.302,30.611C32.913,31.221 33.03,32.326 32.419,32.937C31.808,33.548 30.703,33.431 30.092,32.82L24.859,27.586C24.248,26.979 24.133,25.865 24.742,25.26Z" style="fill:rgb(255,170,0);"/></g><g transform="matrix(1.26378,0,0,1.26378,0,-0.654915)"><path d="M27.126,19.508C27.126,18.645 27.989,17.947 28.852,17.947L36.255,17.947C37.118,17.947 37.981,18.645 37.981,19.508C37.981,20.371 37.118,21.071 36.255,21.071L28.845,21.071C27.989,21.071 27.126,20.371 27.126,19.508Z" style="fill:rgb(0,160,120);"/></g><g transform="matrix(1.26378,0,0,1.26378,0,-0.654915)"><path d="M24.742,13.756C24.133,13.145 24.248,12.041 24.859,11.43L30.092,6.196C30.703,5.585 31.808,5.47 32.419,6.079C33.03,6.688 32.913,7.794 32.302,8.405L27.068,13.639C26.457,14.25 25.352,14.367 24.742,13.756Z" style="fill:rgb(91,198,134);"/></g><g transform="matrix(1.26378,0,0,1.26378,0,-0.654915)"><circle cx="18.99" cy="19.508" r="2.512" style="fill:white;"/></g></svg>',
        'description' => [
          'en' => '<p>We use Kaltura in order to display videos on our website.</p><p>If you call up a sub-page that contains such third-party content, your IP adress will be transmitted to Kaltura and Amazon Cloudfront to enable the display of the content or function.</p>',
          'de' => '<p>Auf unserer Webseite verwenden wir Kaltura, um Videos darzustellen.</p><p>Wenn Sie eine Unterseite aufrufen, die einen solchen fremden Inhalt enthält, werden die notwendigen Daten an Kaltura und Amazon Cloudfront (CDN) zur Ermöglichung der Darstellung des Inhalts bzw. der Funktion übermittelt.<p>',
        ],
        'privacy' => 'https://corp.kaltura.com/legal/privacy/privacy-policy/',
      ],
      'mastodon' => [
        'name' => 'Mastodon',
        'urlPatterns' => ['mastodon\.social', 'mastodon\.online'],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><g transform="matrix(0.0938463,0,0,0.0938463,1.47689,0)"><path d="M478.064,113.237C482.085,154.059 478.597,220.499 478.575,231.402C478.575,234.608 478.109,263.9 477.924,266.993C472.949,345.519 423.981,376.53 372.527,386.413C371.831,386.621 371.016,386.761 370.201,386.921C337.582,393.292 302.634,394.99 269.479,395.918C261.55,396.129 253.645,396.129 245.716,396.129C212.75,396.138 179.899,392.236 147.852,384.506C147.683,384.462 147.507,384.459 147.334,384.494C146.802,384.613 146.43,385.102 146.457,385.646C147.364,396.078 149.631,406.348 153.202,416.192C157.642,427.583 173.149,454.944 230.813,454.944C264.319,455.005 297.715,451.102 330.304,443.318C330.47,443.281 330.641,443.281 330.807,443.318C331.143,443.39 331.429,443.613 331.58,443.922C331.654,444.075 331.695,444.243 331.699,444.413L331.699,482.956C331.693,483.138 331.645,483.316 331.559,483.477C331.476,483.637 331.357,483.777 331.211,483.884C320.561,491.605 306.074,495.998 293.705,499.926C288.239,501.648 282.71,503.16 277.128,504.459C226.267,516.041 173.172,513.24 123.812,496.369C77.706,480.188 30.644,440.529 19.019,392.875C12.812,367.071 8.438,340.86 5.93,314.438C2.302,274.663 1.998,234.796 0.443,194.857C-0.651,167.008 -0.024,136.646 5.859,109.261C18.088,53.655 68.498,14.739 123.697,6.581C133.276,5.163 151.317,0 235.417,0L236.045,0C320.121,0 356.413,5.163 365.993,6.581C422.774,14.971 470.671,58.283 478.064,113.237Z" style="fill:url(#_Mastodon1);"/></g><g transform="matrix(0.0938463,0,0,0.0938463,1.47689,0)"><path d="M396.545,174.981L396.545,311.511L342.441,311.511L342.441,179.002C342.441,151.106 330.816,136.878 307.169,136.878C281.173,136.878 268.152,153.711 268.152,186.952L268.152,259.483L214.375,259.483L214.375,186.952C214.375,153.711 201.331,136.878 175.335,136.878C151.828,136.878 140.087,151.106 140.087,179.002L140.087,311.511L86.006,311.511L86.006,174.981C86.006,147.085 93.129,124.922 107.372,108.493C122.067,92.106 141.342,83.69 165.268,83.69C192.959,83.69 213.885,94.337 227.836,115.607L241.3,138.204L254.784,115.607C268.735,94.337 289.661,83.69 317.305,83.69C341.207,83.69 360.482,92.106 375.224,108.493C389.455,124.907 396.56,147.07 396.545,174.981Z" style="fill:white;"/></g><defs><linearGradient id="_Mastodon1" x1="0" y1="0" x2="1" y2="0" gradientUnits="userSpaceOnUse" gradientTransform="matrix(3.10416e-14,506.948,-506.948,3.10416e-14,235.378,0.003)"><stop offset="0" style="stop-color:rgb(99,100,255);stop-opacity:1"/><stop offset="1" style="stop-color:rgb(86,58,204);stop-opacity:1"/></linearGradient></defs></svg>',
        'description' => [
          'en' => '<p>"Mastodon posts" are integrated into our website in order to offer you relevant, editorially selected content from this network.</p><p>If you access a subpage that contains such third-party content, your IP address will be transmitted to Mastodon to enable the display of the content or function. Any personal data that you enter will be processed by Mastodon for the purposes of the requested content or the processing of your input.</p>',
          'de' => '<p>Auf unserer Website werden „Mastodon-Posts“ eingebunden, um Ihnen relevante, redaktionell ausgewählte Inhalte aus diesem Netzwerk anzubieten.</p><p>Wenn Sie eine Unterseite aufrufen, die einen solchen fremden Inhalt enthält, wird Ihre IP-Adresse an Mastodon zur Ermöglichung der Darstellung des Inhalts bzw. der Funktion übermittelt. Etwaige personenbezogene Daten, die Sie darüber hinaus hierbei eingeben, werden für Zwecke des angeforderten Inhalts bzw. der Bearbeitung Ihrer Eingabe durch Mastodon verarbeitet.</p>',
        ],
        'privacy' => 'https://mastodon.social/privacy-policy',
      ],
      'matomo' => [
        'name' => 'Matomo',
        'urlPatterns' => [],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><g transform="matrix(0.326311,0,0,0.326311,-0.505782,0.0387389)"><path d="M145.34,82.62L144.93,82.05C144.85,81.97 144.77,81.89 144.77,81.81L118.63,41.99L84.84,67.07L109.67,105.18L110,105.67L110.16,105.83C116.84,115.44 130.03,117.88 139.64,111.2C148.84,104.85 151.45,92.15 145.34,82.62" style="fill:rgb(149,199,72);fill-rule:nonzero;"/></g><g transform="matrix(0.326311,0,0,0.326311,-0.505782,0.0387389)"><path d="M121.81,53.06C121.81,41.33 112.36,31.89 100.64,31.89C88.92,31.89 79.47,41.34 79.47,53.06C79.47,64.78 88.92,74.23 100.64,74.23L100.72,74.23C112.36,74.23 121.81,64.78 121.81,53.06" style="fill:rgb(243,131,52);fill-rule:nonzero;"/></g><g transform="matrix(0.326311,0,0,0.326311,-0.505782,0.0387389)"><path d="M100.64,74.23C93.47,74.23 86.88,70.65 82.97,64.7L66.85,41.98C60.74,32.05 47.72,28.95 37.78,34.98C34.93,36.77 32.57,39.13 30.86,41.98L5.21,81.88C11.72,72.19 39.33,80.17 40.87,82.78L57.64,106.23C64.56,115.68 77.75,117.71 87.12,110.79C88.91,109.49 90.38,107.94 91.68,106.23L91.84,105.99L93.06,104.2L118.14,65.03C114.23,70.81 107.64,74.23 100.63,74.23M4.64,82.7L5.13,81.97L4.64,82.7Z" style="fill:rgb(49,82,160);fill-rule:nonzero;"/></g><g transform="matrix(0.326311,0,0,0.326311,-0.505782,0.0387389)"><path d="M43.89,93.69C43.89,81.96 34.44,72.52 22.72,72.52C11,72.52 1.55,82.05 1.55,93.69C1.55,105.33 11,114.86 22.72,114.86C34.45,114.86 43.89,105.41 43.89,93.69" style="fill:rgb(53,191,192);fill-rule:nonzero;"/></g></svg>',
        'description' => [
          'en' => '<p>These cookies allow us to count visits and check traffic sources in order to assess and improve our website’s performance.</p><p>They give us anonymised insight into how much interest different content generates and how we can further improve our site. These cookies enable us to offer you a user experience tailored to your requirements. If you do not allow these cookies, we cannot analyse when our (anonymised) users visited our website.</p>',
          'de' => '<p>Mit diesen Cookies können wir Besuche zählen und Zugriffsquellen prüfen, um die Leistung unserer Website zu ermitteln und zu verbessern.</p><p>Durch sie sehen wir auf anonymisierter Basis, welche Inhalte auf wieviel Interesse stoßen und wo wir unser Angebot noch verbessern können. Durch diese Cookies können wir Ihnen ein auf Ihre Bedürfnisse zugeschnittenes Nutzererlebnis bieten. Wenn Sie diese Cookies nicht zulassen, können wir nicht analysieren, wann unsere Nutzerinnen und Nutzer (auf anonymisierter Basis) unsere Website besucht haben.</p>',
        ],
        'privacy' => ''
      ],
      'openstreetmap' => [
        'name' => 'OpenStreetMap',
        'urlPatterns' => ['openstreetmap\.org', 'osm\.org'],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><path d="M27.494,42.652C26.024,42.239 24.56,41.805 23.102,41.35C23.052,41.294 25.516,32.558 25.616,32.452C25.662,32.4 34.1,34.756 34.444,34.924C34.568,34.976 34.438,35.5 33.394,39.128C32.966,40.617 32.543,42.108 32.124,43.6C32.074,43.774 31.986,43.912 31.93,43.912C31.874,43.906 29.874,43.338 27.492,42.65L27.494,42.652ZM33.318,43.7C33.318,43.594 35.772,35.034 35.81,35.006C35.904,34.938 44.458,32.546 44.492,32.584C44.53,32.622 42.094,41.258 42.032,41.304C41.992,41.342 33.78,43.686 33.514,43.74C33.406,43.762 33.318,43.74 33.318,43.702L33.318,43.7ZM19.108,39.878C20.8,38.174 22.306,36.624 22.456,36.422C22.798,35.986 23.266,34.958 23.4,34.392C23.452,34.156 23.506,33.688 23.516,33.348L23.538,32.734L23.902,32.632C24.108,32.576 24.288,32.544 24.306,32.564C24.352,32.614 21.892,41.206 21.814,41.284C21.774,41.316 20.46,41.71 18.886,42.156L16.036,42.966L19.11,39.882L19.108,39.878ZM35.686,33.758C35.638,33.636 35.598,33.511 35.568,33.384L35.48,33.072L35.792,33.016C38.47,32.562 41.344,31.304 43.608,29.59C43.928,29.34 44.112,29.248 44.138,29.322C44.246,29.652 44.682,31.222 44.668,31.24C44.6,31.308 35.708,33.804 35.684,33.762L35.686,33.758ZM5.52,31.158C5.42,31.08 3.162,23.426 2.992,22.578C2.96,22.41 3.284,22.49 7.34,23.65C11.582,24.858 11.724,24.908 11.784,25.13C11.84,25.326 11.806,25.388 11.534,25.576C11.366,25.694 9.996,27.024 8.488,28.534C7.575,29.459 6.649,30.371 5.708,31.268C5.676,31.268 5.596,31.218 5.522,31.16L5.52,31.158ZM7.162,22.402C4.786,21.716 2.834,21.156 2.828,21.15C2.796,21.126 5.35,12.284 5.398,12.23C5.442,12.186 14.242,14.652 14.336,14.734C14.354,14.752 13.798,16.768 13.1,19.212C11.948,23.252 11.814,23.66 11.654,23.652C11.554,23.646 9.536,23.082 7.16,22.4L7.162,22.402ZM13.08,23.478C13.104,23.416 13.504,22.032 13.968,20.41L14.808,17.458L14.92,18.1C15.106,19.212 15.45,20.476 15.848,21.582C16.06,22.174 16.222,22.66 16.21,22.672C16.194,22.684 15.546,22.874 14.772,23.096C13.994,23.314 13.29,23.516 13.2,23.544C13.084,23.576 13.05,23.556 13.082,23.476L13.08,23.478ZM9.81,12.224C7.436,11.546 5.476,10.954 5.45,10.916C5.37,10.792 2.958,2.274 2.99,2.24C3.042,2.19 11.61,4.648 11.692,4.732C11.786,4.834 14.252,13.49 14.184,13.484L9.82,12.226L9.81,12.224ZM14.106,8.798L13.068,5.186L12.912,4.626L16.298,3.66C18.166,3.13 19.746,2.67 19.818,2.644C19.886,2.612 19.652,2.924 19.298,3.316C17.447,5.355 16.104,7.803 15.38,10.46C15.267,10.828 15.179,11.203 15.116,11.582C15.116,12.168 14.886,11.532 14.106,8.802L14.106,8.798Z" fill="#7EBC6F"/><path d="M5.344,47.938C4.64,47.76 4.276,47.47 2.402,45.602C0.17,43.376 0.028,43.158 0.036,41.998C0.036,40.708 -0.356,41.17 6.772,34.026C13.972,26.81 13.602,27.124 14.9,27.128C15.504,27.128 15.656,27.16 16.14,27.408L16.694,27.688L20.182,24.2L19.746,23.514C18.896,22.19 18.096,20.256 17.734,18.656C16.722,14.139 17.811,9.399 20.692,5.776C25.672,-0.464 34.61,-1.848 41.212,2.6C44.836,5.036 47.192,8.798 47.868,13.228C48.008,14.162 48.008,16.386 47.868,17.376C47.423,20.72 45.869,23.821 43.458,26.18C42.341,27.339 41.025,28.289 39.572,28.982C37.654,29.948 36.022,30.402 33.81,30.588C30.664,30.85 27.17,29.978 24.498,28.262L23.812,27.826L20.324,31.314L20.604,31.874C20.854,32.356 20.884,32.506 20.884,33.108C20.89,34.41 21.196,34.042 14.032,41.206C8.51,46.718 7.66,47.534 7.236,47.728C6.694,47.978 5.856,48.07 5.346,47.94L5.344,47.938ZM34.97,27.9C38.976,27.154 42.396,24.545 44.176,20.88C46.958,15.082 45.086,8.268 39.722,4.664C38.446,3.804 36.664,3.076 34.988,2.74C33.826,2.506 31.37,2.532 30.16,2.79C28.397,3.157 26.728,3.881 25.256,4.918C24.368,5.548 22.902,7.014 22.282,7.892C18.854,12.687 19.17,19.262 23.042,23.706C25.049,26.015 27.817,27.532 30.844,27.978C31.862,28.134 33.928,28.094 34.974,27.904L34.97,27.9Z"/></svg>',
        'description' => [
          'en' => '<p>OpenStreetMap maps are integrated into our website in order to display geographic information visually.</p><p>If you access a subpage that contains such third-party content, your IP address will be transmitted to OpenStreetMap to enable the display of the map. Any personal data that you enter will be processed by the OpenStreetMap Foundation for the purposes of the requested content or the processing of your input.</p>',
          'de' => '<p>Auf unserer Website werden Karten von OpenStreetMap eingebunden, um geographische Informationen visuell darzustellen.</p><p>Wenn Sie eine Unterseite aufrufen, die einen solchen fremden Inhalt enthält, wird Ihre IP-Adresse an OpenStreetMap zur Ermöglichung der Darstellung der Karte übermittelt. Etwaige personenbezogene Daten, die Sie darüber hinaus hierbei eingeben, werden für Zwecke des angeforderten Inhalts bzw. der Bearbeitung Ihrer Eingabe durch die OpenStreetMap Foundation verarbeitet.</p>',
        ],
        'privacy' => 'https://osmfoundation.org/wiki/Privacy_Policy',
      ],
      'spotify' => [
        'name' => 'Spotify',
        'urlPatterns' => ['spotify\.com'],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><g transform="matrix(0.0967742,0,0,0.0967742,0,-0.774194)"><path d="M248,8C111.1,8 0,119.1 0,256C0,392.9 111.1,504 248,504C384.9,504 496,392.9 496,256C496,119.1 384.9,8 248,8Z" style="fill:rgb(30,215,96);fill-rule:nonzero;"/></g><g transform="matrix(0.0967742,0,0,0.0967742,0,-0.774194)"><path d="M406.6,231.1C401.4,231.1 398.2,229.8 393.7,227.2C322.5,184.7 195.2,174.5 112.8,197.5C109.2,198.5 104.7,200.1 99.9,200.1C86.7,200.1 76.6,189.8 76.6,176.5C76.6,162.9 85,155.2 94,152.6C129.2,142.3 168.6,137.4 211.5,137.4C284.5,137.4 361,152.6 416.9,185.2C424.7,189.7 429.8,195.9 429.8,207.8C429.8,221.4 418.8,231.1 406.6,231.1ZM375.6,307.3C370.4,307.3 366.9,305 363.3,303.1C300.8,266.1 207.6,251.2 124.7,273.7C119.9,275 117.3,276.3 112.8,276.3C102.1,276.3 93.4,267.6 93.4,256.9C93.4,246.2 98.6,239.1 108.9,236.2C136.7,228.4 165.1,222.6 206.7,222.6C271.6,222.6 334.3,238.7 383.7,268.1C391.8,272.9 395,279.1 395,287.8C394.9,298.6 386.5,307.3 375.6,307.3ZM348.7,372.9C344.5,372.9 341.9,371.6 338,369.3C275.6,331.7 203,330.1 131.3,344.8C127.4,345.8 122.3,347.4 119.4,347.4C109.7,347.4 103.6,339.7 103.6,331.6C103.6,321.3 109.7,316.4 117.2,314.8C199.1,296.7 282.8,298.3 354.2,341C360.3,344.9 363.9,348.4 363.9,357.5C363.9,366.6 356.8,372.9 348.7,372.9Z" style="fill-rule:nonzero;"/></g></svg>',
        'description' => [
          'en' => '<p>Spotify content is integrated into our website in order to offer you music and podcast players selected by our editorial staff.</p><p>If you access a subpage that contains such third-party content, your IP address will be transmitted to Spotify to enable the playback of the content. Any personal data that you enter will be processed by Spotify for the purposes of the requested content or the processing of your input.</p>',
          'de' => '<p>Auf unserer Website werden Inhalte von Spotify eingebunden, um Ihnen redaktionell ausgewählte Musik- und Podcast-Player anzubieten.</p><p>Wenn Sie eine Unterseite aufrufen, die einen solchen fremden Inhalt enthält, wird Ihre IP-Adresse an Spotify zur Ermöglichung der Wiedergabe des Inhalts übermittelt. Etwaige personenbezogene Daten, die Sie darüber hinaus hierbei eingeben, werden für Zwecke des angeforderten Inhalts bzw. der Bearbeitung Ihrer Eingabe durch Spotify verarbeitet.</p>',
        ],
        'privacy' => 'https://www.spotify.com/de/legal/privacy-policy/',
      ],
      'vimeo' => [
        'name' => 'Vimeo',
        'urlPatterns' => ['vimeo\.com'],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><g><path d="M48,43.2C48,45.851 45.851,48 43.2,48L4.8,48C2.149,48 -0,45.851 -0,43.2L-0,4.8C-0,2.149 2.149,-0 4.8,-0L43.2,-0C45.851,-0 48,2.149 48,4.8L48,43.2Z" fill="#17B7EA"/><path d="M40.389,15.94C40.235,19.316 37.877,23.939 33.315,29.807C28.599,35.935 24.608,39 21.345,39C19.323,39 17.612,37.135 16.214,33.402C15.281,29.98 14.348,26.558 13.414,23.136C12.376,19.405 11.263,17.537 10.072,17.537C9.813,17.537 8.905,18.083 7.35,19.171L5.718,17.069C7.43,15.565 9.119,14.062 10.78,12.555C13.063,10.583 14.778,9.546 15.921,9.441C18.62,9.181 20.281,11.026 20.905,14.976C21.579,19.237 22.046,21.887 22.307,22.924C23.086,26.46 23.943,28.226 24.877,28.226C25.602,28.226 26.694,27.079 28.148,24.785C29.6,22.492 30.378,20.748 30.483,19.548C30.691,17.569 29.912,16.578 28.148,16.578C27.318,16.578 26.461,16.768 25.58,17.146C27.286,11.563 30.543,8.852 35.35,9.006C38.914,9.111 40.595,11.422 40.389,15.94Z" fill="#ffffff"/></g></svg>',
        'description' => [
          'en' => '<p>Vimeo videos are integrated into our website in order to offer you relevant video content selected by our editorial staff.</p><p>If you access a subpage that contains such third-party content, your IP address will be transmitted to Vimeo to enable the playback of the video. Any personal data that you enter will be processed by Vimeo for the purposes of the requested content or the processing of your input.</p>',
          'de' => '<p>Auf unserer Website werden Videos von Vimeo eingebunden, um Ihnen relevante, redaktionell ausgewählte Videoinhalte anzubieten.</p><p>Wenn Sie eine Unterseite aufrufen, die einen solchen fremden Inhalt enthält, wird Ihre IP-Adresse an Vimeo zur Ermöglichung der Wiedergabe des Videos übermittelt. Etwaige personenbezogene Daten, die Sie darüber hinaus hierbei eingeben, werden für Zwecke des angeforderten Inhalts bzw. der Bearbeitung Ihrer Eingabe durch Vimeo verarbeitet.</p>',
        ],
        'privacy' => 'https://vimeo.com/privacy',
      ],
      'x' => [
        'name' => 'X',
        'urlPatterns' => ['x\.com', 'twitter\.com', 'twimg\.com'],
        'compoundPattern' => '<blockquote[^>]*class="[^"]*twitter-tweet[^"]*"[^>]*>.*?</blockquote>\s*<script[^>]*src="[^"]*platform\.twitter\.com/widgets\.js[^"]*"[^>]*>\s*</script>',
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><g transform="matrix(2,0,0,2,0,0.001)"><path d="M18.901,1.153L22.581,1.153L14.541,10.343L24,22.846L16.594,22.846L10.794,15.262L4.156,22.846L0.474,22.846L9.074,13.016L0,1.154L7.594,1.154L12.837,8.086L18.901,1.153ZM17.61,20.644L19.649,20.644L6.486,3.24L4.298,3.24L17.61,20.644Z"/></g></svg>',
        'description' => [
          'en' => '<p>Tweets are incorporated into our website in order to offer you relevant content from this network, selected by our editorial staff.</p><p>If you open a subpage that contains this kind of third-party content, your IP address will be transmitted to X in order to allow the content to be displayed and/or the feature to be used. X will use any additional personal data that you enter in the process for the purposes of retrieving the requested content and/or processing your input.</p>',
          'de' => '<p>Auf unserer Website werden Tweets eingebunden, um Ihnen relevante, redaktionell ausgewählte Inhalte aus diesem Netzwerk anzubieten.</p><p>Wenn Sie eine Unterseite aufrufen, die einen solchen fremden Inhalt enthält, wird Ihre IP-Adresse an X zur Ermöglichung der Darstellung des Inhalts bzw. der Funktion übermittelt. Etwaige personenbezogene Daten, die Sie darüber hinaus hierbei eingeben, werden für Zwecke des angeforderten Inhalts bzw. der Bearbeitung Ihrer Eingabe durch X verarbeitet.</p>',
        ],
        'privacy' => 'https://x.com/privacy',	
      ],
      'youtube' => [
        'name' => 'YouTube',
        'urlPatterns' => ['youtube\.com', 'youtu\.be', 'youtube-nocookie\.com', 'ytimg\.com'],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><g transform="matrix(0.588235,0,0,0.588235,0,0)"><path d="M79.919,16.136C78.978,12.641 76.222,9.885 72.727,8.944C66.342,7.196 40.8,7.196 40.8,7.196C40.8,7.196 15.258,7.196 8.872,8.877C5.444,9.818 2.621,12.641 1.68,16.136C0,22.521 0,35.763 0,35.763C0,35.763 0,49.071 1.68,55.39C2.621,58.885 5.377,61.641 8.872,62.582C15.325,64.329 40.8,64.329 40.8,64.329C40.8,64.329 66.342,64.329 72.727,62.649C76.222,61.708 78.978,58.952 79.919,55.457C81.6,49.071 81.6,35.83 81.6,35.83C81.6,35.83 81.667,22.521 79.919,16.136Z" fill="#ff0000"/><path d="M53.907,35.763L32.667,23.529L32.667,47.996L53.907,35.763Z" fill="#ffffff"/></g></svg>',
        'description' => [
          'en' => '<p>YouTube videos (Google LLC) are incorporated into our website in order to offer you relevant content from this network, selected by our editorial staff.</p><p>If you open a subpage that contains this kind of third-party content, your IP address will be transmitted to YouTube (Google LLC) in order to allow the content to be displayed and/or the feature to be used. YouTube (Google LLC) will use any additional personal data that you enter in the process for the purposes of retrieving the requested content and/or processing your input.</p>',
          'de' => '<p>Auf unserer Website werden „YouTube-Videos“ (Google Inc.) eingebunden, um Ihnen relevante, redaktionell ausgewählte Inhalte aus diesem Netzwerk anzubieten.</p><p>Wenn Sie eine Unterseite aufrufen, die einen solchen fremden Inhalt enthält, wird Ihre IP-Adresse an YouTube (Google Inc.) zur Ermöglichung der Darstellung des Inhalts bzw. der Funktion übermittelt. Etwaige personenbezogene Daten, die Sie darüber hinaus hierbei eingeben, werden für Zwecke des angeforderten Inhalts bzw. der Bearbeitung Ihrer Eingabe durch YouTube (Google Inc.) verarbeitet.</p>',
        ],
        'privacy' => 'https://policies.google.com/privacy',
      ],
      'unknown' => [
        'name' => '',
        'urlPatterns' => [],
        'logo' => '<svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><rect width="48" height="48" rx="6" fill="#e5e7eb"/><text x="24" y="35" text-anchor="middle" font-family="Arial,sans-serif" font-size="32" font-weight="bold" fill="#9ca3af">?</text></svg>',
        'description' => [
          'en' => '',
          'de' => '',
        ],
        'privacy' => '',
      ],
    ],
  ],
  'siteMethods' => [
    'privacyDetectedVendors' => function() {
      $allVendors = option('fendinger.consent-gate.vendors');
      $detectedKeys = Fendinger\ConsentGate::getRegisteredVendors();
      $result = [];
      foreach ($detectedKeys as $key) {
        if (str_starts_with($key, 'unknown:')) {
          // Build a vendor entry for unknown domains using the unknown template
          $host = substr($key, 8);
          $result[$key] = array_merge($allVendors['unknown'], [
            'name' => $host,
          ]);
        } elseif (isset($allVendors[$key])) {
          $result[$key] = $allVendors[$key];
        }
      }
      return $result;
    }
  ],
  'snippets' => [
    'plugin/consent-gate/banner' => __DIR__ . '/snippets/banner.php',
    'plugin/consent-gate/gate' => __DIR__ . '/snippets/gate.php',
    'plugin/consent-gate/modal' => __DIR__ . '/snippets/modal.php',
  ],
  'translations' => [
    'en' => require(__DIR__ . '/translations/en.php'),
    'de' => require(__DIR__ . '/translations/de.php'),
  ],
  'hooks' => [
    'page.render:after' => include(__DIR__ . '/hooks/page-render-after.php'),
    'page.create:after' => function ($page) {
      try { $page->render(); } catch (\Throwable $e) {}
    },
    'page.update:after' => function ($newPage, $oldPage) {
      try { $newPage->render(); } catch (\Throwable $e) {}
    },
    'page.delete:after' => function ($status, $page) {
      Fendinger\ConsentGate::unregisterPage($page->id());
    },
    'page.changeSlug:after' => function ($newPage, $oldPage) {
      Fendinger\ConsentGate::unregisterPage($oldPage->id());
      try { $newPage->render(); } catch (\Throwable $e) {}
    },
  ],
  'routes' => [
    [
      'pattern' => 'consent-gate/crawl',
      'action' => function () {
        $pages = site()->index(true);
        $rendered = 0;
        $failed = [];
        foreach ($pages as $page) {
          try {
            $page->render();
            $rendered++;
          } catch (\Throwable $e) {
            $failed[] = ['id' => $page->id(), 'error' => $e->getMessage()];
          }
        }
        $vendors = array_keys(Fendinger\ConsentGate::getRegisteredVendors());
        return \Kirby\Http\Response::json([
          'rendered' => $rendered,
          'total' => $pages->count(),
          'failed' => $failed,
          'vendors' => $vendors,
        ]);
      }
    ],
  ],
]);
