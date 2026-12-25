import { Form } from '@inertiajs/react';
import { Field } from '@/components/panel/field';
import {
    TranslatableInput,
    Translations,
    type TranslatableField,
} from '@/components/panel/translations';
import { UnsavedWarning } from '@/components/panel/unsaved-warning';
import { store, update } from '@/routes/sections/items';
import type { SectionItemDetails } from '@/types';

type Props = {
    sectionId: number;
    /** Tanpa ini, formulirnya membuat isi baru. */
    item?: SectionItemDetails;
};

export function SectionItemForm({ sectionId, item }: Props) {
    const translatable: TranslatableField[] = [
        { name: 'title', label: 'Judul', max: 120, value: item?.title },
        {
            name: 'text',
            label: 'Teks',
            hint: 'Boleh kosong. Pisahkan alinea dengan satu baris kosong.',
            optional: true,
            max: 2000,
            rows: 6,
            value: item?.text ?? undefined,
        },
    ];

    return (
        <Form
            {...(item
                ? update.form({ section: sectionId, item: item.id })
                : store.form(sectionId))}
            options={{ preserveScroll: true }}
            setDefaultsOnSuccess
            className="panel-form is-lebar"
        >
            {({ errors, isDirty, processing }) => (
                <>
                    <UnsavedWarning active={isDirty && !processing} />
                    <div className="panel-form">
                        {translatable.map((field) => (
                            <TranslatableInput
                                key={field.name}
                                field={field}
                                code="id"
                                errors={errors}
                            />
                        ))}
                        <Field
                            label="Tautan"
                            hint="Boleh kosong."
                            error={errors.url}
                        >
                            {(control) => (
                                <input
                                    {...control}
                                    type="url"
                                    name="url"
                                    placeholder="https://"
                                    defaultValue={item?.url ?? ''}
                                    maxLength={500}
                                />
                            )}
                        </Field>
                    </div>
                    <Translations fields={translatable} errors={errors} />
                    <div className="panel-actions">
                        <button
                            className="panel-button is-utama"
                            disabled={processing}
                        >
                            Simpan
                        </button>
                    </div>
                </>
            )}
        </Form>
    );
}
