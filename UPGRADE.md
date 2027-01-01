# Upgrade Guide

Each release lists first what every application has to do, then the cases that apply only to some applications. When
upgrading across several releases, apply them in order, oldest first.

## 0.3.0

### Every application (0.3.0)

1. Upgrade PHP to `8.4` or later for web requests, console commands and background workers before updating the package.

2. Update the package:

   ```bash
   composer require yii2-extensions/bootstrap6:^0.3 --with-all-dependencies
   ```

   If `composer.json` lists `ui-awesome/html-helper` or `ui-awesome/html-svg`, add `ui-awesome/html-helper:^0.9` or
   `ui-awesome/html-svg:^0.9` to the command. Without them, Composer keeps the old constraint and the update fails.

### Only if the application does one of these (0.3.0)

- **Builds its own icons with `UIAwesome\Html\Svg`**, for `IconSet`, `Accordion` or `Combobox`. Rename the namespace to
  `uiawesome\html\svg` and replace `html()` with `content()`, as the
  [HTML SVG `0.9.0` guide](https://github.com/ui-awesome/html-svg/blob/main/UPGRADE.md#090) describes.

## 0.2.0

### Every application (0.2.0)

1. Update the package, and Yii to `2.0.56` or later on the `2.0.x` line:

   ```bash
   composer require yii2-extensions/bootstrap6:^0.2 -W
   ```

2. Install Bootstrap `6.0.0-alpha.2`. With Foxy, the command above does it. Otherwise, set `bootstrap` to
   `6.0.0-alpha.2` in the `package.json` of the application and update its lockfile.

3. Rename the opacity utilities in the markup of the application:

   | Before                | After                         |
   | --------------------- | ----------------------------- |
   | `bg-{10..100}`        | `bg-opacity-{10..100}`        |
   | `fg-{10..100}`        | `fg-opacity-{10..100}`        |
   | `border-{10..100}`    | `border-opacity-{10..100}`    |
   | `underline-{10..100}` | `underline-opacity-{10..100}` |

4. Apply the Bootstrap [migration guide](https://getbootstrap.com/docs/6.0/guides/migration/) to the markup that no
   widget renders.

### Only if the application does one of these (0.2.0)

- **Reads the value of `Chips`, or of `Combobox` with `multiple`.** It is an array, not a comma-separated string, and
  `''` when nothing is selected. Replace the string rules with array rules, such as
  `['tags', 'each', 'rule' => ['string']]`.
- **Sets one of these properties of `Chips`.** Replace it:

  | Before            | After                                       |
  | ----------------- | ------------------------------------------- |
  | `maxChips`        | `maxItems`, a positive integer or `null`    |
  | `allowDuplicates` | Remove it; a repeated value reuses its chip |
  | `dismissible`     | Remove it; every chip has a remove button   |
  | `encodeLabels`    | Remove it; values are text                  |

- **Splits typed or pasted text into `Chips`.** Set `separator`, for example to `','`. It has no default.
- **Commits the typed text of `Chips` on blur.** Set `createOnBlur` to `true`. The default is `false`.
- **Styles or scripts `Chips`.** Replace the selector `.chip-input` with `.combobox-control`, the events `*.bs.chips`
  with `*.bs.combobox`, and `event.values` of the change event with `event.value`.
- **Overrides `Chips::renderHiddenInput()`.** Remove its two parameters. To change the initial values, override
  `renderMenu()`.
- **Depends on the script `{id}-input` of `Combobox`.** Remove that code. The fields follow the `disabled` and `form`
  attributes of the toggle.
- **Uses `Svg::icon('Flowbite:...')` in an `IconSet`.** Build the icon with `Svg::tag()` and `Path::tag()`, or load a
  file with `filePath()`.
