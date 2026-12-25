import { Head, Link } from '@inertiajs/react';
import { MoveButtons } from '@/components/panel/move-buttons';
import { PageHeader } from '@/components/panel/page-header';
import { Row } from '@/components/panel/row';
import { StatusBadge } from '@/components/panel/status-badge';
import { saveOrder } from '@/lib/save-order';
import { LAYOUTS, SOURCES } from '@/lib/section-options';
import { create, edit, reorder } from '@/routes/sections';
import type { SectionListItem } from '@/types';

/** Nomor yang dilihat pengunjung. Hanya Bagian yang benar-benar muncul yang dihitung. */
function withNumbers(sections: SectionListItem[]) {
    let shown = 0;

    return sections.map((section) => ({
        ...section,
        number:
            section.isPublished && section.hasContent
                ? String(++shown).padStart(2, '0')
                : null,
    }));
}

export default function SectionIndex({
    sections,
}: {
    sections: SectionListItem[];
}) {
    const numbered = withNumbers(sections);

    return (
        <>
            <Head title="Bagian" />
            <PageHeader
                title="Bagian"
                count={{
                    value: numbered.filter(({ number }) => number).length,
                    text: `muncul di situs dari ${sections.length} bagian`,
                }}
            >
                <Link href={create()} className="panel-button is-utama">
                    Tambah bagian
                </Link>
            </PageHeader>
            <section className="panel-section is-putih">
                <ul className="panel-rows">
                    {numbered.map((section, index) => (
                        <Row
                            key={section.id}
                            label="Nomor"
                            value={section.number ?? '–'}
                            title={section.title}
                            text={[
                                SOURCES[section.source],
                                LAYOUTS[section.layout].text,
                                !section.hasContent && 'belum ada isi',
                            ]
                                .filter(Boolean)
                                .join(' · ')}
                            href={edit.url(section.id)}
                        >
                            <StatusBadge
                                published={section.isPublished}
                                texts={['Tampil', 'Tersembunyi']}
                            />
                            <MoveButtons
                                name={section.title}
                                index={index}
                                count={sections.length}
                                onMove={(to) =>
                                    saveOrder({
                                        prop: 'sections',
                                        items: sections,
                                        from: index,
                                        to,
                                        url: reorder.url(),
                                    })
                                }
                            />
                        </Row>
                    ))}
                </ul>
            </section>
        </>
    );
}
