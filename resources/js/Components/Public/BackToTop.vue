<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { ArrowUp } from 'lucide-vue-next';
import { useI18n } from '../../composables/useI18n';

const { t } = useI18n();
const visible = ref(false);

function onScroll() {
    visible.value = window.scrollY > 600;
}

function toTop() {
    window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
}

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});

onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));
</script>

<template>
    <button
        type="button"
        class="fixed bottom-5 right-5 z-40 inline-flex h-11 w-11 items-center justify-center rounded-full border border-line bg-panel/90 text-white shadow-[0_16px_40px_-20px_rgba(0,0,0,0.9)] backdrop-blur transition-all duration-300 hover:-translate-y-1 hover:border-accent/50 hover:text-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
        :class="visible ? 'translate-y-0 opacity-100' : 'pointer-events-none translate-y-3 opacity-0'"
        :aria-label="t('footer.backToTop')"
        @click="toTop"
    >
        <ArrowUp :size="18" />
    </button>
</template>
