@extends('components.layout')

@section('title', 'Trámites')

@push('breadcrumb')
<li class="breadcrumb-item-govco" aria-current="page"><a href="/home">Trámites</a></li>
<li class="breadcrumb-item-govco active" aria-current="page">Administración</li>
@endpush

@section('content')

<div class="admin-home mt-2" data-content="natural">
    <div class="row justify-content-between">
        <div class="col-lg-9">
            @include('components.session-messages')
            <h1 class="mb-4">Trámites</h1>
            <div class="container-tabla">
                <table class="table table-general fix tabla-govco actived-events-govcotabla-govco actived-events-govco" aria-describedby="tableDescCursorRows">
                    <thead class="encabezado-tabla">
                        <tr>
                            <th style="width:100%">Nombre</th>
                            <!-- <th width="1">Descripción</th> -->
                            <th width="1">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="contenido-tablas contenido-hover">
                        @foreach ($tramites as $tramite)
                        <tr>
                            <td>{{$tramite->nombre}}</td>
                            <!-- <td>{{$tramite->descripcion}}</td> -->
                            <td>
                                <a class="govco-a" href="#" data-bs-toggle="modal"
                                    data-bs-nombre="{{ $tramite->nombre }}"
                                    data-bs-descripcion="{{ $tramite->descripcion }}"
                                    data-bs-items="{{ json_encode(array_values($tramite->items->toArray())) }}"
                                    data-bs-personas="{{ json_encode(array_values($tramite->personas->toArray())) }}"
                                    data-bs-requerimientos="{{ json_encode(array_values($tramite->requerimientos->toArray())) }}"
                                    data-bs-vehiculos="{{ json_encode(array_values($tramite->vehiculos->toArray())) }}"
                                    data-bs-target="#detalles-modal">
                                    DETALLES</a>
                                / <a class="govco-a" href="/tramites/{{ $tramite->id }}">EDITAR</a>
                            </td>
                        </tr>
                        @endforeach
                        @if ($tramites->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center">No se encontraron trámites.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-3">
            @include('components.area-servicio')
        </div>

    </div>
</div>
<div class="modal fade" id="detalles-modal" role="dialog" aria-labelledby="detalles-modal" aria-hidden="true">
    <div class="container-modal-govco" id="modal_detalles">
        <div class="modal-container-govco" id="detallesModalContainer" tabindex="-1" data-bs-backdrop="false"
            data-bs-keyboard="false" aria-labelledby="detalles-modal" aria-hidden="true" role="dialog">
            <div class="modal-dialog modal-dialog-govco modal-lg">
                <div class="modal-content modal-content-govco">
                    <div class="modal-header modal-header-govco">
                        <a href="javascript:void(0)" role="button" data-bs-dismiss="modal" class="close-btn-modal"
                            aria-label="Cerrar" aria-expanded="false" onclick="closeModal('modal_detalles')">
                            <span aria-hidden="true" class="modal-close-govco govco-times"></span>
                        </a>
                    </div>
                    <div class="modal-body modal-body-govco">
                        <h2 class="modal-title-govco mb-4 h3" data-content></h2>
                        <p class="modal-text-govco" data-content></p>
                        <div class="mt-4" data-content></div>
                        <div class="mt-4" data-content></div>
                        <div class="mt-4" data-content></div>
                        <div class="mt-4" data-content></div>
                        <div class="mt-4" data-content></div>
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
@endsection
@push('scripts')
<script>
    var verMas = document.getElementById('detalles-modal');
    verMas.addEventListener('show.bs.modal', function(event) {
        var trigger = event.relatedTarget;
        var fields = verMas.querySelectorAll('[data-content]');
        fields[0].innerHTML = trigger.getAttribute('data-bs-nombre');
        fields[1].innerHTML = trigger.getAttribute('data-bs-descripcion');
        const items = JSON.parse(trigger.getAttribute('data-bs-items'));
        const estampillas = items.filter(item => item.tipo === 'ESTAMPILLA').map(
            function(item){
                return [item.nombre, formatCurrency(item.precio)]
            }
        );
        fields[2].innerHTML = modalTable(['Estampillas', 'Valor'], estampillas);
        const costos = items.filter(item => item.tipo === 'COSTO').map(
            function(item){
                if(item.vehiculo !== 'TODOS'){
                    item.nombre += ` (${item.vehiculo})`;
                }
                if(item.persona !== 'TODOS'){
                    item.nombre += ` (${item.persona})`;
                }
                return [item.nombre, formatCurrency(item.precio)]
            }
        );
        fields[3].innerHTML = modalTable(['Costos', 'Valor'], costos);
        let requerimientos = JSON.parse(trigger.getAttribute('data-bs-requerimientos'));
        requerimientos = requerimientos.map(
            function(req){
                if(req.vehiculo !== 'TODOS'){
                    req.descripcion += ` (${req.vehiculo})`;
                }
                if(req.persona !== 'TODOS'){
                    req.descripcion += ` (${req.persona})`;
                }
                return [req.descripcion]
            }
        );
        fields[4].innerHTML = modalTable(['Requerimiento'], requerimientos);
        const personas = JSON.parse(trigger.getAttribute('data-bs-personas'));
        if(personas.length > 0){
            fields[5].innerHTML = modalTable(['Tipo de Persona'], personas.map(
                function(persona){
                    return [persona.persona]
                }
            ));
        }
        const vehiculos = JSON.parse(trigger.getAttribute('data-bs-vehiculos'));
        if(vehiculos.length > 0){
            fields[6].innerHTML = modalTable(['Tipo de Vehículo'], vehiculos.map(
                function(vehiculo){
                    return [vehiculo.vehiculo]
                }
            ));
        }
    });

</script>
@endpush