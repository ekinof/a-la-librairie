import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import { ref } from 'vue';
import BookFilters from '@/components/BookFilters.vue';
import { i18n } from '@/i18n';
import type { BookFilters as AvailableFilters, BookTag, BookType } from '@/types/book';

function mountFilters(available: AvailableFilters | null = null) {
    const type = ref<BookType | null>(null);
    const tags = ref<BookTag[]>([]);
    const wrapper = mount(BookFilters, {
        props: {
            available,
            type: type.value,
            tags: tags.value,
            'onUpdate:type': (value: BookType | null) => {
                type.value = value;
                void wrapper.setProps({ type: value });
            },
            'onUpdate:tags': (value: BookTag[]) => {
                tags.value = value;
                void wrapper.setProps({ tags: value });
            },
        },
        global: { plugins: [i18n] },
    });

    return { wrapper, type, tags };
}

function button(wrapper: ReturnType<typeof mountFilters>['wrapper'], text: string) {
    const found = wrapper.findAll('button').find((item) => item.text() === text);
    if (!found) {
        throw new Error(`No button "${text}"`);
    }

    return found;
}

describe('BookFilters', () => {
    it('selects one type at most', async () => {
        const { wrapper, type } = mountFilters();

        await button(wrapper, 'Essai').trigger('click');
        expect(type.value).toBe('essay');

        await button(wrapper, 'Manuel').trigger('click');
        expect(type.value).toBe('manual');
        expect(button(wrapper, 'Essai').attributes('aria-pressed')).toBe('false');
        expect(button(wrapper, 'Manuel').attributes('aria-pressed')).toBe('true');

        await button(wrapper, 'Manuel').trigger('click');
        expect(type.value).toBeNull();
    });

    it('adds up the tags, and removes a tag clicked again', async () => {
        const { wrapper, tags } = mountFilters();

        await button(wrapper, '#espace').trigger('click');
        await button(wrapper, '#ressources').trigger('click');
        expect(tags.value).toEqual(['space', 'resources']);

        await button(wrapper, '#espace').trigger('click');
        expect(tags.value).toEqual(['resources']);
    });

    it('disables the types and the tags that match no book, but not the selected ones', async () => {
        const { wrapper } = mountFilters({ types: ['essay'], tags: ['ecology'] });

        expect(button(wrapper, 'Essai').attributes('disabled')).toBeUndefined();
        expect(button(wrapper, 'Manuel').attributes('disabled')).toBeDefined();
        expect(button(wrapper, '#écologie').attributes('disabled')).toBeUndefined();
        expect(button(wrapper, '#espace').attributes('disabled')).toBeDefined();

        await wrapper.setProps({ type: 'manual', tags: ['space'] });

        expect(button(wrapper, 'Manuel').attributes('disabled')).toBeUndefined();
        expect(button(wrapper, '#espace').attributes('disabled')).toBeUndefined();
    });

    it('clears the type and the tags', async () => {
        const { wrapper, type, tags } = mountFilters();
        expect(wrapper.find('.filters__clear').exists()).toBe(false);

        await button(wrapper, 'Essai').trigger('click');
        await button(wrapper, '#écologie').trigger('click');
        await wrapper.get('.filters__clear').trigger('click');

        expect(type.value).toBeNull();
        expect(tags.value).toEqual([]);
    });
});
