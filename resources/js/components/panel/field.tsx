import { useId, type ReactNode } from 'react';

type Control = {
    id: string;
    'aria-invalid': boolean;
    'aria-describedby': string | undefined;
};

type Props = {
    label: string;
    error?: string;
    /** Petunjuk singkat. Diganti pesan galat bila isiannya salah. */
    hint?: string;
    /** Menerima atribut yang menghubungkan isian dengan label dan galatnya. */
    children: (control: Control) => ReactNode;
};

/** Label, isian, dan pesan galat. */
export function Field({ label, error, hint, children }: Props) {
    const id = useId();
    const messageId = `${id}-message`;

    return (
        <div className="panel-field">
            <label htmlFor={id}>{label}</label>
            {children({
                id,
                'aria-invalid': error !== undefined,
                'aria-describedby': (error ?? hint) ? messageId : undefined,
            })}
            {error ? (
                <p id={messageId} role="alert" className="panel-field__error">
                    {error}
                </p>
            ) : (
                hint && <small id={messageId}>{hint}</small>
            )}
        </div>
    );
}
