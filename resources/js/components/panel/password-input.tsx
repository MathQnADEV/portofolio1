import { Eye, EyeOff } from 'lucide-react';
import { useState, type ComponentProps } from 'react';

export function PasswordInput(props: Omit<ComponentProps<'input'>, 'type'>) {
    const [visible, setVisible] = useState(false);
    const Icon = visible ? EyeOff : Eye;

    return (
        <div className="panel-password">
            <input {...props} type={visible ? 'text' : 'password'} />
            <button
                type="button"
                aria-label={visible ? 'Sembunyikan sandi' : 'Tampilkan sandi'}
                onClick={() => setVisible((current) => !current)}
            >
                <Icon className="size-5" />
            </button>
        </div>
    );
}
