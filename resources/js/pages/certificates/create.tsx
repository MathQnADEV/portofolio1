import { Head } from '@inertiajs/react';
import { CertificateForm } from '@/components/certificate-form';
import { PageHeader } from '@/components/panel/page-header';
import { index } from '@/routes/certificates';

export default function CertificateCreate({ issuers }: { issuers: string[] }) {
    return (
        <>
            <Head title="Tambah sertifikat" />
            <PageHeader
                title="Tambah sertifikat"
                back={{ text: 'Semua sertifikat', href: index.url() }}
            />
            <section className="panel-section is-putih">
                <CertificateForm issuers={issuers} />
            </section>
        </>
    );
}
