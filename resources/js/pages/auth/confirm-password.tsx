import { Form, Head } from '@inertiajs/react';
import { Field } from '@/components/panel/field';
import { PasswordInput } from '@/components/panel/password-input';
import { store } from '@/routes/password/confirm';

export default function ConfirmPassword() {
    return (
        <>
            <Head title="Konfirmasi kata sandi" />
            <Form {...store.form()} resetOnError className="panel-form">
                {({ processing, errors }) => (
                    <>
                        <Field label="Kata sandi" error={errors.password}>
                            {(control) => (
                                <PasswordInput
                                    {...control}
                                    name="password"
                                    required
                                    autoFocus
                                    autoComplete="current-password"
                                />
                            )}
                        </Field>
                        <button
                            className="panel-button is-utama"
                            disabled={processing}
                        >
                            Lanjutkan
                        </button>
                    </>
                )}
            </Form>
        </>
    );
}

ConfirmPassword.layout = {
    title: 'Ini benar kamu?',
    description: 'Ketik sandimu sekali lagi untuk membuka pengaturan keamanan.',
};
