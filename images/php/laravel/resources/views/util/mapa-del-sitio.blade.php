@extends('components.layout')

@section('title', 'Mapa del sitio')

@push('breadcrumb')
    <li class="breadcrumb-item-govco active" aria-current="page">Mapa del sitio</li>
@endpush

@section('content')


    <div class="new-user-content mt-2" data-content="natural">
        <div class="row justify-content-between">
            <div class="col-lg-8">
                <h1 class="">Mapa del sitio</h1>
                <div class="container-login-alerta-juridica-govco">
                    <div aria-hidden="true" class="icon-informacion-login-govco"></div>
                </div>
                <div class="container-login-opcion-govco mt-4">

                <p>
                    En esta página están todas las secciones de la <strong>Ventanilla Virtual de Trámites</strong> de la Gobernación de Norte de Santander. Elige la sección que necesites.
                </p>

                <nav aria-label="Secciones del mapa del sitio">

                <h2 class="h5">Trámites para la ciudadanía:</h2>
                <ul>
                    <li><a class="link-tipografia-govco" href="/user/home">Inicio y trámites disponibles</a></li>
                    <li><a class="link-tipografia-govco" href="/portafolio">Portafolio de trámites</a></li>
                    <li><a class="link-tipografia-govco" href="/user/solicitudes">Mis solicitudes</a></li>
                    <li><a class="link-tipografia-govco" href="/user/solicitudes">Detalle de una solicitud</a></li>
                    <li><a class="link-tipografia-govco" href="/solicitudes/tutoriales">Tutoriales de trámites</a></li>
                </ul>

                <h2 class="h5">Administración de trámites:</h2>
                <ul>
                    <li><a class="link-tipografia-govco" href="/admin/home">Inicio de administración</a></li>
                    <li><a class="link-tipografia-govco" href="/solicitudes/pendientes">Solicitudes pendientes</a></li>
                    <li><a class="link-tipografia-govco" href="/solicitudes/aceptadas">Solicitudes aceptadas</a></li>
                    <li><a class="link-tipografia-govco" href="/solicitudes/rechazadas">Solicitudes rechazadas</a></li>
                    <li><a class="link-tipografia-govco" href="/solicitudes/consolidadas">Solicitudes consolidadas</a></li>
                    <li><a class="link-tipografia-govco" href="/solicitudes/pagadas">Solicitudes pagadas</a></li>
                    <li><a class="link-tipografia-govco" href="/solicitudes/completas">Solicitudes completadas</a></li>
                    <li><a class="link-tipografia-govco" href="/tramites">Administrar trámites</a></li>
                    <li><a class="link-tipografia-govco" href="/tramites">Editar un trámite</a></li>
                    <li><a class="link-tipografia-govco" href="/admin/reports/master-fees">Reporte de tarifas de trámites</a></li>
                    <li><a class="link-tipografia-govco" href="/admin/reports/users-summary">Reporte de usuarios</a></li>
                </ul>

                <h2 class="h5">Radicador:</h2>
                <ul>
                    <li><a class="link-tipografia-govco" href="/radicador/home">Inicio de radicador</a></li>
                </ul>

                <h2 class="h5">Cuenta y acceso:</h2>
                <ul>
                    <li><a class="link-tipografia-govco" href="/login">Iniciar sesión</a></li>
                    <li><a class="link-tipografia-govco" href="/usuarios/nuevo">Crear cuenta de usuario</a></li>
                    <li><a class="link-tipografia-govco" href="/usuarios/verificar">Verificar correo electrónico</a></li>
                    <li><a class="link-tipografia-govco" href="/forgot-password">Recuperar contraseña</a></li>
                    <li><a class="link-tipografia-govco" href="/reset-password">Restablecer contraseña</a></li>
                </ul>

                <h2 class="h5">Información institucional:</h2>
                <ul>
                    <li><a class="link-tipografia-govco" href="/terminos-condiciones">Términos y condiciones</a></li>
                    <li><a class="link-tipografia-govco" href="{{ route('mapa-del-sitio') }}">Mapa del sitio</a></li>
                </ul>

                </nav>

                </div>
            </div>
            <div class="col-lg-4">
                @include('components.area-servicio')
            </div>
        </div>
    </div>

@endsection
