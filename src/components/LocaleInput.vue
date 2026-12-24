<template>
  <span
    :class="['k-locale-input', 'k-select-input', $attrs.class]"
    :data-disabled="disabled"
    :data-empty="isEmpty"
    :style="$attrs.style"
  >
    <select
      :id="id"
      ref="input"
      :autofocus="autofocus"
      :aria-label="ariaLabel"
      :disabled="disabled"
      :name="name"
      :required="required"
      :value="value"
      class="k-select-input-native"
      @change="$emit('input', $event.target.value)"
      @click="onClick"
    >
      <option v-if="hasEmptyOption" :disabled="required" value="">
        {{ empty }}
      </option>
      <template v-for="group in groups" :key="group.label">
        <optgroup v-if="group.label" :label="group.label">
          <option
            v-for="option in group.options"
            :key="option.value"
            :disabled="option.disabled"
            :value="option.value"
          >
            {{ option.text }}
          </option>
        </optgroup>
        <option
          v-for="option in group.label ? [] : group.options"
          v-else
          :key="option.value"
          :disabled="option.disabled"
          :value="option.value"
        >
          {{ option.text }}
        </option>
      </template>
    </select>
    {{ label }}
  </span>
</template>

<script>
/**
 * Kirby's select input with a heading for each group of options
 */
export default {
  extends: "k-select-input",
  computed: {
    groups() {
      const groups = Map.groupBy(this.options, ({ group }) => group ?? "");

      return Array.from(groups, ([label, options]) => ({ label, options }));
    },
  },
};
</script>
