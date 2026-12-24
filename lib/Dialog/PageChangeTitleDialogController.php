<?php

namespace GrommasDietz\KirbyLocale\Dialog;

use GrommasDietz\KirbyLocale\Field\LocaleField;
use Kirby\Cms\Language;
use Kirby\Exception\FormValidationException;
use Kirby\Form\Form;
use Kirby\Panel\Controller\Dialog\PageChangeTitleDialogController as KirbyPageChangeTitleDialogController;
use Kirby\Panel\Ui\Dialog;
use Kirby\Panel\Ui\Dialog\FormDialog;

/**
 * Changes the locale of a title together with the title, for pages
 * with a field `title_locale` of the type `locale` in their blueprint
 */
final class PageChangeTitleDialogController extends KirbyPageChangeTitleDialogController
{
    /**
     * The field with its saved value or the given one
     */
    private function field(string|null $value = null): LocaleField|null
    {
        if (($this->page->blueprint()->field(LocaleField::TITLE)['type'] ?? null) !== 'locale') {
            return null;
        }

        $form = Form::for($this->page, $this->language());

        if ($value !== null) {
            $form->submit([LocaleField::TITLE => $value]);
        }

        $field = $form->field(LocaleField::TITLE);

        // an error field, if the definition is invalid
        return $field instanceof LocaleField ? $field : null;
    }

    private function isDisabled(LocaleField $field): bool
    {
        return $field->isDisabled() === true || $this->page->guards()->isAvailable('update') === false;
    }

    /**
     * With `translate: false`, all languages share the value of the default one
     */
    private function language(): Language
    {
        $translate = $this->page->blueprint()->field(LocaleField::TITLE)['translate'] ?? true;

        return Language::ensure($translate === false ? 'default' : 'current');
    }

    public function load(): Dialog
    {
        $dialog = parent::load();
        $field  = $this->field();

        if ($field !== null && $dialog instanceof FormDialog) {
            // the dialog has the value next to its fields
            $dialog->fields[LocaleField::TITLE] = [
                ...array_diff_key($field->toArray(), ['value' => null]),
                'disabled' => $this->isDisabled($field),
                'hidden'   => false,
                'width'    => '1/1',
            ];
            $dialog->value[LocaleField::TITLE] = $field->toFormValue();
        }

        return $dialog;
    }

    public function submit(): array|true
    {
        $value = $this->request->get(LocaleField::TITLE);
        $saved = $this->field();

        if (
            $saved === null ||
            is_string($value) === false ||
            $value === $saved->toFormValue() ||
            $this->isDisabled($saved) === true
        ) {
            return parent::submit();
        }

        // before the title changes, so that both change or none
        if (($errors = $this->field($value)?->errors() ?? []) !== []) {
            throw new FormValidationException(
                details: [LocaleField::TITLE => ['label' => $saved->label(), 'message' => $errors]]
            );
        }

        $response = parent::submit();
        $language = $this->language();
        $input    = [LocaleField::TITLE => $value];
        $changes  = $this->page->version('changes');

        // as with the title, saving the changes later must not undo it
        if ($changes->exists($language) === true) {
            $changes->update($input, $language);
        }

        $this->page = $this->page->update($input, $language->code());

        return $response;
    }
}
