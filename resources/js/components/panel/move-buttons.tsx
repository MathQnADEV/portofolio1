import {
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    ChevronUp,
} from 'lucide-react';
import { useEffect, useRef, useState, type MouseEvent } from 'react';

type Props = {
    /** Nama yang dipindah, untuk dibacakan. */
    name: string;
    index: number;
    count: number;
    direction?: 'vertical' | 'horizontal';
    onMove: (to: number) => void;
};

const STEPS = {
    vertical: [
        { step: -1, text: 'Naikkan', Icon: ChevronUp },
        { step: 1, text: 'Turunkan', Icon: ChevronDown },
    ],
    horizontal: [
        { step: -1, text: 'Majukan', Icon: ChevronLeft },
        { step: 1, text: 'Mundurkan', Icon: ChevronRight },
    ],
};

/** Mengubah urutan dengan tetikus maupun keyboard. */
export function MoveButtons({
    name,
    index,
    count,
    direction = 'vertical',
    onMove,
}: Props) {
    const pressed = useRef<HTMLButtonElement>(null);
    const [moved, setMoved] = useState(false);

    // Browser melepas fokus dari unsur yang dipindah, jadi dikembalikan ke tombol yang tadi ditekan.
    useEffect(() => {
        pressed.current?.focus();
        pressed.current = null;
    }, [index]);

    const move = (event: MouseEvent<HTMLButtonElement>, to: number) => {
        if (to < 0 || to >= count) {
            return;
        }

        pressed.current = event.currentTarget;
        setMoved(true);
        onMove(to);
    };

    return (
        <div className="panel-move">
            {STEPS[direction].map(({ step, text, Icon }) => (
                <button
                    key={step}
                    type="button"
                    aria-label={`${text} ${name}`}
                    // Bukan `disabled`, supaya fokus tidak hilang saat sampai di ujung.
                    aria-disabled={index + step < 0 || index + step >= count}
                    onClick={(event) => move(event, index + step)}
                >
                    <Icon aria-hidden="true" className="size-5" />
                </button>
            ))}
            <span role="status" className="sr-only">
                {moved && `${name} sekarang nomor ${index + 1} dari ${count}`}
            </span>
        </div>
    );
}
