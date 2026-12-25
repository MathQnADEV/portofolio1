import '../../../../css/poster.css';
import '../../../../css/page.css';
import '../../../../css/project.css';
import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';
import { useState, type ReactNode } from 'react';
import { LocaleSwitcher } from '@/components/locale-switcher';
import { Logo } from '@/components/logo';
import { PageClosing } from '@/components/site/page-closing';
import { PhotoButton } from '@/components/site/photo-button';
import { PhotoViewer } from '@/components/site/photo-viewer';
import { posterColours } from '@/components/site/poster-face';
import { PosterGrid } from '@/components/site/poster-grid';
import { ProjectSteps } from '@/components/site/project-steps';
import { RunningText } from '@/components/site/running-text';
import { useTranslations } from '@/hooks/use-translations';
import { home } from '@/routes/site';
import type { LocaleProps, ProjectPageProps } from '@/types';

/** Foto yang muat di samping ceritanya. Sisanya tampil di galeri. */
const BESIDE = 3;

export default function ProjectPage({
    project,
    projects,
    position,
    closing,
}: ProjectPageProps) {
    const t = useTranslations();
    const { locale } = usePage<{ locale: LocaleProps }>().props;
    const [viewed, setViewed] = useState<number | null>(null);
    const { name, photos } = project;
    const others = projects
        .map((entry, index) => ({ entry, number: index + 1 }))
        .filter((_, index) => index !== position);

    const photoButton = (index: number) => (
        <li key={photos[index].url}>
            <PhotoButton
                photo={photos[index]}
                label={t('photos.enlarge', {
                    current: index + 1,
                    total: photos.length,
                })}
                isMain={index === 0}
                onClick={() => setViewed(index)}
            />
        </li>
    );

    return (
        <div className="page" style={posterColours(project.color)}>
            <Head title={name} />
            <main id="top" tabIndex={-1}>
                <article className="project">
                    <ProjectSteps projects={projects} position={position} />
                    <div className="project__bar">
                        <Link
                            href={home.url(locale.current)}
                            className="project__logo"
                            aria-label={t('home.title')}
                        >
                            <Logo />
                        </Link>
                        <LocaleSwitcher />
                    </div>
                    <div className="project__body">
                        {photos.length > 0 && (
                            <div className="frame">
                                <p aria-hidden="true">
                                    <span>PHOTO</span>
                                    {photos.length}
                                </p>
                                <ul>
                                    {photos
                                        .slice(0, BESIDE)
                                        .map((_, index) => photoButton(index))}
                                </ul>
                            </div>
                        )}
                        <div className="project__text">
                            <div className="sheet">
                                <h1>{name}</h1>
                                <p className="sheet__summary">
                                    {project.summary}
                                </p>
                                {project.story
                                    .split(/\n\s*\n/)
                                    .map((paragraph, index) => (
                                        <p key={index}>{paragraph}</p>
                                    ))}
                                <Links project={project} />
                            </div>
                            <div className="facts">
                                <h2 className="sr-only">
                                    {t('projects.facts')}
                                </h2>
                                <dl>
                                    <Fact label={t('projects.role')}>
                                        {project.role}
                                    </Fact>
                                    <Fact label={t('projects.year')}>
                                        {project.year}
                                    </Fact>
                                    {project.technologies.length > 0 && (
                                        <Fact
                                            label={t('projects.technologies')}
                                            isWide
                                        >
                                            {project.technologies.join(', ')}
                                        </Fact>
                                    )}
                                </dl>
                            </div>
                        </div>
                    </div>
                </article>
                {photos.length > BESIDE && (
                    <ul className="gallery">
                        {photos
                            .slice(BESIDE)
                            .map((_, index) => photoButton(index + BESIDE))}
                    </ul>
                )}
                {others.length > 0 && (
                    <section>
                        <RunningText text={name} />
                        <h2 className="sr-only">{t('projects.others')}</h2>
                        <PosterGrid items={others} isSmall />
                    </section>
                )}
            </main>
            <PageClosing {...closing} />
            <PhotoViewer
                photos={photos}
                name={name}
                viewed={viewed}
                onView={setViewed}
            />
        </div>
    );
}

/** Bukti yang bisa dibuka pengunjung. */
function Links({ project }: Pick<ProjectPageProps, 'project'>) {
    const t = useTranslations();
    const links = [
        { url: project.siteUrl, text: t('projects.visit') },
        { url: project.repoUrl, text: t('projects.code') },
    ].filter(({ url }) => url);

    return (
        links.length > 0 && (
            <ul className="sheet__links">
                {links.map(({ url, text }) => (
                    <li key={text}>
                        <a
                            href={url ?? undefined}
                            target="_blank"
                            rel="noreferrer"
                            className="pill"
                        >
                            {text}
                            <span className="sr-only">
                                {' '}
                                ({t('link.new_tab')})
                            </span>
                            <ArrowUpRight aria-hidden="true" />
                        </a>
                    </li>
                ))}
            </ul>
        )
    );
}

function Fact({
    label,
    isWide = false,
    children,
}: {
    label: string;
    isWide?: boolean;
    children: ReactNode;
}) {
    return (
        <div data-wide={isWide || undefined}>
            <dt>
                <span>{label}</span>
            </dt>
            <dd>{children}</dd>
        </div>
    );
}
