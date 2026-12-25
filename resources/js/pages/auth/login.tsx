import { Form, Head } from '@inertiajs/react';
import { Field } from '@/components/panel/field';
import { PasswordInput } from '@/components/panel/password-input';
import { store } from '@/routes/login';

export default function Login() {
    return (
        <>
            <Head title="Masuk" />
            <Form
                {...store.form()}
                resetOnError={['password']}
                className="panel-form"
            >
                {({ processing, errors }) => (
                    <>
                        <Field label="Email" error={errors.email}>
                            {(control) => (
                                <input
                                    {...control}
                                    type="email"
                                    name="email"
                                    required
                                    autoFocus
                                    autoComplete="username"
                                />
                            )}
                        </Field>
                        <Field label="Kata sandi" error={errors.password}>
                            {(control) => (
                                <PasswordInput
                                    {...control}
                                    name="password"
                                    required
                                    autoComplete="current-password"
                                />
                            )}
                        </Field>
                        <label className="panel-check">
                            <input type="checkbox" name="remember" />
                            Ingat saya di perangkat ini
                        </label>
                        <button
                            className="panel-button is-utama"
                            disabled={processing}
                        >
                            Masuk
                        </button>
                    </>
                )}
            </Form>
        </>
    );
}

Login.layout = {
    title: 'Masuk',
    description: 'Khusus pemilik situs.',
};
