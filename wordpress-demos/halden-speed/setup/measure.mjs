// node measure.mjs OUT_DIR RUNS mobile|desktop name=url [name=url ...]
// Runs Lighthouse in turn on each address and keeps the median run's full report.
import fs from 'node:fs';
import lighthouse, { desktopConfig } from 'lighthouse';
import * as chromeLauncher from 'chrome-launcher';
const [out, runs, form, ...targets] = process.argv.slice(2);
fs.mkdirSync(out, { recursive: true });
const all = {};
for (let i = 0; i < Number(runs); i++) {
	for (const target of targets) {
		const at = target.indexOf('='), name = target.slice(0, at), url = target.slice(at + 1);
		const chrome = await chromeLauncher.launch({ chromeFlags: ['--headless=new', '--no-sandbox'] });
		const result = await lighthouse(url, { port: chrome.port, output: 'html', onlyCategories: ['performance'], logLevel: 'error' }, form === 'desktop' ? desktopConfig : undefined);
		await chrome.kill();
		if (result.lhr.runtimeError) throw new Error(result.lhr.runtimeError.message); // a crashed run is not a result
		const a = result.lhr.audits, v = (id) => a[id].numericValue;
		(all[name] ??= []).push({
			score: Math.round(result.lhr.categories.performance.score * 100),
			fcp: Math.round(v('first-contentful-paint')), lcp: Math.round(v('largest-contentful-paint')), si: Math.round(v('speed-index')),
			tbt: Math.round(v('total-blocking-time')), cls: +v('cumulative-layout-shift').toFixed(3), bytes: v('total-byte-weight'),
			requests: a['network-requests'].details.items.length, ttfb: Math.round(a['server-response-time'].numericValue), html: result.report, lhr: result.lhr,
		});
		const r = all[name].at(-1); console.log(form, name, i + 1, r.score, r.fcp, r.lcp, r.si, r.tbt, r.cls, r.bytes, r.requests, r.ttfb);
	}
}
const summary = {};
for (const [name, list] of Object.entries(all)) {
	list.sort((x, y) => x.score - y.score || y.lcp - x.lcp);
	const { html, lhr, ...median } = list[Math.floor(list.length / 2)];
	summary[name] = { median, scores: list.map((r) => r.score), lighthouse: lhr.lighthouseVersion, chrome: lhr.environment.hostUserAgent, throttling: lhr.configSettings.throttling };
	fs.writeFileSync(`${out}/${name}-${form}.html`, html);
	fs.writeFileSync(`${out}/${name}-${form}.json`, JSON.stringify(lhr));
}
fs.writeFileSync(`${out}/summary-${form}.json`, JSON.stringify(summary, null, 2));
console.log(JSON.stringify(summary, null, 1));
