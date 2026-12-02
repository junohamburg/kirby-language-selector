# Kirby Language Selector

This plugin for **Kirby 6** replaces the default language dropdown with a customized version. It displays the translation state of each language and adds a dropdown for deleting translations.

![Language Selector in Kirby panel](https://github.com/junohamburg/kirby-language-selector/assets/77532479/5beffbc7-22d5-42b8-8026-8e379db6b99f)

Please note: If you are using **Kirby 5**, please install [v2.0.7](https://github.com/junohamburg/kirby-language-selector/releases/tag/2.0.7). If you are using **Kirby 4**, please install [v1.1.10](https://github.com/junohamburg/kirby-language-selector/releases/tag/1.1.10).

### UI states

![Language Selector states](https://github.com/junohamburg/kirby-language-selector/assets/77532479/8ecb96a9-c406-4664-99c9-44ceb628dfa7)<br>
Left to right: No translations, some translations, dropdown.

## Installation

### Download

Download and copy this repository to `/site/plugins/kirby-language-selector`.

### Composer

```
composer require junohamburg/kirby-language-selector
```

### Git submodule

```
git submodule add https://github.com/junohamburg/kirby-language-selector.git site/plugins/kirby-language-selector
```

## Setup

Install the plugin in a multi-language Kirby site.

Please note: On small viewports, the default language dropdown is displayed.

## Available options

**site/config/config.php**

```php
<?php

return [
  'junohamburg.language-selector' => [
    'allowDelete' => false, // Hide dropdown for deleting translations, default: true
  ]
];
```

## Contributions

### Plugin Translations

The dialog text and tooltips are not translated into every language that the Kirby panel supports. For missing languages, feel free to add a pull request with a new `php` translation file in [this folder](https://github.com/junohamburg/kirby-language-selector/tree/main/translations) and register it in the `translations` option in `index.php`.

## Disclaimer

This plugin is provided "as is" with no guarantee. Use it at your own risk and always test it yourself before using it in a production environment. If you find any issues, please [create a new issue](https://github.com/junohamburg/kirby-language-selector/issues/new).

## Similar plugins

[https://github.com/Daandelange/k3-translations](https://github.com/Daandelange/k3-translations)<br>
[https://github.com/doldenroller/k3-translation-status](https://github.com/doldenroller/k3-translation-status)<br>
[https://github.com/sietseveenman/kirby3-language-sync](https://github.com/sietseveenman/kirby3-language-sync)<br>

## License

MIT

## Credits

- [JUNO](https://juno-hamburg.com)
