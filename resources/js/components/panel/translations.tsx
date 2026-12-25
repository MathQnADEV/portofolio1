import { useState } from 'react';
import { Field } from '@/components/panel/field';
import type { LocaleCode, TranslatedText } from '@/types';

export type TranslatableField = {
    name: string;
    label: string;
    max: number;
    /** Jumlah baris bila isiannya panjang. */
    rows?: number;
    value?: TranslatedText;
};

type Props = {
    fields: TranslatableField[];
    errors: Record<string, string | undefined>;
};

const LANGUAGES: { code: Exclude<LocaleCode, 'id'>; name: string }[] = [
    { code: 'en', name: 'Inggris' },
    { code: 'ja', name: 'Jepang' },
];

/** Versi Inggris dan Jepang. Dilipat karena boleh menyusul. */
export function Translations({ fields, errors }: Props) {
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
                {LANGUAGES.map(({ code, name: language }) => (
                    <fieldset key={code} className="panel-form">
                        <legend>{language}</legend>
                        {fields.map(({ name, label, max, rows, value }) => (
                            <Field
                                key={name}
                                label={label}
                                error={errors[`${name}.${code}`]}
                            >
                                {(control) => {
                                    const shared = {
                                        ...control,
                                        name: `${name}.${code}`,
                                        lang: code,
                                        maxLength: max,
                                        defaultValue: value?.[code],
                                    };

                                    return rows ? (
                                        <textarea {...shared} rows={rows} />
                                    ) : (
                                        <input {...shared} />
                                    );
                                }}
                            </Field>
                        ))}
                    </fieldset>
                ))}
            </div>
        </details>
    );
}
