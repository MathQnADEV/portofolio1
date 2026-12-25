import { useTranslations } from '@/hooks/use-translations';
import type { Entry } from '@/types';

/** Sebutan jenis isi, misalnya Proyek. Kosong untuk yang ditulis sendiri. */
export function useTypeLabel(): (type: Entry['type']) => string | null {
    const t = useTranslations();

    return (type) => {
        switch (type) {
            case 'project':
                return t('types.project');
            case 'achievement':
                return t('types.achievement');
            case 'certificate':
                return t('types.certificate');
            default:
                return null;
        }
    };
}
