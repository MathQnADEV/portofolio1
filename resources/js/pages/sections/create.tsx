import { Head } from '@inertiajs/react';
import { PageHeader } from '@/components/panel/page-header';
import { SectionForm } from '@/components/section-form';
import { index } from '@/routes/sections';

export default function SectionCreate() {
    return (
        <>
            <Head title="Tambah bagian" />
            <PageHeader
                title="Tambah bagian"
                back={{ text: 'Semua bagian', href: index.url() }}
            />
            <section className="panel-section is-putih">
                <SectionForm />
            </section>
        </>
    );
}
