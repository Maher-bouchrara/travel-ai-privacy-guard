// a piece of text: normal, or a private value with its tag
export type Piece = { text: string; tag?: string };

// "Write to ana@example.com" + "Write to [EMAIL_1]" -> [{ "Write to " }, { "ana@example.com", "[EMAIL_1]" }]
export function findSecrets(text: string, hidden: string): Piece[] {
    const parts = hidden.split(/(\[[A-Z_]+_\d+\])/);
    const pieces: Piece[] = [];
    const known: Record<string, string> = {};
    let position = 0;

    parts.forEach((part, i) => {
        if (i % 2 === 0) {
            if (part) pieces.push({ text: part });
            position += part.length;
            return;
        }
        // a tag: the real value goes up to the next normal text
        const next = parts[i + 1];
        const end = next ? text.indexOf(next, position) : text.length;
        const value = known[part] && text.startsWith(known[part], position) ? known[part] : text.slice(position, end < 0 ? text.length : end);
        known[part] = value;
        pieces.push({ text: value, tag: part });
        position += value.length;
    });
    return pieces;
}

// the answer: find the same values again, and cut the rest word by word
export function cutAnswer(answer: string, secrets: Piece[]): Piece[] {
    const tags = new Map(secrets.filter((piece) => piece.tag && piece.text).map((piece) => [piece.text, piece.tag]));
    const safe = [...tags.keys()].sort((a, b) => b.length - a.length).map((value) => value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'));
    const parts = safe.length ? answer.split(new RegExp(`(${safe.join('|')})`)) : [answer];

    return parts.flatMap((part) => (tags.has(part) ? [{ text: part, tag: tags.get(part) }] : (part.match(/\s*\S+|\s+$/g) ?? []).map((text) => ({ text }))));
}
