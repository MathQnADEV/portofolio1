import type { TranslatedText } from './project';

export type CertificateListItem = {
    id: number;
    name: string;
    issuer: string;
    credentialId: string | null;
    issuedOn: string;
    expiresOn: string | null;
    isExpired: boolean;
    isPublished: boolean;
};

export type CertificateDetails = {
    id: number;
    name: TranslatedText;
    issuer: string;
    /** YYYY-MM-DD */
    issuedOn: string;
    expiresOn: string | null;
    credentialId: string | null;
    credentialUrl: string | null;
    isPinned: boolean;
    image: { url: string; width: number; height: number } | null;
    hasPdf: boolean;
    isExpired: boolean;
    isPublished: boolean;
};
