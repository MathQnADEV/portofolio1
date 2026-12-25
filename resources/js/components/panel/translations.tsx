import { useState } from 'react';
import { Field } from '@/components/panel/field';
import type { LocaleCode, TranslatedText } from '@/types';

export type TranslatableField = {
    name: string;
    label: string;
    max: number;
    hint?: string;
    /** Versi Indonesianya pun boleh kosong. */
    optional?: boolean;
    /** Jumlah baris bila isiannya panjang. */
    rows?: number;
    value?: TranslatedText;
};

type Errors = Record<string, string | undefined>;

const LANGUAGES: { code: Exclude<LocaleCode, 'id'>; name: string }[] = [
    { code: 'en', name: 'Inggris' },
    { code: 'ja', name: 'Jepang' },
];

/** Satu isian dalam satu bahasa. Yang wajib paling banyak versi Indonesianya. */
export function TranslatableInput({
    field: { name, label, max, hint, optional, rows, value },
    code,
    errors,
}: {
    field: TranslatableField;
    code: LocaleCode;
    errors: Errors;
}) {
    const isSource = code === 'id';

    return (
        <Field
            label={label}
            hint={isSource ? hint : undefined}
            error={
                errors[`${name}.${code}`] ??
                (isSource ? errors[name] : undefined)
            }
        >
            {(control) => {
                const shared = {
                    ...control,
                    name: `${name}.${code}`,
                    lang: code,
                    maxLength: max,
                    required: isSource && !optional,
                    defaultValue: value?.[code],
                };

                return rows ? (
                    <textarea {...shared} rows={rows} />
                ) : (
                    <input {...shared} />
                );
            }}
        </Field>
    );
}

/** Versi Inggris dan Jepang. Dilipat karena boleh menyusul. */
export function Translations({
    fields,
    errors,
}: {
    fields: TranslatableField[];
    errors: Errors;
}) {
    const [open, setOpen] = useState(false);
    const hasError = LANGUAGES.some(({ code }) =>
        fields.some(({ name }) => errors[`${name}.${code}`]),
    );

    return (
        <details
            className="panel-details"
            open={open || hasError}
            onToggle={(event) => setOpen(event.currentTarget.open)}
        >
            <summary>
                <h2>Terjemahan</h2>
                <span className="panel-details__note">
                    {LANGUAGES.map(({ code, name }) => {
                        const filled = fields.filter(
                            ({ value }) => value?.[code],
                        ).length;

                        return (
                            <span key={code}>
                                {name} {filled}/{fields.length}
                            </span>
                        );
                    })}
                </span>
            </summary>
            <p>Yang masih kosong tampil dalam bahasa Indonesia.</p>
            <div className="panel-form__pair">
                {LANGUAGES.map(({ code, name }) => (
                    <fieldset key={code} className="panel-form">
                        <legend>{name}</legend>
                        {fields.map((field) => (
                            <TranslatableInput
                                key={field.name}
                                field={field}
                                code={code}
                                errors={errors}
                            />
                        ))}
                    </fieldset>
                ))}
            </div>
        </details>
    );
}
