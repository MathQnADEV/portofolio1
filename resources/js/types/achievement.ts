import type { TranslatedText } from './project';

export type AchievementListItem = {
    id: number;
    name: string;
    result: string;
    organizer: string;
    year: number;
    hasProof: boolean;
    isPublished: boolean;
};

export type AchievementDetails = {
    id: number;
    name: TranslatedText;
    result: TranslatedText;
    organizer: string;
    year: number;
    isTeam: boolean;
    certificateId: number | null;
    proofUrl: string | null;
    isPinned: boolean;
    isPublished: boolean;
};

/** Sertifikat yang bisa dipilih sebagai bukti. */
export type ProofOption = { id: number; name: string; isPublished: boolean };
