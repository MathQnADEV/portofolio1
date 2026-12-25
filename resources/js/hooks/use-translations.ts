import { usePage } from '@inertiajs/react';
import type { Translations } from '@/types';

/**
 * Mengambil teks dari `lang/{bahasa}/site.php`, misalnya `t('home.title')`, dan
 * mengisi angkanya: `t('cards.position', { current: 1, total: 3 })`.
 *
 * Kuncinya harus ditulis langsung di dalam tanda kutip, karena LocaleTest
 * mencarinya di kode untuk memastikan teksnya ada.
 */
export function useTranslations(): (
    key: string,
    values?: Record<string, number>,
) => string {
    const { translations } = usePage<{ translations: Translations }>().props;

    return (key, values = {}) => {
        const text = key
            .split('.')
            .reduce<string | Translations | undefined>(
                (group, part) =>
                    typeof group === 'object' ? group[part] : undefined,
                translations,
            );

        return Object.entries(values).reduce(
            (filled, [name, value]) =>
                filled.replace(`:${name}`, String(value)),
            typeof text === 'string' ? text : key,
        );
    };
}
