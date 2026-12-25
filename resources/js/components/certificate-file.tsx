import { useEffect, useRef, useState, type ChangeEvent } from 'react';
import { UploadBox } from '@/components/panel/upload-box';
import { renderPdfPreview } from '@/lib/pdf-preview';
import { pdf } from '@/routes/certificates';
import type { CertificateDetails } from '@/types';

type Props = {
    certificate?: CertificateDetails;
    errors: Record<string, string | undefined>;
    /** Menahan tombol Simpan sampai gambar dari PDF selesai dibuat. */
    onBusyChange: (busy: boolean) => void;
};

const IMAGES = 'image/jpeg,image/png,image/webp';

/**
 * Memilih gambar atau PDF Sertifikat.
 *
 * Untuk PDF, gambar halaman pertamanya dibuat di browser lalu dimasukkan ke
 * isian `preview`, jadi keduanya terkirim bersama formulirnya.
 */
export function CertificateFile({ certificate, errors, onBusyChange }: Props) {
    const previewInput = useRef<HTMLInputElement>(null);
    const latest = useRef<File>(null);
    const [picked, setPicked] = useState<string | null>(null);
    const [hasPdf, setHasPdf] = useState(certificate?.hasPdf ?? false);
    const [state, setState] = useState<'idle' | 'busy' | 'failed'>('idle');

    useEffect(() => () => URL.revokeObjectURL(picked ?? ''), [picked]);

    const showDocument = async (event: ChangeEvent<HTMLInputElement>) => {
        const file = event.target.files?.[0] ?? null;
        const isPdf = file?.type === 'application/pdf';

        latest.current = file;
        setHasPdf(file ? isPdf : (certificate?.hasPdf ?? false));
        setPicked(file && !isPdf ? URL.createObjectURL(file) : null);
        setState('idle');

        if (previewInput.current) {
            previewInput.current.value = '';
        }

        if (!file || !isPdf) {
            onBusyChange(false);

            return;
        }

        setState('busy');
        onBusyChange(true);

        const image = await renderPdfPreview(file).catch(() => null);

        // Sementara menggambar, file lain bisa saja sudah dipilih.
        if (latest.current !== file) {
            return;
        }

        if (image && previewInput.current) {
            const transfer = new DataTransfer();
            transfer.items.add(image);
            previewInput.current.files = transfer.files;
            setPicked(URL.createObjectURL(image));
        }

        setState(image ? 'idle' : 'failed');
        onBusyChange(false);
    };

    const showPreview = (event: ChangeEvent<HTMLInputElement>) => {
        const file = event.target.files?.[0];
        setPicked(file ? URL.createObjectURL(file) : null);
        setState('idle');
    };

    // Selama PDF barunya belum punya gambar, gambar lama tidak ditampilkan supaya tidak menyesatkan.
    const image =
        picked ?? (state === 'idle' ? certificate?.image?.url : undefined);

    return (
        <div className="panel-file">
            <div className="panel-file__image" aria-live="polite">
                {image ? (
                    <img src={image} alt="Pratinjau sertifikat" />
                ) : (
                    <p>
                        {state === 'busy'
                            ? 'Membuat gambar dari PDF…'
                            : state === 'failed'
                              ? 'Gambarnya tidak bisa dibuat dari PDF ini, mungkin karena terkunci sandi. Pilih gambarnya sendiri.'
                              : 'Belum ada gambar.'}
                    </p>
                )}
            </div>
            <div className="panel-form">
                <UploadBox
                    title={
                        certificate?.image
                            ? 'Ganti PDF atau gambar'
                            : 'Pilih PDF atau gambar, atau seret ke sini'
                    }
                    hint="PDF, JPG, PNG, atau WebP, paling besar 15 MB. Pengunjung hanya melihat gambarnya, PDF-nya tetap tertutup."
                    name="document"
                    accept={`application/pdf,${IMAGES}`}
                    errors={errors.document ? [errors.document] : []}
                    onChange={(event) => void showDocument(event)}
                />
                <div hidden={!hasPdf}>
                    <UploadBox
                        ref={previewInput}
                        title="Pakai gambar lain"
                        hint="Hanya bila gambar dari PDF kurang bagus."
                        name="preview"
                        accept={IMAGES}
                        errors={errors.preview ? [errors.preview] : []}
                        onChange={showPreview}
                    />
                </div>
                {certificate?.hasPdf && (
                    <a
                        href={pdf.url(certificate.id)}
                        target="_blank"
                        rel="noreferrer"
                        className="panel-link"
                    >
                        Buka PDF yang tersimpan
                    </a>
                )}
            </div>
        </div>
    );
}
