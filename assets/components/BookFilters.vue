<script setup lang="ts">
import { computed, useId } from 'vue';
import { useI18n } from 'vue-i18n';
import { BOOK_TAGS, BOOK_TYPES, type BookFilters, type BookTag, type BookType } from '@/types/book';
import { bookColor } from '@/utils/bookColor';

// One type at most: choosing the selected type again removes it. The tags add up.
const type = defineModel<BookType | null>('type', { required: true });
const tags = defineModel<BookTag[]>('tags', { required: true });
// The types and tags that still match a book. Null while they are unknown: then nothing is disabled.
const props = defineProps<{ available: BookFilters | null }>();

const { t } = useI18n();
const id = useId();

const sortedTags = computed(() =>
    [...BOOK_TAGS].sort((a, b) => t(`books.tags.${a}`).localeCompare(t(`books.tags.${b}`), 'fr')),
);
const active = computed(() => type.value !== null || tags.value.length > 0);

// A selected filter stays enabled, so that it can be removed.
function typeDisabled(value: BookType): boolean {
    return props.available !== null && type.value !== value && !props.available.types.includes(value);
}

function tagDisabled(value: BookTag): boolean {
    return props.available !== null && !tags.value.includes(value) && !props.available.tags.includes(value);
}

function toggleType(value: BookType): void {
    type.value = type.value === value ? null : value;
}

function toggleTag(value: BookTag): void {
    tags.value = tags.value.includes(value) ? tags.value.filter((tag) => tag !== value) : [...tags.value, value];
}

function clear(): void {
    type.value = null;
    tags.value = [];
}
</script>

<template>
    <section class="filters" :aria-label="t('books.filters.label')">
        <div class="filters__group" role="group" :aria-labelledby="`${id}-type`">
            <h2 :id="`${id}-type`" class="filters__label">
                {{ t('books.filters.type') }} <span class="filters__hint">{{ t('books.filters.typeHint') }}</span>
            </h2>
            <ul class="filters__chips">
                <li v-for="value in BOOK_TYPES" :key="value">
                    <button
                        type="button"
                        class="chip chip--type"
                        :aria-pressed="type === value"
                        :disabled="typeDisabled(value)"
                        :style="{ '--chip': `var(--cover-${bookColor(value)})` }"
                        @click="toggleType(value)"
                    >
                        <span class="chip__swatch" aria-hidden="true"></span>{{ t(`books.types.${value}`) }}
                    </button>
                </li>
            </ul>
        </div>

        <div class="filters__group" role="group" :aria-labelledby="`${id}-tags`">
            <h2 :id="`${id}-tags`" class="filters__label">
                {{ t('books.filters.tags') }} <span class="filters__hint">{{ t('books.filters.tagsHint') }}</span>
            </h2>
            <ul class="filters__chips">
                <li v-for="value in sortedTags" :key="value">
                    <button
                        type="button"
                        class="chip"
                        :aria-pressed="tags.includes(value)"
                        :disabled="tagDisabled(value)"
                        @click="toggleTag(value)"
                    >
                        #{{ t(`books.tags.${value}`) }}
                    </button>
                </li>
            </ul>
        </div>

        <button v-if="active" type="button" class="filters__clear" @click="clear">{{ t('books.filters.clear') }}</button>
    </section>
</template>
