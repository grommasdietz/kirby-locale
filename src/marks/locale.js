import "./locale.css";

/**
 * Marks a selection in the Writer as text in another language,
 * which also keeps translation tools away from it
 */
export default {
  get button() {
    return {
      icon: "translate",
      label: window.panel.t("grommasdietz.locale.label"),
    };
  },

  commands() {
    return () => {
      const { dialog } = window.panel;

      // as Kirby does for links, Chromium can crash when a dialog opens
      // on top of a selection. The editor keeps its own.
      window.getSelection()?.removeAllRanges();

      dialog.open("locale", {
        query: { locale: this.editor.getMarkAttrs("locale").lang ?? "" },
        on: {
          cancel: () => this.editor.focus(),
          submit: ({ locale }) => {
            dialog.close();

            if (locale) {
              this.update({ lang: locale });
            } else {
              this.remove();
            }

            this.editor.focus();
          },
        },
      });
    };
  },

  get name() {
    return "locale";
  },

  get schema() {
    const getAttrs = (dom) => ({ lang: dom.getAttribute("lang") });

    return {
      attrs: { lang: { default: null } },
      parseDOM: [
        { tag: 'span[translate="no"][lang]', getAttrs },
        { tag: "span.notranslate[lang]", getAttrs },
      ],
      toDOM: ({ attrs }) => [
        "span",
        { class: "notranslate", lang: attrs.lang || null, translate: "no" },
        0,
      ],
    };
  },
};
