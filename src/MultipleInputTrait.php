<?php

declare(strict_types=1);

namespace yii2\extensions\bootstrap6;

use yii\base\Model;
use yii\helpers\Json;
use yii\web\View;

use function is_string;
use function str_ends_with;
use function substr;

/**
 * Provides the empty hidden input of an input widget that submits one field per value, and the script that keeps it
 * in sync with the control.
 *
 * The Bootstrap plugin submits the values under the base name followed by `[]` and submits nothing for an empty
 * selection, so the hidden input rendered before the control submits `''` under the base name in that case.
 */
trait MultipleInputTrait
{
    /**
     * Renders the hidden input that submits `''` when no value is selected and registers its synchronization script.
     *
     * The hidden input receives the `id` `{id}-empty` and copies the `disabled` and `form` attributes of the control;
     * the script repeats the copy whenever those attributes change, so a disabled field submits nothing.
     *
     * @return string Hidden input markup rendered before the control.
     */
    protected function renderHiddenInput(): string
    {
        /**
         * @var array{id: string} $options
         */
        $options = $this->options;
        $id = $options['id'];

        $encodedId = Json::htmlEncode($id);
        $encodedHiddenId = Json::htmlEncode("{$id}-empty");

        $this->getView()->registerJs(
            <<<JS
            (() => {
                const control = document.getElementById({$encodedId});
                const hidden = document.getElementById({$encodedHiddenId});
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
            View::POS_END,
            "{$id}-empty",
        );

        return Html::hiddenInput(
            $this->baseInputName(),
            '',
            [
                'id' => "{$id}-empty",
                'disabled' => $this->options['disabled'] ?? null,
                'form' => $this->options['form'] ?? null,
            ],
        );
    }

    /**
     * Returns the name of the model attribute input or `$name`, without a trailing `[]`.
     *
     * @return string Base name; the plugin submits the values under this name followed by `[]`.
     */
    private function baseInputName(): string
    {
        $name = $this->model instanceof Model && is_string($this->attribute)
            ? Html::getInputName($this->model, $this->attribute)
            : (string) $this->name;

        return str_ends_with($name, '[]') ? substr($name, 0, -2) : $name;
    }
}
