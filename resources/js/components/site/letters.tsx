/** Huruf naik satu per satu dari bawah garis. Pembaca layar mendapat teks utuhnya dari tempat lain. */
export function Letters({ text }: { text: string }) {
    return [...new Intl.Segmenter().segment(text)].map(({ segment }, index) => (
        <span key={index} style={{ animationDelay: `${index * 0.05}s` }}>
            {segment}
        </span>
    ));
}
