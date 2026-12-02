// Regenerates resources/brand-icons/ from lucide-react.
//   icons.json  - SVG markup per icon, used for /favicon.svg
//   <key>.png   - black-on-transparent 512px masks, tinted by PHP for .ico / apple-touch-icon
// Usage: node scripts/build-brand-icons.mjs   (needs Microsoft Edge or Chrome installed)
// To add an icon: add it to ICONS here and to resources/js/lib/brand-icons.ts, then rerun.
import { spawn } from 'node:child_process';
import { existsSync, mkdirSync, writeFileSync } from 'node:fs';
import { createElement } from 'react';
import { renderToStaticMarkup } from 'react-dom/server';
import * as Lucide from 'lucide-react';

export const ICONS = {
    droplets: 'Droplets',
    wrench: 'Wrench',
    flame: 'Flame',
    zap: 'Zap',
    hammer: 'Hammer',
    'paint-roller': 'PaintRoller',
    house: 'House',
    scissors: 'Scissors',
    sparkles: 'Sparkles',
    flower: 'Flower2',
    coffee: 'Coffee',
    utensils: 'Utensils',
    stethoscope: 'Stethoscope',
    'heart-pulse': 'HeartPulse',
    smile: 'Smile',
    'graduation-cap': 'GraduationCap',
    'book-open': 'BookOpen',
    car: 'Car',
    leaf: 'Leaf',
    'paw-print': 'PawPrint',
    dumbbell: 'Dumbbell',
    camera: 'Camera',
};

const out = new URL('../resources/brand-icons/', import.meta.url);
mkdirSync(out, { recursive: true });

// Inner SVG elements of each 24x24 lucide icon.
const markup = {};
for (const [key, name] of Object.entries(ICONS)) {
    const svg = renderToStaticMarkup(createElement(Lucide[name]));
    markup[key] = svg.replace(/^<svg[^>]*>/, '').replace(/<\/svg>$/, '');
}
writeFileSync(
    new URL('icons.json', out),
    JSON.stringify(markup, null, 2) + '\n',
);

// Same placement as App\Support\Favicon: the 24-unit icon in a 56-unit box centred on a 100-unit canvas.
const wrap = (inner) =>
    `<svg xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 100 100"><g transform="translate(22 22) scale(2.3333)" fill="none" stroke="#000" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">${inner}</g></svg>`;

const browsers = [
    'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',
    'C:/Program Files/Google/Chrome/Application/chrome.exe',
    '/usr/bin/google-chrome',
    '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
];
const exe = browsers.find((b) => existsSync(b));
if (!exe) {
    console.error(
        'No Edge/Chrome found; icons.json written, PNG masks not rebuilt.',
    );
    process.exit(1);
}

const profile = new URL(
    '../storage/framework/cache/icon-browser/',
    import.meta.url,
);
const proc = spawn(exe, [
    '--headless=new',
    '--remote-debugging-port=9334',
    `--user-data-dir=${profile.pathname.replace(/^\/([A-Z]:)/, '$1')}`,
    'about:blank',
]);
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

let wsUrl;
for (let i = 0; i < 40 && !wsUrl; i++) {
    await sleep(250);
    try {
        const list = await (
            await fetch('http://127.0.0.1:9334/json/list')
        ).json();
        wsUrl = list.find((t) => t.type === 'page')?.webSocketDebuggerUrl;
    } catch {
        // browser still starting
    }
}
const ws = new WebSocket(wsUrl);
await new Promise((r) => (ws.onopen = r));
let id = 0;
const pending = new Map();
ws.onmessage = (e) => {
    const m = JSON.parse(e.data);
    pending.get(m.id)?.(m);
    pending.delete(m.id);
};
const send = (method, params = {}) =>
    new Promise((r) => {
        const i = ++id;
        pending.set(i, r);
        ws.send(JSON.stringify({ id: i, method, params }));
    });

await send('Emulation.setDeviceMetricsOverride', {
    width: 512,
    height: 512,
    deviceScaleFactor: 1,
    mobile: false,
});
await send('Emulation.setDefaultBackgroundColorOverride', {
    color: { r: 0, g: 0, b: 0, a: 0 },
});
for (const [key, inner] of Object.entries(markup)) {
    const html = `<html><body style="margin:0;background:transparent">${wrap(inner)}</body></html>`;
    await send('Page.navigate', {
        url: 'data:text/html;base64,' + Buffer.from(html).toString('base64'),
    });
    await sleep(300);
    const shot = await send('Page.captureScreenshot', {
        format: 'png',
        clip: { x: 0, y: 0, width: 512, height: 512, scale: 1 },
    });
    writeFileSync(
        new URL(`${key}.png`, out),
        Buffer.from(shot.result.data, 'base64'),
    );
}

ws.close();
proc.kill();
console.log(`Built ${Object.keys(markup).length} brand icons.`);
process.exit(0);
