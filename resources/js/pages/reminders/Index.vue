<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import Button from '@/components/ui/Button.vue';
import Icon from '@/components/ui/Icon.vue';
import SectionLabel from '@/components/ui/SectionLabel.vue';
import { bs } from '@/i18n/bs';

type Row = {
    id: number;
    date: string;
    dateLabel: string;
    weekday: string;
    isToday: boolean;
    time: string | null;
    text: string;
    detail: string | null;
    kind: string;
    manual: boolean;
    checked: boolean;
    matter: { id: number; caseNumber: string; title: string } | null;
};

const props = defineProps<{ reminders: Row[]; today: string }>();
const t = bs.remindersPage;

const groups = computed(() => {
    const map = new Map<string, Row[]>();

    for (const r of props.reminders) {
        map.set(r.date, [...(map.get(r.date) ?? []), r]);
    }

    return [...map.entries()].map(([date, rows]) => ({ date, rows }));
});

function toggle(row: Row): void {
    router.post(
        `/podsjetnici/${row.id}/provjereno`,
        {},
        { preserveScroll: true },
    );
}

function remove(row: Row): void {
    if (window.confirm(t.confirmDelete(row.text))) {
        router.delete(`/podsjetnici/${row.id}`, { preserveScroll: true });
    }
}
</script>

<template>
    <Head :title="t.title" />
    <div class="px-4.5 pt-4 pb-8 lg:px-8 lg:pt-8">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="m-0 text-title font-semibold">{{ t.title }}</h1>
                <p class="mt-1 mb-0 max-w-[560px] text-[14px] text-muted">
                    {{ t.intro }}
                </p>
            </div>
            <Button href="/podsjetnici/novi" size="sm">
                <Icon name="plus" :size="18" />
                {{ t.add }}
            </Button>
        </div>

        <p
            v-if="reminders.length === 0"
            class="mt-6 rounded-card border border-dashed border-line-strong bg-white px-4 py-6 text-center text-[15px] text-muted"
        >
            {{ t.empty }}
        </p>

        <section v-for="g in groups" :key="g.date" class="mt-5 max-w-[760px]">
            <SectionLabel>
                {{ g.rows[0].isToday ? t.today : g.rows[0].weekday }} ·
                {{ g.rows[0].dateLabel }}
            </SectionLabel>
            <ul
                class="mt-1.5 mb-0 list-none divide-y divide-line rounded-card border border-line bg-white p-0 shadow-card"
            >
                <li
                    v-for="r in g.rows"
                    :key="r.id"
                    class="flex items-start gap-3 px-3.5 py-3"
                >
                    <button
                        v-if="r.isToday"
                        type="button"
                        role="checkbox"
                        :aria-checked="r.checked"
                        :aria-label="t.check"
                        class="mt-0.5 grid size-6 flex-none place-items-center rounded-checkbox border-2 text-[15px] text-white"
                        :class="
                            r.checked
                                ? 'border-confirmed bg-confirmed'
                                : 'border-faint bg-white'
                        "
                        @click="toggle(r)"
                    >
                        {{ r.checked ? '✓' : '' }}
                    </button>
                    <span
                        v-else
                        class="mt-0.5 grid size-6 flex-none place-items-center text-nav-reminders"
                        aria-hidden="true"
                        ><Icon name="bell" :size="18"
                    /></span>
                    <div class="min-w-0 flex-1">
                        <div
                            class="text-[15px] font-medium"
                            :class="
                                r.checked
                                    ? 'text-muted line-through'
                                    : 'text-ink'
                            "
                        >
                            <span
                                v-if="r.time"
                                class="mr-1.5 font-mono text-[14px] text-muted"
                                >{{ r.time }}</span
                            >{{ r.text }}
                        </div>
                        <div
                            v-if="r.detail || r.matter"
                            class="mt-0.5 text-[13.5px] leading-[1.4] text-muted"
                        >
                            <Link
                                v-if="
                                    r.matter &&
                                    !r.text.includes(r.matter.caseNumber)
                                "
                                :href="`/predmeti/${r.matter.id}`"
                                class="font-mono text-ink underline"
                                >{{ r.matter.caseNumber }}</Link
                            ><span
                                v-if="
                                    r.matter &&
                                    !r.text.includes(r.matter.caseNumber) &&
                                    r.detail
                                "
                            >
                                · </span
                            >{{ r.detail }}
                        </div>
                        <div
                            v-if="!r.manual"
                            class="mt-0.5 text-[12.5px] text-faint"
                        >
                            {{ t.automatic }}
                        </div>
                    </div>
                    <button
                        v-if="r.manual"
                        type="button"
                        class="grid size-11 flex-none place-items-center rounded-field text-muted hover:bg-urgent-bg hover:text-urgent-text"
                        :aria-label="t.delete"
                        @click="remove(r)"
                    >
                        <Icon name="trash" :size="18" />
                    </button>
                </li>
            </ul>
        </section>
    </div>
</template>
