/**
 * Desplegables accesibles (GOV.CO) — CC32 (manejable por teclado).
 *
 * Las opciones del desplegable son <li class="dropdown-item" tabindex="0">:
 * con el teclado se llega a ellas con Tab, pero Enter no seleccionaba la opción.
 * Bootstrap se encarga de abrir el menú y de mover el foco con las flechas;
 * aquí solo se añade la selección con Enter o Espacio, que es lo que faltaba.
 *
 * Se aplica a los desplegables de las vistas que usan el componente
 * .desplegable-govco (auth/new-user y solicitudes/nueva).
 */
(function () {
    'use strict';

    function activarOpcion(item) {
        if (item.dataset.accesibleActivado === '1') {
            return;
        }
        item.dataset.accesibleActivado = '1';

        item.addEventListener('keydown', function (event) {
            if (event.key !== 'Enter' && event.key !== ' ' && event.key !== 'Spacebar') {
                return;
            }
            event.preventDefault();

            // Se reutiliza el manejador de clic que ya selecciona la opción.
            item.click();

            // Al seleccionar, el foco vuelve al botón del desplegable.
            const contenedor = item.closest('.desplegable-govco');
            const boton = contenedor ? contenedor.querySelector('button.btn-dropdown') : null;
            if (boton) {
                boton.setAttribute('aria-expanded', 'false');
                boton.focus();
            }
        });
    }

    function inicializar() {
        const opciones = document.querySelectorAll('.desplegable-govco .dropdown-item');
        for (let i = 0; i < opciones.length; i++) {
            activarOpcion(opciones[i]);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', inicializar);
    } else {
        inicializar();
    }
})();
