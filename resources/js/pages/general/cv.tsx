import { Form, Head, router } from '@inertiajs/react';
import { useState, type ChangeEvent } from 'react';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { UploadBox } from '@/components/panel/upload-box';
import { findPhoneNumber, readPdfText } from '@/lib/pdf';
import { destroy, update } from '@/routes/general/cv';
import type { Cv, LocaleCode } from '@/types';

const LANGUAGES: Record<LocaleCode, string> = {
    id: 'Indonesia',
    en: 'Inggris',
    ja: 'Jepang',
};

export default function GeneralCv({ cvs }: { cvs: Cv[] }) {
    return (
        <>
            <Head title="CV" />
            <section className="panel-section">
                <p className="panel-note">
                    Bahasa yang kosong memakai CV versi Inggris, lalu versi lain
                    yang ada. Tautan unduhnya tetap sama walau filenya diganti.
                </p>
                <div className="panel-columns">
                    {cvs.map((cv) => (
                        <CvSlot key={cv.code} cv={cv} />
                    ))}
                </div>
            </section>
        </>
    );
}

function CvSlot({ cv: { code, url, file } }: { cv: Cv }) {
    const language = LANGUAGES[code];
    const [step, setStep] = useState<'idle' | 'checking' | 'uploading'>('idle');
    const [errors, setErrors] = useState<string[]>([]);

    /** Nomor telepon tidak boleh ikut tersebar lewat CV, jadi dicari sebelum diunggah. */
    const isSafe = async (pdf: File): Promise<boolean> => {
        const text = await readPdfText(pdf).catch(() => null);

        if (text === null) {
            setErrors([
                'PDF ini tidak bisa dibaca, mungkin rusak atau terkunci sandi.',
            ]);

            return false;
        }

        const phone = findPhoneNumber(text);

        if (phone) {
            setErrors([
                `CV ini memuat nomor telepon (${phone.trim()}). Hapus nomornya dulu, lalu pilih lagi filenya.`,
            ]);

            return false;
        }

        return (
            text !== '' ||
            window.confirm(
                'CV ini berupa gambar, jadi nomor teleponnya tidak bisa diperiksa. Kamu yakin tidak ada nomor telepon di dalamnya?',
            )
        );
    };

    const upload = async (event: ChangeEvent<HTMLInputElement>) => {
        const cv = event.target.files?.[0];
        // Dikosongkan supaya file yang sama bisa dipilih lagi setelah diperbaiki.
        event.target.value = '';

        if (!cv) {
            return;
        }

        setErrors([]);

        if (cv.type === 'application/pdf') {
            setStep('checking');

            if (!(await isSafe(cv))) {
                setStep('idle');

                return;
            }
        }

        router.post(
            update.url(code),
            { cv },
            {
                preserveScroll: true,
                onStart: () => setStep('uploading'),
                onError: (messages) => setErrors(Object.values(messages)),
                onFinish: () => setStep('idle'),
            },
        );
    };

    return (
        <article className="panel-slot">
            <h2>{language}</h2>
            {file ? (
                <p>
                    {file.size}, diunggah {file.uploadedAt}
                </p>
            ) : (
                <p>Belum ada file.</p>
            )}
            <UploadBox
                title={
                    {
                        idle: file ? 'Ganti CV' : 'Pilih CV',
                        checking: 'Mencari nomor telepon…',
                        uploading: 'Mengunggah…',
                    }[step]
                }
                hint="PDF, paling besar 15 MB. Tidak boleh memuat nomor telepon."
                accept="application/pdf"
                disabled={step !== 'idle'}
                errors={errors}
                onChange={(event) => void upload(event)}
            />
            {file && (
                <div className="panel-actions">
                    <a href={url} className="panel-button">
                        Unduh
                    </a>
                    <ConfirmDialog
                        action="Hapus"
                        label={`Hapus CV ${language}`}
                        title={`Hapus CV ${language}?`}
                        text="Pengunjung dalam bahasa ini akan mendapat CV versi lain yang tersedia."
                    >
                        <Form
                            {...destroy.form(code)}
                            options={{ preserveScroll: true }}
                        >
                            {({ processing }) => (
                                <button
                                    className="panel-button is-bahaya"
                                    disabled={processing}
                                >
                                    Hapus CV
                                </button>
                            )}
                        </Form>
                    </ConfirmDialog>
                </div>
            )}
            <code>{url}</code>
        </article>
    );
}
