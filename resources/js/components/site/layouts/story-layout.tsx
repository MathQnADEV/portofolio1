import { Emphasis } from '@/components/site/emphasis';
import { EntryImage } from '@/components/site/entry-image';
import { EntryLink } from '@/components/site/entry-link';
import type { HomeSection } from '@/types';

/** Gambar besar dengan teks bertumpuk di atasnya. */
export function StoryLayout({ entries }: HomeSection) {
    return (
        <div className="story">
            {entries.map(({ key, title, text, detail, image, url }) => (
                <article key={key} className="story__item">
                    {image && (
                        <div className="story__image" data-reveal="grow">
                            <EntryImage image={image} />
                        </div>
                    )}
                    <div className="story__text">
                        {title && (
                            <h3 data-reveal="rise">
                                <EntryLink url={url}>{title}</EntryLink>
                            </h3>
                        )}
                        {text && (
                            <p data-reveal="rise">
                                <span>{text}</span>
                            </p>
                        )}
                        {detail?.split(/\n\s*\n/).map((paragraph, index) => (
                            <p key={index} data-reveal="rise">
                                <span>
                                    <Emphasis text={paragraph} />
                                </span>
                            </p>
                        ))}
                    </div>
                </article>
            ))}
        </div>
    );
}
