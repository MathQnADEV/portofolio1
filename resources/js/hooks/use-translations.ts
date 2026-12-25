import { usePage } from '@inertiajs/react';
import type { Translations } from '@/types';

/**
 * Mengambil teks dari `lang/{bahasa}/site.php`, misalnya `t('home.title')`.
 *
 * Kuncinya harus ditulis langsung di dalam tanda kutip, karena LocaleTest
 * mencarinya di kode untuk memastikan teksnya ada.
 */
export function useTranslations(): (key: string) => string {
    const { translations } = usePage<{ translations: Translations }>().props;

    return (key) => {
        const text = key
            .split('.')
            .reduce<string | Translations | undefined>(
                (group, part) =>
                    typeof group === 'object' ? group[part] : undefined,
                translations,
            );

        return typeof text === 'string' ? text : key;
    };
}
