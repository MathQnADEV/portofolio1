import { Closing } from '@/components/site/closing';
import { ToTopFace } from '@/components/site/scroll-button';
import { WorldPicture } from '@/components/site/world-stage';
import { useReducedMotion } from '@/hooks/use-reduced-motion';
import type { SiteClosing } from '@/types';

/** Layar terakhir halaman lanjutan: penutup yang sama dengan halaman depan, di atas Dunia yang diam. */
export function PageClosing({ world, contact }: SiteClosing) {
    const isStill = useReducedMotion();

    const goToTop = () => {
        scrollTo({ top: 0, behavior: isStill ? 'instant' : 'smooth' });
        document.getElementById('top')?.focus({ preventScroll: true });
    };

    return (
        <div className="page__closing">
            {world && <WorldPicture world={world} />}
            <Closing contact={contact} />
            <button type="button" className="scroll-button" onClick={goToTop}>
                <ToTopFace />
            </button>
        </div>
    );
}
