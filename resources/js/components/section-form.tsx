import { Form } from '@inertiajs/react';
import { useState } from 'react';
import { Choice } from '@/components/panel/choice';
import { Field } from '@/components/panel/field';
import {
    TranslatableInput,
    Translations,
    type TranslatableField,
} from '@/components/panel/translations';
import { UnsavedWarning } from '@/components/panel/unsaved-warning';
import { ACCENTS, isListSource, LAYOUTS, SOURCES } from '@/lib/section-options';
import { store, update } from '@/routes/sections';
import type {
    Accent,
    SectionDetails,
    SectionLayout,
    SectionSource,
} from '@/types';

/** Teks About hanya milik Bagian bawaannya. */
const SOURCE_OPTIONS: { value: SectionSource; text: string }[] = (
    Object.keys(SOURCES) as SectionSource[]
)
    .filter((value) => value !== 'about')
    .map((value) => ({ value, text: SOURCES[value] }));

const LAYOUT_OPTIONS = (Object.keys(LAYOUTS) as SectionLayout[]).map(
    (value) => ({ value, ...LAYOUTS[value] }),
);

const ACCENT_OPTIONS = (Object.keys(ACCENTS) as Accent[]).map((value) => ({
    value,
    text: ACCENTS[value],
    sample: <i className="panel-swatch" data-aksen={value} />,
}));

/** Tanpa `section`, formulirnya membuat Bagian baru. */
export function SectionForm({ section }: { section?: SectionDetails }) {
    const [source, setSource] = useState<SectionSource>(
        section?.source ?? 'custom',
    );
    const subtitle: TranslatableField = {
        name: 'subtitle',
        label: 'Judul kecil',
        hint: 'Tampil di atas judul besar, sesuai bahasa pengunjung.',
        max: 60,
        value: section?.subtitle,
    };

    return (
        <Form
            {...(section ? update.form(section.id) : store.form())}
            options={{ preserveScroll: true }}
            setDefaultsOnSuccess
            className="panel-form is-lebar"
        >
            {({ errors, isDirty, processing }) => (
                <>
                    <UnsavedWarning active={isDirty && !processing} />
                    <div className="panel-form">
                        <Field
                            label="Judul besar"
                            hint="Bahasa Inggris, sama di semua bahasa. Paling panjang 24 huruf."
                            error={errors.title}
                        >
                            {(control) => (
                                <input
                                    {...control}
                                    name="title"
                                    lang="en"
                                    defaultValue={section?.title}
                                    required
                                    maxLength={24}
                                />
                            )}
                        </Field>
                        <TranslatableInput
                            field={subtitle}
                            code="id"
                            errors={errors}
                        />
                        {!section?.isBuiltIn && (
                            <Choice
                                label="Isinya dari"
                                name="source"
                                options={SOURCE_OPTIONS}
                                defaultValue={source}
                                error={errors.source}
                                onChange={setSource}
                            />
                        )}
                        {isListSource(source) && (
                            <Field
                                label="Jumlah isi"
                                hint="Yang teratas saja, dari 1 sampai 12."
                                error={errors.item_limit}
                            >
                                {(control) => (
                                    <input
                                        {...control}
                                        type="number"
                                        name="item_limit"
                                        defaultValue={section?.itemLimit ?? 5}
                                        required
                                        min={1}
                                        max={12}
                                    />
                                )}
                            </Field>
                        )}
                        {source !== 'about' && (
                            <Choice
                                label="Tata letak"
                                name="layout"
                                options={LAYOUT_OPTIONS}
                                defaultValue={section?.layout ?? 'list'}
                                error={errors.layout}
                            />
                        )}
                        <Choice
                            label="Warna aksen"
                            name="accent"
                            options={ACCENT_OPTIONS}
                            defaultValue={section?.accent ?? 'bara'}
                            error={errors.accent}
                        />
                    </div>
                    <Translations fields={[subtitle]} errors={errors} />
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
