import { Form, Head } from '@inertiajs/react';
import { Field } from '@/components/panel/field';
import {
    TranslatableInput,
    Translations,
    type TranslatableField,
} from '@/components/panel/translations';
import { UnsavedWarning } from '@/components/panel/unsaved-warning';
import { update } from '@/routes/general/profile';
import type { SiteProfile } from '@/types';

export default function GeneralProfile({ profile }: { profile: SiteProfile }) {
    const translatable: TranslatableField[] = [
        {
            name: 'tagline',
            label: 'Kalimat pembuka',
            hint: 'Kalimat pertama yang dibaca pengunjung.',
            max: 160,
            value: profile.tagline,
        },
        {
            name: 'about',
            label: 'Teks About',
            hint: 'Pisahkan alinea dengan satu baris kosong.',
            max: 4000,
            rows: 10,
            value: profile.about,
        },
    ];

    return (
        <>
            <Head title="Profil" />
            <section className="panel-section">
                <Form
                    {...update.form()}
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
                                    label="Email untuk pengunjung"
                                    hint="Tampil di situs. Boleh berbeda dari email untuk masuk."
                                    error={errors.email}
                                >
                                    {(control) => (
                                        <input
                                            {...control}
                                            type="email"
                                            name="email"
                                            defaultValue={profile.email ?? ''}
                                            required
                                        />
                                    )}
                                </Field>
                                <div className="panel-form__pair">
                                    <Field
                                        label="Tautan LinkedIn"
                                        error={errors.linkedin_url}
                                    >
                                        {(control) => (
                                            <input
                                                {...control}
                                                type="url"
                                                name="linkedin_url"
                                                placeholder="https://www.linkedin.com/in/"
                                                defaultValue={
                                                    profile.linkedinUrl ?? ''
                                                }
                                                maxLength={500}
                                            />
                                        )}
                                    </Field>
                                    <Field
                                        label="Tautan GitHub"
                                        error={errors.github_url}
                                    >
                                        {(control) => (
                                            <input
                                                {...control}
                                                type="url"
                                                name="github_url"
                                                placeholder="https://github.com/"
                                                defaultValue={
                                                    profile.githubUrl ?? ''
                                                }
                                                maxLength={500}
                                            />
                                        )}
                                    </Field>
                                </div>
                            </div>
                            <Translations
                                fields={translatable}
                                errors={errors}
                            />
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
            </section>
        </>
    );
}
