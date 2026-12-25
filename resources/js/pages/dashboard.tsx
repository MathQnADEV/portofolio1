import { Head } from '@inertiajs/react';
import Heading from '@/components/heading';
import { dashboard } from '@/routes';

export default function Dashboard() {
    return (
        <>
            <Head title="Ringkasan" />
            <div className="px-4 py-6">
                <Heading
                    title="Ringkasan"
                    description="Isi situs akan dikelola dari sini."
                />
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: 'Ringkasan',
            href: dashboard(),
        },
    ],
};
