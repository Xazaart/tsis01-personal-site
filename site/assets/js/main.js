/* Progressive enhancement only: every page works without this script. */
(function () {
  'use strict';

  var root = document.documentElement;
  root.classList.remove('no-js');
  root.classList.add('js');

  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.addEventListener('DOMContentLoaded', function () {
    initMenu();
    initReveal();
    initForm();
    focusFormResult();
  });

  /* ---------- mobile menu ---------- */
  function initMenu() {
    var button = document.querySelector('.menu-toggle');
    var nav = document.getElementById('site-nav');
    if (!button || !nav) return;

    function setOpen(open) {
      button.setAttribute('aria-expanded', String(open));
      nav.classList.toggle('is-open', open);
    }

    setOpen(false);
    button.addEventListener('click', function () {
      setOpen(button.getAttribute('aria-expanded') !== 'true');
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
        setOpen(false);
        button.focus();
      }
    });
  }

  /* ---------- reveal on scroll ---------- */
  function initReveal() {
    var items = document.querySelectorAll('.reveal');
    if (reduceMotion || !('IntersectionObserver' in window)) {
      items.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -40px 0px', threshold: 0.05 });
    items.forEach(function (el) { observer.observe(el); });
  }

  /* ---------- contact form: instant feedback (server still validates) ---------- */
  function initForm() {
    var form = document.querySelector('form.form');
    if (!form) return;
    var msg = form.dataset;
    var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function length(value) { return Array.from(value).length; }

    var rules = {
      name: function (v) {
        if (!v) return msg.msgNameRequired;
        if (length(v) < 2 || length(v) > 80) return msg.msgNameLength;
        return '';
      },
      email: function (v) {
        if (!v) return msg.msgEmailRequired;
        if (v.length > 254 || !emailRe.test(v)) return msg.msgEmailInvalid;
        return '';
      },
      message: function (v) {
        if (!v) return msg.msgMessageRequired;
        if (length(v) < 10 || length(v) > 2000) return msg.msgMessageLength;
        return '';
      }
    };

    function check(field) {
      var input = form.elements[field];
      var error = document.getElementById(field + '-error');
      var text = rules[field](input.value.trim());
      var described = (input.getAttribute('aria-describedby') || '').split(' ').filter(function (id) {
        return id && id !== field + '-error';
      });
      if (text) {
        input.setAttribute('aria-invalid', 'true');
        described.push(field + '-error');
        error.textContent = text;
        error.hidden = false;
      } else {
        input.removeAttribute('aria-invalid');
        error.textContent = '';
        error.hidden = true;
      }
      if (described.length) input.setAttribute('aria-describedby', described.join(' '));
      else input.removeAttribute('aria-describedby');
      return !text;
    }

    Object.keys(rules).forEach(function (field) {
      var input = form.elements[field];
      input.addEventListener('blur', function () { if (input.value) check(field); });
      input.addEventListener('input', function () {
        if (input.getAttribute('aria-invalid') === 'true') check(field);
      });
    });

    form.addEventListener('submit', function (event) {
      var firstInvalid = null;
      Object.keys(rules).forEach(function (field) {
        if (!check(field) && !firstInvalid) firstInvalid = form.elements[field];
      });
      if (firstInvalid) {
        event.preventDefault();
        firstInvalid.focus();
      }
    });
  }

  function focusFormResult() {
    var result = document.getElementById('form-result');
    if (result) result.focus();
  }
})();
