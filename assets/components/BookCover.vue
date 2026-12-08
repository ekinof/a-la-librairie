<script setup lang="ts">
import { computed } from 'vue';
import { shorten } from '@/utils/format';

const props = defineProps<{ title: string; author: string; index: number }>();

// The cover and spine colors of the design, one pair after the other.
const COLORS: ReadonlyArray<readonly [string, string]> = [
    ['#5b9bff', '#2f6ad0'],
    ['#3bd16f', '#1f9a4b'],
    ['#b3a6ff', '#7e6ee0'],
    ['#f2b35a', '#c9852c'],
];

const colors = computed(() => COLORS[props.index % COLORS.length]);
// A long title gets a smaller size, so that it fits in five lines.
const titleSize = computed(() => {
    const length = props.title.length;
    if (length <= 14) {
        return 26;
    }
    if (length <= 24) {
        return 22;
    }

    return length <= 40 ? 19 : 16;
});
</script>

<template>
    <div
        class="cover"
        role="img"
        :aria-label="`${title}, ${author}`"
        :title="`${title}, ${author}`"
        :style="{ '--cover': colors[0], '--spine': colors[1] }"
    >
        <span class="cover__spine" aria-hidden="true"></span>
        <span class="cover__rule cover__rule--top" aria-hidden="true"></span>
        <span class="cover__dots" aria-hidden="true"><span></span><span></span><span></span></span>
        <span class="cover__title" :style="{ fontSize: `${titleSize}px` }" aria-hidden="true">{{ title }}</span>
        <span class="cover__author" aria-hidden="true">{{ shorten(author, 40) }}</span>
        <span class="cover__rule cover__rule--bottom" aria-hidden="true"></span>
    </div>
</template>
