import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import BookCover from '@/components/BookCover.vue';

describe('BookCover', () => {
    it('takes the colors of the book type', () => {
        const wrapper = mount(BookCover, { props: { title: 'Building Microservices', author: 'Sam Newman', type: 'manual' } });

        const style = wrapper.get('.cover').attributes('style');
        expect(style).toContain('--cover: var(--cover-green)');
        expect(style).toContain('--spine: var(--spine-green)');
    });

    it('is slate when the book has no type', () => {
        const wrapper = mount(BookCover, { props: { title: 'Les Furtifs', author: 'Alain Damasio', type: null } });

        expect(wrapper.get('.cover').attributes('style')).toContain('--cover: var(--cover-slate)');
    });
});
