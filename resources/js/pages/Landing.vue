<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import BriefingCard from '@/components/today/BriefingCard.vue';
import QuickActions from '@/components/today/QuickActions.vue';
import TodayHeader from '@/components/today/TodayHeader.vue';
import Button from '@/components/ui/Button.vue';
import Logo from '@/components/ui/Logo.vue';
import PhoneFrame from '@/components/ui/PhoneFrame.vue';
import PhoneStatusBar from '@/components/ui/PhoneStatusBar.vue';
import StatusChip from '@/components/ui/StatusChip.vue';
import TabBar from '@/components/ui/TabBar.vue';
import type { TabItem } from '@/components/ui/TabBar.vue';
import { landingExample } from '@/data/landingExample';
import { bs } from '@/i18n/bs';
import { login, today } from '@/routes';

const props = defineProps<{ siteUrl?: string }>();

const t = bs.landing;
const page = usePage();

// Absolute addresses for search engines and link previews.
const site = props.siteUrl ?? '';
const canonical = `${site}/`;
const ogImage = `${site}/brand/og-image.png`;
const fullTitle = `${t.metaTitle} · ${bs.appName}`;
const signedIn = computed(() => page.props.auth.user !== null);

// The landing page can be exported as a static site (Vercel); then the app
// links point to the app's own origin.
const appOrigin = (import.meta.env.VITE_APP_ORIGIN as string | undefined) ?? '';
const registerHref = `${appOrigin}/registracija`;

const tabs: TabItem[] = [
    { key: 'today', label: bs.tabs.today, href: '', active: true },
    { key: 'matters', label: bs.tabs.matters, href: '', active: false },
    { key: 'calendar', label: bs.tabs.calendar, href: '', active: false },
    { key: 'mail', label: bs.tabs.mail, href: '', active: false },
];

const rowTone = {
    recorded: 'text-muted',
    proposed: 'text-proposed-text',
    confirmed: 'text-confirmed-text',
} as const;

const gutter = 'px-[clamp(20px,4vw,56px)]';
const sectionY = 'py-[clamp(40px,6vw,88px)]';
const kicker = 'font-mono text-[13px] tracking-kicker uppercase text-muted';
const h2 =
    'm-0 font-serif text-section font-medium tracking-[-.015em] text-balance';
</script>

<template>
    <Head :title="t.metaTitle">
        <meta
            head-key="description"
            name="description"
            :content="t.metaDescription"
        />
        <meta name="robots" content="index, follow, max-image-preview:large" />
        <link rel="canonical" :href="canonical" />
        <meta property="og:type" content="website" />
        <meta property="og:site_name" :content="bs.appName" />
        <meta property="og:locale" content="bs_BA" />
        <meta property="og:url" :content="canonical" />
        <meta property="og:title" :content="fullTitle" />
        <meta property="og:description" :content="t.metaDescription" />
        <meta property="og:image" :content="ogImage" />
        <meta property="og:image:width" content="1200" />
        <meta property="og:image:height" content="630" />
        <meta property="og:image:alt" :content="t.ogImageAlt" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="fullTitle" />
        <meta name="twitter:description" :content="t.metaDescription" />
        <meta name="twitter:image" :content="ogImage" />
    </Head>

    <div class="min-h-screen bg-app text-[16px] leading-[1.5] text-ink">
        <header class="border-b border-line bg-white py-3" :class="gutter">
            <div class="flex items-center justify-between gap-x-6 gap-y-2">
                <a
                    href="/"
                    class="flex min-h-11 items-center"
                    :aria-label="bs.appName"
                    ><Logo :height="32"
                /></a>
                <div class="flex items-center gap-x-[22px] text-[15px]">
                    <nav
                        class="hidden items-center gap-x-[22px] md:flex"
                        :aria-label="t.nav.sections"
                    >
                        <a href="#tok" class="no-underline">{{ t.nav.flow }}</a>
                        <a href="#nadzor" class="no-underline">{{
                            t.nav.oversight
                        }}</a>
                        <a href="#pilot" class="no-underline">{{
                            t.nav.pilot
                        }}</a>
                        <a href="#cijene" class="no-underline">{{
                            t.nav.pricing
                        }}</a>
                    </nav>
                    <a
                        v-if="appOrigin"
                        :href="`${appOrigin}/login`"
                        class="inline-flex min-h-11 items-center no-underline"
                        >{{ t.nav.login }}</a
                    >
                    <Link
                        v-else
                        :href="signedIn ? today() : login()"
                        class="inline-flex min-h-11 items-center no-underline"
                        >{{ signedIn ? t.nav.openApp : t.nav.login }}</Link
                    >
                    <span class="hidden sm:block">
                        <Button :href="registerHref" anchor size="nav">{{
                            t.nav.cta
                        }}</Button>
                    </span>
                </div>
            </div>
            <nav
                class="-mb-1 flex gap-x-5 overflow-x-auto text-[15px] whitespace-nowrap md:hidden"
                :aria-label="t.nav.sections"
            >
                <a
                    href="#tok"
                    class="inline-flex min-h-11 items-center no-underline"
                    >{{ t.nav.flow }}</a
                >
                <a
                    href="#nadzor"
                    class="inline-flex min-h-11 items-center no-underline"
                    >{{ t.nav.oversight }}</a
                >
                <a
                    href="#pilot"
                    class="inline-flex min-h-11 items-center no-underline"
                    >{{ t.nav.pilot }}</a
                >
                <a
                    href="#cijene"
                    class="inline-flex min-h-11 items-center no-underline"
                    >{{ t.nav.pricing }}</a
                >
            </nav>
        </header>

        <main
            class="flex flex-wrap items-start justify-center gap-x-[clamp(32px,6vw,96px)] gap-y-10 py-[clamp(24px,4vw,56px)]"
            :class="gutter"
        >
            <div
                class="order-1 max-w-[660px] flex-[1_1_420px] pt-[clamp(0px,3vw,48px)]"
            >
                <div :class="kicker">{{ t.hero.kicker }}</div>
                <h1
                    class="mt-4 mb-0 font-serif text-display font-medium tracking-[-.02em] text-balance"
                >
                    {{ t.hero.title }}
                </h1>
                <p
                    class="mt-6 mb-0 max-w-[560px] text-lead text-pretty text-body"
                >
                    {{ t.hero.lead }}
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-x-5 gap-y-3.5">
                    <Button :href="registerHref" anchor size="hero">{{
                        t.hero.cta
                    }}</Button>
                    <Button
                        href="#cijene"
                        anchor
                        size="hero"
                        variant="outline"
                        >{{ t.hero.pricing }}</Button
                    >
                    <span class="basis-full text-[14px] text-muted">{{
                        t.hero.ctaNote
                    }}</span>
                </div>
                <div class="mt-11 max-w-[560px] border-t border-line">
                    <div
                        class="flex justify-between gap-3 border-b border-line py-2 font-mono text-sub text-muted"
                    >
                        <span>{{ t.hero.tableCase }}</span
                        ><span>{{ t.hero.tableFictional }}</span>
                    </div>
                    <div
                        v-for="row in t.hero.rows"
                        :key="row.time"
                        class="grid grid-cols-[54px_minmax(0,1fr)_auto] items-baseline gap-3 border-b border-line py-2.5 text-[15px]"
                    >
                        <span class="font-mono text-[13px]">{{
                            row.time
                        }}</span>
                        <span>{{ row.text }}</span>
                        <span
                            class="text-[12px] font-semibold"
                            :class="rowTone[row.tone]"
                            >{{ row.tag }}</span
                        >
                    </div>
                </div>
            </div>

            <figure
                class="order-2 m-0 flex-none text-ink"
                role="img"
                :aria-label="t.phoneLabel"
            >
                <PhoneFrame aria-hidden="true">
                    <PhoneStatusBar :clock="landingExample.clock" />
                    <div
                        class="min-h-0 flex-1 overflow-hidden px-4.5 pt-1.5 pb-4.5"
                    >
                        <TodayHeader :date="landingExample.date" as="div" />
                        <BriefingCard
                            class="mt-3.5"
                            :lawyer="landingExample.lawyer"
                            :groups="landingExample.groups"
                            :interactive="false"
                        />
                    </div>
                    <QuickActions :interactive="false" />
                    <TabBar :items="tabs" :interactive="false" />
                </PhoneFrame>
            </figure>
        </main>

        <section
            id="tok"
            class="scroll-mt-2 border-t border-line bg-white"
            :class="[gutter, sectionY]"
        >
            <div class="mx-auto max-w-[1280px]">
                <div :class="kicker">{{ t.flow.kicker }}</div>
                <h2 class="mt-2.5 max-w-[820px]" :class="h2">
                    {{ t.flow.title }}
                </h2>
                <div
                    class="mt-9 grid border-t border-line sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div
                        v-for="(step, i) in t.flow.steps"
                        :key="step.title"
                        class="border-b border-line pt-4 pb-[22px]"
                        :class="
                            i === t.flow.steps.length - 1 ? 'pr-0' : 'pr-[18px]'
                        "
                    >
                        <div class="font-mono text-[13px] text-muted">
                            {{ step.meta }}
                        </div>
                        <div class="mt-2.5 text-[20px] font-semibold">
                            {{ step.title }}
                        </div>
                        <p
                            class="mt-1.5 mb-3 text-[15px] leading-[1.45] text-body"
                        >
                            <span
                                v-if="'quote' in step"
                                class="font-serif italic"
                                >{{ step.quote }}</span
                            >
                            {{ step.text }}
                        </p>
                        <template
                            v-for="(chip, c) in step.chips"
                            :key="chip.label"
                        >
                            <StatusChip
                                :status="chip.status"
                                :label="chip.label"
                                size="md"
                            />{{ c < step.chips.length - 1 ? ' ' : '' }}
                        </template>
                    </div>
                </div>
            </div>
        </section>

        <section :class="[gutter, sectionY]">
            <div
                class="mx-auto flex max-w-[1280px] flex-wrap gap-x-[clamp(32px,6vw,96px)] gap-y-7"
            >
                <h2 class="flex-[1_1_300px]" :class="h2">
                    {{ t.benefits.title }}
                </h2>
                <div class="flex-[2_1_460px] border-t border-line">
                    <div
                        v-for="item in t.benefits.items"
                        :key="item.title"
                        class="grid gap-x-7 gap-y-2 border-b border-line py-[18px] sm:grid-cols-[minmax(0,1fr)_minmax(0,1.6fr)]"
                    >
                        <div class="text-[20px] font-semibold">
                            {{ item.title }}
                        </div>
                        <p class="m-0 text-[17px] leading-[1.5] text-body">
                            {{ item.text }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section
            id="nadzor"
            class="scroll-mt-2 bg-gradient-to-br from-ink to-[#1d4f86] text-white"
            :class="[gutter, sectionY]"
        >
            <div class="mx-auto max-w-[1280px]">
                <div
                    class="font-mono text-[13px] tracking-kicker text-line-strong uppercase"
                >
                    {{ t.oversight.kicker }}
                </div>
                <h2 class="mt-2.5 max-w-[860px]" :class="h2">
                    {{ t.oversight.title }}
                </h2>
                <p
                    class="mt-4 mb-0 max-w-[760px] text-[18px] leading-[1.5] text-line"
                >
                    {{ t.oversight.lead }}
                </p>
                <div class="mt-[30px] border-t border-white/25">
                    <div
                        v-for="item in t.oversight.items"
                        :key="item.question"
                        class="grid gap-x-8 gap-y-2 border-b border-white/15 py-[18px] md:grid-cols-[minmax(0,1fr)_minmax(0,1.6fr)]"
                    >
                        <div class="text-[20px] font-semibold">
                            {{ item.question }}
                        </div>
                        <p class="m-0 text-[16px] leading-[1.5] text-line">
                            {{ item.answer }}
                        </p>
                    </div>
                </div>
                <p
                    class="mt-[22px] mb-0 max-w-[760px] text-[17px] leading-[1.5] text-white"
                >
                    {{ t.oversight.closing }}
                </p>
            </div>
        </section>

        <section
            id="pilot"
            class="scroll-mt-2 bg-white"
            :class="[gutter, sectionY]"
        >
            <div
                class="mx-auto flex max-w-[1280px] flex-wrap gap-x-[clamp(32px,6vw,96px)] gap-y-7"
            >
                <div class="flex-[1_1_320px]">
                    <div :class="kicker">{{ t.pilot.kicker }}</div>
                    <h2 class="mt-2.5" :class="h2">{{ t.pilot.title }}</h2>
                    <p class="mt-4 mb-0 text-[17px] leading-[1.5] text-body">
                        {{ t.pilot.lead }}
                    </p>
                </div>
                <div class="flex-[2_1_460px] border-t border-line">
                    <div
                        v-for="week in t.pilot.weeks"
                        :key="week.when"
                        class="grid gap-x-6 gap-y-1 border-b border-line py-4 sm:grid-cols-[130px_minmax(0,1fr)]"
                    >
                        <div class="font-mono text-[14px]">{{ week.when }}</div>
                        <p class="m-0 text-[17px] leading-[1.5]">
                            {{ week.text }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="cijene" class="scroll-mt-2" :class="[gutter, sectionY]">
            <div class="mx-auto max-w-[1080px]">
                <div class="text-center">
                    <div :class="kicker">{{ t.pricing.kicker }}</div>
                    <h2 class="mt-2.5" :class="h2">{{ t.pricing.title }}</h2>
                    <p class="mt-3 mb-0 text-[17px] text-body">
                        {{ t.pricing.lead }}
                    </p>
                </div>
                <div
                    class="mt-10 grid items-start gap-6 md:grid-cols-[minmax(0,1.25fr)_minmax(0,1fr)]"
                >
                    <div
                        class="rounded-[20px] border border-line bg-white p-[clamp(22px,3vw,36px)] shadow-card ring-1 ring-accent/10"
                    >
                        <div class="flex items-center justify-between gap-4">
                            <span
                                class="font-serif text-[26px] font-semibold"
                                >{{ t.pricing.plan }}</span
                            >
                            <span
                                class="rounded-full bg-accent-bg px-3 py-1 text-[13px] font-semibold text-accent-text"
                                >{{ t.pricing.badge }}</span
                            >
                        </div>
                        <p class="mt-4 mb-0 flex items-baseline gap-2">
                            <span
                                class="text-[clamp(40px,5vw,56px)] leading-none font-semibold tracking-[-0.02em]"
                                >{{ t.pricing.price }}</span
                            >
                            <span class="text-[17px] text-muted">{{
                                t.pricing.period
                            }}</span>
                        </p>
                        <Button
                            :href="registerHref"
                            anchor
                            size="cta"
                            block
                            class="mt-6"
                            >{{ t.pricing.cta }}</Button
                        >
                        <h3
                            class="mt-8 mb-3 text-[13px] font-semibold tracking-label text-muted uppercase"
                        >
                            {{ t.pricing.includedTitle }}
                        </h3>
                        <ul class="m-0 grid list-none gap-2.5 p-0">
                            <li
                                v-for="item in t.pricing.included"
                                :key="item"
                                class="flex items-start gap-3 text-[16px] leading-[1.45]"
                            >
                                <span
                                    class="mt-px grid size-[22px] flex-none place-items-center rounded-full bg-accent-bg text-accent"
                                    ><svg
                                        viewBox="0 0 24 24"
                                        width="14"
                                        height="14"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="3"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M5 12.5l4.5 4.5L19 7.5" /></svg
                                ></span>
                                {{ item }}
                            </li>
                        </ul>
                    </div>
                    <div
                        class="rounded-[20px] border border-line bg-app/60 p-[clamp(22px,3vw,32px)]"
                    >
                        <h3 class="m-0 text-[18px] font-semibold">
                            {{ t.pricing.notTitle }}
                        </h3>
                        <ul class="mt-4 mb-0 grid list-none gap-3 p-0">
                            <li
                                v-for="item in t.pricing.not"
                                :key="item"
                                class="flex items-start gap-3 text-[15.5px] leading-[1.5] text-body"
                            >
                                <span
                                    class="mt-[3px] grid size-[20px] flex-none place-items-center rounded-full bg-white text-muted ring-1 ring-line"
                                    ><svg
                                        viewBox="0 0 24 24"
                                        width="11"
                                        height="11"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="3"
                                        stroke-linecap="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M7 7l10 10M17 7L7 17" /></svg
                                ></span>
                                {{ item }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section
            class="border-t border-line py-[clamp(32px,4vw,56px)]"
            :class="gutter"
        >
            <div
                class="mx-auto flex max-w-[1280px] flex-wrap items-baseline gap-x-[clamp(32px,6vw,96px)] gap-y-3"
            >
                <h2
                    class="m-0 flex-[1_1_220px] font-serif text-[28px] leading-[1.15] font-medium"
                >
                    {{ t.later.title }}
                </h2>
                <p
                    class="m-0 flex-[3_1_460px] text-[17px] leading-[1.6] text-body"
                >
                    {{ t.later.text }}
                </p>
            </div>
        </section>

        <footer
            class="border-t border-line bg-white pt-[26px] pb-10"
            :class="gutter"
        >
            <div
                class="mx-auto flex max-w-[1280px] flex-wrap items-center justify-between gap-x-8 gap-y-4"
            >
                <p
                    class="m-0 max-w-[760px] text-[14px] leading-[1.5] text-muted"
                >
                    {{ t.footer.text }}
                </p>
                <Button :href="registerHref" anchor size="cta">{{
                    t.footer.cta
                }}</Button>
            </div>
        </footer>
    </div>
</template>
