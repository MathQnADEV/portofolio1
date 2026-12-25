import { Head, Link, useRemember } from '@inertiajs/react';
import { PageHeader } from '@/components/panel/page-header';
import { PaginationNav, usePagination } from '@/components/panel/pagination';
import { Row } from '@/components/panel/row';
import { StatusBadge } from '@/components/panel/status-badge';
import { create, edit } from '@/routes/certificates';
import type { CertificateListItem } from '@/types';

type Status = '' | 'published' | 'draft' | 'expired';

const STATUSES: {
    value: Status;
    text: string;
    matches: (certificate: CertificateListItem) => boolean;
}[] = [
    { value: '', text: 'Semua', matches: () => true },
    { value: 'published', text: 'Terbit', matches: (c) => c.isPublished },
    { value: 'draft', text: 'Draf', matches: (c) => !c.isPublished },
    { value: 'expired', text: 'Kedaluwarsa', matches: (c) => c.isExpired },
];

function validity({ expiresOn, isExpired }: CertificateListItem): string {
    if (!expiresOn) {
        return '';
    }

    return isExpired
        ? ` · berakhir ${expiresOn}`
        : ` · berlaku sampai ${expiresOn}`;
}

export default function CertificateIndex({
    certificates,
}: {
    certificates: CertificateListItem[];
}) {
    const [filter, setFilter] = useRemember(
        { status: '' as Status, issuer: '', search: '' },
        'certificates-filter',
    );
    const search = filter.search.trim().toLowerCase();
    const issuers = [...new Set(certificates.map(({ issuer }) => issuer))].sort(
        (a, b) => a.localeCompare(b, 'id'),
    );
    const visible = certificates.filter(
        (certificate) =>
            STATUSES.find(({ value }) => value === filter.status)?.matches(
                certificate,
            ) &&
            (!filter.issuer || certificate.issuer === filter.issuer) &&
            [certificate.name, certificate.issuer, certificate.credentialId]
                .join(' ')
                .toLowerCase()
                .includes(search),
    );
    const pagination = usePagination(visible, Object.values(filter).join('|'));

    return (
        <>
            <Head title="Sertifikat" />
            <PageHeader
                title="Sertifikat"
                count={{
                    value: certificates.filter(({ isPublished }) => isPublished)
                        .length,
                    text: `terbit dari ${certificates.length} sertifikat`,
                }}
            >
                <Link href={create()} className="panel-button is-utama">
                    Tambah sertifikat
                </Link>
            </PageHeader>
            {certificates.length > 0 && (
                <div className="panel-filter">
                    <div role="group" aria-label="Status">
                        {STATUSES.map(({ value, text }) => (
                            <button
                                key={value}
                                type="button"
                                aria-pressed={filter.status === value}
                                onClick={() =>
                                    setFilter({ ...filter, status: value })
                                }
                            >
                                {text}
                            </button>
                        ))}
                    </div>
                    <select
                        aria-label="Penerbit"
                        value={filter.issuer}
                        onChange={(event) =>
                            setFilter({ ...filter, issuer: event.target.value })
                        }
                    >
                        <option value="">Semua penerbit</option>
                        {issuers.map((issuer) => (
                            <option key={issuer}>{issuer}</option>
                        ))}
                    </select>
                    <input
                        type="search"
                        aria-label="Cari sertifikat"
                        placeholder="Cari nama atau nomor"
                        value={filter.search}
                        onChange={(event) =>
                            setFilter({ ...filter, search: event.target.value })
                        }
                    />
                </div>
            )}
            <section className="panel-section is-putih">
                <p role="status" className="sr-only">
                    {visible.length} sertifikat
                </p>
                {pagination.items.length === 0 ? (
                    <p className="panel-empty">
                        {certificates.length === 0
                            ? 'Belum ada sertifikat. Mulai dari yang terbaru.'
                            : 'Tidak ada sertifikat yang cocok.'}
                    </p>
                ) : (
                    <ul className="panel-rows">
                        {pagination.items.map((certificate) => (
                            <Row
                                key={certificate.id}
                                label="Diterbitkan"
                                value={certificate.issuedOn}
                                title={certificate.name}
                                text={`${certificate.issuer}${validity(certificate)}`}
                                href={edit.url(certificate.id)}
                            >
                                {certificate.isExpired && (
                                    <span className="panel-badge is-bahaya">
                                        Kedaluwarsa
                                    </span>
                                )}
                                <StatusBadge
                                    published={certificate.isPublished}
                                />
                            </Row>
                        ))}
                    </ul>
                )}
                <PaginationNav pagination={pagination} />
            </section>
        </>
    );
}
