import { readFileSync, writeFileSync, mkdirSync, copyFileSync } from 'node:fs';
import { resolve, dirname, basename } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const manifest = JSON.parse(readFileSync(resolve(root, 'public/build/manifest.json'), 'utf8'));
const cssPath = resolve(root, 'public/build', manifest['resources/css/app.css'].file);
let css = readFileSync(cssPath, 'utf8');
const fontDirectory = resolve(root, 'public/assets/fonts');
mkdirSync(fontDirectory, { recursive: true });

// Keep the no-Vite fallback self-contained. The modern WOFF2 font is sufficient.
css = css.replace(/src:url\(\/build\/assets\/([^)]*\.woff2[^)]*)\)[^;]*;/, (match, font) => {
    const filename = font.split('?')[0];
    copyFileSync(resolve(root, 'public/build/assets', filename), resolve(fontDirectory, 'tabler-icons.woff2'));
    return 'src:url(../fonts/tabler-icons.woff2) format("woff2");';
});
css = css.replace(/url\(\/assets\//g, 'url(../');

// Copy remaining Vite-emitted images (for example Leaflet controls/markers) so
// the no-Vite fallback stylesheet works without network access to /build.
const offlineAssetDirectory = resolve(root, 'public/assets/offline');
mkdirSync(offlineAssetDirectory, { recursive: true });
css = css.replace(/url\(\/build\/assets\/([^)]+)\)/g, (match, asset) => {
    const filename = asset.split('?')[0];
    copyFileSync(resolve(root, 'public/build/assets', filename), resolve(offlineAssetDirectory, filename));
    return `url(../offline/${filename})`;
});
if (css.includes('/build/assets/')) throw new Error('Offline CSS still depends on build assets');
writeFileSync(resolve(root, 'public/assets/css/offline.css'), css);
console.log(`Offline stylesheet and icon font generated from ${basename(cssPath)}`);
