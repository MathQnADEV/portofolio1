import { Form, Head } from '@inertiajs/react';
import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController';
import { Field } from '@/components/panel/field';
import { PasswordInput } from '@/components/panel/password-input';
import {
    TwoFactorSettings,
    type TwoFactorSetup,
} from '@/components/two-factor-settings';

type Props = {
    passwordRules: string;
    twoFactorEnabled: boolean;
    twoFactorSetup: TwoFactorSetup | null;
    recoveryCodes?: string[];
};

const PASSWORD_FIELDS = [
    { name: 'current_password', label: 'Kata sandi sekarang', isNew: false },
    { name: 'password', label: 'Kata sandi baru', isNew: true },
    {
        name: 'password_confirmation',
        label: 'Ulangi kata sandi baru',
        isNew: true,
    },
];

export default function Security({
    passwordRules,
    twoFactorEnabled,
    twoFactorSetup,
    recoveryCodes,
}: Props) {
    return (
        <>
            <Head title="Keamanan" />
            <TwoFactorSettings
                enabled={twoFactorEnabled}
                setup={twoFactorSetup}
                recoveryCodes={recoveryCodes}
            />
            <section className="panel-section">
                <details className="panel-details">
                    <summary>
                        <h2>Ganti kata sandi</h2>
                    </summary>
                    <p>Perangkat lain otomatis keluar setelah sandi diganti.</p>
                    <Form
                        {...SecurityController.update.form()}
                        options={{ preserveScroll: true }}
                        resetOnError
                        resetOnSuccess
                        className="panel-form"
                    >
                        {({ processing, errors }) => (
                            <>
                                {PASSWORD_FIELDS.map(
                                    ({ name, label, isNew }) => (
                                        <Field
                                            key={name}
                                            label={label}
                                            error={errors[name]}
                                        >
                                            {(control) => (
                                                <PasswordInput
                                                    {...control}
                                                    name={name}
                                                    required
                                                    autoComplete={
                                                        isNew
                                                            ? 'new-password'
                                                            : 'current-password'
                                                    }
                                                    passwordrules={
                                                        isNew
                                                            ? passwordRules
                                                            : undefined
                                                    }
                                                />
                                            )}
                                        </Field>
                                    ),
                                )}
                                <div className="panel-actions">
                                    <button
                                        className="panel-button"
                                        disabled={processing}
                                    >
                                        Simpan
                                    </button>
                                </div>
                            </>
                        )}
                    </Form>
                </details>
            </section>
        </>
    );
}
