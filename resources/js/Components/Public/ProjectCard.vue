<script setup>
import { route } from 'ziggy-js';
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight } from 'lucide-vue-next';
import SkillLogo from './SkillLogo.vue';
import { useI18n } from '../../composables/useI18n';

const { t } = useI18n();

const props = defineProps({
    project: { type: Object, required: true },
    index: { type: Number, default: 0 },
});

const icons = {
    HTML: 'html5',
    CSS: 'css',
    JavaScript: 'javascript',
    'Vue.js': 'vuejs',
    Laravel: 'laravel',
    PHP: 'php',
};

const iconFor = (name) => icons[name] || '';
const stack = computed(() => (props.project.stack || '')
    .split(',')
    .map((item) => item.trim())
    .filter(Boolean));

const number = computed(() => String(props.index + 1).padStart(2, '0'));

const spanClass = computed(() => {
    const map = ['md:col-span-7', 'md:col-span-5', 'md:col-span-5', 'md:col-span-7', 'md:col-span-4', 'md:col-span-4', 'md:col-span-4'];
    return map[props.index % map.length];
});

const imageAspect = computed(() => (props.index % 3 === 0 ? 'aspect-[16/10]' : 'aspect-[4/3]'));
</script>

<template>
    <Link
        :href="route('work.show', project.slug)"
        class="group relative flex flex-col overflow-hidden rounded-[1.5rem] border border-line bg-panel/80 transition-all duration-500 hover:-translate-y-1.5 hover:border-accent/35 hover:shadow-[0_30px_80px_-40px_rgba(181,255,60,0.45)]"
        :class="spanClass"
    >
        <div class="relative overflow-hidden border-b border-line/70" :class="imageAspect">
            <img
                :src="project.thumbnail_url"
                :alt="`${project.title} — ${t('work.placeholderArtwork')}`"
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover transition-transform duration-[1.1s] ease-out group-hover:scale-[1.05]"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-ink/80 via-ink/10 to-transparent opacity-80" />
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-accent/80 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100" />

            <div class="absolute left-5 top-5 flex items-center gap-2">
                <span class="rounded-full border border-white/10 bg-ink/65 px-3 py-1 text-[9px] font-semibold uppercase tracking-[0.14em] text-white/80 backdrop-blur">
                    {{ number }}
                </span>
                <span
                    v-if="project.featured"
                    class="rounded-full border border-accent/30 bg-accent/10 px-3 py-1 text-[9px] font-semibold uppercase tracking-[0.14em] text-accent backdrop-blur"
                >
                    {{ t('home.featured') }}
                </span>
            </div>

            <div class="absolute right-5 top-5 flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-ink/55 text-white/80 backdrop-blur transition-all duration-500 group-hover:border-accent group-hover:bg-accent group-hover:text-ink">
                <ArrowUpRight :size="18" class="transition-transform duration-500 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
            </div>

            <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 p-5 md:p-6">
                <div class="flex flex-wrap gap-2">
                    <span
                        v-for="item in stack.slice(0, 4)"
                        :key="item"
                        class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-ink/55 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.1em] text-white/75 backdrop-blur"
                    >
                        <SkillLogo v-if="iconFor(item)" :icon="iconFor(item)" class="h-3 w-3" />
                        {{ item }}
                    </span>
                </div>
            </div>
        </div>

        <div class="flex flex-1 flex-col p-6 md:p-7">
            <div class="flex items-center gap-3 text-[10px] font-semibold uppercase tracking-[0.18em]">
                <span class="text-accent">{{ project.category?.name }}</span>
                <span class="h-px w-6 bg-white/15" />
                <span class="text-muted">{{ project.year }}</span>
            </div>

            <h3 class="mt-4 font-display text-2xl font-semibold tracking-tight text-white md:text-[2rem] md:leading-[1.05]">
                {{ project.title }}
            </h3>

            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-muted line-clamp-2">
                {{ project.description }}
            </p>

            <div class="mt-6 flex items-center justify-between gap-4 border-t border-line/70 pt-4">
                <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-muted transition-colors duration-300 group-hover:text-white/80">
                    {{ t('home.viewProject') }}
                </span>
                <span class="flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-accent">
                    {{ t('work.visitProject') }}
                    <ArrowUpRight :size="14" class="transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
                </span>
            </div>
        </div>
    </Link>
</template>
