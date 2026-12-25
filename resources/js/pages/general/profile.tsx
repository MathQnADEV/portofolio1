import { Form, Head } from '@inertiajs/react';
import { Field } from '@/components/panel/field';
import { ImageSlot } from '@/components/panel/image-slot';
import {
    TranslatableInput,
    Translations,
    type TranslatableField,
} from '@/components/panel/translations';
import { UnsavedWarning } from '@/components/panel/unsaved-warning';
import { update } from '@/routes/general/profile';
import {
    destroy as destroyPhoto,
    update as updatePhoto,
} from '@/routes/general/photo';
import type { SiteProfile, StoredImage } from '@/types';

type Props = { profile: SiteProfile; photo: StoredImage | null };

export default function GeneralProfile({ profile, photo }: Props) {
    const translatable: TranslatableField[] = [
        {
            name: 'tagline',
            label: 'Kalimat pembuka',
            hint: 'Apit kata dengan tanda * untuk mewarnainya, misalnya *keamanannya*.',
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
            <section className="panel-section is-putih">
                <h2>Foto di layar pertama</h2>
                <p>
                    Berdiri di tengah layar, terlihat dari kepala sampai
                    pinggang.
                </p>
                <ImageSlot
                    name="foto"
                    hint="PNG atau WebP berlatar transparan, paling besar 15 MB."
                    accept="image/png,image/webp"
                    image={photo}
                    uploadUrl={updatePhoto.url()}
                    remove={destroyPhoto.form()}
                />
            </section>
        </>
    );
}
