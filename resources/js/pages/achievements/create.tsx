import { Head } from '@inertiajs/react';
import { AchievementForm } from '@/components/achievement-form';
import { PageHeader } from '@/components/panel/page-header';
import { index } from '@/routes/achievements';
import type { ProofOption } from '@/types';

export default function AchievementCreate({
    certificates,
}: {
    certificates: ProofOption[];
}) {
    return (
        <>
            <Head title="Tambah prestasi" />
            <PageHeader
                title="Tambah prestasi"
                back={{ text: 'Semua prestasi', href: index.url() }}
            />
            <section className="panel-section is-putih">
                <AchievementForm certificates={certificates} />
            </section>
        </>
    );
}
