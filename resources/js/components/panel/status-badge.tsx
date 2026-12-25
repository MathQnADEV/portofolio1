/** Status isi: Draf hanya terlihat di panel, Terbit terlihat semua orang. */
export function StatusBadge({ published }: { published: boolean }) {
    return (
        <span className="panel-badge" data-published={published}>
            {published ? 'Terbit' : 'Draf'}
        </span>
    );
}
