<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import Button from '@/components/ui/Button.vue';
import { bs } from '@/i18n/bs';
import { logout } from '@/routes';

defineProps<{ email: string | null; status?: string }>();

const t = bs.verify;
const form = useForm({});
</script>

<template>
    <Head :title="t.title" />
    <div class="rounded-card border border-line bg-white px-5 py-6 shadow-card">
        <h1 class="m-0 text-title font-semibold">{{ t.title }}</h1>
        <p class="mt-2 mb-0 text-[15px] leading-[1.5] text-body">
            {{ t.text }}
            <strong v-if="email" class="font-semibold break-all text-ink">{{
                email
            }}</strong>
        </p>
        <p class="mt-2 mb-0 text-[14px] leading-[1.45] text-muted">
            {{ t.hint }}
        </p>

        <p
            v-if="status === 'verification-link-sent'"
            class="mt-3 mb-0 text-[14px] font-medium text-confirmed-text"
            role="status"
        >
            ✓ {{ t.sent }}
        </p>

        <form
            class="mt-5"
            @submit.prevent="form.post('/potvrda-emaila/posalji')"
        >
            <Button type="submit" block :disabled="form.processing">{{
                t.resend
            }}</Button>
        </form>

        <div
            class="mt-3 flex flex-wrap items-center justify-between gap-x-4 text-[14px]"
        >
            <Link
                href="/postavke"
                class="inline-flex min-h-11 items-center font-medium text-ink underline"
                >{{ t.wrongEmail }}</Link
            >
            <Link
                :href="logout()"
                as="button"
                class="inline-flex min-h-11 items-center font-medium text-muted underline"
                >{{ t.logout }}</Link
            >
        </div>
    </div>
</template>
