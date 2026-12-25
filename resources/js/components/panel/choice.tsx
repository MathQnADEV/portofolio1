import type { ReactNode } from 'react';

type Option<T extends string> = {
    value: T;
    text: string;
    /** Penjelasan singkat di bawah namanya. */
    hint?: string;
    /** Contoh yang tampil sebelum namanya, misalnya warna. */
    sample?: ReactNode;
};

type Props<T extends string> = {
    label: string;
    name: string;
    options: Option<T>[];
    defaultValue: NoInfer<T>;
    error?: string;
    onChange?: (value: T) => void;
};

/** Pilihan pendek sebagai deretan kotak, bukan daftar turun. */
export function Choice<T extends string>({
    label,
    name,
    options,
    defaultValue,
    error,
    onChange,
}: Props<T>) {
    return (
        <fieldset className="panel-choice">
            <legend>{label}</legend>
            <div>
                {options.map(({ value, text, hint, sample }) => (
                    <label key={value}>
                        <input
                            type="radio"
                            name={name}
                            value={value}
                            defaultChecked={value === defaultValue}
                            onChange={() => onChange?.(value)}
                        />
                        {sample}
                        <span>
                            {text}
                            {hint && <small>{hint}</small>}
                        </span>
                    </label>
                ))}
            </div>
            {error && (
                <p role="alert" className="panel-field__error">
                    {error}
                </p>
            )}
        </fieldset>
    );
}
