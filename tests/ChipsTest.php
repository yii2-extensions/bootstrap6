<?php

declare(strict_types=1);

namespace yii2\extensions\bootstrap6\tests;

use PHPUnit\Framework\Attributes\Group;
use yii\base\{InvalidConfigException, Model};
use yii2\extensions\bootstrap6\asset\BootstrapPluginAsset;
use yii2\extensions\bootstrap6\Chips;
use yii2\extensions\bootstrap6\exception\Message;
use yii2\extensions\bootstrap6\tests\support\stub\User;
use yii2\extensions\bootstrap6\tests\support\TestCase;

/**
 * Unit tests for {@see Chips} hidden input, container, text input and menu rendering, data attributes, and plugin
 * registration.
 */
#[Group('widget')]
final class ChipsTest extends TestCase
{
    private const string IMPORT = 'import("/assets/js/bootstrap.bundle.js").then((bootstrap) => { ';

    public function testRegisterHiddenInputSyncScript(): void
    {
        $this->mockWebApplication();

        Chips::widget(['name' => 'tags']);

        self::assertSame(
            <<<JS
            (() => {
                const control = document.getElementById("w0");
                const hidden = document.getElementById("w0-empty");
                if (!control || !hidden) {
                    return;
                }
                const sync = () => {
                    hidden.disabled = control.disabled;
                    const form = control.getAttribute("form");
                    if (form === null) {
                        hidden.removeAttribute("form");
                    } else {
                        hidden.setAttribute("form", form);
                    }
                };
                new MutationObserver(sync).observe(control, {attributes: true, attributeFilter: ["disabled", "form"]});
            })();
            JS,
            self::registeredJs(self::webView(), 'w0-empty'),
            'Empty hidden input must follow the text input at runtime.',
        );
    }

    public function testRegisterPluginAssetWithDefaultInitialization(): void
    {
        $this->mockWebApplication();

        Chips::widget(['name' => 'tags']);

        self::assertArrayHasKey(
            BootstrapPluginAsset::class,
            self::webView()->assetBundles,
            'Plugin bundle must be registered for the data API.',
        );
        self::assertSame(
            self::IMPORT . 'bootstrap.Combobox.getOrCreateInstance(document.getElementById("w0-chips"), {}); });',
            self::registeredJs(self::webView(), 'w0-chips-plugin'),
            'Default initialization must also support fragments inserted after page load.',
        );
    }

    public function testRegisterPluginOnContainer(): void
    {
        $this->mockWebApplication();

        Chips::widget(
            [
                'name' => 'tags',
                'clientOptions' => ['searchNormalize' => true],
                'clientEvents' => ['change.bs.combobox' => 'onChange'],
            ],
        );

        $import = self::IMPORT;

        self::assertSame(
            <<<JS
            {$import}bootstrap.Combobox.getOrCreateInstance(document.getElementById("w0-chips"), {"searchNormalize":true}); });
            JS,
            self::registeredJs(self::webView(), 'w0-chips-plugin'),
            'Plugin must target the container.',
        );
        self::assertSame(
            'document.getElementById("w0-chips").addEventListener("change.bs.combobox", onChange);',
            self::registeredJs(self::webView(), 'w0-chips-events'),
            'Events must be attached to the container.',
        );
    }

    public function testRenderHiddenInputCopiesDisabledAndForm(): void
    {
        $this->mockWebApplication();

        self::assertSameHtml(
            <<<HTML
            <input type="hidden" id="w0-empty" name="tags" value="" form="f1" disabled>
            <div id="w0-chips" class="combobox-control" data-bs-toggle="combobox" data-bs-name="tags[]" data-bs-multiple="true" data-bs-allow-custom="true">
            <input type="text" id="w0" class="form-ghost combobox-input" form="f1" disabled>
            </div>
            <div class="menu">
            <button type="button" class="menu-item selected" data-bs-value="a" aria-selected="true">a</button>
            </div>
            HTML,
            Chips::widget(['name' => 'tags', 'options' => ['disabled' => true, 'form' => 'f1'], 'value' => 'a']),
            'Named hidden input must be disabled and bound to the form.',
        );

        $user = new User();

        $user->username = 'a';

        self::assertSameHtml(
            <<<HTML
            <input type="hidden" id="user-username-empty" name="User[username]" value="" disabled>
            <div id="user-username-chips" class="combobox-control" data-bs-toggle="combobox" data-bs-name="User[username][]" data-bs-multiple="true" data-bs-allow-custom="true">
            <input type="text" id="user-username" class="form-ghost combobox-input" disabled>
            </div>
            <div class="menu">
            <button type="button" class="menu-item selected" data-bs-value="a" aria-selected="true">a</button>
            </div>
            HTML,
            Chips::widget(['model' => $user, 'attribute' => 'username', 'options' => ['disabled' => true]]),
            'Model hidden input must be disabled.',
        );
        self::assertSameHtml(
            <<<HTML
            <input type="hidden" id="w1-empty" name="tags" value="">
            <div id="w1-chips" class="combobox-control" data-bs-toggle="combobox" data-bs-name="tags[]" data-bs-multiple="true" data-bs-allow-custom="true">
            <input type="text" id="w1" class="form-ghost combobox-input">
            </div>
            <div class="menu">
            <button type="button" class="menu-item selected" data-bs-value="a" aria-selected="true">a</button>
            </div>
            HTML,
            Chips::widget(['name' => 'tags', 'options' => ['disabled' => false], 'value' => 'a']),
            'Enabled field must leave the hidden input submittable.',
        );
    }

    public function testRenderMethodsAreOverridable(): void
    {
        $this->mockWebApplication();

        $chips = new class (['name' => 'tags', 'value' => 'a']) extends Chips {
            protected function renderHiddenInput(): string
            {
                return '<hidden>' . parent::renderHiddenInput() . '</hidden>';
            }

            protected function renderMenu(array $values): string
            {
                return '<menu>' . implode(',', $values) . '</menu>';
            }
        };

        $html = $chips->run();

        self::assertStringStartsWith(
            '<hidden><input type="hidden" id="w0-empty" name="tags" value=""></hidden>',
            $html,
            'Subclass must be able to decorate the hidden input.',
        );
        self::assertStringEndsWith(
            '<menu>a</menu>',
            $html,
            'Subclass must be able to replace the menu.',
        );
    }

    public function testRenderModelWithoutAttributeUsesName(): void
    {
        $this->mockWebApplication();

        $user = new User();
        $user->username = 'model';

        self::assertSameHtml(
            <<<HTML
            <input type="hidden" id="w0-empty" name="tags" value="">
            <div id="w0-chips" class="combobox-control" data-bs-toggle="combobox" data-bs-name="tags[]" data-bs-multiple="true" data-bs-allow-custom="true">
            <input type="text" id="w0" class="form-ghost combobox-input">
            </div>
            <div class="menu">
            <button type="button" class="menu-item selected" data-bs-value="value" aria-selected="true">value</button>
            </div>
            HTML,
            Chips::widget(['model' => $user, 'name' => 'tags', 'value' => 'value']),
            'Name mode must ignore the model value.',
        );
    }

    public function testRenderRestoresInputOptions(): void
    {
        $this->mockWebApplication();

        $chips = new Chips(['name' => 'tags', 'options' => ['class' => 'custom']]);
        $chips->run();

        self::assertSame(
            ['class' => 'custom', 'id' => 'w0'],
            $chips->options,
            'Input options must be restored after the plugin registration.',
        );
    }

    public function testRenderWithAllOptions(): void
    {
        $this->mockWebApplication();

        self::assertSameHtml(
            <<<HTML
            <input type="hidden" id="w0-empty" name="tags" value="">
            <div id="tags" class="theme-primary combobox-control" data-bs-toggle="combobox" data-bs-name="tags[]" data-bs-multiple="true" data-bs-allow-custom="true" data-bs-separator=";" data-bs-max-items="5" data-bs-create-on-blur="true">
            <input type="text" id="w0" class="form-ghost combobox-input" placeholder="Add tag">
            </div>
            <div class="menu" aria-label="Tags">
            <button type="button" class="menu-item selected" data-bs-value="a, b" aria-selected="true">a, b</button>
            <button type="button" class="menu-item selected" data-bs-value="c" aria-selected="true">c</button>
            </div>
            HTML,
            Chips::widget(
                [
                    'name' => 'tags',
                    'value' => ' a, b ;; c ;c',
                    'separator' => ';',
                    'maxItems' => 5,
                    'createOnBlur' => true,
                    'placeholder' => 'Add tag',
                    'containerOptions' => ['id' => 'tags', 'class' => 'theme-primary'],
                    'menuOptions' => ['aria-label' => 'Tags'],
                ],
            ),
            'Every option must be emitted as its data attribute, with unique trimmed values.',
        );
    }

    public function testRenderWithArrayName(): void
    {
        $this->mockWebApplication();

        self::assertSameHtml(
            <<<HTML
            <input type="hidden" id="w0-empty" name="tags" value="">
            <div id="w0-chips" class="combobox-control" data-bs-toggle="combobox" data-bs-name="tags[]" data-bs-multiple="true" data-bs-allow-custom="true">
            <input type="text" id="w0" class="form-ghost combobox-input">
            </div>
            <div class="menu"></div>
            HTML,
            Chips::widget(['name' => 'tags[]']),
            'Trailing array suffix must be applied once.',
        );
        self::assertStringContainsString(
            'data-bs-name="5[]"',
            Chips::widget(['name' => 5]),
            'Scalar name must be used as a string.',
        );
    }

    public function testRenderWithEmptySeparator(): void
    {
        $this->mockWebApplication();

        self::assertSameHtml(
            <<<HTML
            <input type="hidden" id="w0-empty" name="tags" value="">
            <div id="w0-chips" class="combobox-control" data-bs-toggle="combobox" data-bs-name="tags[]" data-bs-multiple="true" data-bs-allow-custom="true" data-bs-create-on-blur="false">
            <input type="text" id="w0" class="form-ghost combobox-input">
            </div>
            <div class="menu">
            <button type="button" class="menu-item selected" data-bs-value="a,b" aria-selected="true">a,b</button>
            </div>
            HTML,
            Chips::widget(['name' => 'tags', 'value' => 'a,b', 'separator' => '', 'createOnBlur' => false]),
            'Empty separator must be omitted and leave a string value whole.',
        );
    }

    public function testRenderWithIntegerValue(): void
    {
        $this->mockWebApplication();

        self::assertStringContainsString(
            '<button type="button" class="menu-item selected" data-bs-value="7" aria-selected="true">7</button>',
            Chips::widget(['name' => 'tags', 'value' => 7, 'separator' => ',']),
            'Scalar value must be split as a string.',
        );
        self::assertStringContainsString(
            'data-bs-max-items="1"',
            Chips::widget(['name' => 'tags', 'value' => 5, 'maxItems' => 1]),
            'Single value limit must be accepted.',
        );

        self::assertStringContainsString(
            '<button type="button" class="menu-item selected" data-bs-value="5" aria-selected="true">5</button>',
            Chips::widget(['name' => 'tags', 'value' => 5]),
            'Scalar value must render a single item.',
        );
    }

    public function testRenderWithModelArrayValue(): void
    {
        $this->mockWebApplication();

        $model = new class extends Model {
            /**
             * @var array<mixed>
             */
            public array $tags = ['JavaScript', '<b>', 5, ['nested'], ''];

            public function formName(): string
            {
                return 'Post';
            }
        };

        self::assertSameHtml(
            <<<HTML
            <input type="hidden" id="tags-input-empty" name="Post[tags]" value="">
            <div id="tags-input-chips" class="combobox-control" data-bs-toggle="combobox" data-bs-name="Post[tags][]" data-bs-multiple="true" data-bs-allow-custom="true">
            <input type="text" id="tags-input" class="form-ghost combobox-input" placeholder="Custom">
            </div>
            <div class="menu">
            <button type="button" class="menu-item selected" data-bs-value="JavaScript" aria-selected="true">JavaScript</button>
            <button type="button" class="menu-item selected" data-bs-value="&lt;b&gt;" aria-selected="true">&lt;b&gt;</button>
            <button type="button" class="menu-item selected" data-bs-value="5" aria-selected="true">5</button>
            </div>
            HTML,
            Chips::widget(
                [
                    'model' => $model,
                    'attribute' => 'tags',
                    'options' => ['id' => 'tags-input', 'placeholder' => 'Custom'],
                    'placeholder' => 'Ignored',
                ],
            ),
            'Array value must render one encoded item per scalar value.',
        );
    }

    public function testRenderWithoutValue(): void
    {
        $this->mockWebApplication();

        self::assertSameHtml(
            <<<HTML
            <input type="hidden" id="w0-empty" name="tags" value="">
            <div id="w0-chips" class="combobox-control" data-bs-toggle="combobox" data-bs-name="tags[]" data-bs-multiple="true" data-bs-allow-custom="true">
            <input type="text" id="w0" class="form-ghost combobox-input">
            </div>
            <div class="menu"></div>
            HTML,
            Chips::widget(['name' => 'tags']),
            'Missing value must render the empty state.',
        );
    }

    public function testThrowInvalidConfigExceptionWhenMaxItemsIsNotPositive(): void
    {
        $this->mockWebApplication();

        $this->expectException(InvalidConfigException::class);
        $this->expectExceptionMessage(
            Message::INVALID_VALUE->getMessage(0, 'maxItems', 'a positive integer or null'),
        );

        new Chips(['name' => 'tags', 'maxItems' => 0]);
    }
}
