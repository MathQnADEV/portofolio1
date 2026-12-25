import { Form, Head, Link } from '@inertiajs/react';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { ImageSlot } from '@/components/panel/image-slot';
import { MoveButtons } from '@/components/panel/move-buttons';
import { PageHeader } from '@/components/panel/page-header';
import { PublicationButton } from '@/components/panel/publication-button';
import { Row } from '@/components/panel/row';
import { StatusBadge } from '@/components/panel/status-badge';
import { SectionForm } from '@/components/section-form';
import { saveOrder } from '@/lib/save-order';
import { index as achievements } from '@/routes/achievements';
import { index as certificates } from '@/routes/certificates';
import { edit as profile } from '@/routes/general/profile';
import { index as projects } from '@/routes/projects';
import { destroy, index, publish, unpublish } from '@/routes/sections';
import {
    destroy as destroyImage,
    update as updateImage,
} from '@/routes/sections/image';
import {
    create as createItem,
    edit as editItem,
    reorder as reorderItems,
} from '@/routes/sections/items';
import type {
    SectionDetails,
    SectionItemListItem,
    SectionSource,
} from '@/types';

type Props = { section: SectionDetails; items: SectionItemListItem[] };

/** Tempat mengatur isi yang tidak ditulis di Bagiannya. */
const ORIGINS: Record<
    Exclude<SectionSource, 'custom'>,
    { text: string; links: { text: string; href: string }[] }
> = {
    news: {
        text: 'Tersusun sendiri dari Proyek, Prestasi, dan Sertifikat terbaru yang sudah Terbit.',
        links: [
            { text: 'Proyek', href: projects.url() },
            { text: 'Prestasi', href: achievements.url() },
            { text: 'Sertifikat', href: certificates.url() },
        ],
    },
    projects: {
        text: 'Diambil dari Proyek teratas yang sudah Terbit.',
        links: [{ text: 'Atur Proyek', href: projects.url() }],
    },
    achievements: {
        text: 'Diambil dari Prestasi teratas yang sudah Terbit.',
        links: [{ text: 'Atur Prestasi', href: achievements.url() }],
    },
    certificates: {
        text: 'Diambil dari Sertifikat terbaru yang sudah Terbit.',
        links: [{ text: 'Atur Sertifikat', href: certificates.url() }],
    },
    about: {
        text: 'Diambil dari teks About di Profil.',
        links: [{ text: 'Ubah teks About', href: profile.url() }],
    },
};

export default function SectionEdit({ section, items }: Props) {
    return (
        <>
            <Head title={section.title} />
            <PageHeader
                title={section.title}
                back={{ text: 'Semua bagian', href: index.url() }}
                status={
                    <StatusBadge
                        published={section.isPublished}
                        texts={['Tampil', 'Tersembunyi']}
                    />
                }
            >
                <PublicationButton
                    published={section.isPublished}
                    publish={publish.form(section.id)}
                    unpublish={unpublish.form(section.id)}
                    texts={['Tampilkan', 'Sembunyikan']}
                />
            </PageHeader>
            <section className="panel-section is-putih">
                <SectionForm key={section.id} section={section} />
            </section>
            <section className="panel-section">
                <h2>Isi</h2>
                {section.isPublished && !section.hasContent && (
                    <p className="panel-note">
                        Bagian ini belum muncul di situs karena belum ada isinya
                        yang bisa dilihat pengunjung.
                    </p>
                )}
                {section.source === 'custom' ? (
                    <SectionItems sectionId={section.id} items={items} />
                ) : (
                    <Origin source={section.source} />
                )}
            </section>
            <section className="panel-section is-putih">
                <h2>Tokoh</h2>
                <p>
                    Berdiri di sudut bawah layar selama Bagian ini dibaca. Tanpa
                    Tokoh pun Bagiannya tetap tampil.
                </p>
                <ImageSlot
                    name="Tokoh"
                    hint="PNG atau WebP berlatar transparan, paling besar 15 MB."
                    accept="image/png,image/webp"
                    image={section.image}
                    uploadUrl={updateImage.url(section.id)}
                    remove={destroyImage.form(section.id)}
                />
            </section>
            {!section.isBuiltIn && (
                <section className="panel-section">
                    <h2>Hapus bagian</h2>
                    <p>Untuk menghilangkannya sementara, cukup sembunyikan.</p>
                    <ConfirmDialog
                        action="Hapus bagian"
                        title={`Hapus ${section.title}?`}
                        text="Tokoh dan semua isi yang ditulis di sini ikut hilang selamanya."
                    >
                        <Form {...destroy.form(section.id)}>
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
            )}
        </>
    );
}

function Origin({ source }: { source: Exclude<SectionSource, 'custom'> }) {
    const { text, links } = ORIGINS[source];

    return (
        <>
            <p>{text}</p>
            <div className="panel-actions">
                {links.map(({ text, href }) => (
                    <Link key={href} href={href} className="panel-button">
                        {text}
                    </Link>
                ))}
            </div>
        </>
    );
}

function SectionItems({
    sectionId,
    items,
}: {
    sectionId: number;
    items: SectionItemListItem[];
}) {
    return (
        <>
            <div className="panel-actions is-atas">
                <Link href={createItem(sectionId)} className="panel-button">
                    Tambah isi
                </Link>
            </div>
            {items.length === 0 ? (
                <p className="panel-empty">
                    Belum ada isi. Tambahkan judul, teks, gambar, atau tautan.
                </p>
            ) : (
                <ul className="panel-rows">
                    {items.map((item, index) => (
                        <Row
                            key={item.id}
                            label="Urutan"
                            value={String(index + 1)}
                            title={item.title}
                            text={[
                                item.hasImage ? 'Bergambar' : 'Tanpa gambar',
                                item.site,
                            ]
                                .filter(Boolean)
                                .join(' · ')}
                            href={editItem.url({
                                section: sectionId,
                                item: item.id,
                            })}
                        >
                            <MoveButtons
                                name={item.title}
                                index={index}
                                count={items.length}
                                onMove={(to) =>
                                    saveOrder({
                                        prop: 'items',
                                        items,
                                        from: index,
                                        to,
                                        url: reorderItems.url(sectionId),
                                    })
                                }
                            />
                        </Row>
                    ))}
                </ul>
            )}
        </>
    );
}
