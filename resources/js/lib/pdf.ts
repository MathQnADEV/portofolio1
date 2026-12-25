import type { PDFDocumentProxy } from 'pdfjs-dist';

/** Sisi terpanjang gambar yang dibuat. Sama dengan batas di WebImages.php. */
const MAX_SIDE = 1920;

/** Nomor ponsel Indonesia. Sama dengan pola di WithoutPhoneNumber.php. */
const PHONE_NUMBER = /(?<!\d)(?:\+?62|0)[\s.()-]*8(?:[\s.()-]*\d){8,11}(?!\d)/;

/**
 * Membuka PDF di browser admin, karena hosting biasa tidak punya alat untuk
 * membacanya. Pustakanya besar, jadi baru dimuat saat dibutuhkan.
 */
async function withPdf<T>(
    pdf: File,
    use: (document: PDFDocumentProxy) => Promise<T>,
): Promise<T> {
    const [{ getDocument, PDFWorker }, { default: PdfWorker }] =
        await Promise.all([
            import('pdfjs-dist'),
            // Lewat `?worker` supaya hasilnya berakhiran .js. Banyak hosting salah mengirim .mjs.
            import('pdfjs-dist/build/pdf.worker.min.mjs?worker'),
        ]);

    const port = new PdfWorker();
    const worker = PDFWorker.create({ port });
    const task = getDocument({ data: await pdf.arrayBuffer(), worker });

    try {
        return await use(await task.promise);
    } finally {
        await task.destroy();
        worker.destroy();
        port.terminate();
    }
}

/** Menggambar halaman pertama sebuah PDF menjadi gambar PNG. */
export function renderPdfPreview(pdf: File): Promise<File> {
    return withPdf(pdf, async (document) => {
        const page = await document.getPage(1);
        const { width, height } = page.getViewport({ scale: 1 });
        const viewport = page.getViewport({
            scale: MAX_SIDE / Math.max(width, height),
        });
        const canvas = globalThis.document.createElement('canvas');
        canvas.width = Math.round(viewport.width);
        canvas.height = Math.round(viewport.height);

        await page.render({ canvas, viewport, background: '#fff' }).promise;

        const image = await new Promise<Blob | null>((resolve) => {
            canvas.toBlob(resolve, 'image/png');
        });

        if (!image) {
            throw new Error('Browser gagal membuat gambar dari PDF.');
        }

        return new File([image], pdf.name.replace(/\.pdf$/i, '') + '.png', {
            type: 'image/png',
        });
    });
}

/** Mengambil semua tulisan di PDF. Kosong bila PDF-nya hanya berisi gambar. */
export function readPdfText(pdf: File): Promise<string> {
    return withPdf(pdf, async (document) => {
        const pages: string[] = [];

        for (let number = 1; number <= document.numPages; number++) {
            const page = await document.getPage(number);
            const { items } = await page.getTextContent();

            pages.push(
                items
                    .map((item) =>
                        'str' in item
                            ? item.str + (item.hasEOL ? '\n' : '')
                            : '',
                    )
                    .join(''),
            );
        }

        return pages.join('\n').trim();
    });
}

/** Nomor telepon pertama di sebuah teks, atau `null` bila tidak ada. */
export function findPhoneNumber(text: string): string | null {
    return PHONE_NUMBER.exec(text)?.[0] ?? null;
}
