import { Head, Link } from '@inertiajs/react';
import { PageHeader } from '@/components/panel/page-header';
import { Row } from '@/components/panel/row';
import { StatusBadge } from '@/components/panel/status-badge';
import { create, edit } from '@/routes/experiences';
import type { ExperienceListItem } from '@/types';

export default function ExperienceIndex({
    experiences,
}: {
    experiences: ExperienceListItem[];
}) {
    return (
        <>
            <Head title="Pengalaman" />
            <PageHeader
                title="Pengalaman"
                count={{
                    value: experiences.filter(({ isPublished }) => isPublished)
                        .length,
                    text: `terbit dari ${experiences.length} pengalaman`,
                }}
            >
                <Link href={create()} className="panel-button is-utama">
                    Tambah pengalaman
                </Link>
            </PageHeader>
            <section className="panel-section is-putih">
                {experiences.length === 0 ? (
                    <p className="panel-empty">
                        Belum ada pengalaman. Mulai dari yang sedang kamu
                        jalani.
                    </p>
                ) : (
                    <ul className="panel-rows">
                        {experiences.map((experience) => (
                            <Row
                                key={experience.id}
                                label={`Sejak ${experience.startedOn}`}
                                value={experience.endedOn ?? 'Sekarang'}
                                title={experience.place}
                                text={experience.role}
                                href={edit.url(experience.id)}
                            >
                                <StatusBadge
                                    published={experience.isPublished}
                                />
                            </Row>
                        ))}
                    </ul>
                )}
            </section>
        </>
    );
}
