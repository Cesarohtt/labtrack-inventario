/*
 * LabInventory - comportamiento del lado del cliente.
 * Sin scripts en línea (compatible con la Content-Security-Policy de la app).
 */
(function () {
  'use strict';

  /* ------------------------------------------------------------------
   * 1. Modo oscuro / claro
   * ---------------------------------------------------------------- */
  var root = document.documentElement;
  var toggle = document.getElementById('themeToggle');

  function applyTheme(theme) {
    root.setAttribute('data-bs-theme', theme);
    if (!toggle) {
      return;
    }
    var isDark = theme === 'dark';
    var label = isDark ? toggle.dataset.labelLight : toggle.dataset.labelDark;
    var icon = toggle.querySelector('i');
    var text = toggle.querySelector('[data-theme-text]');

    if (icon) {
      icon.className = 'bi ' + (isDark ? 'bi-sun-fill' : 'bi-moon-stars-fill');
    }
    if (text) {
      text.textContent = label;
    }
    toggle.setAttribute('aria-label', label);
    toggle.setAttribute('title', label);
  }

  applyTheme(root.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light');

  if (toggle) {
    toggle.addEventListener('click', function () {
      var next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
      try {
        localStorage.setItem('theme', next);
      } catch (e) {
        /* sin almacenamiento: el cambio dura solo esta página */
      }
      applyTheme(next);
    });
  }

  /* ------------------------------------------------------------------
   * 2. Validación de formularios con estilos de Bootstrap
   *    (ayuda al usuario; el servidor vuelve a validar todo)
   * ---------------------------------------------------------------- */
  document.querySelectorAll('form.needs-validation').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
        var firstInvalid = form.querySelector(':invalid');
        if (firstInvalid) {
          firstInvalid.focus();
        }
      }
      form.classList.add('was-validated');
    });
  });

  // Al corregir un campo marcado por el servidor, se quita el error
  // y su mensaje vuelve a ser la ayuda general del campo.
  document.querySelectorAll('.is-invalid').forEach(function (field) {
    var clear = function () {
      field.classList.remove('is-invalid');
      var feedback = document.getElementById(field.id + '-feedback');
      if (feedback && feedback.dataset.hint) {
        feedback.textContent = feedback.dataset.hint;
      }
    };
    field.addEventListener('input', clear, { once: true });
    field.addEventListener('change', clear, { once: true });
  });

  /* ------------------------------------------------------------------
   * 3. Contador de caracteres (observaciones)
   * ---------------------------------------------------------------- */
  document.querySelectorAll('textarea[data-counter]').forEach(function (textarea) {
    var counter = document.getElementById(textarea.dataset.counter);
    var max = textarea.getAttribute('maxlength');
    if (!counter || !max) {
      return;
    }
    var update = function () {
      counter.textContent = textarea.value.length + '/' + max;
    };
    textarea.addEventListener('input', update);
    update();
  });

  /* ------------------------------------------------------------------
   * 4. Modal de eliminación: recibe id y nombre del botón que lo abrió
   *    (textContent evita inyectar HTML)
   * ---------------------------------------------------------------- */
  var deleteModal = document.getElementById('deleteModal');
  if (deleteModal) {
    deleteModal.addEventListener('show.bs.modal', function (event) {
      var trigger = event.relatedTarget;
      if (!trigger) {
        return;
      }
      document.getElementById('deleteId').value = trigger.getAttribute('data-id') || '';
      document.getElementById('deleteName').textContent = trigger.getAttribute('data-name') || '';
    });
  }

  /* ------------------------------------------------------------------
   * 5. Envío automático de selects marcados con data-auto-submit
   * ---------------------------------------------------------------- */
  document.querySelectorAll('[data-auto-submit]').forEach(function (select) {
    select.addEventListener('change', function () {
      if (select.form) {
        select.form.submit();
      }
    });
  });

  /* ------------------------------------------------------------------
   * 6. Ocultar automáticamente los mensajes de éxito
   * ---------------------------------------------------------------- */
  document.querySelectorAll('.alert[data-autohide]').forEach(function (alert) {
    window.setTimeout(function () {
      if (window.bootstrap && document.body.contains(alert)) {
        window.bootstrap.Alert.getOrCreateInstance(alert).close();
      }
    }, 6000);
  });
})();
