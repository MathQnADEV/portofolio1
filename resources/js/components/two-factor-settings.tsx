import { Form, router } from '@inertiajs/react';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { Field } from '@/components/panel/field';
import {
    confirm,
    disable,
    enable,
    regenerateRecoveryCodes,
} from '@/routes/two-factor';

export type TwoFactorSetup = { qrCode: string; secret: string };

type Props = {
    enabled: boolean;
    setup: TwoFactorSetup | null;
    recoveryCodes?: string[];
};

const keepScroll = { preserveScroll: true };

const loadRecoveryCodes = () => router.reload({ only: ['recoveryCodes'] });

export function TwoFactorSettings({ enabled, setup, recoveryCodes }: Props) {
    return (
        <section className="panel-section is-putih">
            <h2>Verifikasi dua langkah</h2>
            <p>
                {enabled
                    ? 'Menyala. Setiap masuk butuh kode dari ponselmu.'
                    : 'Mati. Nyalakan supaya sandi yang bocor saja tidak cukup untuk masuk.'}
            </p>
            {enabled ? (
                <EnabledActions recoveryCodes={recoveryCodes} />
            ) : setup ? (
                <SetupSteps setup={setup} />
            ) : (
                <Form {...enable.form()} options={keepScroll}>
                    {({ processing }) => (
                        <button
                            className="panel-button is-utama"
                            disabled={processing}
                        >
                            Nyalakan
                        </button>
                    )}
                </Form>
            )}
        </section>
    );
}

/** Pindai kode QR, lalu buktikan aplikasinya sudah tersambung. */
function SetupSteps({ setup }: { setup: TwoFactorSetup }) {
    return (
        <>
            <ol className="panel-steps">
                <li>
                    <p>
                        Pindai kode ini dengan aplikasi autentikator, misalnya
                        Google Authenticator.
                    </p>
                    <img
                        src={setup.qrCode}
                        alt="Kode QR untuk aplikasi autentikator"
                    />
                    <p>
                        Tidak bisa memindai? Ketik kunci ini:
                        <code>{setup.secret}</code>
                    </p>
                </li>
                <li>
                    <p>Ketik 6 angka yang muncul di aplikasi.</p>
                    <Form
                        {...confirm.form()}
                        options={keepScroll}
                        errorBag="confirmTwoFactorAuthentication"
                        resetOnError
                        onSuccess={loadRecoveryCodes}
                        className="panel-form"
                    >
                        {({ processing, errors }) => (
                            <>
                                <Field label="Kode" error={errors.code}>
                                    {(control) => (
                                        <input
                                            {...control}
                                            name="code"
                                            required
                                            inputMode="numeric"
                                            autoComplete="one-time-code"
                                        />
                                    )}
                                </Field>
                                <button
                                    className="panel-button is-utama"
                                    disabled={processing}
                                >
                                    Selesaikan
                                </button>
                            </>
                        )}
                    </Form>
                    <Form {...disable.form()} options={keepScroll}>
                        {({ processing }) => (
                            <button
                                className="panel-link"
                                disabled={processing}
                            >
                                Batalkan pemasangan
                            </button>
                        )}
                    </Form>
                </li>
            </ol>
        </>
    );
}

function EnabledActions({ recoveryCodes }: { recoveryCodes?: string[] }) {
    return (
        <div className="grid gap-7">
            {recoveryCodes && (
                <div className="panel-codes">
                    <p>
                        Simpan kode ini di pengelola sandi. Tiap kode berlaku
                        sekali, untuk saat ponselmu tidak ada.
                    </p>
                    <ul aria-label="Kode pemulihan">
                        {recoveryCodes.map((code) => (
                            <li key={code}>{code}</li>
                        ))}
                    </ul>
                </div>
            )}
            <div className="panel-actions">
                {recoveryCodes ? (
                    <Form
                        {...regenerateRecoveryCodes.form()}
                        options={keepScroll}
                        onSuccess={loadRecoveryCodes}
                    >
                        {({ processing }) => (
                            <button
                                className="panel-button"
                                disabled={processing}
                            >
                                Buat kode baru
                            </button>
                        )}
                    </Form>
                ) : (
                    <button
                        type="button"
                        className="panel-button"
                        onClick={loadRecoveryCodes}
                    >
                        Lihat kode pemulihan
                    </button>
                )}
                <ConfirmDialog
                    action="Matikan"
                    title="Matikan verifikasi dua langkah?"
                    text="Sesudah ini, kata sandi saja cukup untuk masuk. Kode pemulihan yang lama tidak berlaku lagi."
                >
                    <Form {...disable.form()} options={keepScroll}>
                        {({ processing }) => (
                            <button
                                className="panel-button is-bahaya"
                                disabled={processing}
                            >
                                Matikan verifikasi
                            </button>
                        )}
                    </Form>
                </ConfirmDialog>
            </div>
        </div>
    );
}
