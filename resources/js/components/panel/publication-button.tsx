import { Form } from '@inertiajs/react';
import type { ComponentProps } from 'react';

type Action = Pick<ComponentProps<typeof Form>, 'action' | 'method'>;

type Props = { published: boolean; publish: Action; unpublish: Action };

/** Mengubah status tanpa menyentuh isi yang sedang diketik. */
export function PublicationButton({ published, publish, unpublish }: Props) {
    return (
        <Form
            {...(published ? unpublish : publish)}
            options={{ preserveScroll: true }}
        >
            {({ processing }) => (
                <button className="panel-button" disabled={processing}>
                    {published ? 'Jadikan draf' : 'Terbitkan'}
                </button>
            )}
        </Form>
    );
}
