<script setup>
import { onMounted, ref } from 'vue';

// v-model binding for the input value
const model = defineModel({
    type: String,
    required: true,
});

// Allow consumer to control the input type (text, password, email, etc.)
const props = defineProps({
    type: {
        type: String,
        default: 'text',
    },
});

const input = ref(null);

onMounted(() => {
    if (input.value && input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value && input.value.focus() });
</script>

<template>
    <input
        :type="props.type"
        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        v-model="model"
        ref="input"
    />
</template>
