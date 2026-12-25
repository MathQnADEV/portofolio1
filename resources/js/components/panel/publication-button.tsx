import { Form } from '@inertiajs/react';
import type { ComponentProps } from 'react';

type Action = Pick<ComponentProps<typeof Form>, 'action' | 'method'>;

type Props = {
    published: boolean;
    publish: Action;
    unpublish: Action;
    /** Tulisan tombolnya, bila isinya tidak memakai kata Terbit dan Draf. */
    texts?: [publish: string, unpublish: string];
};

/** Mengubah status tanpa menyentuh isi yang sedang diketik. */
export function PublicationButton({
    published,
    publish,
    unpublish,
    texts = ['Terbitkan', 'Jadikan draf'],
}: Props) {
    return (
        <Form
            {...(published ? unpublish : publish)}
            options={{ preserveScroll: true }}
        >
            {({ processing }) => (
                <button className="panel-button" disabled={processing}>
                    {published ? texts[1] : texts[0]}
                </button>
            )}
        </Form>
    );
}
