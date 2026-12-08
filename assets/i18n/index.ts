import { createI18n } from 'vue-i18n';
import fr from './fr';

type MessageSchema = typeof fr;

// Types the keys of $t() and t() with the French messages.
declare module 'vue-i18n' {
    // eslint-disable-next-line @typescript-eslint/no-empty-object-type
    export interface DefineLocaleMessage extends MessageSchema {}
}

export const i18n = createI18n<[MessageSchema], 'fr', false>({
    legacy: false,
    locale: 'fr',
    messages: { fr },
});
