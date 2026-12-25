import { useId, type ReactNode } from 'react';

type Control = {
    id: string;
    'aria-invalid': boolean;
    'aria-describedby': string | undefined;
};

type Props = {
    label: string;
    error?: string;
    /** Menerima atribut yang menghubungkan isian dengan label dan galatnya. */
    children: (control: Control) => ReactNode;
};

/** Label, isian, dan pesan galat. */
export function Field({ label, error, children }: Props) {
    const id = useId();
    const messageId = `${id}-message`;

    return (
        <div className="panel-field">
            <label htmlFor={id}>{label}</label>
            {children({
                id,
                'aria-invalid': error !== undefined,
                'aria-describedby': error ? messageId : undefined,
            })}
            {error && (
                <p id={messageId} role="alert" className="panel-field__error">
                    {error}
                </p>
            )}
        </div>
    );
}
