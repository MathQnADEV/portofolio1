import { Form, Head } from '@inertiajs/react';
import { useState } from 'react';
import { Field } from '@/components/panel/field';
import { store } from '@/routes/two-factor/login';

export default function TwoFactorChallenge() {
    const [usingRecoveryCode, setUsingRecoveryCode] = useState(false);
    const name = usingRecoveryCode ? 'recovery_code' : 'code';

    return (
        <>
            <Head title="Verifikasi dua langkah" />
            <Form
                {...store.form()}
                key={name}
                resetOnError
                className="panel-form"
            >
                {({ processing, errors }) => (
                    <>
                        <Field
                            label={
                                usingRecoveryCode
                                    ? 'Kode pemulihan'
                                    : 'Kode 6 angka dari aplikasi'
                            }
                            error={errors[name]}
                        >
                            {(control) => (
                                <input
                                    {...control}
                                    name={name}
                                    required
                                    autoFocus
                                    autoComplete="one-time-code"
                                    inputMode={
                                        usingRecoveryCode ? 'text' : 'numeric'
                                    }
                                />
                            )}
                        </Field>
                        <button
                            className="panel-button is-utama"
                            disabled={processing}
                        >
                            Lanjutkan
                        </button>
                        <button
                            type="button"
                            className="panel-link"
                            onClick={() =>
                                setUsingRecoveryCode((current) => !current)
                            }
                        >
                            {usingRecoveryCode
                                ? 'Pakai kode dari aplikasi'
                                : 'Pakai kode pemulihan'}
                        </button>
                    </>
                )}
            </Form>
        </>
    );
}

TwoFactorChallenge.layout = {
    title: 'Satu langkah lagi',
    description: 'Buka aplikasi autentikator di ponselmu.',
};
