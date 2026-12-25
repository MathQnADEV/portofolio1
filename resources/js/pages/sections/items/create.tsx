import { Head } from '@inertiajs/react';
import { PageHeader } from '@/components/panel/page-header';
import { SectionItemForm } from '@/components/section-item-form';
import { edit } from '@/routes/sections';

type Props = { section: { id: number; title: string } };

export default function SectionItemCreate({ section }: Props) {
    return (
        <>
            <Head title="Tambah isi" />
            <PageHeader
                title="Tambah isi"
                back={{ text: section.title, href: edit.url(section.id) }}
            />
            <section className="panel-section is-putih">
                <SectionItemForm sectionId={section.id} />
            </section>
        </>
    );
}
