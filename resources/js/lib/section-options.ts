import type { Accent, SectionLayout, SectionSource } from '@/types';

export const LAYOUTS: Record<SectionLayout, { text: string; hint: string }> = {
    list: { text: 'Daftar', hint: 'Baris bertanggal dengan gambar kecil' },
    story: { text: 'Cerita', hint: 'Gambar besar dengan teks di atasnya' },
    cards: { text: 'Tumpukan kartu', hint: 'Satu kartu tampil, digeser' },
    posters: { text: 'Pita poster', hint: 'Poster berjajar ke samping' },
};

export const SOURCES: Record<SectionSource, string> = {
    news: 'Kabar',
    projects: 'Proyek',
    achievements: 'Prestasi',
    certificates: 'Sertifikat',
    about: 'Teks About',
    custom: 'Tulis sendiri',
};

export const ACCENTS: Record<Accent, string> = {
    bara: 'Bara',
    salju: 'Salju',
    kuningan: 'Kuningan',
    bata: 'Bata',
    daun: 'Daun',
};

/** Isinya diambil dari daftar yang bisa panjang, jadi jumlahnya dibatasi. */
export function isListSource(source: SectionSource): boolean {
    return source !== 'about' && source !== 'custom';
}
