<template>
  <k-field
    v-bind="$props"
    :class="['k-locale-field', 'k-select-field', $attrs.class]"
    :input="id"
    :style="$attrs.style"
  >
    <k-input v-bind="$props" type="select">
      <k-locale-input
        v-bind="$props"
        ref="input"
        :options="$helper.field.options(options, value)"
        @input="$emit('input', $event)"
      />
    </k-input>
  </k-field>
</template>

<script>
export default {
  extends: "k-select-field",
};
</script>
