import LocaleField from "./components/LocaleField.vue";
import LocaleInput from "./components/LocaleInput.vue";
import locale from "./marks/locale.js";

window.panel.plugin("grommasdietz/locale", {
  components: {
    "k-locale-field": LocaleField,
    "k-locale-input": LocaleInput,
  },
  writerMarks: { locale },
});
