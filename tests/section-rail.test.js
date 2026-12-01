// Run: node --test tests/section-rail.test.js
const test = require('node:test');
const assert = require('node:assert');
const fs = require('node:fs');
const vm = require('node:vm');

const src = fs.readFileSync(__dirname + '/../assets/js/section-rail.js', 'utf8');

// Load the rail into a fake page.
// sections: { id: { top, height, visible } } in page coordinates; links: target IDs in rail order.
function load({ cfg, sections, links, htmlAttrs = {}, scrollY = 0, innerHeight = 800, scrollHeight = 10000, hash = '' }) {
  const els = {};
  for (const [id, s] of Object.entries(sections)) {
    const visible = s.visible !== false;
    els[id] = {
      id,
      getClientRects: () => (visible ? [1] : []),
      getBoundingClientRect: () => ({
        width: visible ? 100 : 0,
        height: visible ? s.height : 0,
        top: s.top - scrollY,
        bottom: s.top - scrollY + s.height,
      }),
    };
  }
  const linkEls = links.map((target) => {
    const cls = new Set();
    return {
      target,
      cls,
      getAttribute: (k) => ({ 'data-labels': '{}', 'data-label': target, 'data-target': target })[k],
      addEventListener() {},
      querySelector: () => ({ textContent: target }),
      classList: { toggle: (c, on) => (on ? cls.add(c) : cls.delete(c)) },
      setAttribute() {},
      removeAttribute() {},
    };
  });
  const root = {
    getAttribute: (k) => (k === 'data-srfe-config' ? JSON.stringify(cfg) : null),
    querySelectorAll: () => linkEls,
    setAttribute() {},
    classList: { toggle() {} },
    contains: () => false,
  };
  const listeners = {};
  const scrolls = [];
  const ctx = {
    window: {
      addEventListener: (type, fn) => (listeners[type] = listeners[type] || []).push(fn),
      scrollTo: (o) => scrolls.push(o.top),
      requestAnimationFrame() {}, // scheduled updates are not needed in these tests
      location: { hash },
      innerHeight,
      pageYOffset: scrollY,
    },
    document: {
      readyState: 'complete',
      documentElement: { scrollHeight, getAttribute: (k) => htmlAttrs[k] || null, contains: () => true },
      addEventListener() {},
      querySelectorAll: () => [root],
      getElementById: (id) => els[id] || null,
      getElementsByClassName: () => [],
    },
    getComputedStyle: () => ({ visibility: 'visible', opacity: '1' }),
  };
  vm.runInNewContext(src, ctx);
  return {
    rail: root._srfe,
    active: () => linkEls.find((l) => l.cls.has('is-active')).target,
    fire: (type) => (listeners[type] || []).forEach((fn) => fn()),
    scrolls,
  };
}

// #about is hidden (English copy), #about-zh is shown; no item has zh labels
const multi = (detect, htmlAttrs) => load({
  cfg: { multi: true, def: 'en', suffix: '-{lang}', detect, navLabels: { en: 'Nav' } },
  sections: { about: { top: 0, height: 500, visible: false }, 'about-zh': { top: 0, height: 500 } },
  links: ['about'],
  htmlAttrs,
});

test('lsfe: finds #about-zh even when no item has zh labels', () => {
  const { rail } = multi('lsfe', { 'data-lsfe-lang': 'zh' });
  assert.strictEqual(rail.lang, 'zh');
  assert.strictEqual(rail.section('about').id, 'about-zh');
});

test('html: "zh-Hans" maps to zh even when no item has zh labels', () => {
  const { rail } = multi('html', { lang: 'zh-Hans' });
  assert.strictEqual(rail.lang, 'zh');
  assert.strictEqual(rail.section('about').id, 'about-zh');
});

// About is long (1000..2500), Contact is short (2500..2800) at the very end of the page
const page = (scrollY) => load({
  cfg: { def: 'en' },
  sections: { about: { top: 1000, height: 1500 }, contact: { top: 2500, height: 300 } },
  links: ['about', 'contact'],
  scrollY,
  scrollHeight: 2800,
});

test('middle of the page: the section past the middle is active', () => {
  assert.strictEqual(page(1200).active(), 'about');
});

test('bottom of the page: a short last section is still active', () => {
  // Max scroll is 2000: Contact top sits at 500, below the middle (400)
  assert.strictEqual(page(2000).active(), 'contact');
});

// Shared link opened in the other language: the hash points at a hidden copy
const shared = (hash, lsfeLang) => load({
  cfg: { multi: true, def: 'en', suffix: '-{lang}', detect: 'lsfe', offset: 80 },
  sections: {
    about: { top: 1000, height: 500, visible: lsfeLang === 'en' },
    'about-zh': { top: 1200, height: 400, visible: lsfeLang === 'zh' },
  },
  links: ['about'],
  htmlAttrs: { 'data-lsfe-lang': lsfeLang },
  hash,
});

test('hash #about-zh opened in English scrolls to the visible #about', () => {
  const p = shared('#about-zh', 'en');
  p.fire('load');
  assert.deepStrictEqual(p.scrolls, [1000 - 80]);
});

test('hash #about opened in Chinese scrolls to the visible #about-zh', () => {
  const p = shared('#about', 'zh');
  p.fire('load');
  assert.deepStrictEqual(p.scrolls, [1200 - 80]);
});

test('hash that points at a visible section is left to the browser', () => {
  const p = shared('#about-zh', 'zh');
  p.fire('load');
  assert.deepStrictEqual(p.scrolls, []);
});
