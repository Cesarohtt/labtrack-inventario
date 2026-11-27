/*
 * Aplica el tema (claro u oscuro) lo antes posible para evitar el parpadeo.
 * Se carga en <head> sin defer. Prioridad: preferencia guardada > sistema operativo.
 */
(function () {
  'use strict';

  var theme = null;
  try {
    theme = localStorage.getItem('theme');
  } catch (e) {
    /* localStorage no disponible (modo privado, etc.) */
  }

  if (theme !== 'light' && theme !== 'dark') {
    theme = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }

  document.documentElement.setAttribute('data-bs-theme', theme);
})();
