<?php

namespace GrommasDietz\KirbyLocale\Dialog;

use Kirby\Form\Form;
use Kirby\Panel\Controller\DialogController;
use Kirby\Panel\Ui\Dialog;
use Kirby\Panel\Ui\Dialog\FormDialog;

/**
 * Asks for the locale of a selection in the Writer,
 * which takes the value without submitting it here
 */
final class LocaleDialogController extends DialogController
{
    public function load(): Dialog
    {
        $form = new Form(
            fields: [
                'locale' => [
                    'type'      => 'locale',
                    'label'     => 'grommasdietz.locale.dialog.headline',
                    'autofocus' => true,
                ],
            ],
            model: $this->kirby->site()
        );
        $form->fill(input: ['locale' => (string)$this->request->get('locale', '')]);

        return new FormDialog(
            fields: $form->fields()->toProps(),
            submitButton: $this->i18n('confirm'),
            value: $form->toFormValues()
        );
    }
}
