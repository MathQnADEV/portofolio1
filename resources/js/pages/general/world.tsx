import { Form, Head } from '@inertiajs/react';
import { useEffect, useState, type ChangeEvent } from 'react';
import { Field } from '@/components/panel/field';
import { UploadBox } from '@/components/panel/upload-box';
import { update } from '@/routes/general/world';
import type { World } from '@/types';

export default function GeneralWorld({ world }: { world: World | null }) {
    return (
        <>
            <Head title="Dunia" />
            <section className="panel-section">
                {/* Setelah tersimpan, gambar yang tadi dipilih dilupakan. */}
                <WorldForm key={world?.resultUrl} world={world} />
            </section>
            {world?.resultUrl && (
                <section className="panel-section is-putih">
                    <h2>Hasil</h2>
                    <p>
                        Tepinya sudah diperluas supaya sudut layar tidak kosong
                        saat Dunia berputar.
                    </p>
                    <img
                        src={world.resultUrl}
                        alt="Dunia setelah diolah"
                        width={1400}
                        height={1400}
                        className="panel-world"
                    />
                </section>
            )}
        </>
    );
}

function WorldForm({ world }: { world: World | null }) {
    const [picked, setPicked] = useState<string | null>(null);
    const [horizon, setHorizon] = useState(world?.horizon ?? 56);
    const image = picked ?? world?.originalUrl;

    useEffect(() => () => URL.revokeObjectURL(picked ?? ''), [picked]);

    const show = (event: ChangeEvent<HTMLInputElement>) => {
        const file = event.target.files?.[0];
        setPicked(file ? URL.createObjectURL(file) : null);
    };

    return (
        <Form
            {...update.form()}
            options={{ preserveScroll: true }}
            className="panel-file"
        >
            {({ errors, processing }) => (
                <>
                    <div className="panel-world">
                        {image ? (
                            <>
                                <img src={image} alt="Gambar asli Dunia" />
                                <span
                                    aria-hidden="true"
                                    style={{ width: `${horizon}%` }}
                                />
                            </>
                        ) : (
                            <p>Belum ada gambar.</p>
                        )}
                    </div>
                    <div className="panel-form">
                        <UploadBox
                            title={
                                world
                                    ? 'Ganti gambar'
                                    : 'Pilih gambar, atau seret ke sini'
                            }
                            hint="Gambar persegi, 1200 sampai 6000 piksel. Daratannya melingkar di tengah."
                            name="image"
                            accept="image/jpeg,image/png,image/webp"
                            errors={errors.image ? [errors.image] : []}
                            onChange={show}
                        />
                        <Field
                            label="Ukuran daratan"
                            hint="Geser sampai lingkarannya mengikuti garis tempat daratan bertemu langit."
                            error={errors.horizon}
                        >
                            {(control) => (
                                <input
                                    {...control}
                                    type="range"
                                    name="horizon"
                                    min={40}
                                    max={90}
                                    value={horizon}
                                    onChange={(event) =>
                                        setHorizon(event.target.valueAsNumber)
                                    }
                                />
                            )}
                        </Field>
                        <div className="panel-actions">
                            <button
                                className="panel-button is-utama"
                                disabled={processing || !image}
                            >
                                {processing ? 'Mengolah…' : 'Simpan'}
                            </button>
                        </div>
                    </div>
                </>
            )}
        </Form>
    );
}
