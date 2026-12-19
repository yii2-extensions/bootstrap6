<?php

declare(strict_types=1);

namespace yii2\extensions\bootstrap6;

use yii\base\{InvalidConfigException, Model};
use yii2\extensions\bootstrap6\exception\Message;

use function array_map;
use function explode;
use function implode;
use function in_array;
use function is_array;
use function is_scalar;
use function is_string;
use function trim;

/**
 * Renders a Bootstrap free-entry combobox that shows its values as chips: a `.combobox-control` container with a
 * `.form-ghost` text input, followed by a `.menu` that holds the initial values.
 *
 * {@see $options} applies to the text input, so labels target the visible field. The container receives the `id`
 * `{id}-chips`, carries the plugin `data-bs-*` attributes and the client events. The initial values come from the
 * model attribute or {@see $value} (an array, or a string split by {@see $separator}). The `Combobox` plugin submits
 * one field per value under the input name followed by `[]`, so the server receives an array; an empty hidden input
 * rendered before the container submits `''` when no value remains.
 *
 * @see https://getbootstrap.com/docs/6.0/forms/combobox/#free-entry-values
 */
class Chips extends InputWidget
{
    /**
     * @var array<string, mixed> HTML attributes of the `.combobox-control` container.
     */
    public array $containerOptions = [];
    /**
     * Whether to commit the typed text when the input loses focus, or `null` for the plugin default (`false`).
     */
    public bool|null $createOnBlur = null;
    /**
     * Maximum number of values, or `null` for no limit.
     */
    public int|null $maxItems = null;
    /**
     * @var array<string, mixed> HTML attributes of the `.menu` container that holds the initial values.
     */
    public array $menuOptions = [];
    /**
     * Placeholder of the text input, or `null` for none.
     */
    public string|null $placeholder = null;
    /**
     * Delimiter that splits typed or pasted text into values, or `null` to commit values with Enter only.
     *
     * A non-empty separator also splits an initial value given as a string.
     */
    public string|null $separator = null;

    /**
     * Initializes the widget and validates {@see $maxItems}.
     *
     * @throws InvalidConfigException if neither a model attribute nor a name is set, or {@see $maxItems} is lower
     * than `1`.
     */
    public function init(): void
    {
        parent::init();

        if ($this->maxItems !== null && $this->maxItems < 1) {
            throw new InvalidConfigException(
                Message::INVALID_VALUE->getMessage($this->maxItems, 'maxItems', 'a positive integer or null'),
            );
        }
    }

    /**
     * Returns the empty hidden input, the `.combobox-control` container with the text input, and the `.menu` with
     * the initial values, and registers the `Combobox` plugin on the container.
     *
     * @return string Rendered Chips markup.
     */
    public function run(): string
    {
        $options = $this->options;

        $id = $this->inputId();

        $containerId = is_string($this->containerOptions['id'] ?? null) ? $this->containerOptions['id'] : "{$id}-chips";

        $containerOptions = [...$this->containerOptions, 'id' => $containerId];

        Html::addCssClass($containerOptions, 'combobox-control');

        $containerOptions['data-bs-toggle'] = 'combobox';
        $containerOptions['data-bs-name'] = "{$this->inputName()}[]";
        $containerOptions['data-bs-multiple'] = 'true';
        $containerOptions['data-bs-allow-custom'] = 'true';
        $containerOptions['data-bs-separator'] = $this->separator === '' ? null : $this->separator;
        $containerOptions['data-bs-max-items'] = $this->maxItems;

        if ($this->createOnBlur !== null) {
            $containerOptions['data-bs-create-on-blur'] = $this->createOnBlur ? 'true' : 'false';
        }

        Html::addCssClass($options, ['form-ghost', 'combobox-input']);

        $options['placeholder'] ??= $this->placeholder;

        $original = $this->options;
        $this->options['id'] = $containerId;

        $this->registerPlugin('Combobox', true);

        $this->options = $original;

        $container = Html::tag(
            'div',
            "\n" . Html::input('text', null, null, $options) . "\n",
            $containerOptions,
        );

        return $this->renderHiddenInput() . "\n" . $container . "\n" . $this->renderMenu($this->values());
    }

    /**
     * Renders the hidden input that submits `''` when no value remains.
     *
     * The hidden input copies the `disabled` and `form` attributes of the text input, so a disabled field submits
     * nothing.
     *
     * @return string Hidden input markup rendered before the container.
     */
    protected function renderHiddenInput(): string
    {
        return Html::hiddenInput(
            $this->inputName(),
            '',
            [
                'disabled' => $this->options['disabled'] ?? null,
                'form' => $this->options['form'] ?? null,
            ],
        );
    }

    /**
     * Renders the `.menu` container with one selected item per initial value.
     *
     * The plugin reads the selected items and renders their chips inside the container.
     *
     * @param list<string> $values Initial values.
     *
     * @return string Menu panel markup.
     */
    protected function renderMenu(array $values): string
    {
        $lines = array_map(
            static fn(string $value): string => Html::tag(
                'button',
                Html::encode($value),
                [
                    'type' => 'button',
                    'class' => 'menu-item selected',
                    'data-bs-value' => $value,
                    'aria-selected' => 'true',
                ],
            ),
            $values,
        );

        $options = $this->menuOptions;

        Html::addCssClass($options, 'menu');

        return Html::tag(
            'div',
            $lines === [] ? '' : "\n" . implode("\n", $lines) . "\n",
            $options,
        );
    }

    /**
     * Returns the input `id` assigned by {@see init()}.
     *
     * @return string Input element identifier.
     */
    private function inputId(): string
    {
        /** @var string */
        return $this->options['id'];
    }

    /**
     * Returns the name of the model attribute input or {@see $name}, without the `[]` suffix.
     *
     * @return string Model-derived input name, or the configured name.
     */
    private function inputName(): string
    {
        if ($this->model instanceof Model && is_string($this->attribute)) {
            return Html::getInputName($this->model, $this->attribute);
        }

        return (string) $this->name;
    }

    /**
     * Returns the initial values from the model attribute or {@see $value}.
     *
     * @return list<string> Unique, non-empty, trimmed values in their original order.
     */
    private function values(): array
    {
        $value = $this->model instanceof Model && is_string($this->attribute)
            ? Html::getAttributeValue($this->model, $this->attribute)
            : $this->value;

        if (!is_array($value)) {
            $value = is_scalar($value) ? (string) $value : '';
            $value = $this->separator !== null && $this->separator !== ''
                ? explode($this->separator, $value)
                : [$value];
        }

        $values = [];

        foreach ($value as $item) {
            $item = is_scalar($item) ? trim((string) $item) : '';

            if ($item !== '' && !in_array($item, $values, true)) {
                $values[] = $item;
            }
        }

        return $values;
    }
}
