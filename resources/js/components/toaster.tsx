import { Toaster as Sonner } from 'sonner';
import { useFlashToast } from '@/hooks/use-flash-toast';

/** Pesan singkat setelah menyimpan. Gayanya ada di panel.css. */
export function Toaster() {
    useFlashToast();

    return <Sonner theme="light" position="bottom-right" />;
}
