import { useId, type ComponentProps } from 'react';

type Props = Omit<ComponentProps<'input'>, 'type' | 'id'> & {
    title: string;
    hint: string;
    errors?: string[];
};

/** Kotak putus-putus untuk memilih atau menjatuhkan file. */
export function UploadBox({ title, hint, errors = [], ...input }: Props) {
    const id = useId();

    return (
        <div className="panel-upload">
            <label htmlFor={id}>
                <b>{title}</b>
                <small id={`${id}-hint`}>{hint}</small>
            </label>
            {/* Menutupi seluruh kotak, jadi menyeret file ke sini ditangani browser. */}
            <input
                {...input}
                id={id}
                type="file"
                aria-describedby={`${id}-hint`}
            />
            {errors.length > 0 && (
                <ul role="alert" className="panel-field__error">
                    {errors.map((error) => (
                        <li key={error}>{error}</li>
                    ))}
                </ul>
            )}
        </div>
    );
}
