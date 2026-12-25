/** Mewarnai kata yang diapit tanda bintang, misalnya `*keamanannya*`. */
export function Emphasis({ text }: { text: string }) {
    return text
        .split(/\*([^*]+)\*/)
        .map((piece, index) =>
            index % 2 === 1 ? <em key={index}>{piece}</em> : piece,
        );
}
