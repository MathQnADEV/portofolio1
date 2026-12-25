import { Head, Link } from '@inertiajs/react';
import { PageHeader } from '@/components/panel/page-header';
import { Row } from '@/components/panel/row';
import { edit as editSecurity } from '@/routes/security';

export default function Dashboard({
    twoFactorEnabled,
}: {
    twoFactorEnabled: boolean;
}) {
    return (
        <>
            <Head title="Ringkasan" />
            <PageHeader
                title="Ringkasan"
                count={{
                    value: twoFactorEnabled ? 0 : 1,
                    text: 'hal perlu dicek',
                }}
            />
            <section className="panel-section is-putih">
                <h2>Perlu dicek</h2>
                {twoFactorEnabled ? (
                    <p className="panel-empty">Semua beres.</p>
                ) : (
                    <ul className="panel-rows">
                        <Row
                            label="Keamanan"
                            value="Penting"
                            title="Verifikasi dua langkah masih mati"
                            text="Siapa pun yang tahu sandimu bisa langsung masuk."
                        >
                            <Link
                                href={editSecurity()}
                                className="panel-button is-utama"
                            >
                                Nyalakan
                            </Link>
                        </Row>
                    </ul>
                )}
            </section>
        </>
    );
}
