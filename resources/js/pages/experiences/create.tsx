import { Head } from '@inertiajs/react';
import { ExperienceForm } from '@/components/experience-form';
import { PageHeader } from '@/components/panel/page-header';
import { index } from '@/routes/experiences';

export default function ExperienceCreate() {
    return (
        <>
            <Head title="Tambah pengalaman" />
            <PageHeader
                title="Tambah pengalaman"
                back={{ text: 'Semua pengalaman', href: index.url() }}
            />
            <section className="panel-section is-putih">
                <ExperienceForm />
            </section>
        </>
    );
}
