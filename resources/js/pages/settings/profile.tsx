import { Form, Head, usePage } from '@inertiajs/react';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import { Field } from '@/components/panel/field';

export default function Profile() {
    const { user } = usePage().props.auth;

    return (
        <>
            <Head title="Profil" />
            <section className="panel-section">
                <Form
                    {...ProfileController.update.form()}
                    options={{ preserveScroll: true }}
                    className="panel-form"
                >
                    {({ processing, errors }) => (
                        <>
                            <Field label="Nama" error={errors.name}>
                                {(control) => (
                                    <input
                                        {...control}
                                        name="name"
                                        defaultValue={user.name}
                                        required
                                        autoComplete="name"
                                    />
                                )}
                            </Field>
                            <Field
                                label="Email untuk masuk"
                                error={errors.email}
                            >
                                {(control) => (
                                    <input
                                        {...control}
                                        type="email"
                                        name="email"
                                        defaultValue={user.email}
                                        required
                                        autoComplete="username"
                                    />
                                )}
                            </Field>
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
