import { Head } from '@inertiajs/react';
import { Logo } from '@/components/logo';
import { useTranslations } from '@/hooks/use-translations';

/** Halaman sementara sampai layar pertama selesai dibangun. */
export default function Home() {
    const t = useTranslations();

    return (
        <>
            <Head title={t('home.title')} />
            <main className="grid min-h-svh place-content-center gap-8 bg-krem px-6 py-16 text-tinta">
                <Logo className="w-36 sm:w-44" />
                <div className="grid max-w-xl gap-4">
                    <h1 className="text-4xl leading-tight font-extrabold tracking-tight text-balance sm:text-5xl">
                        {t('home.name')}
                    </h1>
                    <p className="text-lg text-pretty">{t('home.tagline')}</p>
                    <p className="w-fit rounded-full bg-bara px-4 py-1.5 text-sm font-bold text-white">
                        {t('home.notice')}
                    </p>
                </div>
            </main>
        </>
    );
}
