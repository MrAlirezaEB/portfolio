// Text colour that reads on a project/screenshot background, so image placeholders stay visible.
export function textOn(hex) {
    const n = parseInt(String(hex).replace('#', ''), 16);
    if (Number.isNaN(n)) return '#14263F';
    const brightness = (0.299 * (n >> 16) + 0.587 * ((n >> 8) & 255) + 0.114 * (n & 255)) / 255;
    return brightness > 0.5 ? '#14263F' : '#F7F4EC';
}
