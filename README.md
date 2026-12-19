<!-- markdownlint-disable MD041 -->
<p align="center">
    <picture>
        <source media="(prefers-color-scheme: dark)" srcset="https://www.yiiframework.com/image/design/logo/yii3_full_for_dark.svg">
        <source media="(prefers-color-scheme: light)" srcset="https://www.yiiframework.com/image/design/logo/yii3_full_for_light.svg">
        <img src="https://www.yiiframework.com/image/design/logo/yii3_full_for_light.svg" alt="Yii Framework" width="80%">
    </picture>
    <h1 align="center">Bootstrap 6</h1>
    <br>
</p>
<!-- markdownlint-enable MD041 -->

<p align="center">
    <a href="https://github.com/yii2-extensions/bootstrap6/actions/workflows/build.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/yii2-extensions/bootstrap6/build.yml?style=for-the-badge&label=PHPUnit&logo=github" alt="PHPUnit">
    </a>
    <a href="https://codecov.io/github/yii2-extensions/bootstrap6" target="_blank">
        <img src="https://img.shields.io/codecov/c/github/yii2-extensions/bootstrap6.svg?style=for-the-badge&logo=codecov&logoColor=white&label=Coverage" alt="Coverage">
    </a>
    <a href="https://dashboard.stryker-mutator.io/reports/github.com/yii2-extensions/bootstrap6/main" target="_blank">
        <img src="https://img.shields.io/endpoint?style=for-the-badge&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fyii2-extensions%2Fbootstrap6%2Fmain" alt="Mutation Testing">
    </a>
    <a href="https://github.com/yii2-extensions/bootstrap6/actions/workflows/static.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/yii2-extensions/bootstrap6/static.yml?style=for-the-badge&label=PHPStan&logo=github" alt="PHPStan">
    </a>
</p>

<p align="center">
    <strong>Bootstrap 6 widgets, forms, and asset bundles for Yii2</strong><br>
    <em>ESM-only Bootstrap bundle installed through Foxy, plugins loaded without a global</em>
</p>

> [!IMPORTANT]
>
> This package pins Bootstrap `6.0.0-alpha.2`. Its classes, markup, and plugin options may change before beta. Supported
> browsers start at Chrome/Edge 130, Firefox 132, and Safari 18.

## Features

<picture>
    <source media="(min-width: 768px)" srcset="https://raw.githubusercontent.com/yii2-extensions/bootstrap6/main/docs/svgs/features.svg">
    <img src="https://raw.githubusercontent.com/yii2-extensions/bootstrap6/main/docs/svgs/features-mobile.svg" alt="Feature Overview" style="width: 100%;">
</picture>

## Quick start

### Installation

Use Composer 2.10.2 or later. Select the native manager in the application's root `composer.json`:

```json
{
  "config": {
    "foxy": {
      "manager": "native"
    }
  }
}
```

Then install the extension:

```bash
composer config allow-plugins.php-forge/foxy true
composer require php-forge/foxy:^0.4 yii2-extensions/bootstrap6:^0.2
```

Foxy's native manager installs the frontend assets with PHP and `ext-zlib`; Node.js is unnecessary. Configure it in the
application's root `composer.json` before requiring the extension. Its default install directory is `node_modules`.
Point `@npm` to that actual directory; use `@app/node_modules` only when the application base path is the Composer
project root. Common Yii2 `2.0.x` application templates set `@npm` to `@vendor/npm-asset`; installing into `vendor/npm`
requires setting `@npm` to `@vendor/npm`. See
[installation](https://github.com/yii2-extensions/bootstrap6/blob/main/docs/installation.md) for the complete
configuration and optional package managers.

### Basic usage

Place this in a Yii view. The button opens a native dialog with a title, content, and a working close action:

```php
use yii2\extensions\bootstrap6\{Dialog, Html};
use yii2\extensions\bootstrap6\enum\DialogSize;

Dialog::begin(
    [
        'title' => 'Welcome to your next project',
        'size' => DialogSize::LG,
        'toggleButton' => ['label' => 'Preview welcome'],
        'footer' => Html::button(
            'Start exploring',
            [
                'class' => 'btn-solid theme-primary',
                'data' => ['bs-dismiss' => 'dialog'],
            ]
        ),
    ],
);

echo '<p class="fs-5">Build clear interfaces with <strong>Yii2 and Bootstrap 6</strong>.</p>';

Dialog::end();
```

Widgets load their CSS and JavaScript on demand. The JavaScript bundle uses `type="module"` and exposes no
`window.bootstrap` by default; use the registered bundle's `importJs()` helper for custom plugin code. Titles and labels
are encoded by default, while body and footer content require encoding when they contain user data.

## Documentation

Practical guides and complete examples, with API details generated from PHPDoc.

- 📚 [Installation Guide](https://github.com/yii2-extensions/bootstrap6/blob/main/docs/installation.md)
- ⚙️ [Configuration Guide](https://github.com/yii2-extensions/bootstrap6/blob/main/docs/configuration.md)
- 💡 [Usage Examples](https://github.com/yii2-extensions/bootstrap6/blob/main/docs/examples.md)
- 🔄 [Migration from Bootstrap 5](https://github.com/yii2-extensions/bootstrap6/blob/main/docs/migration.md)
- ⬆️ [Upgrade Guide](https://github.com/yii2-extensions/bootstrap6/blob/main/UPGRADE.md)
- 🧪 [Testing Guide](https://github.com/yii2-extensions/bootstrap6/blob/main/docs/testing.md)

The guides and the [API reference](https://yii2-framework.github.io/docs/extensions/bootstrap6/reference/) generated
from the PHPDoc in `src/` are published at <https://yii2-framework.github.io/docs/extensions/bootstrap6/>.

## AI assistance

AI agents: read the [documentation index](https://yii2-framework.github.io/docs/llms.txt) and fetch the Markdown version
of a page by appending `index.md` to its URL. The
[AI agents guide](https://yii2-framework.github.io/docs/project/ai-agents/) covers skill installation, client setup and
verification.

- 🤖 [`yii2-bootstrap6-widgets` skill](https://github.com/yii2-extensions/bootstrap6/blob/main/docs/agents.md):
  Bootstrap 6 widgets, forms and assets in Yii views, ES module plugin code, output encoding and migration from
  Bootstrap 5.
- 🧭 [`yii2-framework` skill](https://yii2-framework.github.io/docs/guide/skills/yii2-framework/): Yii 22.0 application
  conventions.

The hosted documentation covers Yii 22.0. If it does not match the installed revision or is unavailable, use the
[repository guides](#documentation), the [skill source](skills/yii2-bootstrap6-widgets/SKILL.md), the source PHPDoc and
the [changelog](CHANGELOG.md).

## Package information

[![PHP](https://img.shields.io/badge/%3E%3D8.3-777BB4.svg?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.3/en.php)
[![Yii 2.0.56+](https://img.shields.io/badge/%3E%3D2.0.56-0073AA.svg?style=for-the-badge&logo=yii&logoColor=white)](https://github.com/yiisoft/yii2/releases/tag/2.0.56)
[![Yii 22.0.x](https://img.shields.io/badge/22.0.x-0073AA.svg?style=for-the-badge&logo=yii&logoColor=white)](https://github.com/yiisoft/yii2/tree/22.0)
[![Latest Stable Version](https://img.shields.io/packagist/v/yii2-extensions/bootstrap6.svg?style=for-the-badge&logo=packagist&logoColor=white&label=Stable)](https://packagist.org/packages/yii2-extensions/bootstrap6)
[![Total Downloads](https://img.shields.io/packagist/dt/yii2-extensions/bootstrap6.svg?style=for-the-badge&logo=composer&logoColor=white&label=Downloads)](https://packagist.org/packages/yii2-extensions/bootstrap6)

## Project status

[![PHPStan Level Max](https://img.shields.io/badge/PHPStan-Level%20Max-4F5D95.svg?style=for-the-badge&logo=github&logoColor=white)](https://github.com/yii2-extensions/bootstrap6/actions/workflows/static.yml)
[![Quality](https://img.shields.io/github/actions/workflow/status/yii2-extensions/bootstrap6/quality.yml?style=for-the-badge&label=Quality&logo=github)](https://github.com/yii2-extensions/bootstrap6/actions/workflows/quality.yml)
[![ECS](https://img.shields.io/github/actions/workflow/status/yii2-extensions/bootstrap6/ecs.yml?style=for-the-badge&label=ECS&logo=github)](https://github.com/yii2-extensions/bootstrap6/actions/workflows/ecs.yml)

## Security

[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/yii2-extensions/bootstrap6/badge?style=for-the-badge)](https://scorecard.dev/viewer/?uri=github.com/yii2-extensions/bootstrap6)
[![Zizmor](https://img.shields.io/github/actions/workflow/status/yii2-extensions/bootstrap6/security.yml?style=for-the-badge&label=Zizmor&logo=github)](https://github.com/yii2-extensions/bootstrap6/actions/workflows/security.yml)

## Built with AI

[![Built with Claude Code](https://img.shields.io/badge/Built%20with-Claude%20Code-D97757.svg?style=for-the-badge&logo=claude&logoColor=white)](https://claude.com/claude-code)
[![Built with Codex](https://img.shields.io/badge/Built%20with-Codex-10A37F.svg?style=for-the-badge&logo=openaigym&logoColor=white)](https://openai.com/codex)
[![Reviewed by CodeRabbit](https://img.shields.io/badge/Reviewed%20by-CodeRabbit-FF570A.svg?style=for-the-badge&logo=coderabbit&logoColor=white)](https://www.coderabbit.ai)

## Our social networks

[![Follow on X](https://img.shields.io/badge/-Follow%20on%20X-1DA1F2.svg?style=for-the-badge&logo=x&logoColor=white&labelColor=000000)](https://x.com/Terabytesoftw)
[![Follow on Facebook](https://img.shields.io/badge/-Follow%20on%20Facebook-1877F2.svg?style=for-the-badge&logo=facebook&logoColor=white&labelColor=000000)](https://www.facebook.com/wilmer.arambula.9)
[![Join our Subreddit](https://img.shields.io/badge/-Join%20our%20Subreddit-FF4500.svg?style=for-the-badge&logo=reddit&logoColor=white&labelColor=000000)](https://www.reddit.com/r/Yii2/)
[![Join on Telegram](https://img.shields.io/badge/-Join%20on%20Telegram-26A5E4.svg?style=for-the-badge&logo=telegram&logoColor=white&labelColor=000000)](https://t.me/yii_framework_in_english)

## License

[![License](https://img.shields.io/badge/License-BSD--3--Clause-brightgreen.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=555555)](LICENSE)
