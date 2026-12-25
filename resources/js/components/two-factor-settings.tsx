import { Form, router } from '@inertiajs/react';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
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
        <section className="space-y-6">
            <Heading
                variant="small"
                title="Verifikasi dua langkah"
                description={
                    enabled
                        ? 'Menyala. Setiap masuk butuh kode dari aplikasi autentikator.'
                        : 'Mati. Nyalakan supaya sandi yang bocor saja tidak cukup untuk masuk.'
                }
            />

            {enabled ? (
                <EnabledActions recoveryCodes={recoveryCodes} />
            ) : setup ? (
                <SetupSteps setup={setup} />
            ) : (
                <Form {...enable.form()} options={keepScroll}>
                    {({ processing }) => (
                        <Button disabled={processing}>Nyalakan</Button>
                    )}
                </Form>
            )}
        </section>
    );
}

/** Pindai kode QR, lalu buktikan aplikasinya sudah tersambung. */
function SetupSteps({ setup }: { setup: TwoFactorSetup }) {
    return (
        <div className="space-y-6">
            <ol className="list-decimal space-y-4 pl-5 text-sm">
                <li>
                    Pindai kode ini dengan aplikasi autentikator, misalnya
                    Google Authenticator atau 1Password.
                    <img
                        src={setup.qrCode}
                        alt="Kode QR untuk aplikasi autentikator"
                        className="mt-3 size-48 rounded-md border bg-white p-2"
                    />
                    <span className="mt-3 block text-muted-foreground">
                        Tidak bisa memindai? Ketik kunci ini di aplikasinya:
                    </span>
                    <code className="block font-bold break-all select-all">
                        {setup.secret}
                    </code>
                </li>
                <li>Ketik 6 angka yang muncul di aplikasi.</li>
            </ol>

            <Form
                {...confirm.form()}
                options={keepScroll}
                errorBag="confirmTwoFactorAuthentication"
                resetOnError
                onSuccess={loadRecoveryCodes}
                className="space-y-4"
            >
                {({ processing, errors }) => (
                    <>
                        <div className="grid gap-2">
                            <Label htmlFor="code">Kode 6 angka</Label>
                            <Input
                                id="code"
                                name="code"
                                required
                                className="max-w-40"
                                inputMode="numeric"
                                autoComplete="one-time-code"
                                aria-invalid={Boolean(errors.code)}
                                aria-describedby="code-error"
                            />
                            <InputError id="code-error" message={errors.code} />
                        </div>
                        <Button disabled={processing}>
                            Selesaikan pemasangan
                        </Button>
                    </>
                )}
            </Form>

            <Form {...disable.form()} options={keepScroll}>
                {({ processing }) => (
                    <Button variant="ghost" disabled={processing}>
                        Batal
                    </Button>
                )}
            </Form>
        </div>
    );
}

function EnabledActions({ recoveryCodes }: { recoveryCodes?: string[] }) {
    return (
        <div className="space-y-6">
            {recoveryCodes ? (
                <div className="space-y-3 rounded-lg border bg-card p-4">
                    <p className="text-sm">
                        Simpan kode ini di pengelola sandi. Tiap kode hanya bisa
                        dipakai sekali, saat ponselmu tidak ada.
                    </p>
                    <ul
                        aria-label="Kode pemulihan"
                        className="grid gap-1 text-sm font-bold select-all sm:grid-cols-2"
                    >
                        {recoveryCodes.map((code) => (
                            <li key={code}>{code}</li>
                        ))}
                    </ul>
                </div>
            ) : (
                <Button variant="outline" onClick={loadRecoveryCodes}>
                    Lihat kode pemulihan
                </Button>
            )}

            <div className="flex flex-wrap gap-3">
                <Form
                    {...regenerateRecoveryCodes.form()}
                    options={keepScroll}
                    onSuccess={loadRecoveryCodes}
                >
                    {({ processing }) => (
                        <Button variant="outline" disabled={processing}>
                            Buat kode pemulihan baru
                        </Button>
                    )}
                </Form>
                <Form {...disable.form()} options={keepScroll}>
                    {({ processing }) => (
                        <Button variant="destructive" disabled={processing}>
                            Matikan verifikasi
                        </Button>
                    )}
                </Form>
            </div>
        </div>
    );
}
