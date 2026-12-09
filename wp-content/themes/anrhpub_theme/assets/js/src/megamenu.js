import { MOBILE_BP } from './constants.js';

/**
 * Navigation « îlot » : méga-menus (survol + clic + clavier) et panneau mobile.
 */
export function initMegaNav() {
  var root = document.querySelector('[data-anav]');
  if (!root) {
    return;
  }

  var triggers = Array.prototype.slice.call(root.querySelectorAll('[data-anav-trigger]'));
  var panels = {};
  root.querySelectorAll('[data-anav-panel]').forEach(function (panel) {
    panels[panel.getAttribute('data-anav-panel')] = panel;
  });
  var burger = root.querySelector('[data-anav-burger]');
  var sheet = document.getElementById('anav-sheet');
  var scrim = root.querySelector('[data-anav-scrim]');
  var current = null;
  var openTimer = null;
  var closeTimer = null;
  var canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  function isMobile() {
    return window.innerWidth < MOBILE_BP;
  }

  function triggerFor(key) {
    return triggers.filter(function (t) {
      return t.getAttribute('data-anav-trigger') === key;
    })[0];
  }

  function setScrim(visible) {
    if (scrim) {
      scrim.hidden = !visible;
    }
    root.classList.toggle('is-panel-open', visible);
  }

  function close() {
    if (!current) {
      return;
    }
    var panel = panels[current];
    var trigger = triggerFor(current);
    if (panel) {
      panel.hidden = true;
    }
    if (trigger) {
      trigger.setAttribute('aria-expanded', 'false');
    }
    current = null;
    setScrim(false);
  }

  function open(key, focusPanel) {
    if (current === key) {
      return;
    }
    close();
    var panel = panels[key];
    var trigger = triggerFor(key);
    if (!panel || !trigger) {
      return;
    }
    panel.hidden = false;
    trigger.setAttribute('aria-expanded', 'true');
    current = key;
    setScrim(true);

    if (key === 'search') {
      var input = panel.querySelector('input[type="search"]');
      if (input) {
        window.setTimeout(function () { input.focus(); }, 30);
      }
    } else if (focusPanel) {
      var first = panel.querySelector('a');
      if (first) {
        first.focus();
      }
    }
  }

  function clearTimers() {
    window.clearTimeout(openTimer);
    window.clearTimeout(closeTimer);
  }

  triggers.forEach(function (trigger) {
    var key = trigger.getAttribute('data-anav-trigger');

    trigger.addEventListener('click', function (e) {
      e.preventDefault();
      clearTimers();
      if (current === key) {
        close();
      } else {
        setSheet(false);
        open(key, e.detail === 0);
      }
    });

    if (canHover && key !== 'search') {
      trigger.addEventListener('mouseenter', function () {
        if (isMobile()) {
          return;
        }
        clearTimers();
        openTimer = window.setTimeout(function () { open(key, false); }, current ? 0 : 120);
      });
      trigger.addEventListener('mouseleave', function () {
        window.clearTimeout(openTimer);
      });
    }
  });

  if (canHover) {
    root.addEventListener('mouseleave', function () {
      if (current === 'search') {
        return;
      }
      clearTimers();
      closeTimer = window.setTimeout(close, 260);
    });
    root.addEventListener('mouseenter', function () {
      window.clearTimeout(closeTimer);
    });
  }

  document.addEventListener('click', function (e) {
    if (current && !root.querySelector('.anav__island').contains(e.target)) {
      close();
    }
  });

  if (scrim) {
    scrim.addEventListener('click', function () {
      close();
      setSheet(false);
    });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') {
      return;
    }
    if (current) {
      var trigger = triggerFor(current);
      close();
      if (trigger) {
        trigger.focus();
      }
    } else if (sheet && !sheet.hidden) {
      setSheet(false);
      if (burger) {
        burger.focus();
      }
    }
  });

  function setSheet(openSheet) {
    if (!sheet || !burger) {
      return;
    }
    sheet.hidden = !openSheet;
    burger.setAttribute('aria-expanded', openSheet ? 'true' : 'false');
    root.classList.toggle('is-sheet-open', openSheet);
    document.body.classList.toggle('anav-lock', openSheet);
  }

  if (burger) {
    burger.addEventListener('click', function () {
      close();
      setSheet(sheet ? sheet.hidden : false);
    });
  }

  window.addEventListener('resize', function () {
    if (!isMobile()) {
      setSheet(false);
    }
  });

  var onScroll = function () {
    root.classList.toggle('is-scrolled', window.scrollY > 12);
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
}
