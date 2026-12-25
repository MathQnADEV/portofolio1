import { Form } from '@inertiajs/react';
import { useState } from 'react';
import { Field } from '@/components/panel/field';
import {
    TranslatableInput,
    Translations,
    type TranslatableField,
} from '@/components/panel/translations';
import { UnsavedWarning } from '@/components/panel/unsaved-warning';
import { store, update } from '@/routes/experiences';
import type { ExperienceDetails } from '@/types';

/** Browser yang belum punya pemilih bulan menampilkannya sebagai teks biasa. */
const MONTH = {
    type: 'month',
    placeholder: '2024-03',
    pattern: '\\d{4}-\\d{2}',
    min: '2000-01',
};

/** Tanpa `experience`, formulirnya membuat Pengalaman baru. */
export function ExperienceForm({
    experience,
}: {
    experience?: ExperienceDetails;
}) {
    const [isCurrent, setIsCurrent] = useState(experience?.isCurrent ?? false);
    const role: TranslatableField = {
        name: 'role',
        label: 'Peran',
        max: 120,
        value: experience?.role,
    };
    const story: TranslatableField = {
        name: 'story',
        label: 'Cerita',
        max: 4000,
        rows: 8,
        value: experience?.story,
    };

    return (
        <Form
            {...(experience ? update.form(experience.id) : store.form())}
            options={{ preserveScroll: true }}
            setDefaultsOnSuccess
            className="panel-form is-lebar"
        >
            {({ errors, isDirty, processing }) => (
                <>
                    <UnsavedWarning active={isDirty && !processing} />
                    <div className="panel-form">
                        <Field label="Tempat" error={errors.place}>
                            {(control) => (
                                <input
                                    {...control}
                                    name="place"
                                    defaultValue={experience?.place}
                                    required
                                    maxLength={120}
                                />
                            )}
                        </Field>
                        <TranslatableInput
                            field={role}
                            code="id"
                            errors={errors}
                        />
                        <div className="panel-form__pair">
                            <Field label="Mulai" error={errors.started_on}>
                                {(control) => (
                                    <input
                                        {...control}
                                        {...MONTH}
                                        name="started_on"
                                        defaultValue={experience?.startedOn}
                                        required
                                    />
                                )}
                            </Field>
                            <Field label="Selesai" error={errors.ended_on}>
                                {(control) => (
                                    <input
                                        {...control}
                                        {...MONTH}
                                        name="ended_on"
                                        defaultValue={experience?.endedOn ?? ''}
                                        required={!isCurrent}
                                        disabled={isCurrent}
                                    />
                                )}
                            </Field>
                        </div>
                        <label className="panel-check">
                            <input
                                type="checkbox"
                                name="is_current"
                                value="1"
                                checked={isCurrent}
                                onChange={(event) =>
                                    setIsCurrent(event.target.checked)
                                }
                            />
                            Masih berjalan
                        </label>
                        <TranslatableInput
                            field={story}
                            code="id"
                            errors={errors}
                        />
                    </div>
                    <Translations fields={[role, story]} errors={errors} />
                    <div className="panel-actions">
                        <button
                            className="panel-button is-utama"
                            disabled={processing}
                        >
                            {experience ? 'Simpan' : 'Simpan sebagai Draf'}
                        </button>
                    </div>
                </>
            )}
        </Form>
    );
}
