<script setup lang="ts">
/** A row of on/off switches (reminder offsets). */
defineProps<{ options: { key: string; label: string }[] }>();
const model = defineModel<Record<string, boolean>>({ required: true });
</script>

<template>
    <div
        class="grid gap-1.5"
        :style="{
            gridTemplateColumns: `repeat(${options.length}, minmax(0, 1fr))`,
        }"
    >
        <button
            v-for="option in options"
            :key="option.key"
            type="button"
            role="switch"
            :aria-checked="model[option.key]"
            class="min-h-12 rounded-field border px-2 py-1 text-[13px] leading-tight font-semibold"
            :class="
                model[option.key]
                    ? 'border-accent bg-accent text-white'
                    : 'border-line-strong bg-white text-muted'
            "
            @click="model = { ...model, [option.key]: !model[option.key] }"
        >
            {{ option.label }}
        </button>
    </div>
</template>
