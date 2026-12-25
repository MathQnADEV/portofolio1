import { Form } from '@inertiajs/react';
import { Field } from '@/components/panel/field';
import {
    TranslatableInput,
    Translations,
    type TranslatableField,
} from '@/components/panel/translations';
import { UnsavedWarning } from '@/components/panel/unsaved-warning';
import { store, update } from '@/routes/general/animes';
import type { AnimeDetails } from '@/types';

/** Tanpa `anime`, formulirnya membuat Anime favorit baru. */
export function AnimeForm({ anime }: { anime?: AnimeDetails }) {
    const translatable: TranslatableField[] = [
        { name: 'title', label: 'Judul', max: 160, value: anime?.title },
        {
            name: 'reason',
            label: 'Alasan suka',
            max: 600,
            rows: 4,
            value: anime?.reason,
        },
    ];

    return (
        <Form
            {...(anime ? update.form(anime.id) : store.form())}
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
                            label="Tautan situs resmi"
                            hint="Situs dari pemilik animenya, bukan situs streaming tidak resmi."
                            error={errors.official_url}
                        >
                            {(control) => (
                                <input
                                    {...control}
                                    type="url"
                                    name="official_url"
                                    placeholder="https://"
                                    defaultValue={anime?.officialUrl}
                                    required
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
                            {anime ? 'Simpan' : 'Simpan sebagai Draf'}
                        </button>
                    </div>
                </>
            )}
        </Form>
    );
}
