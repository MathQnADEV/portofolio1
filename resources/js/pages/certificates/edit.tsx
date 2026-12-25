import { Form, Head } from '@inertiajs/react';
import { CertificateForm } from '@/components/certificate-form';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { PageHeader } from '@/components/panel/page-header';
import { PublicationButton } from '@/components/panel/publication-button';
import { StatusBadge } from '@/components/panel/status-badge';
import { destroy, index, publish, unpublish } from '@/routes/certificates';
import type { CertificateDetails } from '@/types';

type Props = { certificate: CertificateDetails; issuers: string[] };

export default function CertificateEdit({ certificate, issuers }: Props) {
    const name = certificate.name.id;

    return (
        <>
            <Head title={name} />
            <PageHeader
                title={name}
                back={{ text: 'Semua sertifikat', href: index.url() }}
                status={
                    <>
                        <StatusBadge published={certificate.isPublished} />
                        {certificate.isExpired && (
                            <span className="panel-badge is-bahaya">
                                Kedaluwarsa
                            </span>
                        )}
                    </>
                }
            >
                <PublicationButton
                    published={certificate.isPublished}
                    publish={publish.form(certificate.id)}
                    unpublish={unpublish.form(certificate.id)}
                />
            </PageHeader>
            <section className="panel-section is-putih">
                <CertificateForm certificate={certificate} issuers={issuers} />
            </section>
            <section className="panel-section">
                <h2>Hapus sertifikat</h2>
                <p>Untuk menyembunyikannya sementara, cukup jadikan draf.</p>
                <ConfirmDialog
                    action="Hapus sertifikat"
                    title={`Hapus ${name}?`}
                    text="Isi, gambar, dan PDF-nya hilang selamanya. Prestasi berstatus Draf yang memakainya kehilangan bukti ini."
                >
                    <Form {...destroy.form(certificate.id)}>
                        {({ processing }) => (
                            <button
                                className="panel-button is-bahaya"
                                disabled={processing}
                            >
                                Hapus selamanya
                            </button>
                        )}
                    </Form>
                </ConfirmDialog>
            </section>
        </>
    );
}
