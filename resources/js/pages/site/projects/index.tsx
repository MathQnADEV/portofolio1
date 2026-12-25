import '../../../../css/poster.css';
import '../../../../css/page.css';
import { Page } from '@/components/site/page';
import { PosterGrid } from '@/components/site/poster-grid';
import { useTranslations } from '@/hooks/use-translations';
import type { ProjectListProps } from '@/types';

export default function ProjectList({
    frame,
    projects,
    notes,
}: ProjectListProps) {
    const t = useTranslations();

    return (
        <Page frame={frame} notes={notes}>
            {projects.length > 0 ? (
                <PosterGrid
                    items={projects.map((entry, index) => ({
                        entry,
                        number: index + 1,
                    }))}
                />
            ) : (
                <p className="page__empty">{t('projects.empty')}</p>
            )}
        </Page>
    );
}
