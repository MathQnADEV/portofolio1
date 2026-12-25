import { Form, Head } from '@inertiajs/react';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { ImageSlot } from '@/components/panel/image-slot';
import { PageHeader } from '@/components/panel/page-header';
import { SectionItemForm } from '@/components/section-item-form';
import { edit as editSection } from '@/routes/sections';
import { destroy } from '@/routes/sections/items';
import {
    destroy as destroyImage,
    update as updateImage,
} from '@/routes/sections/items/image';
import type { SectionItemDetails } from '@/types';

type Props = {
    section: { id: number; title: string };
    item: SectionItemDetails;
};

export default function SectionItemEdit({ section, item }: Props) {
    const title = item.title.id;
    const address = { section: section.id, item: item.id };

    return (
        <>
            <Head title={title} />
            <PageHeader
                title={title}
                back={{
                    text: section.title,
                    href: editSection.url(section.id),
                }}
            />
            <section className="panel-section is-putih">
                <SectionItemForm
                    key={item.id}
                    sectionId={section.id}
                    item={item}
                />
            </section>
            <section className="panel-section">
                <h2>Gambar</h2>
                <ImageSlot
                    name="gambar"
                    hint="JPG, PNG, atau WebP, paling besar 15 MB. Boleh dikosongkan."
                    accept="image/jpeg,image/png,image/webp"
                    image={item.image}
                    uploadUrl={updateImage.url(address)}
                    remove={destroyImage.form(address)}
                />
            </section>
            <section className="panel-section is-putih">
                <h2>Hapus isi</h2>
                <ConfirmDialog
                    action="Hapus isi"
                    title={`Hapus ${title}?`}
                    text="Teks dan gambarnya hilang selamanya."
                >
                    <Form {...destroy.form(address)}>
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
