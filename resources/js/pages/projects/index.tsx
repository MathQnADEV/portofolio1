import { Head, Link } from '@inertiajs/react';
import { MoveButtons } from '@/components/panel/move-buttons';
import { PageHeader } from '@/components/panel/page-header';
import { Row } from '@/components/panel/row';
import { StatusBadge } from '@/components/panel/status-badge';
import { saveOrder } from '@/lib/save-order';
import { create, edit, reorder } from '@/routes/projects';
import type { ProjectListItem } from '@/types';

export default function ProjectIndex({
    projects,
}: {
    projects: ProjectListItem[];
}) {
    return (
        <>
            <Head title="Proyek" />
            <PageHeader
                title="Proyek"
                count={{
                    value: projects.filter(({ isPublished }) => isPublished)
                        .length,
                    text: `terbit dari ${projects.length} proyek`,
                }}
            >
                <Link href={create()} className="panel-button is-utama">
                    Tambah proyek
                </Link>
            </PageHeader>
            <section className="panel-section is-putih">
                {projects.length === 0 ? (
                    <p className="panel-empty">
                        Belum ada proyek. Mulai dari yang paling kamu banggakan.
                    </p>
                ) : (
                    <ul className="panel-rows" aria-describedby="urutan-proyek">
                        {projects.map((project, index) => (
                            <Row
                                key={project.id}
                                label="Tahun"
                                value={String(project.year)}
                                title={project.name}
                                text={`${project.role} · ${
                                    project.photosCount === 0
                                        ? 'belum ada foto'
                                        : `${project.photosCount} foto`
                                }`}
                                href={edit.url(project.id)}
                            >
                                {project.isFeatured && (
                                    <span className="panel-badge">
                                        Unggulan
                                    </span>
                                )}
                                <StatusBadge published={project.isPublished} />
                                <MoveButtons
                                    name={project.name}
                                    index={index}
                                    count={projects.length}
                                    onMove={(to) =>
                                        saveOrder({
                                            prop: 'projects',
                                            items: projects,
                                            from: index,
                                            to,
                                            url: reorder.url(),
                                        })
                                    }
                                />
                            </Row>
                        ))}
                    </ul>
                )}
                <p id="urutan-proyek">
                    Di situs, proyek unggulan selalu tampil di depan proyek
                    lain.
                </p>
            </section>
        </>
    );
}
