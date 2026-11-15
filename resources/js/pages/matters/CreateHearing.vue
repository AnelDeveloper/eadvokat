<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import Button from '@/components/ui/Button.vue';
import DateField from '@/components/ui/DateField.vue';
import SectionLabel from '@/components/ui/SectionLabel.vue';
import TextField from '@/components/ui/TextField.vue';
import ToggleChips from '@/components/ui/ToggleChips.vue';
import { bs } from '@/i18n/bs';
import { addDays, formatDayMonth } from '@/lib/format';

const props = defineProps<{
    matter: { id: number; caseNumber: string; title: string; court: string };
    today: string;
}>();

const t = bs.newHearing;
const form = useForm({
    date: null as string | null,
    time: '09:00',
    location: '',
    venue: props.matter.court,
    description: '',
    remind_7_days: true,
    remind_3_days: true,
    remind_1_day: true,
});

const reminders = computed({
    get: () => ({
        remind_7_days: form.remind_7_days,
        remind_3_days: form.remind_3_days,
        remind_1_day: form.remind_1_day,
    }),
    set: (v: Record<string, boolean>) => {
        form.remind_7_days = v.remind_7_days;
        form.remind_3_days = v.remind_3_days;
        form.remind_1_day = v.remind_1_day;
    },
});

const reminderOptions = computed(() =>
    ([7, 3, 1] as const).map((days) => ({
        key: `remind_${days}_${days === 1 ? 'day' : 'days'}`,
        label: t.remindBefore(
            days,
            form.date ? formatDayMonth(addDays(form.date, -days)) : null,
        ),
    })),
);
</script>

<template>
    <Head :title="t.title" />
    <div class="px-4.5 pt-1.5 pb-6 lg:px-8">
        <Link
            :href="`/predmeti/${matter.id}`"
            class="inline-flex h-11 items-center text-[15px] font-medium text-ink no-underline"
            >‹ {{ matter.caseNumber }}</Link
        >
        <h1 class="m-0 text-title font-semibold">{{ t.title }}</h1>
        <div class="mt-1 text-[14px] text-muted">{{ matter.title }}</div>

        <form
            class="mt-3 grid max-w-[720px] gap-3 rounded-card border border-line bg-white px-3.5 py-4 shadow-card"
            @submit.prevent="form.post(`/predmeti/${matter.id}/rocista`)"
        >
            <div class="grid gap-3 sm:grid-cols-2">
                <DateField
                    v-model="form.date"
                    :label="t.date"
                    :error="form.errors.date"
                />
                <TextField
                    v-model="form.time"
                    :label="t.time"
                    type="time"
                    mono
                    :error="form.errors.time"
                />
            </div>
            <div class="grid gap-3 sm:grid-cols-[1fr_2fr]">
                <TextField
                    v-model="form.location"
                    :label="t.location"
                    :placeholder="t.locationPlaceholder"
                    :error="form.errors.location"
                />
                <TextField
                    v-model="form.venue"
                    :label="t.venue"
                    :error="form.errors.venue"
                />
            </div>
            <TextField
                v-model="form.description"
                :label="t.description"
                :placeholder="t.descriptionPlaceholder"
                :error="form.errors.description"
            />

            <div>
                <SectionLabel>{{ t.reminders }}</SectionLabel>
                <ToggleChips
                    v-model="reminders"
                    class="mt-1.5"
                    :options="reminderOptions"
                />
                <p class="mt-1.5 mb-0 text-sub text-muted">
                    {{ t.remindersNote }}
                </p>
            </div>

            <Button type="submit" block :disabled="form.processing">{{
                t.submit
            }}</Button>
        </form>
    </div>
</template>
