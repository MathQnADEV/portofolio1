import { Form } from '@inertiajs/react';
import { useId, useState } from 'react';
import { CertificateFile } from '@/components/certificate-file';
import { Field } from '@/components/panel/field';
import {
    TranslatableInput,
    Translations,
    type TranslatableField,
} from '@/components/panel/translations';
import { UnsavedWarning } from '@/components/panel/unsaved-warning';
import { store, update } from '@/routes/certificates';
import type { CertificateDetails } from '@/types';

type Props = {
    /** Tanpa ini, formulirnya membuat Sertifikat baru. */
    certificate?: CertificateDetails;
    issuers: string[];
};

export function CertificateForm({ certificate, issuers }: Props) {
    const issuerList = useId();
    const [preparing, setPreparing] = useState(false);
    const name: TranslatableField = {
        name: 'name',
        label: 'Nama sertifikat',
        max: 200,
        value: certificate?.name,
    };

    return (
        <Form
            {...(certificate ? update.form(certificate.id) : store.form())}
            options={{ preserveScroll: true }}
            setDefaultsOnSuccess
            className="panel-form is-lebar"
        >
            {({ errors, isDirty, processing }) => (
                <>
                    <UnsavedWarning active={isDirty && !processing} />
                    <CertificateFile
                        // Setelah berkasnya terganti, pilihan yang lama dilupakan.
                        key={certificate?.image?.url}
                        certificate={certificate}
                        errors={errors}
                        onBusyChange={setPreparing}
                    />
                    <div className="panel-form">
                        <TranslatableInput
                            field={name}
                            code="id"
                            errors={errors}
                        />
                        <Field label="Penerbit" error={errors.issuer}>
                            {(control) => (
                                <>
                                    <input
                                        {...control}
                                        name="issuer"
                                        list={issuerList}
                                        defaultValue={certificate?.issuer}
                                        required
                                        maxLength={120}
                                    />
                                    <datalist id={issuerList}>
                                        {issuers.map((issuer) => (
                                            <option
                                                key={issuer}
                                                value={issuer}
                                            />
                                        ))}
                                    </datalist>
                                </>
                            )}
                        </Field>
                        <div className="panel-form__pair">
                            <Field
                                label="Tanggal terbit"
                                error={errors.issued_on}
                            >
                                {(control) => (
                                    <input
                                        {...control}
                                        type="date"
                                        name="issued_on"
                                        defaultValue={certificate?.issuedOn}
                                        required
                                    />
                                )}
                            </Field>
                            <Field
                                label="Berlaku sampai"
                                hint="Kosongkan bila berlaku selamanya."
                                error={errors.expires_on}
                            >
                                {(control) => (
                                    <input
                                        {...control}
                                        type="date"
                                        name="expires_on"
                                        defaultValue={
                                            certificate?.expiresOn ?? ''
                                        }
                                    />
                                )}
                            </Field>
                        </div>
                        <div className="panel-form__pair">
                            <Field
                                label="Nomor kredensial"
                                error={errors.credential_id}
                            >
                                {(control) => (
                                    <input
                                        {...control}
                                        name="credential_id"
                                        defaultValue={
                                            certificate?.credentialId ?? ''
                                        }
                                        maxLength={200}
                                    />
                                )}
                            </Field>
                            <Field
                                label="Tautan kredensial"
                                hint="Halaman pemeriksaan resmi dari penerbitnya."
                                error={errors.credential_url}
                            >
                                {(control) => (
                                    <input
                                        {...control}
                                        type="url"
                                        name="credential_url"
                                        placeholder="https://"
                                        defaultValue={
                                            certificate?.credentialUrl ?? ''
                                        }
                                        maxLength={500}
                                    />
                                )}
                            </Field>
                        </div>
                        <label className="panel-check">
                            <input
                                type="checkbox"
                                name="is_pinned"
                                value="1"
                                defaultChecked={certificate?.isPinned}
                            />
                            Sematkan sebagai Kabar di layar pertama
                        </label>
                    </div>
                    <Translations fields={[name]} errors={errors} />
                    <div className="panel-actions">
                        <button
                            className="panel-button is-utama"
                            disabled={processing || preparing}
                        >
                            {certificate ? 'Simpan' : 'Simpan sebagai Draf'}
                        </button>
                    </div>
                </>
            )}
        </Form>
    );
}
