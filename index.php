<?php

use Composer\Semver\Semver;
use Kirby\Cms\App as Kirby;

// Only register the plugin for Panel-related requests. Frontend requests
// skip it entirely. Needed paths:
// - panel/*          Panel views (buttons) and dialogs
// - api/*            Panel API calls
// - media/plugins/*  the combined Panel JS/CSS bundle (index.js / index.css)
// Note: don't check kirby()->user() here – plugins are loaded before auth
// is ready, and touching the session would also disable frontend caching.
if (PHP_SAPI !== 'cli') {
  $kirby = Kirby::instance();
  $path  = trim($kirby->path(), '/');
  $prefixes = [
    trim($kirby->option('panel.slug', 'panel'), '/'),
    trim($kirby->option('api.slug', 'api'), '/'),
    'media/plugins',
  ];

  $isPanelRequest = false;
  foreach ($prefixes as $prefix) {
    if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
      $isPanelRequest = true;
      break;
    }
  }

  if ($isPanelRequest === false) {
    return;
  }
}

// Validate Kirby version
if (Semver::satisfies(Kirby::version() ?? '0.0.0', '~5.0') === false) {
  throw new Exception('The language selector plugin requires Kirby 5');
}

load([
  'LanguageSelector' => __DIR__ . '/src/LanguageSelector.php',
]);

Kirby::plugin('junohamburg/language-selector', [
  'options' => [
    'allowDelete' => true,
  ],
  'areas' => [
    'site' => function () {
      if (Kirby::instance()->language() === null) {
        return [];
      }

      return [
        'buttons' => require __DIR__ . '/config/buttons.php',
        'dialogs' => require __DIR__ . '/config/dialogs.php',
      ];
    }
  ],
  'translations' => require __DIR__ . '/config/translations.php',
]);
