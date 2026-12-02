<?php

use Composer\Semver\Semver;
use Kirby\Cms\App as Kirby;

// Validate Kirby version
if (Semver::satisfies(Kirby::version() ?? '0.0.0', '~6.0') === false) {
  throw new Exception('The language selector plugin requires Kirby 6');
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
      $kirby = Kirby::instance();

      if ($kirby->language() === null) {
        return [];
      }

      return [
        'buttons' => require __DIR__ . '/config/buttons.php',
        'dialogs' => $kirby->option('junohamburg.language-selector.allowDelete') === true
          ? require __DIR__ . '/config/dialogs.php'
          : [],
      ];
    }
  ],
  'translations' => [
    'de'    => require __DIR__ . '/translations/de.php',
    'en'    => require __DIR__ . '/translations/en.php',
    'fr'    => require __DIR__ . '/translations/fr.php',
    'is'    => require __DIR__ . '/translations/is.php',
    'pt_PT' => require __DIR__ . '/translations/pt_PT.php',
    'ro'    => require __DIR__ . '/translations/ro.php',
  ],
]);
