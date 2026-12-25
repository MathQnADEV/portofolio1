import { Form } from '@inertiajs/react';
import { Choice } from '@/components/panel/choice';
import { Field } from '@/components/panel/field';
import {
    TranslatableInput,
    Translations,
    type TranslatableField,
} from '@/components/panel/translations';
import { UnsavedWarning } from '@/components/panel/unsaved-warning';
import { store, update } from '@/routes/achievements';
import type { AchievementDetails, ProofOption } from '@/types';

type Props = {
    /** Tanpa ini, formulirnya membuat Prestasi baru. */
    achievement?: AchievementDetails;
    certificates: ProofOption[];
};

export function AchievementForm({ achievement, certificates }: Props) {
    const translatable: TranslatableField[] = [
        {
            name: 'name',
            label: 'Nama lomba atau pengakuan',
            max: 160,
            value: achievement?.name,
        },
        {
            name: 'result',
            label: 'Hasil',
            hint: 'Misalnya Peringkat 9, Top 10 finalis.',
            max: 160,
            value: achievement?.result,
        },
    ];

    return (
        <Form
            {...(achievement ? update.form(achievement.id) : store.form())}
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
                        <div className="panel-form__pair">
                            <Field
                                label="Penyelenggara"
                                error={errors.organizer}
                            >
                                {(control) => (
                                    <input
                                        {...control}
                                        name="organizer"
                                        defaultValue={achievement?.organizer}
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
                                            achievement?.year ??
                                            new Date().getFullYear()
                                        }
                                        required
                                        min={2000}
                                    />
                                )}
                            </Field>
                        </div>
                        <Choice
                            label="Diraih"
                            name="is_team"
                            options={[
                                { value: '0', text: 'Sendiri' },
                                { value: '1', text: 'Bersama tim' },
                            ]}
                            defaultValue={achievement?.isTeam ? '1' : '0'}
                            error={errors.is_team}
                        />
                        <Field
                            label="Bukti: Sertifikat"
                            hint="Yang masih Draf belum dihitung sebagai bukti."
                            error={errors.certificate_id}
                        >
                            {(control) => (
                                <select
                                    {...control}
                                    name="certificate_id"
                                    defaultValue={
                                        achievement?.certificateId ?? ''
                                    }
                                >
                                    <option value="">Tidak ada</option>
                                    {certificates.map((certificate) => (
                                        <option
                                            key={certificate.id}
                                            value={certificate.id}
                                        >
                                            {certificate.name}
                                            {!certificate.isPublished &&
                                                ' - Draf'}
                                        </option>
                                    ))}
                                </select>
                            )}
                        </Field>
                        <Field
                            label="Bukti: tautan"
                            hint="Misalnya pengumuman dari penyelenggara."
                            error={errors.proof_url}
                        >
                            {(control) => (
                                <input
                                    {...control}
                                    type="url"
                                    name="proof_url"
                                    placeholder="https://"
                                    defaultValue={achievement?.proofUrl ?? ''}
                                    maxLength={500}
                                />
                            )}
                        </Field>
                        <label className="panel-check">
                            <input
                                type="checkbox"
                                name="is_pinned"
                                value="1"
                                defaultChecked={achievement?.isPinned}
                            />
                            Sematkan sebagai Kabar di layar pertama
                        </label>
                    </div>
                    <Translations fields={translatable} errors={errors} />
                    <div className="panel-actions">
                        <button
                            className="panel-button is-utama"
                            disabled={processing}
                        >
                            {achievement ? 'Simpan' : 'Simpan sebagai Draf'}
                        </button>
                    </div>
                </>
            )}
        </Form>
    );
}
