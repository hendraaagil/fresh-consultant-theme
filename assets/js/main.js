/**
 * Fresh Consultant — all front-end interactivity, grouped by BEM block.
 * Loaded with `defer`; `fcData` (ajaxUrl, i18n) is provided by wp_localize_script().
 */
(() => {
  'use strict';

  /* site-header & nav */
  const header = document.querySelector('.site-header');
  if (!header) return;

  const burger = header.querySelector('.site-header__burger');
  const menu = header.querySelector('.site-header__menu');
  const desktop = window.matchMedia('(min-width: 1024px)');
  const openToggles = () => header.querySelectorAll('.nav__toggle[aria-expanded="true"]');
  const setToggle = (toggle, open) => {
    toggle.setAttribute('aria-expanded', String(open));
    if (open) delete toggle.nextElementSibling.dataset.dismissed;
  };

  const setMenu = (open) => {
    setToggle(burger, open);
    header.classList.toggle('site-header--open', open);
    // The panel covers the page: keep focus and clicks out of what is behind it.
    document.querySelectorAll('#main, .site-footer').forEach((el) => { el.inert = open; });
    if (!open) openToggles().forEach((toggle) => setToggle(toggle, false));
  };

  const onScroll = () => header.classList.toggle('site-header--scrolled', window.scrollY > 8);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  burger.addEventListener('click', () => setMenu(burger.getAttribute('aria-expanded') !== 'true'));
  menu.addEventListener('click', (event) => {
    const toggle = event.target.closest('.nav__toggle');
    if (toggle) setToggle(toggle, toggle.getAttribute('aria-expanded') !== 'true');
    else if (event.target.closest('a')) setMenu(false);
  });

  // Close on outside click.
  document.addEventListener('click', (event) => {
    if (!header.contains(event.target)) setMenu(false);
    openToggles().forEach((toggle) => {
      if (desktop.matches && !toggle.parentElement.contains(event.target)) setToggle(toggle, false);
    });
  });

  // Desktop dropdown closes when focus moves on. Not on mobile: iOS blurs before a link tap lands.
  header.addEventListener('focusout', (event) => {
    if (!desktop.matches || !event.relatedTarget) return;
    openToggles().forEach((toggle) => {
      if (!toggle.parentElement.contains(event.relatedTarget)) setToggle(toggle, false);
    });
  });

  document.addEventListener('keydown', (event) => {
    // An open popover takes Escape first (native).
    if (event.key !== 'Escape' || document.querySelector(':popover-open')) return;
    if (header.classList.contains('site-header--open')) {
      setMenu(false);
      burger.focus();
      return;
    }
    header.querySelectorAll('.nav__toggle').forEach((toggle) => {
      const item = toggle.parentElement;
      if (!item.matches(':focus-within, :hover') && toggle.getAttribute('aria-expanded') !== 'true') return;
      if (item.contains(document.activeElement)) toggle.focus();
      setToggle(toggle, false);
      toggle.nextElementSibling.dataset.dismissed = '';
    });
  });

  // Leaving a dismissed item re-arms its hover/focus dropdown.
  header.querySelectorAll('.nav__item--has-children').forEach((item) => {
    const rearm = () => delete item.querySelector('.nav__submenu').dataset.dismissed;
    item.addEventListener('mouseleave', rearm);
    item.addEventListener('focusout', (event) => {
      if (!item.contains(event.relatedTarget)) rearm();
    });
  });

  desktop.addEventListener('change', () => setMenu(false));

  // search-popover: close it before a page transition captures the page. Its backdrop
  // does not cover the separately captured header, which would light up on its own.
  window.addEventListener('pageswap', (event) => {
    const popover = event.viewTransition && document.querySelector('.search-popover:popover-open');
    if (!popover) return;
    popover.style.transition = 'none';
    popover.hidePopover();
    popover.style.transition = '';
  });
})();

/* filter-bar: submit as soon as a select changes */
(() => {
  'use strict';

  const form = document.querySelector('.filter-bar__form');
  if (!form) return;

  form.addEventListener('change', (event) => {
    if (event.target.matches('.filter-bar__select')) form.requestSubmit();
  });
  // Back/forward cache restores the changed value over the old results.
  window.addEventListener('pageshow', (event) => {
    if (event.persisted) form.reset();
  });
})();

/* form: validation and AJAX submit for form[data-fc-form] */
(() => {
  'use strict';

  // Message texts come from PHP (data-messages); checks mirror fc_field_error().
  const errorFor = (field) => {
    const messages = JSON.parse(field.dataset.messages || '{}');
    const value = field.value.trim();
    const { badInput, rangeUnderflow, rangeOverflow } = field.validity;
    const pattern = field.getAttribute('pattern');

    if (badInput) return messages.invalid;
    if (!value) return field.required ? messages.required : '';
    if (pattern && !new RegExp(`^(?:${pattern})$`, 'u').test(value)) return messages.pattern;
    if ([...value].length < Number(field.getAttribute('minlength'))) return messages.minlength;
    if (field.type === 'number' && !/^-?\d+$/.test(value)) return messages.invalid;
    if (rangeUnderflow) return messages.min;
    if (rangeOverflow) return messages.max;
    return '';
  };

  const setError = (field, message) => {
    if (message) field.setAttribute('aria-invalid', 'true');
    else field.removeAttribute('aria-invalid');
    field.classList.toggle('form__control--valid', !message && field.value.trim() !== '');
    document.getElementById(`${field.id}-error`).textContent = message;
  };

  const validate = (field) => {
    setError(field, errorFor(field));
    return !field.hasAttribute('aria-invalid');
  };

  // `fc:invalid` fires first so a multi-step form can reveal the field before it is focused.
  const focusField = (field) => {
    field.dispatchEvent(new CustomEvent('fc:invalid', { bubbles: true }));
    field.focus();
  };

  const validateFields = (fields) => {
    const invalid = [...fields].filter((field) => !validate(field));
    if (invalid.length) focusField(invalid[0]);
    return !invalid.length;
  };
  window.fcValidateFields = validateFields;

  document.querySelectorAll('form[data-fc-form]').forEach((form) => {
    const status = form.querySelector('.form__status');
    const controls = form.querySelectorAll('.form__control');
    let pending = false;

    const setStatus = (message) => {
      status.textContent = message;
      status.className = message ? 'form__status form__status--error' : 'form__status';
    };

    form.addEventListener('focusout', (event) => {
      // Moving to a button: an error appearing now would shift it away from the pointer.
      if (!event.target.matches('.form__control') || event.relatedTarget?.matches('button')) return;
      validate(event.target);
    });
    form.addEventListener('input', (event) => {
      if (event.target.getAttribute('aria-invalid') === 'true') validate(event.target);
    });

    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (pending) return;
      setStatus('');
      if (!validateFields(controls)) return;

      const button = event.submitter || form.querySelector('[type="submit"]');
      pending = true;
      button?.classList.add('btn--loading');
      button?.setAttribute('aria-disabled', 'true');

      try {
        const response = await fetch(fcData.ajaxUrl, {
          method: 'POST',
          body: new FormData(form),
          signal: AbortSignal.timeout(30000),
        });
        const { success, data } = await response.json();

        if (success) {
          const panel = form.querySelector('.form__template').content.firstElementChild.cloneNode(true);
          panel.querySelector('.form__success-text').textContent = data.message;
          form.replaceChildren(panel);
          panel.focus({ preventScroll: true });
          panel.scrollIntoView({ block: 'center' });
          return;
        }

        setStatus(data.message);
        const invalid = [...controls].filter((field) => data.errors?.[field.name]);
        invalid.forEach((field) => setError(field, data.errors[field.name]));
        if (invalid.length) focusField(invalid[0]);
      } catch {
        setStatus(fcData.i18n.network);
      } finally {
        pending = false;
        button?.classList.remove('btn--loading');
        button?.removeAttribute('aria-disabled');
      }
    });
  });
})();

/* tabs: scroll-spy, sliding indicator, active tab kept in view */
(() => {
  'use strict';

  const tabs = document.querySelector('.tabs');
  if (!tabs) return;

  const list = tabs.querySelector('.tabs__list');
  const indicator = tabs.querySelector('.tabs__indicator');
  const links = [...tabs.querySelectorAll('.tabs__link')];
  const sections = links.map((link) => document.getElementById(link.hash.slice(1)));
  let active = links[0];
  let observer;

  const place = () => {
    indicator.style.width = `${active.offsetWidth}px`;
    indicator.style.transform = `translateX(${active.offsetLeft}px)`;
  };

  const activate = (link) => {
    if (link === active) return;
    active.removeAttribute('aria-current');
    active = link;
    active.setAttribute('aria-current', 'true');
    place();
    // Not scrollIntoView(): that would also move the page.
    list.scrollTo({ left: active.offsetLeft - (list.clientWidth - active.offsetWidth) / 2 });
  };

  // A 1px line just below where an anchor jump puts a section: whatever crosses it is current.
  const observe = () => {
    observer?.disconnect();
    const line = Math.round((parseFloat(getComputedStyle(tabs).top) || 0) + tabs.offsetHeight + 24);
    observer = new IntersectionObserver((entries) => {
      const hit = entries.find((entry) => entry.isIntersecting);
      if (hit) activate(links[sections.indexOf(hit.target)]);
    }, { rootMargin: `-${line}px 0px -${Math.max(0, window.innerHeight - line - 1)}px 0px` });
    sections.forEach((section) => observer.observe(section));
  };

  new ResizeObserver(place).observe(list);
  window.addEventListener('resize', observe);
  document.fonts.ready.then(place);
  observe();
})();

/* register: step controller of the Kontak form */
(() => {
  'use strict';

  const root = document.querySelector('.register');
  const form = root?.querySelector('form[data-fc-form]');
  if (!form) return;

  const steps = [...form.querySelectorAll('.register__step')];
  const bars = form.querySelectorAll('.register__bar');
  const count = form.querySelector('.register__count');
  const name = form.querySelector('.register__name');
  const prev = form.querySelector('.register__button--prev');
  const next = form.querySelector('.register__button--next');
  const submit = form.querySelector('.register__button--submit');
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const last = steps.length - 1;
  let current = 0;

  const render = () => {
    steps.forEach((step, i) => { step.hidden = i !== current; });
    bars.forEach((bar, i) => bar.classList.toggle('register__bar--filled', i <= current));
    count.textContent = fcData.i18n.stepCount.replace('%1$d', current + 1).replace('%2$d', steps.length);
    name.textContent = steps[current].dataset.caption;
    prev.hidden = current === 0;
    next.hidden = current === last;
    submit.hidden = current !== last;
  };

  const go = (index) => {
    current = index;
    const focusTitle = () => steps[current].querySelector('.register__step-title').focus();
    if (reduced.matches || !document.startViewTransition) {
      steps[current].classList.add('register__step--enter');
      render();
      focusTitle();
      return;
    }
    document.startViewTransition(render).updateCallbackDone.then(focusTitle);
  };

  const advance = () => {
    if (window.fcValidateFields(steps[current].querySelectorAll('.form__control'))) go(current + 1);
  };

  next.addEventListener('click', advance);
  prev.addEventListener('click', () => go(current - 1));

  // Enter would submit the whole form: before the last step it means "Selanjutnya".
  form.addEventListener('keydown', (event) => {
    if (event.key !== 'Enter' || event.isComposing || current === last || !event.target.matches('input.form__control')) return;
    event.preventDefault();
    if (!event.repeat) advance();
  });

  // An invalid field (server errors included) is about to be focused: show its step right away.
  form.addEventListener('fc:invalid', (event) => {
    const index = steps.indexOf(event.target.closest('.register__step'));
    if (index === current) return;
    current = index;
    render();
  });

  root.classList.add('register--steps');
  form.querySelector('.register__progress').hidden = false;
  render();
})();

/*
 * training-card: during a page transition only the thumbnail and title of the card
 * being opened (or returned from) keep their view-transition-name. A named element is
 * lifted out of the page, which would cover the badge and leave it behind the slide.
 */
(() => {
  'use strict';

  const keepOnly = (url) => {
    document.querySelectorAll('.training-card__img, .training-card__title').forEach((el) => {
      el.dataset.transitionName ||= el.style.viewTransitionName;
      const paired = el.closest('a').href === url?.split('#')[0];
      el.style.viewTransitionName = paired ? el.dataset.transitionName : 'none';
    });
  };

  window.addEventListener('pageswap', (event) => {
    if (event.viewTransition) keepOnly(event.activation?.entry.url);
  });
  window.addEventListener('pagereveal', (event) => {
    if (event.viewTransition) keepOnly(window.navigation?.activation?.from?.url);
  });
})();
