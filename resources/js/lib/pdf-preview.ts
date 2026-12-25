/** Sisi terpanjang gambar yang dibuat. Sama dengan batas di WebImages.php. */
const MAX_SIDE = 1920;

/**
 * Menggambar halaman pertama sebuah PDF menjadi gambar PNG, di browser admin.
 *
 * Dikerjakan di sini karena hosting biasa tidak punya alat untuk membaca PDF.
 * Pustakanya besar, jadi baru dimuat saat dibutuhkan.
 */
export async function renderPdfPreview(pdf: File): Promise<File> {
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
        const page = await (await task.promise).getPage(1);
        const { width, height } = page.getViewport({ scale: 1 });
        const viewport = page.getViewport({
            scale: MAX_SIDE / Math.max(width, height),
        });
        const canvas = document.createElement('canvas');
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
    } finally {
        await task.destroy();
        worker.destroy();
        port.terminate();
    }
}
