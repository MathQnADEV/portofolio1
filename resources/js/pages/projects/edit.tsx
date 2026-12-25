import { Form, Head } from '@inertiajs/react';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { PageHeader } from '@/components/panel/page-header';
import { PublicationButton } from '@/components/panel/publication-button';
import { StatusBadge } from '@/components/panel/status-badge';
import { ProjectForm } from '@/components/project-form';
import { ProjectPhotos } from '@/components/project-photos';
import { destroy, index, publish, unpublish } from '@/routes/projects';
import type { ProjectDetails, ProjectPhoto } from '@/types';

type Props = { project: ProjectDetails; photos: ProjectPhoto[] };

export default function ProjectEdit({ project, photos }: Props) {
    return (
        <>
            <Head title={project.name} />
            <PageHeader
                title={project.name}
                back={{ text: 'Semua proyek', href: index.url() }}
                status={<StatusBadge published={project.isPublished} />}
            >
                {project.isPublished && (
                    <a
                        href={project.siteAddress}
                        target="_blank"
                        rel="noreferrer"
                        className="panel-button"
                    >
                        Lihat di situs
                    </a>
                )}
                <PublicationButton
                    published={project.isPublished}
                    publish={publish.form(project.id)}
                    unpublish={unpublish.form(project.id)}
                />
            </PageHeader>
            <section className="panel-section is-putih">
                <h2>Foto</h2>
                <ProjectPhotos projectId={project.id} photos={photos} />
            </section>
            <section className="panel-section">
                <h2>Isi</h2>
                <ProjectForm project={project} />
            </section>
            <section className="panel-section is-putih">
                <h2>Hapus proyek</h2>
                <p>Untuk menyembunyikannya sementara, cukup jadikan draf.</p>
                <ConfirmDialog
                    action="Hapus proyek"
                    title={`Hapus ${project.name}?`}
                    text={`Isinya dan ${photos.length} foto hilang selamanya.`}
                >
                    <Form {...destroy.form(project.id)}>
                        {({ processing }) => (
                            <button
                                className="panel-button is-bahaya"
                                disabled={processing}
                            >
                                Hapus selamanya
                            </button>
                        )}
                    </Form>
                </ConfirmDialog>
            </section>
        </>
    );
}
