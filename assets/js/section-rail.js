/*!
 * Section Rail for Elementor
 * Highlights the section in view, switches to dark colours over dark sections,
 * and (optionally) follows the page language for labels and target sections.
 */
(function () {
  var instances = [];
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- helpers ---------- */

  // Visible = rendered, has size, not visibility:hidden (inherited), and not faded out itself.
  // Ancestors are not walked: that cost a style read per level on every scroll frame.
  function isVisible(el) {
    if (!el || !el.getClientRects().length) return false;
    var r = el.getBoundingClientRect();
    if (r.width === 0 || r.height === 0) return false;
    var cs = getComputedStyle(el);
    return cs.visibility !== 'hidden' && parseFloat(cs.opacity) !== 0;
  }

  function parseJSON(str, fallback) {
    try { return JSON.parse(str); } catch (e) { return fallback; }
  }

  /* ---------- one rail ---------- */

  function Rail(root) {
    this.root = root;
    this.cfg = parseJSON(root.getAttribute('data-srfe-config') || '{}', {});
    this.links = Array.prototype.slice.call(root.querySelectorAll('.srfe__link'));
    this.lang = null;

    var codes = [this.cfg.def || 'en'];
    this.links.forEach(function (a) {
      a._srfeLabels = parseJSON(a.getAttribute('data-labels') || '{}', {});
      a._srfeDefault = a.getAttribute('data-label') || '';
      Object.keys(a._srfeLabels).forEach(function (c) { if (codes.indexOf(c) < 0) codes.push(c); });
    });
    Object.keys(this.cfg.navLabels || {}).forEach(function (c) { if (codes.indexOf(c) < 0) codes.push(c); });
    this.codes = codes;

    var self = this;
    this.links.forEach(function (a) {
      a.addEventListener('click', function (e) {
        var sec = self.section(a.getAttribute('data-target'));
        if (!sec) return; // let the browser handle it
        e.preventDefault();
        e.stopPropagation();
        var y = sec.getBoundingClientRect().top + window.pageYOffset - (self.cfg.offset || 0);
        window.scrollTo({ top: y, behavior: (self.cfg.smooth && !reduce) ? 'smooth' : 'auto' });
        if (self.cfg.hash && sec.id && window.history && history.replaceState) {
          history.replaceState(history.state, '', '#' + sec.id);
        }
      });
    });
  }

  Rail.prototype.suffix = function (code) {
    return String(this.cfg.suffix || '-{lang}').replace('{lang}', code);
  };

  // Current language according to the chosen detection method
  Rail.prototype.currentLang = function () {
    var def = this.cfg.def || 'en';
    if (!this.cfg.multi) return def;
    var codes = this.codes;

    if (this.cfg.detect === 'lsfe') {
      var l = document.documentElement.getAttribute('data-lsfe-lang') || (window.lsfeCore && window.lsfeCore.current);
      // Trust the switch even for languages with no translated labels, so #about-zh is still found
      return l || def;
    }
    if (this.cfg.detect === 'html') {
      var h = (document.documentElement.getAttribute('lang') || '').toLowerCase();
      for (var i = 0; i < codes.length; i++) {
        var c = codes[i].toLowerCase();
        if (h === c || h.indexOf(c + '-') === 0) return codes[i];
      }
      return h.split('-')[0] || def; // e.g. "zh-Hans" -> "zh" when no item has zh labels
    }
    // auto: a visible language copy (e.g. #about-zh) tells us the language
    for (var a = 0; a < this.links.length; a++) {
      var id = this.links[a].getAttribute('data-target');
      for (var k = 0; k < codes.length; k++) {
        if (codes[k] === def) continue;
        var el = document.getElementById(id + this.suffix(codes[k]));
        if (el && isVisible(el)) return codes[k];
      }
    }
    return def;
  };

  // The visible copy of a section: current language first, then the base ID, then other languages
  Rail.prototype.section = function (id) {
    if (!id) return null;
    var def = this.cfg.def || 'en';
    var tries = [];
    if (this.cfg.multi && this.lang && this.lang !== def) tries.push(id + this.suffix(this.lang));
    tries.push(id);
    if (this.cfg.multi) {
      for (var i = 0; i < this.codes.length; i++) {
        if (this.codes[i] !== def && this.codes[i] !== this.lang) tries.push(id + this.suffix(this.codes[i]));
      }
    }
    for (var t = 0; t < tries.length; t++) {
      var el = document.getElementById(tries[t]);
      if (el && isVisible(el)) return el;
    }
    return null;
  };

  Rail.prototype.applyLang = function (lang) {
    if (lang === this.lang) return;
    this.lang = lang;
    var def = this.cfg.def || 'en';
    var labels = this.cfg.navLabels || {};
    this.root.setAttribute('aria-label', labels[lang] || labels[def] || this.root.getAttribute('aria-label') || '');
    this.links.forEach(function (a) {
      var text = (lang !== def && a._srfeLabels[lang]) ? a._srfeLabels[lang] : a._srfeDefault;
      var span = a.querySelector('.srfe__label');
      if (span && span.textContent !== text) span.textContent = text;
    });
  };

  Rail.prototype.update = function () {
    var mid = window.innerHeight / 2;
    this.applyLang(this.currentLang());

    // Active = the last listed section whose top has passed the middle of the screen.
    // At the bottom of the page every section counts, so a short last section can still win.
    var atBottom = window.innerHeight + window.pageYOffset >= document.documentElement.scrollHeight - 2;
    var active = null;
    for (var i = 0; i < this.links.length; i++) {
      var sec = this.section(this.links[i].getAttribute('data-target'));
      if (sec && (atBottom || sec.getBoundingClientRect().top <= mid)) active = this.links[i];
    }
    if (!active) active = this.links[0];
    this.links.forEach(function (a) {
      var on = a === active;
      a.classList.toggle('is-active', on);
      if (on) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
    });

    // Dark mode when the middle of the screen sits on an element with the dark class
    var dark = false;
    if (this.cfg.dark) {
      var darks = document.getElementsByClassName(this.cfg.dark);
      for (var d = 0; d < darks.length && !dark; d++) {
        if (this.root.contains(darks[d]) || !isVisible(darks[d])) continue;
        var r = darks[d].getBoundingClientRect();
        if (r.top <= mid && r.bottom > mid) dark = true;
      }
    }
    this.root.classList.toggle('is-dark', dark);
  };

  /* ---------- page-level wiring ---------- */

  var ticking = false;
  function updateAll() {
    instances = instances.filter(function (r) { return document.documentElement.contains(r.root); });
    instances.forEach(function (r) { r.update(); });
  }
  function schedule() {
    if (ticking) return;
    ticking = true;
    (window.requestAnimationFrame || setTimeout)(function () { ticking = false; updateAll(); });
  }

  function init(root) {
    if (!root || root._srfe) return;
    var rail = new Rail(root);
    root._srfe = rail;
    instances.push(rail);
    rail.update();
  }

  function initAll() {
    var roots = document.querySelectorAll('.srfe');
    for (var i = 0; i < roots.length; i++) init(roots[i]);
  }

  window.addEventListener('scroll', schedule, { passive: true });
  window.addEventListener('resize', schedule);
  window.addEventListener('load', schedule);
  // Language Switch for Elementor
  document.addEventListener('lsfe:change', schedule);
  // Other language toggles: re-check after clicks (allowing for fade animations)
  document.addEventListener('click', function () {
    [60, 350, 800].forEach(function (t) { setTimeout(schedule, t); });
  }, true);
  if ('MutationObserver' in window) {
    var mo = new MutationObserver(schedule);
    // Only <html>: watching class/style across <body> fired on every slider or motion-effect frame
    mo.observe(document.documentElement, { attributes: true, attributeFilter: ['lang', 'data-lsfe-lang'] });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAll);
  else initAll();

  // Elementor editor: the widget re-renders whenever a setting changes
  function hookElementor() {
    if (window.elementorFrontend && elementorFrontend.hooks) {
      elementorFrontend.hooks.addAction('frontend/element_ready/srfe-section-rail.default', function ($scope) {
        var el = $scope && $scope[0] ? $scope[0].querySelector('.srfe') : null;
        if (el) init(el);
      });
    }
  }
  if (window.jQuery) jQuery(window).on('elementor/frontend/init', hookElementor);
})();
