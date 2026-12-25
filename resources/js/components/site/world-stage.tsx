import type { HomeProps } from '@/types';

/** Dunia di belakang semua layar. Diam sampai lib/home-motion.ts menggerakkannya. */
export function WorldStage({ world }: Pick<HomeProps, 'world'>) {
    return (
        <div className="stage" aria-hidden="true">
            {world && (
                <div className="stage__zoom" data-motion="zoom">
                    <picture>
                        <source
                            media="(max-width: 768px)"
                            srcSet={world.small}
                        />
                        <img
                            src={world.large}
                            alt=""
                            width={2800}
                            height={2800}
                            fetchPriority="high"
                            data-awaited
                            data-motion="world"
                        />
                    </picture>
                </div>
            )}
            <div className="stage__shade" />
        </div>
    );
}
