import type { Ref } from 'react';
import type { HomeProps } from '@/types';

type Props = Pick<HomeProps, 'world'>;

/** Dunia di belakang semua layar. Diam sampai lib/home-motion.ts menggerakkannya. */
export function WorldStage({ world }: Props) {
    return (
        <div className="stage" aria-hidden="true">
            {world && (
                <div className="stage__zoom" data-motion="zoom">
                    <WorldPicture world={world} isMain />
                </div>
            )}
            <div className="stage__shade" />
        </div>
    );
}

/**
 * Dunia dalam keadaan awalnya, untuk menutup layar selama halaman kembali ke
 * atas. Tanpa ini putarannya terlihat mundur.
 */
export function WorldCurtain({
    world,
    ref,
}: Props & { ref: Ref<HTMLDivElement> }) {
    return (
        <div ref={ref} className="stage curtain" aria-hidden="true">
            {world && (
                <div className="stage__zoom">
                    <WorldPicture world={world} />
                </div>
            )}
            <div className="stage__shade" />
        </div>
    );
}

/** Yang bukan utama baru diunduh saat hampir terlihat. */
export function WorldPicture({
    world,
    isMain = false,
}: {
    world: NonNullable<HomeProps['world']>;
    isMain?: boolean;
}) {
    return (
        <picture>
            <source media="(max-width: 768px)" srcSet={world.small} />
            <img
                src={world.large}
                alt=""
                width={2800}
                height={2800}
                fetchPriority={isMain ? 'high' : 'auto'}
                loading={isMain ? 'eager' : 'lazy'}
                data-awaited={isMain || undefined}
                data-motion={isMain ? 'world' : undefined}
            />
        </picture>
    );
}
