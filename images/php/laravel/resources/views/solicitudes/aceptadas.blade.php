@extends('components.layout')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/transversal/paginacion.css') }}">
@endpush

@section('title', 'Enviar recibo de pago')

@push('breadcrumb')
<li class="breadcrumb-item-govco"><a href="/home">Trámites</a></li>
<li class="breadcrumb-item-govco active" aria-current="page">Enviar recibo de pago</li>
@endpush

@section('content')

<div class="admin-home mt-2" data-content="natural">
    <div class="row justify-content-between">
        <div class="col-lg-9">
            @include('components.session-messages')
            <h1 class="mb-4">Enviar recibo de pago</h1>
            <x-table-options action="/solicitudes/aceptadas"/> 
            <div class="container-tabla">
                <table class="table table-general fix tabla-govco actived-events-govcotabla-govco actived-events-govco" aria-describedby="tableDescCursorRows">
                    <thead class="encabezado-tabla">
                        <tr>
                            <th width="1">Radicado</th>
                            <th width="1">Fecha<br />solicitud</th>
                            <th width="1">Fecha<br />aprobacion</th>
                            <th>Trámite</th>
                            <!-- <th>Nombres</th>
                            <th width="1">Número<br />documento</th> -->
                            <th width="1">Recibo<br />enviado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="contenido-tablas contenido-hover">
                        @foreach ($solicitudes as $solicitud)
                        <tr>
                            <td>{{$solicitud->radicado}}</td>
                            <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                            <td>{{ $solicitud->fecha_aprobacion->format('d/m/Y') }}</td>
                            <td><span class="max-w350">{{$solicitud->tramite->nombre}}</span></td>
                            <td>
                                @php
                                $recibo_vencido = $solicitud->recibo_pago && $solicitud->recibo_pago->created_at->format('Ymd') < now()->format('Ymd');
                                @endphp
                                @if($solicitud->recibo_pago)
                                @if($recibo_vencido)
                                <span class="etiqueta-govco error">VENCIDO</span>
                                @else
                                <span class="etiqueta-govco completado">{{$solicitud->recibo_pago->created_at->format('d/m/Y')}}</span>
                                @endif
                                @else
                                <span class="etiqueta-govco pendiente">PENDIENTE</span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <a class="govco-a" href="/" data-bs-toggle="modal" data-bs-target="#ver-mas"
                                        data-bs-radicado="{{$solicitud->radicado}}"
                                        data-bs-fechasolicitud="{{$solicitud->created_at->format('d/m/Y')}}"
                                        data-bs-estado="{{$solicitud->estado}}"
                                        data-bs-fecharespuesta="{{$solicitud->fecha_aprobacion ? $solicitud->fecha_aprobacion->format('d/m/Y') : 'PENDIENTE'}}"
                                        data-bs-reciboenviado="{{$solicitud->recibo_pago ? $solicitud->recibo_pago->created_at->format('d/m/Y') : 'PENDIENTE'}}"
                                        data-bs-asunto="{{$solicitud->tramite->nombre}}"
                                        data-bs-nombres="{{$solicitud->nombres}}"
                                        data-bs-numerodocumento="{{$solicitud->tipo_documento}} {{$solicitud->identificacion}}"
                                        data-bs-telefono="{{$solicitud->telefono}}"
                                        data-bs-correoelectronico="{{$solicitud->usuario->email}}"
                                        data-bs-comentario="{{$solicitud->comentario}}"
                                        data-bs-constancia-pago="{{$solicitud->constancia_pago ? 1 : 0}}"
                                        data-bs-certificado="{{$solicitud->certificado ? 1 : 0}}"
                                        data-bs-documentos="{{ json_encode(array_values($solicitud->documentos_usuario->toArray())) }}">
                                        VER DETALLE DE LA SOLICITUD</a> /
                                    <a class="govco-a" href="https://portal-gov.tns.co/" target="_blank" >ABRIR PORTAL TNS</a> 
                                    @if ($solicitud->recibo_pago == null)
                                    @if ($solicitud->tramite_id == 3)
                                    / <form class="aceptar-solicitud d-inline" action="/solicitudes/{{$solicitud->id}}/mail-recibo-pago" method="post">
                                        @csrf
                                        <input type="hidden" name="id" value="{{$solicitud->id}}">
                                        <input type="hidden" name="responsable" value="TNS">
                                        <button type="submit" class="btn-to-govco-a govco-a">RECIBO ENVIADO POR TNS</button>
                                    </form>
                                    @else
                                    / <a class="govco-a" href="/" data-bs-toggle="modal" data-bs-target="#enviar-cupl"
                                        data-bs-action="/solicitudes/{{$solicitud->id}}/mail-cupl">
                                        RECIBO ENVIADO POR TNS</a>
                                    @endif
                                    @endif
                                    @if ($recibo_vencido) 
                                    @if ($solicitud->veces_recibo_enviado < 2)
                                    / <a class="govco-a" href="/" data-bs-toggle="modal" data-bs-target="#enviar-cupl"
                                        data-bs-action="/solicitudes/{{$solicitud->id}}/mail-cupl">
                                        RECIBO REENVIADO POR TNS</a>
                                    @endif
                                    / <a class="govco-a" href="/" data-bs-toggle="modal" data-bs-target="#rechazar-modal"
                                        data-bs-action="/solicitudes/{{$solicitud->id}}"
                                        data-bs-usuario-id="{{ $solicitud->id }}">
                                        RECHAZAR</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @if ($solicitudes->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center">No se encontraron solicitudes.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>

            </div>
            <div class="pagination-container-govco">
                <nav class="nav-pagination-govco" aria-label="paginador de ejemplo">
                    <div 
                        class="pagination-govco" 
                        id="paginationExample" 
                        data-total="{{$solicitudes->lastPage()}}" 
                        data-filterby="{{request('filter_by') ?? ''}}" 
                        data-search="{{request('search') ?? ''}}"
                        data-perpage="{{$solicitudes->perPage()}}" 
                        data-route="/solicitudes/aceptadas" 
                        data-initialpage="{{$solicitudes->currentPage()}}">
                        <ul id="lista-paginador"></ul>
                    </div>
                </nav>
            </div>
        </div>

        <div class="col-lg-3">
            @include('components.area-servicio')
        </div>

    </div>
</div>

<div class="modal fade" id="ver-mas" role="dialog" aria-labelledby="ver-mas" aria-hidden="true">
    <div class="container-modal-govco" id="modal_ver_mas">
        <div class="modal-container-govco" id="verMasModalContainer" tabindex="-1" data-bs-backdrop="false"
            data-bs-keyboard="false" aria-labelledby="ver-mas" aria-hidden="true" role="dialog">
            <div class="modal-dialog modal-dialog-govco modal-lg">
                <div class="modal-content modal-content-govco">
                    <div class="modal-header modal-header-govco">
                        <a href="javascript:void(0)" role="button" data-bs-dismiss="modal" class="close-btn-modal"
                            aria-label="Cerrar" aria-expanded="false" onclick="closeModal('modal_ver_mas')">
                            <span aria-hidden="true" class="modal-close-govco govco-times"></span>
                        </a>
                    </div>
                    <div class="modal-body modal-body-govco">
                        <h2 class="modal-title-govco mb-4 h3">Detalle de la solicitud</h2>
                        <div class="row">
                            <div class="col-lg-5">
                                <span class="modal-text-govco"><strong>Radicado:</strong></span>
                                <p class="modal-text-govco"></p>
                            </div>
                            <div class="col-lg-5">
                                <span class="modal-text-govco"><strong>Fecha Solicitud:</strong></span>
                                <p class="modal-text-govco"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-5">
                                <span class="modal-text-govco"><strong>Estado:</strong></span>
                                <p class="modal-text-govco"></p>
                            </div>
                            <div class="col-lg-5">
                                <span class="modal-text-govco"><strong>Fecha Aprobación:</strong></span>
                                <p class="modal-text-govco"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <span class="modal-text-govco"><strong>Recibo enviado:</strong></span>
                                <p class="modal-text-govco etiqueta-govco" style="width: fit-content;"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <span class="modal-text-govco"><strong>Asunto:</strong></span>
                                <p class="modal-text-govco"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <span class="modal-text-govco"><strong>Nombres:</strong></span>
                                <p class="modal-text-govco"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-5">
                                <span class="modal-text-govco"><strong>Número documento:</strong></span>
                                <p class="modal-text-govco"></p>
                            </div>
                            <div class="col-lg-7">
                                <span class="modal-text-govco"><strong>Teléfono:</strong></span>
                                <p class="modal-text-govco"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <span class="modal-text-govco"><strong>Correo Electrónico:</strong></span>
                                <p class="modal-text-govco"></p>
                            </div>
                        </div>
                        <div id="documentos-container">
                            <span class="modal-text-govco"><strong>Documentos:</strong></span>
                            <table id="documentos-table" class="table table-general fix" aria-describedby="tableDescCursorRows">
                                <tbody class="contenido-tablas contenido-hover">
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer-govco">
                        <div class="modal-buttons-govco d-flex justify-content-center">
                            <button type="button" class="btn btn-primary btn-modal-govco btn-contorno" data-bs-dismiss="modal">
                                Cerrar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="enviar-recibo" role="dialog" aria-labelledby="enviar-recibo" aria-hidden="true">
    <div class="container-modal-govco" id="modal_enviar_recibo">
        <div class="modal-container-govco" id="enviarReciboModalContainer" tabindex="-1" data-bs-backdrop="false"
            data-bs-keyboard="false" aria-labelledby="enviar-recibo" aria-hidden="true" role="dialog">
            <div class="modal-dialog modal-dialog-govco modal-lg">
                <form action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-content modal-content-govco">
                        <div class="modal-header modal-header-govco">
                            <a href="javascript:void(0)" role="button" data-bs-dismiss="modal" class="close-btn-modal"
                                aria-label="Cerrar" aria-expanded="false" onclick="closeModal('modal_enviar_recibo')">
                                <span aria-hidden="true" class="modal-close-govco govco-times"></span>
                            </a>
                        </div>
                        <div class="modal-body modal-body-govco">
                            <h2 class="modal-title-govco mb-4 h3">Enviar recibo de pago</h2>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="container-carga-de-archivo-govco">
                                        <div class="loader-carga-de-archivo-govco">
                                            <div class="all-input-carga-de-archivo-govco">
                                                <input type="file" name="file_recibo" id="file_recibo" class="input-carga-de-archivo-govco active" data-error="0" data-action="uploadReciboFile" data-action-delete="deleteReciboFile" multiple />
                                                <label for="file_recibo" class="label-carga-de-archivo-govco">Recibo de pago*</label>
                                                <label for="file_recibo" class="container-input-carga-de-archivo-govco">
                                                    <span class="button-file-carga-de-archivo-govco">Seleccionar archivo</span>
                                                    <span class="file-name-carga-de-archivo-govco">Sin archivo seleccionado</span>
                                                </label>
                                                <span class="text-validation-carga-de-archivo-govco">Tipo de archivo: <strong>.pdf</strong>. Peso máximo: 10 MB</span>
                                            </div>
                                            <div class="load-button-carga-de-archivo-govco" style="display: none;">
                                                <div class="load-carga-de-archivo-govco">
                                                    <!-- indicador de carga -->
                                                    <div class="spinner-indicador-de-carga-govco" style="width: 32px; height: 32px; border-width: 6px;" role="status">
                                                        <span class="visually-hidden">Cargando...</span>
                                                    </div>
                                                    <!-- end indicador de carga -->
                                                </div>
                                                <button id="file_recibo_load" disabled class="button-loader-carga-de-archivo-govco">Cargar archivo</button>
                                            </div>
                                        </div>

                                        <div class="container-detail-carga-de-archivo-govco">
                                            <span class="alert-carga-de-archivo-govco visually-hidden"></span>
                                            <div class="attached-files-carga-de-archivo-govco"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="entradas-de-texto-govco col-lg-12 px-2">
                                    <label for="link_pago">Link de pago</label>
                                    <div class="container-input-texto-govco">
                                        <input type="text" name="link_pago" id="link_pago" placeholder="https://oficinavirtual.tns.co/RecPago/Accesar?">
                                        <div class="icon-entradas-de-texto-govco success-icon-entradas-de-texto-govco" aria-hidden="true"></div>
                                        <div class="icon-entradas-de-texto-govco error-icon-entradas-de-texto-govco" aria-hidden="true"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer-govco">
                            <div class="modal-buttons-govco d-flex justify-content-center">
                                <p class="modal-text-govco text-center w-100" id="ayuda-enviar-recibo">
                                    Para habilitar el botón "Enviar" debe cargar un archivo válido.
                                </p>
                                <button type="submit" disabled="disabled" class="btn btn-primary btn-modal-govco"
                                    aria-describedby="ayuda-enviar-recibo">
                                    Enviar
                                </button>
                                <button type="button" class="btn btn-primary btn-modal-govco btn-contorno" data-bs-dismiss="modal">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="rechazar-modal" role="dialog" aria-labelledby="rechazar-modal" aria-hidden="true">
    <div class="container-modal-govco" id="modal_rechazar">
        <div class="modal-container-govco" id="rechazarModalContainer" tabindex="-1" data-bs-backdrop="false"
            data-bs-keyboard="false" aria-labelledby="rechazar-modal" aria-hidden="true" role="dialog">
            <div class="modal-dialog modal-dialog-govco">
                <form action="" method="post">
                    @csrf
                    @method('patch')
                    <input type="hidden" name="estado" value="RECHAZADA">
                    <div class="modal-content modal-content-govco">
                        <div class="modal-header modal-header-govco">
                        </div>
                        <div class="modal-body modal-body-govco">
                            <div class="modal-icon text-center">
                                <span aria-hidden="true" class="govco-icon govco-info-circle"></span>
                            </div>
                            <h2 class="modal-title-govco mb-4 text-center h3">¿Está seguro de rechazar esta solicitud?</h2>
                            <p class="modal-text-govco text-center">Por favor escriba el motivo del rechazo de la solicitud.</p>
                            <div class="row my-4">
                                <textarea required class="aservice-comentarios-textarea" name="comentario"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer-govco">
                            <div class="modal-buttons-govco d-flex justify-content-center">
                                <button type="submit" class="btn btn-primary btn-modal-govco">
                                    Rechazar
                                </button>
                                <button type="button" class="btn btn-primary btn-modal-govco btn-contorno" data-bs-dismiss="modal">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="enviar-cupl" role="dialog" aria-labelledby="enviar-cupl" aria-hidden="true">
    <div class="container-modal-govco" id="modal_enviar_cupl">
        <div class="modal-container-govco" id="enviarCuplModalContainer" tabindex="-1" data-bs-backdrop="false"
            data-bs-keyboard="false" aria-labelledby="enviar-cupl" aria-hidden="true" role="dialog">
            <div class="modal-dialog modal-dialog-govco modal-lg">
                <form action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-content modal-content-govco">
                        <div class="modal-header modal-header-govco">
                            <a href="javascript:void(0)" role="button" data-bs-dismiss="modal" class="close-btn-modal"
                                aria-label="Cerrar" aria-expanded="false" onclick="closeModal('modal_enviar_cupl')">
                                <span aria-hidden="true" class="modal-close-govco govco-times"></span>
                            </a>
                        </div>
                        <div class="modal-body modal-body-govco">
                            <h2 class="modal-title-govco mb-4 h3">Anexar CUPL</h2>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="carga-archivo-govco actived-events-govco mb-4" id="container_file_cupl">
                                        <label for="file_cupl">Anexar CUPL *</label><br>
                                        <div class="loader-carga-archivo-govco">
                                            <div class="all-input-carga-archivo-govco">
                                                <input type="file" name="file_cupl" id="file_cupl"
                                                    class="input-carga-archivo-govco active" data-error="0" 
                                                    data-action="uploadCuplFile" data-action-delete="deleteCuplFile"/>
                                                <label for="file_cupl" class="container-input-carga-archivo-govco">
                                                    <span class="button-file-carga-archivo-govco">Seleccionar
                                                        archivo</span>
                                                    <span class="file-name-carga-archivo-govco">Sin archivo
                                                        seleccionado</span>
                                                </label>
                                                <span class="text-validation-carga-archivo-govco mt-0">
                                                    Tipo de archivo: <strong>.pdf</strong>. Peso máximo: 10 MB
                                                </span>
                                            </div>
                                            <div class="load-button-carga-archivo-govco">
                                                <button id="file_cupl_load" class="button-loader-carga-archivo-govco" disabled>Cargar archivo</button>
                                                <div class="load-carga-archivo-govco">
                                                    <div class="spinner-indicador-de-carga-govco" style="width: 32px; height: 32px; border-width: 6px;"
                                                        role="status">
                                                        <span class="visually-hidden">Cargando...</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="container-detail-carga-archivo-govco">
                                            <span id="file_cupl_error" class="alert-carga-archivo-govco visually-hidden"></span>
                                            <div class="attached-files-carga-archivo-govco"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer-govco">
                            <div class="modal-buttons-govco d-flex justify-content-center">
                                <p class="modal-text-govco text-center w-100" id="ayuda-enviar-cupl">
                                    Para habilitar el botón "Enviar" debe cargar un archivo válido.
                                </p>
                                <button type="submit" disabled="disabled" class="btn btn-primary btn-modal-govco"
                                    aria-describedby="ayuda-enviar-cupl">
                                    Enviar
                                </button>
                                <button type="button" class="btn btn-primary btn-modal-govco btn-contorno" data-bs-dismiss="modal">
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script src="{{ asset_versioned('assets/paginacion/paginacion.js') }}"></script>
<script src="{{ asset('assets/form/carga-de-archivo.js') }}"></script>
<script>
    var verMas = document.getElementById('ver-mas');
    verMas.addEventListener('show.bs.modal', function(event) {
        var trigger = event.relatedTarget;
        var fields = verMas.querySelectorAll('.modal-body p');

        const vars = [
            'radicado', 'fechasolicitud', 'estado', 'fecharespuesta', 'reciboenviado', 'asunto', 'nombres',
            'numerodocumento', 'telefono', 'correoelectronico'
        ];
        vars.forEach((v, i) => {
            fields[i].innerHTML = trigger.getAttribute(`data-bs-${v}`);
        });

        // Remove existing classes before adding new ones
        fields[2].classList.remove('completado', 'error');
        fields[4].classList.remove('pendiente', 'completado');

        const estadoField = fields[2];
        estadoField.innerHTML = printSolicitudEstado(
            trigger.getAttribute('data-bs-estado'),
            trigger.getAttribute('data-bs-certificado') === '1',
            trigger.getAttribute('data-bs-constancia-pago') === '1'
        );

        fields[4].classList.add(fields[4].innerHTML === "PENDIENTE" ? 'pendiente' : 'completado');

        const documentos = JSON.parse(trigger.getAttribute('data-bs-documentos'));
        renderDocumentosTable(documentos);
    })
    
    var inputReciboFiles = [];
    var inputCuplFiles = [];
    var enviarRecibo = document.getElementById('enviar-recibo');
    enviarRecibo.addEventListener('show.bs.modal', function(event) {
        var trigger = event.relatedTarget;
        enviarRecibo.querySelector('.modal-dialog form').setAttribute('action', trigger.getAttribute('data-bs-action'));
    });
    var enviarCupl = document.getElementById('enviar-cupl');
    enviarCupl.addEventListener('show.bs.modal', function(event) {
        var trigger = event.relatedTarget;
        enviarCupl.querySelector('.modal-dialog form').setAttribute('action', trigger.getAttribute('data-bs-action'));
    });
    var formRecibo = document.querySelector('#enviar-recibo form');
    var formCupl = document.querySelector('#enviar-cupl form');

    // File upload
    window.addEventListener("load", function() {
        setValidationParameters('file_recibo', ['pdf'], 10485760, 1);
        setValidationParameters('file_cupl', ['pdf'], 10485760, 1);
    });

    document.getElementById('rechazar-modal').addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        var action = button.getAttribute('data-bs-action');
        var form = this.querySelector('#rechazar-modal form');
        form.action = action;
    });
    document.querySelector('#rechazar-modal form').addEventListener('submit', function(event) {
        document.getElementById('rechazar-modal').querySelector('.btn-close').click();
    });

    // formRecibo.querySelector('#file_recibo').addEventListener('change', function(event) {
    //     setTimeout(function(){
    //         document.querySelector('#file_recibo_load').click();
    //     }, 200);
    // });
    // formCupl.querySelector('#file_cupl').addEventListener('change', function(event) {
    //     setTimeout(function(){
    //         document.querySelector('#file_cupl_load').click();
    //     }, 200);
    // });

    formRecibo.addEventListener('submit', function(event) {
        event.preventDefault();
        const dataTransfer = new DataTransfer();
        inputReciboFiles.forEach(file => dataTransfer.items.add(file));
        const tempForm = cloneFileForm(formRecibo);
        var inputFile = document.createElement("input");
        inputFile.type = "file";
        inputFile.name = "file_recibo[]";
        inputFile.files = dataTransfer.files;
        tempForm.appendChild(inputFile);
        var linkPago = document.createElement("input");
        linkPago.name = "link_pago";
        linkPago.value = formRecibo.querySelector('#link_pago').value;
        tempForm.appendChild(linkPago);
        document.body.appendChild(tempForm);
        tempForm.submit();
    });

    formCupl.addEventListener('submit', function(event) {
        event.preventDefault();
        const dataTransfer = new DataTransfer();
        inputCuplFiles.forEach(file => dataTransfer.items.add(file));
        const tempForm = cloneFileForm(formCupl);
        var inputFile = document.createElement("input");
        inputFile.type = "file";
        inputFile.name = "file_cupl[]";
        inputFile.files = dataTransfer.files;
        tempForm.appendChild(inputFile);
        document.body.appendChild(tempForm);
        tempForm.submit();
    });

    formRecibo.addEventListener('change', function(){
        setTimeout(function(){}, 1000);
        validateFileForm(formRecibo, function(){
            formRecibo.querySelector('button[type="submit"]').removeAttribute('disabled');
        }, function(){
            formRecibo.querySelector('button[type="submit"]').setAttribute('disabled', 'disabled');
            inputReciboFiles = [];
        })
    });

    formCupl.addEventListener('change', function(){
        setTimeout(function(){}, 1000);
        validateFileForm(formCupl, function(){
            formCupl.querySelector('button[type="submit"]').removeAttribute('disabled');
        }, function(){
            formCupl.querySelector('button[type="submit"]').setAttribute('disabled', 'disabled');
            inputCuplFiles = [];
        })
    });

    function uploadReciboFile(inputFiles) {
        return new Promise(function(resolve, reject) {
            if (true) {
                inputReciboFiles = inputFiles;
                const filesLoadedSuccesfully = inputFiles;
                resolve(filesLoadedSuccesfully);
            } else {
                reject('Ocurrió un error al cargar los archivos.');
            }
        });
    }

    function uploadCuplFile(inputFiles) {
        return new Promise(function(resolve, reject) {
            if (true) {
                inputCuplFiles = inputFiles;
                const filesLoadedSuccesfully = inputFiles;
                resolve(filesLoadedSuccesfully);
            } else {
                reject('Ocurrió un error al cargar los archivos.');
            }
        });
    }
</script>

@endpush