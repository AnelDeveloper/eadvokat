<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import Button from '@/components/ui/Button.vue';
import DateField from '@/components/ui/DateField.vue';
import TextField from '@/components/ui/TextField.vue';
import { bs } from '@/i18n/bs';
import { addDays } from '@/lib/format';

const props = defineProps<{
    matters: { id: number; caseNumber: string; title: string }[];
    matterId: number | null;
    today: string;
}>();

const t = bs.newReminder;
const form = useForm({
    text: '',
    remind_on: addDays(props.today, 1) as string | null,
    remind_at: '',
    detail: '',
    matter_id: props.matterId,
    back_to_matter: props.matterId !== null,
});

const quickDays = [
    { label: t.tomorrow, days: 1 },
    { label: t.inThreeDays, days: 3 },
    { label: t.inWeek, days: 7 },
];
</script>

<template>
    <Head :title="t.title" />
    <div class="px-4.5 pt-1.5 pb-6 lg:px-8">
        <Link
            :href="matterId ? `/predmeti/${matterId}` : '/podsjetnici'"
            class="inline-flex h-11 items-center text-[15px] font-medium text-ink no-underline"
            >‹ {{ t.back }}</Link
        >
        <h1 class="m-0 text-title font-semibold">{{ t.title }}</h1>
        <p class="mt-1 mb-0 text-[14px] text-muted">{{ t.intro }}</p>

        <form
            class="mt-3 grid max-w-[720px] gap-3 rounded-card border border-line bg-white px-3.5 py-4 shadow-card"
            @submit.prevent="form.post('/podsjetnici')"
        >
            <TextField
                v-model="form.text"
                :label="t.text"
                :placeholder="t.textPlaceholder"
                :error="form.errors.text"
            />
            <div class="grid gap-3 sm:grid-cols-2">
                <DateField
                    v-model="form.remind_on"
                    :label="t.date"
                    :error="form.errors.remind_on"
                />
                <TextField
                    v-model="form.remind_at"
                    :label="t.time"
                    type="time"
                    mono
                    :error="form.errors.remind_at"
                />
            </div>
            <div class="flex flex-wrap gap-1.5">
                <button
                    v-for="q in quickDays"
                    :key="q.days"
                    type="button"
                    class="min-h-9 rounded-full border border-line-strong bg-white px-3 text-[13px] font-medium text-ink hover:border-accent"
                    @click="form.remind_on = addDays(today, q.days)"
                >
                    {{ q.label }}
                </button>
            </div>
            <label class="block">
                <span class="text-field font-medium text-muted">{{
                    t.matter
                }}</span>
                <select
                    v-model="form.matter_id"
                    class="mt-1 box-border block min-h-11 w-full rounded-field border border-line-strong bg-white px-2.5 text-[15px] outline-none focus:border-accent focus:ring-3 focus:ring-accent/15"
                >
                    <option :value="null">{{ t.noMatter }}</option>
                    <option v-for="m in matters" :key="m.id" :value="m.id">
                        {{ m.caseNumber }} · {{ m.title }}
                    </option>
                </select>
                <span
                    v-if="form.errors.matter_id"
                    class="mt-1 block text-sub text-urgent-text"
                    >{{ form.errors.matter_id }}</span
                >
            </label>
            <TextField
                v-model="form.detail"
                :label="t.detail"
                :error="form.errors.detail"
            />
            <p class="m-0 text-sub text-muted">{{ t.emailNote }}</p>
            <Button type="submit" block :disabled="form.processing">{{
                t.submit
            }}</Button>
        </form>
    </div>
</template>
