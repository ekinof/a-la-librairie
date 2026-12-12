<script setup lang="ts">
import { computed } from 'vue';
import type { BookType } from '@/types/book';
import { bookColor } from '@/utils/bookColor';
import { shorten } from '@/utils/format';

const props = defineProps<{ title: string; author: string; type: BookType | null }>();

const color = computed(() => bookColor(props.type));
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
        :style="{ '--cover': `var(--cover-${color})`, '--spine': `var(--spine-${color})` }"
    >
        <span class="cover__spine" aria-hidden="true"></span>
        <span class="cover__rule cover__rule--top" aria-hidden="true"></span>
        <span class="cover__dots" aria-hidden="true"><span></span><span></span><span></span></span>
        <span class="cover__title" :style="{ fontSize: `${titleSize}px` }" aria-hidden="true">{{ title }}</span>
        <span class="cover__author" aria-hidden="true">{{ shorten(author, 40) }}</span>
        <span class="cover__rule cover__rule--bottom" aria-hidden="true"></span>
    </div>
</template>
