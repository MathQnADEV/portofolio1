import { Head } from '@inertiajs/react';
import { PageHeader } from '@/components/panel/page-header';
import { ProjectForm } from '@/components/project-form';
import { index } from '@/routes/projects';

export default function ProjectCreate() {
    return (
        <>
            <Head title="Tambah proyek" />
            <PageHeader
                title="Tambah proyek"
                back={{ text: 'Semua proyek', href: index.url() }}
            />
            <section className="panel-section is-putih">
                <ProjectForm />
            </section>
        </>
    );
}
