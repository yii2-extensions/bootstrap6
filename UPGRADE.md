# Upgrade Guide

## 0.2.0

The widgets now target Bootstrap `6.0.0-alpha.2`, which merges the chip input into Combobox and changes how multiple
selections are submitted. Review every `Chips` and multiple `Combobox` field and the code that reads them.

- Change the root constraint before updating; `composer update` alone cannot leave the `^0.1` line:
  `composer require yii2-extensions/bootstrap6:^0.2 -W`.
- Upgrade Yii2 to `2.0.56` or later on the `2.0.x` line.
- Reinstall the frontend dependencies so `bootstrap` resolves to `6.0.0-alpha.2`: run `composer update` with Foxy, or
  update the application's own `package.json` and lockfile.
- `Chips` and `Combobox` with `multiple` submit one field per value under the input name followed by `[]` instead of one
  comma-separated value. Read the attribute as an array on the server and replace string rules with array rules, for
  example `['tags', 'each', 'rule' => ['string']]`. An empty selection submits `''`.
- `Chips` renders a `.combobox-control` container followed by a `.menu` and registers the `Combobox` plugin; the `Chips`
  plugin and the `.chip-input` class no longer exist. Update custom CSS and selectors, and rename the client events from
  `*.bs.chips` to `*.bs.combobox`. The change event carries `event.value` instead of `event.values`.

Rename or remove these `Chips` properties:

| Before            | After                                                                           |
| ----------------- | ------------------------------------------------------------------------------- |
| `maxChips`        | `maxItems`, a positive integer or `null`                                        |
| `separator`       | No default: set it explicitly, for example `','`, to split typed or pasted text |
| `createOnBlur`    | Now `false` by default: set `true` to commit the typed text on blur             |
| `allowDuplicates` | Removed: a repeated value reuses the existing chip                              |
| `dismissible`     | Removed: every chip has a remove button                                         |
| `encodeLabels`    | Removed: values are always rendered as text                                     |

- A subclass that overrides `Chips::renderHiddenInput()` must drop its two parameters; the method now renders the empty
  input (`{id}-empty`) that precedes the container and registers the script that keeps it in sync with the field.
  Override `renderMenu()` to change the initial values.
- `Combobox` no longer registers the `{id}-input` script: the plugin keeps its generated fields in sync with the
  `disabled` and `form` attributes of the toggle. Remove code that depends on that script.
- Replace `Svg::icon('Flowbite:...')` in `IconSet` definitions: `ui-awesome/html-svg` `0.8` removed the Flowbite
  collection. Build the icon with `Svg::tag()` and `Path::tag()`, or load a file with `filePath()`.
- In application markup, rename the opacity utilities: `bg-{10..100}`, `fg-{10..100}`, `border-{10..100}` and
  `underline-{10..100}` become `bg-opacity-*`, `fg-opacity-*`, `border-opacity-*` and `underline-opacity-*`.

See the Bootstrap [migration guide](https://getbootstrap.com/docs/6.0/guides/migration/) for the remaining alpha.2
changes that do not involve widgets.
