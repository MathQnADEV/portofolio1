type Props = {
    label: string;
    name: string;
    options: { value: string; text: string }[];
    defaultValue: string;
    error?: string;
};

/** Pilihan pendek sebagai deretan kotak, bukan daftar turun. */
export function Choice({ label, name, options, defaultValue, error }: Props) {
    return (
        <fieldset className="panel-choice">
            <legend>{label}</legend>
            <div>
                {options.map(({ value, text }) => (
                    <label key={value}>
                        <input
                            type="radio"
                            name={name}
                            value={value}
                            defaultChecked={value === defaultValue}
                        />
                        {text}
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
