import { Form } from '@inertiajs/react';
import { Field } from '@/components/panel/field';
import {
    TranslatableInput,
    Translations,
    type TranslatableField,
} from '@/components/panel/translations';
import { UnsavedWarning } from '@/components/panel/unsaved-warning';
import { store, update } from '@/routes/projects';
import type { ProjectDetails } from '@/types';

/** Alamatnya mengikuti nama sampai Terbit, lihat App\Models\Project. */
function addressHint({ isPublished, siteAddress }: ProjectDetails): string {
    const { pathname } = new URL(siteAddress);

    return isPublished
        ? `Alamatnya tetap ${pathname} walau namanya diubah.`
        : `Alamatnya nanti ${pathname}, mengikuti nama ini sampai Terbit.`;
}

/** Formulir isi Proyek. Tanpa `project`, formulirnya membuat Proyek baru. */
export function ProjectForm({ project }: { project?: ProjectDetails }) {
    const translatable: TranslatableField[] = [
        { name: 'role', label: 'Peran', max: 120, value: project?.role },
        {
            name: 'summary',
            label: 'Ringkasan',
            hint: 'Satu atau dua kalimat, tampil di daftar proyek.',
            max: 300,
            rows: 3,
            value: project?.summary,
        },
        {
            name: 'story',
            label: 'Cerita',
            max: 8000,
            rows: 12,
            value: project?.story,
        },
    ];

    return (
        <Form
            {...(project ? update.form(project.id) : store.form())}
            options={{ preserveScroll: true }}
            setDefaultsOnSuccess
            className="panel-form is-lebar"
        >
            {({ errors, isDirty, processing }) => (
                <>
                    <UnsavedWarning active={isDirty && !processing} />
                    <div className="panel-form">
                        <div className="panel-form__pair">
                            <Field
                                label="Nama proyek"
                                hint={project && addressHint(project)}
                                error={errors.name}
                            >
                                {(control) => (
                                    <input
                                        {...control}
                                        name="name"
                                        defaultValue={project?.name}
                                        required
                                        maxLength={120}
                                    />
                                )}
                            </Field>
                            <Field label="Tahun" error={errors.year}>
                                {(control) => (
                                    <input
                                        {...control}
                                        type="number"
                                        name="year"
                                        defaultValue={
                                            project?.year ??
                                            new Date().getFullYear()
                                        }
                                        required
                                        min={2000}
                                    />
                                )}
                            </Field>
                        </div>
                        {translatable.map((field) => (
                            <TranslatableInput
                                key={field.name}
                                field={field}
                                code="id"
                                errors={errors}
                            />
                        ))}
                        <Field
                            label="Teknologi"
                            hint="Pisahkan dengan koma, misalnya Laravel, React, MySQL."
                            error={
                                errors.technologies ??
                                Object.entries(errors).find(([key]) =>
                                    key.startsWith('technologies.'),
                                )?.[1]
                            }
                        >
                            {(control) => (
                                <input
                                    {...control}
                                    name="technologies"
                                    defaultValue={project?.technologies.join(
                                        ', ',
                                    )}
                                />
                            )}
                        </Field>
                        <div className="panel-form__pair">
                            <Field label="Tautan situs" error={errors.site_url}>
                                {(control) => (
                                    <input
                                        {...control}
                                        type="url"
                                        name="site_url"
                                        placeholder="https://"
                                        defaultValue={project?.siteUrl ?? ''}
                                        maxLength={500}
                                    />
                                )}
                            </Field>
                            <Field label="Tautan repo" error={errors.repo_url}>
                                {(control) => (
                                    <input
                                        {...control}
                                        type="url"
                                        name="repo_url"
                                        placeholder="https://"
                                        defaultValue={project?.repoUrl ?? ''}
                                        maxLength={500}
                                    />
                                )}
                            </Field>
                        </div>
                        <div className="panel-form__pair">
                            <Field
                                label="Warna poster"
                                hint="Latar poster dan halaman proyeknya."
                                error={errors.poster_color}
                            >
                                {(control) => (
                                    <input
                                        {...control}
                                        type="color"
                                        name="poster_color"
                                        defaultValue={
                                            project?.posterColor ?? '#b0381c'
                                        }
                                    />
                                )}
                            </Field>
                            <label className="panel-check is-kotak">
                                <input
                                    type="checkbox"
                                    name="is_featured"
                                    value="1"
                                    defaultChecked={project?.isFeatured}
                                />
                                Unggulan: di layar pertama dan paling depan
                            </label>
                        </div>
                    </div>
                    <Translations fields={translatable} errors={errors} />
                    <div className="panel-actions">
                        <button
                            className="panel-button is-utama"
                            disabled={processing}
                        >
                            {project ? 'Simpan' : 'Simpan sebagai Draf'}
                        </button>
                    </div>
                </>
            )}
        </Form>
    );
}
