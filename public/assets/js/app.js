/**
 * public/assets/js/app.js
 * ---------------------------------------------------------
 * JS mínimo para Fase 1: cierre automático de alertas y
 * soporte para un botón de menú móvil en fases futuras
 * (el sidebar ya tiene la clase .abierto preparada en el CSS).
 * ---------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', function () {
    // Oculta automáticamente los mensajes de éxito/error después de unos segundos.
    document.querySelectorAll('.alert').forEach(function (alerta) {
        setTimeout(function () {
            alerta.style.transition = 'opacity .4s';
            alerta.style.opacity = '0';
            setTimeout(function () { alerta.remove(); }, 400);
        }, 4000);
    });

    // Botón de menú para móvil (se agregará al header cuando se necesite).
    var toggle = document.querySelector('[data-sidebar-toggle]');
    var sidebar = document.querySelector('.sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('abierto');
        });
    }
});
