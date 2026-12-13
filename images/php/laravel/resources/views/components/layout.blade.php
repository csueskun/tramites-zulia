<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inicio')</title>
    <link rel="icon" type="image/x-icon" href="https://www.nortedesantander.gov.co/favicon.ico">
    <link rel="stylesheet" href="{{ asset('https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css') }}"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
    rel="stylesheet" crossorigin="anonymous">
    <link href="{{ asset_versioned('assets/all.css') }}" rel="stylesheet" type="text/css">
    <!-- <link rel="stylesheet" href="{{ asset('assets/general/styles.css') }}"> -->
    <link rel="stylesheet" href="https://cdn.www.gov.co/assets/fonts/icons/Govco-icons.woff2" type="font/woff2">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
        integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
    <link href="{{ asset_versioned('assets/transversal/area-servicio.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset_versioned('assets/transversal/tarjetas.css') }}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{ asset_versioned('assets/form/fix.css') }}">
    <!-- 
    <link href="{{ asset('assets/transversal/alerta-notificacion.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/transversal/barra-superior.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/transversal/volver-arriba.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/transversal/barra-accesibilidad.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/transversal/botones.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/transversal/pie-de-pagina.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/transversal/tipografia.css') }}" rel="stylesheet" type="text/css"> 
    -->
    
    @stack('styles')
</head>

<body>
    <header class="card-body p-0">
        <div class="barra-superior-govco">
            <a href="https://www.gov.co/" target="_blank" rel=noopener
                aria-label="Portal del Estado Colombiano - GOV.CO"></a>
                @if (Auth::check())
                <div class="btn-group user-container">
                    <button type="button" class="btn btn-transparent-primary color-white btn-xsm rounded dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                        <span aria-hidden="true" class="govco-user"></span>
                        <span class="user-label"><strong>{{ Auth::user()->label() }}</strong></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-lg-start">
                        <li class="user-label-xs"><h2 class="dropdown-header h5">{{ Auth::user()->label() }}</h2></li>
                        <li><button class="dropdown-item" type="button" onclick="location.href='/logout'"><span aria-hidden="true" class="govco-door-closed"></span> Cerrar sesión</button></li>
                    </ul>
                </div>
                @endif
                <button type="button" class="btn btn-white-primary btn-xsm rounded idioma-btn-barra-superior-govco" style="visibility: hidden;">EN</button>
        </div>
        <div class="barra-inferior-govco">
          <div class="barra-logos-govco">
                <a href="/" aria-label="Gobernación de Norte de Santander, volver a la página principal"><span class="govco-logo-entidad" aria-hidden="true"></span></a>
          </div>
        </div>
        <div class="border-bottom-govco"></div>
    </header>

    <x-s2mc-button />
    <main class="card no-border-bottom" id="main-content" tabindex="-1">
        <div class="card-body p-4 pt-0">
            <div class="col-lg-12 p-4 text-start">
                <nav aria-label="Miga de pan predeterminada de dos niveles">
                    <ul class="breadcrumb-govco">
                        <li class="breadcrumb-item-govco"><a href="/">Inicio</a></li>
                        @stack('breadcrumb')
                    </ul>
                </nav>
                @yield('content')
                @if ($errors->any() && config('app.debug'))
                <br />
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->getMessages() as $key => $messages)
                        <li><strong>{{ $key }}:</strong> {{ implode(', ', $messages) }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>
    </main>

    <footer class="pie-pagina-govco">
        <div class="first-section">
            <h2>Gobernación de Norte de Santander</h2>
            <div class="logo-container">
                <a href="/" aria-label="Gobernación de Norte de Santander, volver a la página principal"><span class="govco-logo-entidad" aria-hidden="true"></span></a>
            </div>
            <ul class="contact-data-container">
                <li>
                    <p>Dirección: Av 5 Calle 13 y 14 esquina Norte de Santander, Cúcuta </p>
                </li>
                <li>
                    <p>Código postal: 540001</p>
                </li>
                <li>
                    <p>Horario de atención: Lunes a viernes </p>
                    <p>7:30 a.m a 11:30 a.m. y 2:00 p.m. a 5:30 p.m.</p>
                </li>
                <li>
                    <p>Teléfono conmutador: +57 (607) 5956200.</p>
                </li>
                <li>
                    <p>Línea gratuita: 01 8000 185783.</p>
                </li>
                <li>
                    <p>Línea anticorrupción: +57 (607) 5915060.</p>
                </li>
                <li>
                    <p>
                        Correo institucional:
                        <a href="mailto:gobernacion@nortedesantander.gov.co" class="btn-govco link-btn-govco"
                            aria-label="Permite enviar correo" target="_blank">gobernacion@nortedesantander.gov.co</a>
                    </p>
                </li>
                <li>
                    <p>
                        Correo de notificaciones judiciales:
                        <a href="mailto:secjuridica@nortedesantander.gov.co" class="btn-govco link-btn-govco"
                            aria-label="Permite enviar correo" target="_blank">secjuridica@nortedesantander.gov.co</a>
                    </p>
                </li>
            </ul>
            <div class="links-container">
                <a href="https://twitter.com/GoberNorte" target="_blank" role="button" class="btn-govco link-btn-govco" style="width: 123px; height: 33px;"
                    aria-label="enlace al twiter de la entidad">
                    <span class="govco-svg govco-twitter" aria-hidden="true"></span>
                    <span>@GoberNorte</span>
                </a>
                <a href="https://instagram.com/gobernorte" target="_blank" role="button" class="btn-govco link-btn-govco" style="width: 123px; height: 33px;"
                    aria-label="enlace al instagram de la entidad">
                    <span class="govco-svg govco-instagram" aria-hidden="true"></span>
                    <span>@gobernorte</span>
                </a>
                <a href="https://www.facebook.com/GobernaciondeNortedeSantander" target="_blank" role="button" class="btn-govco link-btn-govco" style="width: 123px; height: 33px;"
                    aria-label="enlace al facebook de la entidad">
                    <span class="govco-svg govco-facebook-f" aria-hidden="true"></span>
                    <span>@GobernaciondeNortedeSantander</span>
                </a>
            </div>
            <div class="end-links-container add-link-container">
                <a href="https://www.nortedesantander.gov.co/#/atencion-servicios-ciudadania/pagina/directorio-general" target="_blank" class="btn-govco link-btn-govco" aria-label="Directorio Institucional">Directorio Institucional</a>
            </div>
            <div class="end-links-container">
                <a target="_blank" href="https://www.nortedesantander.gov.co/#/pagina/politicas-de-privacidad-y-terminos-de-uso" class="btn-govco link-btn-govco" aria-label="Políticas de privacidad y términos de uso">Políticas</a>
                <a target="_blank" href="https://www.nortedesantander.gov.co/#/mapa-del-sitio" class="btn-govco link-btn-govco" aria-label="Mapa del sitio">Mapa del sitio</a>
                <a target="_blank" href="https://www.nortedesantander.gov.co/#/pagina/terminos-y-condiciones-de-uso" class="btn-govco link-btn-govco" aria-label="Términos y condiciones de uso">Términos y condiciones</a>
            </div>
        </div>
        <div class="second-section">
            <a href="https://www.colombia.co/" target="_blank" aria-label="enlace a colombia.co">
                <span class="govco-co mt-0" aria-hidden="true"></span>
            </a>
            <span aria-hidden="true" class="separator"></span>
            <a href="https://www.gov.co/" target="_blank" aria-label="enlace a gov.co">
                <span class="govco-logo" aria-hidden="true"></span>
            </a>
        </div>
    </footer>

    <div id="cookie-banner" class="cookie-banner-govco" style="display: none;">
        <div class="cookie-content">
            <div class="cookie-text">
                <span aria-hidden="true" class="govco-svg govco-cookie-bite" style="filter: var(--govcolor-svg-cobalt); width: 24px; height: 24px;"></span>
                <p style="font-size: 14px; margin-left: 8px;">
                    Necesitamos usar cookies para que funcione todo, si permanece aquí acepta su uso, mas informacion en <a class="link-tipografia-govco" style="font-size: 14px;" href="https://www.nortedesantander.gov.co/#/pagina/terminos-y-condiciones-de-uso" aria-label="Términos y condiciones de uso">Términos y Condiciones</a>.
                    Usamos rastreadores los cuales se pueden identificar oprimiendo el boton 'Rastreadores en sitio'.
                </p>
            </div>
            <div class="cookie-buttons">
                <button type="button" class="btn-govco fill-btn-govco" onclick="closeCookieBanner()" aria-label="Acepto el uso de cookies">Acepto el uso de cookies</button>
                <button type="button" class="btn-govco fill-btn-govco" data-bs-toggle="modal" data-bs-target="#modal-rastreadores" aria-label="Rastreadores de Sitio">Rastreadores de Sitio</button>
                <button type="button" class="btn-govco outline-btn-govco" onclick="closeCookieBanner()" aria-label="Rechazar">Rechazar</button>
            </div>
        </div>
    </div>

    <button id="back-to-top" class="btn btn-primary btn-lg" type="button" aria-label="Volver arriba"
        data-bs-toggle="tooltip" data-bs-placement="left" data-bs-original-title="Volver arriba" style="">
        <span>Volver<br>arriba</span>
    </button>
      <div class="position-fixed top-50 translate-middle-y" style="right: 0; z-index: 1200;">
        <div class="barra-accesibilidad-govco d-none d-lg-flex">
          <button class="contrast" aria-label="Cambiar contraste">
            <span aria-hidden="true" class="govco-contrast"></span>
          </button>
          <button class="decrease-font-size" aria-label="Disminuir letra" data-decrease-limit="-5">
            <span aria-hidden="true" class="govco-font-minimize"></span>
          </button>
          <button class="increase-font-size" aria-label="Aumentar letra" data-increase-limit="5">
            <span aria-hidden="true" class="govco-font-maximize"></span>
          </button>
        </div>
      </div>

    <div class="modal fade" id="modal-rastreadores" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-govco">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <h2 id="titulo-modal-rastreadores" class="modal-title-govco h3">Rastreadores utilizados</h2>
                    <p class="mt-2 modal-text-govco mb-3">Este sitio web utiliza los siguientes rastreadores:</p>
                    <ul class="">
                        <li><p class="modal-text-govco mb-2">fonts.gstatic.com</p></li>
                        <li><p class="modal-text-govco mb-2">fonts.googleapis.com</p></li>
                        <li><p class="modal-text-govco mb-2">syndication.twitter.com</p></li>
                        <li><p class="modal-text-govco mb-2">pbs.twimg.com</p></li>
                        <li><p class="modal-text-govco mb-2">abs.twimg.com</p></li>
                        <li><p class="modal-text-govco mb-2">abs-0.twimg.com</p></li>
                    </ul>
                </div>
                <div class="modal-footer modal-footer-govco">
                    <div class="modal-buttons-govco">
                        <button type="button" class="btn btn-primary btn-modal-govco" data-bs-dismiss="modal">Aceptar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js') }}"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="{{ asset_versioned('assets/script.js') }}"></script>
    <script src="{{ asset_versioned('assets/transversal/desplegable-accesible.js') }}"></script>
    <script src="{{ asset_versioned('assets/transversal/barra-accesibilidad.js') }}"></script>
    <script src="{{ asset_versioned('assets/transversal/barra-superior.js') }}"></script>
    <script src="{{ asset_versioned('assets/transversal/volver-arriba.js') }}"></script>
    <script src="{{ asset_versioned('assets/transversal/alerta-notificacion.js') }}"></script>
    <script src="{{ asset_versioned('assets/transversal/barra-accesibilidad.js') }}"></script>
    <script>
        var firstTab = true;
        document.addEventListener('focusin', function (event) {
            // El foco que Bootstrap mueve dentro de un modal abierto no cuenta como navegación:
            // así el botón de saltar sigue disponible en la primera tabulación del usuario.
            if (event.target.closest && event.target.closest('.modal.show')) return;
            firstTab = false;
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Tab') {
                showSkipToMainContent();
            }
        });
        document.addEventListener('DOMContentLoaded', function () {
            function toggleGoToTopButton() {
                const goToTopButton = document.getElementById('back-to-top');
                if (!goToTopButton) return;
                const scrollTop = window.scrollY;
                if (scrollTop > 100) {
                    goToTopButton.style.display = 'block';
                } else {
                    goToTopButton.style.display = 'none';
                }
            }
            toggleGoToTopButton();
            window.addEventListener('scroll', toggleGoToTopButton);
            window.addEventListener('resize', toggleGoToTopButton);

        });
    </script>

    <script>
        function closeCookieBanner() {
            document.getElementById('cookie-banner').style.display = 'none';
            localStorage.setItem('cookieConsent', 'true');
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (!localStorage.getItem('cookieConsent')) {
                setTimeout(function() {
                    document.getElementById('cookie-banner').style.display = 'block';
                }, 1000);
            }
        });
    </script>
    @stack('scripts')
    
</body>

</html>