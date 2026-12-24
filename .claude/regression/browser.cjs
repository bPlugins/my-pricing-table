/**
 * Screenshots every page from render.php at 3 widths, and compares the editor's CSS (src/Components/Common/Style.js)
 * with the frontend's CSS (render.php) by computed style on the same markup.
 * Usage: node browser.cjs <output-dir>
 */
const fs = require('fs'), path = require('path');
const root = path.resolve(__dirname, '../..'), out = path.resolve(process.argv[2]);
const req = m => require(require.resolve(m, { paths: [root] }));
const webpack = req('webpack'), { chromium } = req('playwright-core');
const React = req('react'), { renderToStaticMarkup } = req('react-dom/server');

const bundle = () => new Promise((ok, no) => webpack({
	mode: 'none', target: 'node', context: root,
	entry: path.join(root, 'src/Components/Common/Style.js'),
	output: { path: out, filename: 'style.cjs', library: { type: 'commonjs2' } },
	resolve: { modules: [path.join(root, 'node_modules'), 'node_modules'] },
	externals: { react: 'commonjs react' },
	module: { rules: [
		{ test: /\.js$/, exclude: /node_modules/, use: { loader: require.resolve('babel-loader', { paths: [root] }), options: { babelrc: false, configFile: false, presets: [[require.resolve('@babel/preset-react', { paths: [root, path.join(root, 'node_modules/@wordpress/babel-preset-default')] }), { runtime: 'classic' }]] } } },
		{ test: /\.svg$/, type: 'asset/source' } ] },
	plugins: [new webpack.ProvidePlugin({ React: 'react' })]
}, (e, s) => e || s.hasErrors() ? no(e || new Error(s.toString({ all: false, errors: true }))) : ok()));

const exe = () => {
	const base = path.join(process.env.LOCALAPPDATA || '', 'ms-playwright');
	const d = fs.readdirSync(base).filter(x => /^chromium_headless_shell-/.test(x)).sort((a, b) => b.split('-')[1] - a.split('-')[1]);
	for (const x of d) for (const p of ['chrome-headless-shell-win64/chrome-headless-shell.exe', 'chrome-win/headless_shell.exe']) { const f = path.join(base, x, p); if (fs.existsSync(f)) return f; }
};
const SIZES = { desktop: 1280, tablet: 800, mobile: 390 };
const read = () => { // runs in the page
	const root = document.querySelector('.bppt-block-N') || document.querySelector('main');
	const pick = ['color', 'background-image', 'background-color', 'font-family', 'font-size', 'font-weight', 'font-style', 'text-transform', 'line-height', 'letter-spacing', 'text-align', 'padding', 'margin', 'border', 'border-radius', 'box-shadow', 'grid-template-columns', 'gap', 'width', 'height'];
	const r = {};
	root.querySelectorAll('*').forEach((el, i) => { if (el.tagName === 'STYLE') return;
		[null, '::before', '::after'].forEach(ps => { const c = getComputedStyle(el, ps); if (ps && c.content === 'none') return;
			pick.forEach(p => { r[`${el.tagName.toLowerCase()}.${(el.className || '').toString().trim().replace(/\s+/g, '.')}${ps || ''} { ${p} } #${i}`] = c.getPropertyValue(p); }); }); });
	const w = getComputedStyle(root); pick.slice(0, -2).forEach(p => { r[`WRAPPER { ${p} } #-1`] = w.getPropertyValue(p); });
	return r;
};
(async () => {
	const fx = JSON.parse(fs.readFileSync(path.join(out, 'fixtures.json')));
	const attrs = Object.fromEntries(Object.entries(JSON.parse(fs.readFileSync(path.join(root, 'src/block.json'))).attributes).map(([k, v]) => [k, v.default]));
	await bundle();
	const M = { exports: {} }; new Function('module', 'exports', 'require', fs.readFileSync(path.join(out, 'style.cjs'), 'utf8'))(M, M.exports, m => m === 'react' ? React : require(m));
	const Style = M.exports.default;
	fs.mkdirSync(path.join(out, 'shots'), { recursive: true });
	const browser = await chromium.launch({ executablePath: exe(), args: ['--font-render-hinting=none', '--disable-lcd-text'] });
	// One shared context with an in-memory cache, so every page gets the same web fonts.
	const context = await browser.newContext(), cache = {}, failed = new Set();
	const get = async (url, headers) => { for (let t = 0; t < 4; t++) { const r = await fetch(url, { headers }).catch(() => null); if (r && r.ok) return { status: 200, headers: { 'content-type': r.headers.get('content-type') || '', 'access-control-allow-origin': '*' }, body: Buffer.from(await r.arrayBuffer()) }; } failed.add(url); return null; };
	await context.route(/^https?:\/\//, async route => { const q = route.request(), u = q.url(); const r = await (cache[u] = cache[u] || get(u, { 'user-agent': q.headers()['user-agent'] })); r ? route.fulfill(r) : route.abort(); });
	const jobs = [];
	for (const f of fs.readdirSync(path.join(out, 'pages'))) for (const s of Object.keys(SIZES)) jobs.push([f.replace('.html', ''), s]);
	const parity = {}, overflow = [], computed = {}, errors = [];
	await Promise.all(Array.from({ length: 4 }, async () => {
		const page = await context.newPage(); let j;
		page.on('pageerror', e => errors.push(String(e)));
		while ((j = jobs.shift())) {
			const [name, size] = j;
			await page.setViewportSize({ width: SIZES[size], height: 900 });
			await page.goto('file:///' + path.join(out, 'pages', name + '.html').replace(/\\/g, '/'), { waitUntil: 'load' });
			// Transitions would give half-way values; fonts must be complete before anything is measured.
			await page.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}' });
			await page.evaluate(async () => { await Promise.all([...document.fonts].map(f => f.load().catch(() => 0))); await document.fonts.ready; await new Promise(r => requestAnimationFrame(() => requestAnimationFrame(r))); });
			await page.screenshot({ path: path.join(out, 'shots', `${name}.${size}.png`), fullPage: true });
			const over = await page.evaluate(() => document.documentElement.scrollWidth - innerWidth); if (over > 0) overflow.push(`${name} ${size}: +${over}px`);
			const a = await page.evaluate(read);
			computed[`${name}.${size}`] = a;
			if (!fx[name] || !a || !(await page.$('.bppt-block-N style'))) continue;
			const js = renderToStaticMarkup(React.createElement(Style, { attributes: { ...attrs, ...fx[name] }, clientId: 'X' })).replace(/^<style>|<\/style>$/g, '').replace(/\.bppt-X/g, '.bppt-block-N');
			await page.evaluate(css => { document.querySelector('.bppt-block-N style').textContent = css; }, js);
			const b = await page.evaluate(read);
			const d = {}; for (const k in a) if (a[k] !== b[k]) d[k.replace(/ #-?\d+$/, '').replace(/\.bppt-plan-\d+/, '')] = { frontend: a[k], editor: b[k] };
			if (Object.keys(d).length) parity[`${name}.${size}`] = d;
		}
	}));
	await browser.close();
	const legacy = {}; // the same shortcode markup under different stylesheet sets
	for (const k in computed) { const m = k.match(/^(legacy-demo-\d)~(v101|blockcss)\.(\w+)$/); if (!m) continue;
		const now = computed[`${m[1]}.${m[3]}`], d = {}; for (const p in now) if (now[p] !== computed[k][p]) d[p.replace(/ #-?\d+$/, '')] = { shortcodeOnly: now[p], [m[2]]: computed[k][p] };
		if (Object.keys(d).length) legacy[k] = d; }
	const w = (f, d) => fs.writeFileSync(path.join(out, f), JSON.stringify(d, null, 1));
	w('parity.json', parity); w('legacy-css.json', legacy); w('computed.json', Object.fromEntries(Object.entries(computed).sort())); w('overflow.json', overflow.sort());
	for (const u of failed) if (/x\.png$/.test(u)) failed.delete(u); // missing on purpose (edge-image-background)
	if (failed.size) console.log('RUN NOT VALID, could not load:\n' + [...failed].join('\n'));
	console.log('shots', fs.readdirSync(path.join(out, 'shots')).length, '| js errors', errors.length, '| editor/frontend mismatches', Object.keys(parity).length); console.log(overflow.sort().join('\n'));
})().catch(e => { console.error(e); process.exit(1); });
