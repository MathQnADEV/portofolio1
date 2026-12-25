import type { TranslatedText } from './project';

export type ExperienceListItem = {
    id: number;
    place: string;
    role: string;
    startedOn: string;
    /** Kosong berarti masih berjalan. */
    endedOn: string | null;
    isPublished: boolean;
};

export type ExperienceDetails = {
    id: number;
    place: string;
    role: TranslatedText;
    story: TranslatedText;
    /** YYYY-MM */
    startedOn: string;
    endedOn: string | null;
    isCurrent: boolean;
    isPublished: boolean;
};
