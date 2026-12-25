import { Form, Head } from '@inertiajs/react';
import { useState } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/two-factor/login';

export default function TwoFactorChallenge() {
    const [usingRecoveryCode, setUsingRecoveryCode] = useState(false);
    const field = usingRecoveryCode ? 'recovery_code' : 'code';

    return (
        <>
            <Head title="Verifikasi dua langkah" />

            <Form
                {...store.form()}
                key={field}
                resetOnError
                className="grid gap-6"
            >
                {({ processing, errors }) => (
                    <>
                        <div className="grid gap-2">
                            <Label htmlFor={field}>
                                {usingRecoveryCode
                                    ? 'Kode pemulihan'
                                    : 'Kode 6 angka dari aplikasi autentikator'}
                            </Label>
                            <Input
                                id={field}
                                name={field}
                                required
                                autoFocus
                                autoComplete="one-time-code"
                                inputMode={
                                    usingRecoveryCode ? 'text' : 'numeric'
                                }
                                aria-invalid={Boolean(errors[field])}
                                aria-describedby={`${field}-error`}
                            />
                            <InputError
                                id={`${field}-error`}
                                message={errors[field]}
                            />
                        </div>

                        <Button
                            type="submit"
                            className="w-full"
                            disabled={processing}
                        >
                            {processing && <Spinner />}
                            Lanjutkan
                        </Button>
                    </>
                )}
            </Form>

            <Button
                type="button"
                variant="link"
                className="mt-4 w-full"
                onClick={() => setUsingRecoveryCode((current) => !current)}
            >
                {usingRecoveryCode
                    ? 'Pakai kode dari aplikasi'
                    : 'Pakai kode pemulihan'}
            </Button>
        </>
    );
}

TwoFactorChallenge.layout = {
    title: 'Verifikasi dua langkah',
    description: 'Satu langkah lagi untuk memastikan ini benar kamu.',
};
