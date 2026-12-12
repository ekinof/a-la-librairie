import type { BookType } from '@/types/book';

// The color of each book type, from the --cover-* and --spine-* variables of app.css.
// Orange and pink are free for new types. A book without a type is slate.
const COLORS: Record<BookType, string> = {
    essay: 'blue',
    manual: 'green',
    'science-fiction': 'violet',
    business: 'yellow',
    science: 'cyan',
    comic: 'red',
    history: 'sand',
};

export function bookColor(type: BookType | null): string {
    return type === null ? 'slate' : COLORS[type];
}
