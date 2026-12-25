type Props = {
    published: boolean;
    /** Sebutan untuk Terbit dan Draf, bila isinya memakai kata lain. */
    texts?: [published: string, draft: string];
};

/** Status isi: Draf hanya terlihat di panel, Terbit terlihat semua orang. */
export function StatusBadge({ published, texts = ['Terbit', 'Draf'] }: Props) {
    return (
        <span className="panel-badge" data-published={published}>
            {published ? texts[0] : texts[1]}
        </span>
    );
}
