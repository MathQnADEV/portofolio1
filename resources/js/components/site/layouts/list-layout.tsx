import { CircularText } from '@/components/site/circular-text';
import { EntryImage } from '@/components/site/entry-image';
import { EntryLink } from '@/components/site/entry-link';
import { useTypeLabel } from '@/hooks/use-type-label';
import type { HomeSection } from '@/types';

/** Baris bertanggal dengan gambar kecil, menempel ke tepi kanan layar. */
export function ListLayout({ title, entries }: HomeSection) {
    const labelOf = useTypeLabel();

    return (
        <div className="list">
            <div className="list__badge">
                <CircularText text={title} />
            </div>
            <ul>
                {entries.map((entry, index) => (
                    <li key={entry.key} data-reveal="fade">
                        <EntryLink url={entry.url} className="list__row">
                            <Lead date={entry.date} index={index} />
                            <span className="list__body">
                                <b>{entry.title}</b>
                                <small>
                                    {[
                                        labelOf(entry.type),
                                        entry.text ?? entry.detail,
                                    ]
                                        .filter(Boolean)
                                        .join(' · ')}
                                </small>
                            </span>
                            {entry.image && <EntryImage image={entry.image} />}
                        </EntryLink>
                    </li>
                ))}
            </ul>
        </div>
    );
}

/** Tanggal dalam dua baris, atau nomor urut untuk yang tidak bertanggal. */
function Lead({ date, index }: { date: string | null; index: number }) {
    if (!date) {
        return (
            <span className="list__lead">
                {String(index + 1).padStart(2, '0')}
            </span>
        );
    }

    const [year, month, day] = date.split('-');

    return (
        <time dateTime={date} className="list__lead">
            {year}.<br />
            {month}.{day}
        </time>
    );
}
