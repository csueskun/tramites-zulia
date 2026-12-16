@extends('components.layout')

@section('title', 'Nueva Solicitud de ' . $tramite->nombre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/general/linea-avance2.css') }}">
@endpush


@push('breadcrumb')
    <li class="breadcrumb-item-govco"><a href="/">Trámites</a></li>
    <li class="breadcrumb-item-govco"><a href="/user/home?tramite={{ $tramite->id }}">{{$tramite->nombre}}</a></li>
    <li class="breadcrumb-item-govco active" aria-current="page">Nueva Solicitud</li>
@endpush

@section('content')
    @php
        // TRAMITES NACIONALES (sin restricción de municipio). Debe coincidir con user-home.blade.php
        $tramitesNacionales = ['LIDC', 'RDLC', 'DDLC', 'CLPME', 'MAINI'];
    @endphp

    <div class="admin-home mt-2" data-content="natural">
        <div class="row justify-content-between">
            <div class="col-lg-8">
                <h1 class="mb-4">Nueva Solicitud de {{$tramite->nombre}}</h1>
                @php
                $stages = ['Inicio', 'Hago mi solicitud', 'Procesan mi solicitud', 'Respuesta'];
                @endphp
                <div class="custom-progress">
                    <div class="custom-progress-container">
                        @foreach ($stages as $index => $label)
                        <div class="custom-step @if ($index == 1) current @elseif($index==0) completed @endif">
                            <table>
                                <tr>
                                    <td class="custom-stage">{{ $index + 1 }}</td>
                                    <td class="custom-label">{!! $label !!}</td>
                                </tr>
                            </table>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="container-principal-linea-interaccion-govco pt-4" data-main-content-target tabindex="-1">
                    <div id="contactohorizontaluno" class="m-0 container-informacion-principal-interaccion-govco">
                        <div id="contactohorizontal" class="container-informacion-principal-campos-interaccion-govco">
                            <div class="informacion-vertical-govco">

                                @if (session('success'))
                                    <div class="container-alerta-govco">
                                        <div class="alert alerta-govco alerta-success-govco asuccess" role="alert">
                                            <span aria-hidden="true" class="alerta-icon-govco alerta-icon-notificacion-govco asuccess"></span>
                                            <p class="alerta-content-text">
                                                {{ session('success') }}
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                <form id="nueva-solicitud" action="/solicitudes" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="tramite_id" value="{{$tramite->id}}">
                                    <input type="hidden" name="persona" value="{{$persona}}">
                                    <input type="hidden" name="vehiculo" value="{{$vehiculo}}">
                                    <input type="hidden" name="categorias-licencia" value="">
                                    <div class="modal-body modal-body-govco" style="margin: 12px 0px !important">
                                        @if (! in_array($tramite->codigo, $tramitesNacionales) && ! $advertenciaVista)
                                        <div id="solo-zulia-nueva">
                                            <div style="margin: 0 !important;max-width: 100% !important;" class="toast container-toast-govco error show" role="alert" aria-live="assertive" aria-atomic="true">
                                                <div class="toast-header toast-header-error-govco xl">
                                                    <span aria-hidden="true" class="ascii-icon">⚠</span>
                                                    <strong class="me-auto toast-title-govco"> Advertencia</strong>
                                                </div>
                                                <div class="toast-body toast-body-govco">
                                                    <p>Este trámite sólo se puede realizar para vehículos matriculados en el municipio del Zulia, Norte de Santander.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <br/><br/>
                                        @endif
                                        <div class="row">
                                            @if ($vehiculo !== 'TODOS')
                                            <p>
                                                <label for="vehiculo">Vehículo:</label>
                                                <strong>
                                                    {{ $vehiculo }}
                                                </strong>
                                            </p>
                                            @endif
                                            @if ($persona !== 'TODOS')
                                            <p>
                                                <label for="persona">Persona:</label>
                                                <strong>
                                                    {{ $persona }}
                                                </strong>
                                            </p>
                                            @endif
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12 container-tabla">
                                                <table class="table table-general fix tabla-govco actived-events-govco min" id="requerimientos-table"
                                                    style="display: table;">
                                                    <thead>
                                                        <tr>
                                                            <th>Tenga en cuenta que debe contar con los siguientes requisitos</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody data-tramite-field="requerimientos">
                                                        @foreach ($tramite->requerimientos as $requerimiento)
                                                            @if ($requerimiento->tipo == 'MENCION' && in_array($requerimiento->vehiculo, ['TODOS', $vehiculo]) && in_array($requerimiento->persona, ['TODOS', $persona]))
                                                                <tr>
                                                                    <td>{{ $requerimiento->descripcion }}</td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        
                                        <div class="login-label-govco mt-4">
                                            <p>Los campos marcados con <span aria-hidden="true">*</span> son obligatorios</p>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-9">
                                                <div class="entradas-de-texto-govco col-lg-12 px-2 mt-4">
                                                    <label for="nombres">Nombre completo*</label>
                                                    <div class="input-container actived-events-govco">
                                                        <input typeData="name" required type="text" name="nombres" id="nombres" autocomplete="name" aria-invalid="{{ $errors->has('nombres') ? 'true' : 'false' }}" placeholder="Ejemplo: Pedro" aria-required="true" class="@error('nombres') error @enderror" value="{{ old('nombres') }}" aria-describedby="nombres-note" onkeyup="this.setAttribute('value', this.value);">
                                                        <span class="govco-svg govco-check-circle success" aria-label="Válido" aria-hidden="true"></span>
                                                        <span class="govco-svg govco-exclamation-circle error" aria-label="Inválido" aria-hidden="true"></span>
                                                    </div>
                                                    @error('nombres')
                                                    <span class="error-texto-govco alert-entradas-de-texto-govco" role="alert" aria-live="assertive">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-5">
                                                <div class="entradas-de-texto-govco dropdown desplegable-govco col-lg-6 px-2 mt-4">
                                                    <label for="dropdown1" class="m-0">Tipo de documento*</label>
                                                    <div class="container-dropdown">
                                                        <input typeData="onlyText" required aria-required="true" type="hidden" value="" aria-invalid="false" aria-describedby="alert-id" name="tipo_documento" id="tipo_documento_input">
                                                        <button class="btn-dropdown" type="button" id="dropdown1" data-bs-toggle="dropdown" aria-expanded="false">Elegir</button>
                                                        <div class="input-group icons-dropdown">
                                                            <span aria-hidden="true" class="input-group-text govco-icon govco-angle-down" id="dropdown-icon"></span>
                                                        </div>          
                                                        <div class="dropdown-menu dropdown-options-govco" aria-labelledby="dropdown1" id="documento-dropdown">
                                                            <ul>
                                                                <li tabindex="0" class="dropdown-item" data-value="CC">Cédula de ciudadanía</li>
                                                                <li tabindex="0" class="dropdown-item" data-value="CE">Cédula de extranjería</li>
                                                                <li tabindex="0" class="dropdown-item" data-value="PA">Pasaporte</li>
                                                                <li tabindex="0" class="dropdown-item" data-value="RC">Registro civil</li>
                                                                <li tabindex="0" class="dropdown-item" data-value="TI">Tarjeta de identidad</li>
                                                                <li tabindex="0" class="dropdown-item" data-value="PPT">Permiso por Protección Temporal</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    @error('documento')
                                                    <span class="error-texto-govco alert-entradas-de-texto-govco" role="alert" aria-live="assertive">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="entradas-de-texto-govco actived-events-govco col-lg-4 px-2 mt-4">
                                                <label for="documento">Número de documento*</label>
                                                <div class="input-container actived-events-govco">
                                                    <input typeData="documento" data-tipo="tipo_documento_input" required type="text" name="identificacion" id="documento" autocomplete="off" aria-invalid="{{ $errors->has('documento') ? 'true' : 'false' }}" placeholder="Ejemplo: 13444555" aria-required="true" class="@error('documento') error @enderror" value="{{ old('documento') }}" onkeyup="this.setAttribute('value', this.value);" aria-describedby="documento-note">
                                                    <span class="govco-svg govco-check-circle success" aria-label="Válido" aria-hidden="true"></span>
                                                    <span class="govco-svg govco-exclamation-circle error" aria-label="Inválido" aria-hidden="true"></span>
                                                </div>
                                                @error('documento')
                                                <span class="error-texto-govco alert-entradas-de-texto-govco" role="alert" aria-live="assertive">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-5">
                                                <div class="entradas-de-texto-govco actived-events-govco col-lg-12 px-2 mt-4">
                                                    <label for="telefono">Teléfono*</label>
                                                    <div class="input-container actived-events-govco">
                                                        <input typeData="phone" required aria-required="true" type="text" name="telefono" id="telefono" autocomplete="tel" aria-invalid="{{ $errors->has('telefono') ? 'true' : 'false' }}" placeholder="Ejemplo: 3001231234" aria-required="true" class="@error('telefono') error @enderror" value="{{ old('telefono') }}" onkeyup="this.setAttribute('value', this.value);" aria-describedby="telefono-note">
                                                        <span class="govco-svg govco-check-circle success" aria-label="Válido" aria-hidden="true"></span>
                                                        <span class="govco-svg govco-exclamation-circle error" aria-label="Inválido" aria-hidden="true"></span>
                                                    </div>
                                                    @error('telefono')
                                                    <span class="error-texto-govco alert-entradas-de-texto-govco" role="alert" aria-live="assertive">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        @if (in_array($tramite->id, [1, 2, 4, 7, 8, 9]))
                                        <div class="row">
                                            <div class="col-lg-12 mt-4">
                                                <label for="documento_identidad" class="label-carga-de-archivo-govco">Descargar y diligenciar archivo
                                                    (FUN)</label><br>
                                                <a href="{{ asset('assets/FUN.xls') }}" class="link-tipografia-govco">Descargar Formulario Fun</a>
                                            </div>
                                        </div>
                                        @endif
                                        <div class="row mt-4">
                                            @foreach ($tramite->getArchivosFiltrados($vehiculo, $persona) as $archivo)
                                            @php
                                                $meta = $archivo->file_metadata;
                                                $fileConfigs[] = [
                                                    'key' => $meta['nombre'],
                                                    'tipo' => $meta['tipo'],
                                                    'max_size' => $meta['max_size']
                                                ];
                                            @endphp
                                            <div class="col-lg-12 mb-4">
                                                @if($meta['nombre'] === 'poder')
                                                <label for="check_adicional" class="form-label">
                                                    <input type="checkbox" id="check_adicional" name="check_adicional"
                                                        onclick="toggleArchivoPoder()">
                                                    ¿Esta realizando el tramite para una tercera persona?
                                                </label>
                                                @endif
                                                <x-gov-file-input 
                                                    name="{{ $meta['nombre'] }}" 
                                                    max="{{ $meta['max_size']/(1024*1024) }}" 
                                                    type="{{ $meta['tipo'] }}" 
                                                    required="{{ $archivo->obligatorio }}" 
                                                    descripcion="{{ $archivo->descripcion }}"/>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="container-alerta-govco">
                                            <div class="alert alerta-govco notificacion-info-govco no-max-height" role="alert">
                                                <span class="govco-icon govco-info-circle fs-mr" aria-hidden="true"></span>
                                                <p>
                                                El soporte de pago se emitirá y se enviará al correo <strong>{{ Auth::user()->email }}</strong> <br>
                                                una vez sus requisitos sean revisados y
                                                aprobados por la entidad
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="checkbox-seleccion-govco mt-4 entradas-de-texto-govco display-block">
                                            <table>
                                                <tr>
                                                    <td>
                                                        <input id="habeas_data" name="habeas_data" type="checkbox" typeData="checkbox" data-error-msg="Debe autorizar el tratamiento de sus datos personales">
                                                    </td>
                                                    <td>
                                                        <label for="habeas_data">Autorizo el tratamiento de mis datos personales de acuerdo con la <a class="link-tipografia-govco" href="https://www.nortedesantander.gov.co/#/pagina/politicas-de-privacidad-y-terminos-de-uso" target="_blank">política de privacidad y protección de datos.</a>*</label>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <span class="error-texto-govco alert-entradas-de-texto-govco"></span>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="checkbox-seleccion-govco mt-4 entradas-de-texto-govco display-block">
                                            <table>
                                                <tr>
                                                    <td>
                                                        <input id="terms_conditions" name="terms_conditions" type="checkbox" typeData="checkbox" data-error-msg="Debe aceptar los términos y condiciones">
                                                    </td>
                                                    <td>
                                                        <label for="terms_conditions">Acepto los <a class="link-tipografia-govco" href="https://www.nortedesantander.gov.co/#/pagina/terminos-y-condiciones-de-uso" target="_blank">términos y condiciones</a> de uso del portal.*</label>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <span class="error-texto-govco alert-entradas-de-texto-govco"></span>
                                    </div>

                                    <div class="col-lg-6 mb-4">
                                        <div class="captcha-container entradas-de-texto-govco">
                                            <label for="captcha">Código de seguridad.*</label>
                                            <div class="captcha-image mb-2 d-flex align-items-center">
                                                <span id="captcha-img">{!! captcha_img('flat', ['alt' => 'Código de seguridad']) !!}</span>
                                                <button type="button" class="btn-govco outline-btn-govco btn-sm ms-2" onclick="refreshCaptcha()" style="width: auto; height: auto; padding: 5px 10px;">
                                                    Recargar
                                                </button>
                                            </div>
                                            <div class="container-input-texto-govco">
                                                <input typeData="captcha" type="text" name="captcha" id="captcha" placeholder="Ingrese el código" required class="@error('captcha') error @enderror">
                                                <div class="icon-entradas-de-texto-govco error-icon-entradas-de-texto-govco" aria-hidden="true"></div>
                                            </div>
                                            @error('captcha')
                                            <span class="error-texto-govco alert-entradas-de-texto-govco" role="alert" aria-live="assertive">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12 mt-4 cookie-buttons">
                                        <button type="button" class="btn-govco outline-btn-govco" onclick="window.location.href='/user/home?tramite={{ $tramite->id }}'">Atrás</button>
                                        <button type="button" class="btn-govco outline-btn-govco" onclick="window.location.href='/'">Cancelar</button>
                                        <button onclick="preValidateFileForm(this.closest('form'))" type="button" class="btn-govco fill-btn-govco fit-content submit">
                                            Realizar Solicitud
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                @include('components.area-servicio')
            </div>
        </div>
        @include('components.experiencia-banner')
    </div>
    <style>
        #letrainthrz1 {
            margin-left: -28px;
        }

        #espacioTitulo1 {
            width: 7em;
        }

        .linea-avance-interaccion-nombre-govco {
            width: 7em;
        }

        .contenido-etapa {
            display: none;
        }

        .contenido-etapa.active {
            display: block;
        }

        .container-indicador-numero-principal-nombre-interaccion-govco {
            margin-left: 40px;
            text-align: center;
        }
    </style>
@endsection
@push('scripts')
    <script src="{{ asset('assets/form/carga-de-archivo.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dropdown = document.getElementById('dropdown1');
            const input = document.getElementById('tipo_documento_input');
            const desplegableTipoDocumento = document.querySelector('.desplegable-govco');
            Array.from(desplegableTipoDocumento.getElementsByClassName('dropdown-item')).forEach(function (item) {
                item.addEventListener('click', function () {
                    setTimeout(function () {
                        document.getElementById('documento').dispatchEvent(new Event('keyup'));
                    }, 300);
                });
            });
            const dropdownItems = dropdown.closest('.desplegable-govco').querySelectorAll('.dropdown-item');
            const dropdownIcon = document.getElementById('dropdown-icon');
            const dropdownMenu = document.getElementById('documento-dropdown');

            dropdownItems.forEach(item => {
                item.addEventListener('click', function () {
                    const value = this.getAttribute('data-value');
                    const text = this.textContent;

                    input.value = value;
                    dropdown.textContent = text;

                    dropdownItems.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');

                    // Hide the dropdown menu after selection
                    if (dropdownMenu) {
                        dropdownIcon.click();
                        // dropdownMenu.classList.remove('show');
                    }
                });
            });

            // Show dropdown menu on icon click
            dropdownIcon.addEventListener('click', function () {
                dropdownMenu.classList.toggle('show');
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            //Read categorias from url
            const urlParams = new URLSearchParams(window.location.search);
            const categoriaLicencia = urlParams.get('categoria-licencia');
            document.querySelector('input[name="categorias-licencia"]').value = categoriaLicencia ? categoriaLicencia : '';

            var fileInputs = document.querySelectorAll('.input-carga-de-archivo-govco');
            fileInputs.forEach(function (fileInput) {
                fileInput.addEventListener('change', function () {
                    timeOut = setTimeout(() => {
                        this.parentElement.parentElement.querySelector('.button-loader-carga-de-archivo-govco').click();
                    }, 100);
                });
            });
            try {
                document.getElementById('container_file_poder').style.display = 'none'; // Hide the poder file input by default
            } catch (error) {
                
            }
            @if(old('tipo_documento'))
                const tipoDocumentoSelect = document.getElementById('tipo_documento');
                const oldTipoDocumento = "{{ old('tipo_documento') }}";
                if (oldTipoDocumento) {
                    tipoDocumentoSelect.value = oldTipoDocumento;
                }
            @endif

            const onlyTextInputs = document.querySelectorAll('input[typeData="onlyText"]');
            methodAssign("keyup", onlyTextValidator, onlyTextInputs);
            const onlyNumberInputs = document.querySelectorAll('input[typeData="onlyNumber"]');
            methodAssign("keyup", onlyNumberValidator, onlyNumberInputs);
            const phoneInputs = document.querySelectorAll('input[typeData="phone"]');
            methodAssign("keyup", phoneValidator, phoneInputs);
            const nameInputs = document.querySelectorAll('input[typeData="name"]');
            methodAssign("keyup", nameValidator, nameInputs);
            const documentoInputs = document.querySelectorAll('input[typeData="documento"]');
            methodAssign("keyup", documentoValidator, documentoInputs);
            // document.getElementById('dropdown_container').addEventListener('change', function(event) {
            //     const input = this.querySelector('input[typedata="select"]');
            //     selectValidator.call(input);
            // });
        });

        var fileDocumentoIdentidad = [];
        var fileDocumentoFun = [];
        var fileDocumentoPropiedad = [];
        var filePoder = [];
        var form = document.querySelector('#nueva-solicitud');

        function toggleArchivoPoder() {
            var archivoPoder = document.getElementById('container_file_poder');
            archivoPoder.style.display = archivoPoder.style.display === 'none' ? 'block' : 'none';
        }

        // File upload
        const fileConfigs = @json($fileConfigs);
        const fileData = {};

        window.addEventListener("load", function () {
            fileConfigs.forEach(({ key, tipo, max_size }) => {
                fileData[key] = [];
                setValidationParameters('file_' + key, [tipo], max_size, 1);
            });
        });

        function addFileInputs(tempform, inputFileFiles, inputName) {
            const dataTransfer = new DataTransfer();
            inputFileFiles.forEach(file => dataTransfer.items.add(file));
            var inputFile = document.createElement("input");
            inputFile.type = "file";
            inputFile.name = inputName;
            inputFile.files = dataTransfer.files;
            return inputFile;
        }

        function preValidateFileForm(form) {
            const isFormValid = validateForm(form);
            setTimeout(function () {
                validateFileForm(form, function () {
                    if(isFormValid){
                        form.querySelector('button.submit').setAttribute('disabled', 'disabled');
                        const dataTransfer = new DataTransfer();
                        const tempForm = cloneFileForm(form);
                        fileConfigs.forEach(({ key, tipo, max_size }) => {
                            tempForm.appendChild(addFileInputs(tempForm, fileData[key], 'file_' + key));
                        });
                        document.body.appendChild(tempForm);
                        tempForm.submit();
                    }
                }, function () {
                }, true)
            }, 200);
        }

        function refreshCaptcha() {
            fetch('/captcha/api/flat')
                .then(response => response.json())
                .then(data => {
                    const captchaContainer = document.getElementById('captcha-img');
                    const img = captchaContainer.querySelector('img');
                    if (img) {
                        img.src = data.img;
                    } else {
                        captchaContainer.innerHTML = `<img src="${data.img}" alt="Código de seguridad">`;
                    }
                });
        }
    </script>
@endpush