/**
 * Fresh Consultant — all front-end interactivity, grouped by BEM block.
 * Loaded with `defer`; `fcData.ajaxUrl` is provided by wp_localize_script().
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
})();
