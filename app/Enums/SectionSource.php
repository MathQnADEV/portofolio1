<?php

namespace App\Enums;

/**
 * Asal isi sebuah Bagian.
 */
enum SectionSource: string
{
    /** Kabar, tersusun sendiri dari Proyek, Prestasi, dan Sertifikat. */
    case News = 'news';
    case Projects = 'projects';
    case Achievements = 'achievements';
    case Certificates = 'certificates';
    /** Teks About di Profil. Hanya untuk Bagian bawaan. */
    case About = 'about';
    /** Ditulis sendiri di Bagiannya. */
    case Custom = 'custom';

    /** Diambil dari daftar yang bisa panjang, jadi perlu dibatasi jumlahnya. */
    public function isList(): bool
    {
        return ! in_array($this, [self::About, self::Custom], true);
    }
}
