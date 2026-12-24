<?php

namespace GrommasDietz\KirbyLocale\Field;

use GrommasDietz\KirbyLocale\Locales;
use Kirby\Cms\App;
use Kirby\Form\Field\SelectField;
use Kirby\Reflection\Attributes\Prop;
use Kirby\Toolkit\Str;

/**
 * A select field with the languages of the site and of ISO 639-1.
 *
 * As `title_locale`, it also shows up in the dialog that changes the
 * title of a page. With `create.fields`, new pages ask for it.
 *
 * ```yaml
 * title_locale:
 *   type: locale
 *   hidden: true
 * ```
 */
class LocaleField extends SelectField
{
    /**
     * Name of the field that belongs to the title of a page
     */
    public const string TITLE = 'title_locale';

    /**
     * Keeps the field out of the form, but not out of the dialogs
     */
    #[Prop(export: false)]
    protected bool $hidden = false;

    #[Prop]
    protected string|null $icon = 'translate';

    #[Prop(computed: true)]
    protected array|string|null $label = 'grommasdietz.locale.label';

    #[Prop]
    protected array|string|null $placeholder = 'grommasdietz.locale.dialog.empty';

    public function isHidden(): bool
    {
        if ($this->hidden === false) {
            return false;
        }

        $kirby = App::instance();

        return str_starts_with($kirby->path(), $kirby->option('panel.slug', 'panel') . '/dialogs/') === false;
    }

    /**
     * Blueprints fill in a label from the name, always in English
     */
    public function label(): string
    {
        if ($this->name() === self::TITLE && $this->label === Str::label(self::TITLE)) {
            return (string)$this->i18n('grommasdietz.locale.label');
        }

        return parent::label();
    }

    /**
     * Options of the blueprint replace the list of locales
     *
     * @return list<array<string, mixed>>
     */
    public function options(): array
    {
        if ($this->options !== null) {
            return parent::options();
        }

        return Locales::options(App::instance(), (string)$this->toFormValue());
    }
}
