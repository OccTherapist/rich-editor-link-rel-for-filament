# Rich Editor Link Rel for Filament

[![Latest Version on Packagist](https://img.shields.io/github/v/release/OccTherapist/rich-editor-link-rel-for-filament?style=flat-square)](https://packagist.org/packages/occ-therapist/rich-editor-link-rel-for-filament)
[![Tests](https://img.shields.io/github/actions/workflow/status/OccTherapist/rich-editor-link-rel-for-filament/tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/OccTherapist/rich-editor-link-rel-for-filament/actions)
[![License](https://img.shields.io/github/license/OccTherapist/rich-editor-link-rel-for-filament?style=flat-square)](https://opensource.org/licenses/MIT)
[![GitHub stars](https://img.shields.io/github/stars/OccTherapist/rich-editor-link-rel-for-filament?style=flat-square)](https://github.com/OccTherapist/rich-editor-link-rel-for-filament)

<img src="thumbnail.jpg" alt="Rich Editor Link Rel for Filament" class="filament-hidden">

Edit HTML `rel` attributes on links inside Filament’s RichEditor — e.g. `sponsored`, `nofollow`, `external`, `noopener`, `noreferrer`.

## Why?

Filament’s default link modal only collects URL and “open in new tab”. Affiliate / SEO workflows often need per-link `rel` tokens. This plugin replaces the built-in link tool and modal with one that includes a checkbox list for `rel`.

## Requirements

| Dependency | Version |
|---|---|
| PHP | 8.2+ |
| Laravel | 11 / 12 / 13 |
| Filament | 4.x or 5.x |

## Installation

```bash
composer require occ-therapist/rich-editor-link-rel-for-filament
```

Auto-registers via Laravel package discovery.

## Usage

Attach the plugin to any `RichEditor`:

```php
use Filament\Forms\Components\RichEditor;
use OccTherapist\RichEditorLinkRelForFilament\LinkWithRelPlugin;

RichEditor::make('content')
    ->plugins([
        LinkWithRelPlugin::make(),
    ]);
```

The toolbar **Link** button opens a modal with:

- URL
- Open in new tab
- `rel` checkboxes (`sponsored`, `nofollow`, `external`, `noopener`, `noreferrer`)

Existing `rel` values on a selected link are pre-filled when editing.

## Customisation

```php
LinkWithRelPlugin::make()
    ->relOptions([
        'sponsored' => 'Sponsored',
        'nofollow' => 'Nofollow',
        'ugc' => 'UGC',
    ])
    ->relLabel('Link relationship')
    ->relHelperText('Mark paid / affiliate links as sponsored.')
    ->relColumns(3);
```

## Translations

English and German ship with the package. Publish to override:

```bash
php artisan vendor:publish --tag="rich-editor-link-rel-for-filament-translations"
```

## Testing

```bash
composer test
```

## License

MIT
