@extends('components.layout')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/transversal/paginacion.css') }}">
@endpush

@section('title', 'Solicitudes completadas')

@push('breadcrumb')
<li class="breadcrumb-item-govco"><a href="/home">Trámites</a></li>
<li class="breadcrumb-item-govco active" aria-current="page">Solicitudes completadas</li>
@endpush

@section('content')

<div class="admin-home mt-2" data-content="natural">
    <div class="row justify-content-between">
        <div class="col-lg-9">
            @include('components.session-messages')
            <h1 class="mb-4">Solicitudes completadas</h1>
            <x-table-options action="/solicitudes/completas"/> 
            <div class="container-tabla">
                <table class="table table-general fix tabla-govco actived-events-govcotabla-govco actived-events-govco" aria-describedby="tableDescCursorRows">
                    <thead class="encabezado-tabla">
                        <tr>
                            <th width="1">Radicado</th>
                            <!-- <th width="1">Fecha<br />solicitud</th>
                            <th width="1">Fecha<br />aprobacion</th> -->
                            <th>Trámite</th>
                            <!-- <th>Nombres</th> -->
                            <th width="1">Número<br />documento</th>
                            <th width="1">Certificado<br />enviado</th>
                            <th width="1">Usuario<br />notificado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="contenido-tablas contenido-hover">
                        @foreach ($solicitudes as $solicitud)
                        <tr>
                            <td>{{$solicitud->radicado}}</td>
                            <!-- <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                            <td>{{ $solicitud->fecha_aprobacion->format('d/m/Y') }}</td> -->
                            <td><span class="max-w350">{{$solicitud->tramite->nombre}}</span></td>
                            <!-- <td>{{$solicitud->usuario->nombre_completo}}</td> -->
                            <td>{{$solicitud->usuario->documento_completo}}</td>
                            <td>
                                @if($solicitud->tramite_id == 3)
                                <span class="etiqueta-govco {{$solicitud->certificado ? 'completado' : 'pendiente'}}">{{$solicitud->certificado ? $solicitud->certificado->created_at->format('d/m/Y') : 'PENDIENTE'}}</span>
                                @else
                                <span class="etiqueta-govco">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($solicitud->estado == 'COMPLETADA')
                                <span class="etiqueta-govco completado">SÍ</span>
                                @else
                                <span class="etiqueta-govco pendiente">NO</span>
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
                                        data-bs-pagovalidado="{{$solicitud->fecha_validacion ? $solicitud->fecha_validacion->format('d/m/Y') : 'PENDIENTE'}}"
                                        data-bs-certificadoenviado="{{$solicitud->certificado ? $solicitud->certificado->created_at->format('d/m/Y') : 'PENDIENTE'}}"
                                        data-bs-asunto="{{$solicitud->tramite->nombre}}"
                                        data-bs-nombres="{{$solicitud->nombres}}"
                                        data-bs-numerodocumento="{{$solicitud->tipo_documento}} {{$solicitud->identificacion}}"
                                        data-bs-telefono="{{$solicitud->telefono}}"
                                        data-bs-correoelectronico="{{$solicitud->usuario->email}}"
                                        data-bs-comentario="{{$solicitud->comentario}}"
                                        data-bs-documentos="{{ json_encode(array_values($solicitud->documentos_usuario->toArray())) }}"
                                        data-bs-envia-certificado="{{ $solicitud->tramite_id == 3 ? '1' : '0' }}">
                                        VER DETALLE DE LA SOLICITUD</a>
                                    @if (Auth::user()->role === 'ADMIN')
                                    @if($solicitud->tramite_id == 3)
                                    / <a class="govco-a" href="/" data-bs-toggle="modal" data-bs-target="#enviar-certificado"
                                        data-bs-action="/solicitudes/{{$solicitud->id}}/mail-certificado">
                                        {{$solicitud->certificado ? 'RE' : ''}}ENVIAR CERTIFICADO</a>
                                    @else
                                    / <form class="aceptar-solicitud d-inline" action="/solicitudes/{{$solicitud->id}}/mail-solicitud-completada" method="post">
                                        @csrf
                                        <input type="hidden" name="id" value="{{$solicitud->id}}">
                                        <input type="hidden" name="responsable" value="TNS">
                                         <a class="govco-a" href="#" onclick="event.preventDefault(); this.closest('form').submit();">NOTIFICAR USUARIO</a>
                                    </form>
                                    @endif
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
                        data-route="/solicitudes/completas" 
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
                            <div class="col-lg-7">
                                <span class="modal-text-govco"><strong>Fecha Solicitud:</strong></span>
                                <p class="modal-text-govco"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-5">
                                <span class="modal-text-govco"><strong>Estado:</strong></span>
                                <p class="modal-text-govco"></p>
                            </div>
                            <div class="col-lg-7">
                                <span class="modal-text-govco"><strong>Fecha Aprobación:</strong></span>
                                <p class="modal-text-govco"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-5">
                                <span class="modal-text-govco"><strong>Recibo enviado:</strong></span>
                                <p class="modal-text-govco etiqueta-govco" style="width: fit-content;"></p>
                            </div>
                            <div class="col-lg-7">
                                <span class="modal-text-govco"><strong>Pago validado:</strong></span>
                                <p class="modal-text-govco etiqueta-govco" style="width: fit-content;"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <span class="modal-text-govco"><strong>Certificado enviado:</strong></span>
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

<div class="modal fade" id="enviar-certificado" role="dialog" aria-labelledby="enviar-certificado" aria-hidden="true">
    <div class="container-modal-govco" id="modal_enviar_certificado">
        <div class="modal-container-govco" id="enviarCertificadoModalContainer" tabindex="-1" data-bs-backdrop="false"
            data-bs-keyboard="false" aria-labelledby="enviar-certificado" aria-hidden="true" role="dialog">
            <div class="modal-dialog modal-dialog-govco modal-lg">
                <form action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-content modal-content-govco">
                        <div class="modal-header modal-header-govco">
                            <a href="javascript:void(0)" role="button" data-bs-dismiss="modal" class="close-btn-modal"
                                aria-label="Cerrar" aria-expanded="false" onclick="closeModal('modal_enviar_certificado')">
                                <span aria-hidden="true" class="modal-close-govco govco-times"></span>
                            </a>
                        </div>
                        <div class="modal-body modal-body-govco">
                            <h2 class="modal-title-govco mb-4 h3">Enviar Certificado</h2>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="carga-archivo-govco actived-events-govco mb-4" id="container_file_certificado">
                                        <label for="file_certificado">Certificado *</label><br>
                                        <div class="loader-carga-archivo-govco">
                                            <div class="all-input-carga-archivo-govco">
                                                <input type="file" name="file_certificado" id="file_certificado"
                                                    class="input-carga-archivo-govco active" data-error="0" 
                                                    data-action="uploadCertificadoFile" data-action-delete="deleteCertificadoFile"/>
                                                <label for="file_certificado" class="container-input-carga-archivo-govco">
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
                                                <button id="file_certificado_load" class="button-loader-carga-archivo-govco" disabled>Cargar archivo</button>
                                                <div class="load-carga-archivo-govco">
                                                    <div class="spinner-indicador-de-carga-govco" style="width: 32px; height: 32px; border-width: 6px;"
                                                        role="status">
                                                        <span class="visually-hidden">Cargando...</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="container-detail-carga-archivo-govco">
                                            <span id="file_certificado_error" class="alert-carga-archivo-govco visually-hidden"></span>
                                            <div class="attached-files-carga-archivo-govco"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer-govco">
                            <div class="modal-buttons-govco d-flex justify-content-center">
                                <p class="modal-text-govco text-center w-100" id="ayuda-enviar-certificado">
                                    Para habilitar el botón "Enviar" debe cargar un archivo válido.
                                </p>
                                <button type="submit" disabled="disabled" class="btn btn-primary btn-modal-govco"
                                    aria-describedby="ayuda-enviar-certificado">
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
            'radicado', 'fechasolicitud', 'estado', 'fecharespuesta', 'reciboenviado', 'pagovalidado',
            'certificadoenviado', 'asunto', 'nombres', 'numerodocumento', 'telefono', 'correoelectronico'
        ];
        vars.forEach((v, i) => {
            fields[i].innerHTML = trigger.getAttribute(`data-bs-${v}`);
        });

        const estadoField = fields[2];
        estadoField.innerHTML = printSolicitudEstado(
            trigger.getAttribute('data-bs-estado'),
            trigger.getAttribute('data-bs-certificado') === '1',
            trigger.getAttribute('data-bs-constancia-pago') === '1'
        );

        fields[4].classList.remove('pendiente', 'completado');
        fields[5].classList.remove('pendiente', 'completado');
        fields[6].classList.remove('pendiente', 'completado');

        fields[4].classList.add(fields[4].innerHTML === "PENDIENTE" ? 'pendiente' : 'completado');
        fields[5].classList.add(fields[5].innerHTML === "PENDIENTE" ? 'pendiente' : 'completado');
        fields[6].classList.add(fields[6].innerHTML === "PENDIENTE" ? 'pendiente' : 'completado');

        fields[6].parentElement.parentElement.style.display = '';
        const enviaCertificado = trigger.getAttribute('data-bs-envia-certificado') === '1';
        if(!enviaCertificado) {
            fields[6].parentElement.parentElement.style.display = 'none';
        }
        const documentos = JSON.parse(trigger.getAttribute('data-bs-documentos'));
        renderDocumentosTable(documentos);
    })
    var inputFileFiles = [];
    var modalEnviarCertificado = document.getElementById('enviar-certificado');
    modalEnviarCertificado.addEventListener('show.bs.modal', function(event) {
        var trigger = event.relatedTarget;
        modalEnviarCertificado.querySelector('.modal-dialog form').setAttribute('action', trigger.getAttribute('data-bs-action'));
    });
    var form = document.querySelector('.modal-dialog form');

    // File upload
    window.addEventListener("load", function() {
        setValidationParameters('file_certificado', ['pdf'], 10485760, 1);
    });

    // form.querySelector('#file_certificado').addEventListener('change', function(event) {
    //     setTimeout(function(){
    //         document.querySelector('#file_certificado_load').click();
    //     }, 200);
    // });

    form.addEventListener('submit', function(event) {
        event.preventDefault();
        const dataTransfer = new DataTransfer();
        inputFileFiles.forEach(file => dataTransfer.items.add(file));
        const tempForm = cloneFileForm(form);
        var inputFile = document.createElement("input");
        inputFile.type = "file";
        inputFile.name = "file_certificado[]";
        inputFile.files = dataTransfer.files;
        tempForm.appendChild(inputFile);
        document.body.appendChild(tempForm);
        tempForm.submit();
    });

    form.addEventListener('change', function(){
        setTimeout(function(){}, 1000);
        validateFileForm(form, function(){
            form.querySelector('button[type="submit"]').removeAttribute('disabled');
        }, function(){
            form.querySelector('button[type="submit"]').setAttribute('disabled', 'disabled');
            inputFileFiles = [];
        })
    });

    function uploadCertificadoFile(inputFiles) {
        return new Promise(function(resolve, reject) {
            if (true) {
                inputFileFiles = inputFiles;
                const filesLoadedSuccesfully = inputFiles;
                resolve(filesLoadedSuccesfully);
            } else {
                reject('Ocurrió un error al cargar los archivos.');
            }
        });
    }

    function deleteCertificadoFile() {
        inputFileFiles = [];
        validateFileForm(form, function(){
            form.querySelector('button[type="submit"]').removeAttribute('disabled');
        }, function(){
            form.querySelector('button[type="submit"]').setAttribute('disabled', 'disabled');
        });
    }
</script>

@endpush