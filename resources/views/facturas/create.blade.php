@extends('layouts.admin')

@section('title', 'Crear Factura')

@section('content')
<div class="container mx-auto px-6 py-8 space-y-8">
    <!-- Header -->
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm uppercase tracking-widest text-purple-600 font-semibold">Facturación</p>
            <h1 class="text-3xl font-bold text-gray-900">Crear Nueva Factura</h1>
            <p class="text-gray-600">Completa la información comercial, añade materiales y registra bonificaciones.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('facturas.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200 shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver al listado
            </a>
            <a href="#detalles" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg shadow-lg hover:from-purple-700 hover:to-purple-800 transition duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Añadir Detalles
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Error al guardar</h3>
                    <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Form -->
    <form action="{{ route('facturas.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- Información general -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Información de la factura</h2>
                    <p class="text-sm text-gray-500">Define el tipo de comprobante y sus datos generales.</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                    Paso 1
                </span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="tipo_factura" class="block text-sm font-semibold text-gray-700 mb-2">Tipo de Factura <span class="text-red-500">*</span></label>
                    <select name="tipo_factura" id="tipo_factura" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('tipo_factura') border-red-500 @enderror" required>
                        <option value="">Seleccione un tipo</option>
                        <option value="venta" {{ old('tipo_factura') == 'venta' ? 'selected' : '' }}>Venta</option>
                        <option value="compra" {{ old('tipo_factura') == 'compra' ? 'selected' : '' }}>Compra</option>
                    </select>
                    @error('tipo_factura')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="numero_factura" class="block text-sm font-semibold text-gray-700 mb-2">Número de Factura <span class="text-red-500">*</span></label>
                    <input type="text" name="numero_factura" id="numero_factura" value="{{ old('numero_factura') }}" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('numero_factura') border-red-500 @enderror" placeholder="Ej: F001-000123" required>
                    @error('numero_factura')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="fecha_factura" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de Emisión <span class="text-red-500">*</span></label>
                    <input type="date" name="fecha_factura" id="fecha_factura" value="{{ old('fecha_factura', date('Y-m-d')) }}" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('fecha_factura') border-red-500 @enderror" required>
                    @error('fecha_factura')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Cliente / Proveedor -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div id="cliente_field" class="{{ old('tipo_factura') == 'venta' ? '' : 'hidden' }}">
                    <label for="cliente_id" class="block text-sm font-semibold text-gray-700 mb-2">Cliente asociado</label>
                    <select name="cliente_id" id="cliente_id" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('cliente_id') border-red-500 @enderror">
                        <option value="">Seleccione un cliente</option>
                        @foreach ($clientes as $cliente)
                            <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>{{ $cliente->nombre }}</option>
                        @endforeach
                    </select>
                    @error('cliente_id')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <div id="proveedor_field" class="{{ old('tipo_factura') == 'compra' ? '' : 'hidden' }}">
                    <label for="proveedor_id" class="block text-sm font-semibold text-gray-700 mb-2">Proveedor asociado</label>
                    <select name="proveedor_id" id="proveedor_id" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('proveedor_id') border-red-500 @enderror">
                        <option value="">Seleccione un proveedor</option>
                        @foreach ($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}" {{ old('proveedor_id') == $proveedor->id ? 'selected' : '' }}>{{ $proveedor->nombre }}</option>
                        @endforeach
                    </select>
                    @error('proveedor_id')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Detalles materiales -->
        <div id="detalles" class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Detalles de materiales</h2>
                    <p class="text-sm text-gray-500">Registra cada ítem incluido en la factura con su cantidad y precio.</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Subtotal estimado</p>
                    <p class="text-2xl font-bold text-gray-900" id="subtotal-preview">S/ 0.00</p>
                </div>
            </div>

            <div id="detalles_container" class="space-y-4">
                @if (old('detalles'))
                    @foreach (old('detalles') as $index => $detalle)
                        <div class="detalle-item relative grid grid-cols-1 md:grid-cols-4 gap-4 p-5 border border-gray-200 rounded-xl bg-gray-50">
                            <button type="button" class="remove-detalle absolute -top-3 -right-3 bg-red-500 text-white rounded-full p-1 shadow hover:bg-red-600" title="Eliminar fila">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                            <div>
                                <label for="detalles_{{ $index }}_material_id" class="block text-sm font-semibold text-gray-700 mb-2">Material</label>
                                <select name="detalles[{{ $index }}][material_id]" id="detalles_{{ $index }}_material_id" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('detalles.'.$index.'.material_id') border-red-500 @enderror" required>
                                    <option value="">Seleccione un material</option>
                                    @foreach ($materiales as $material)
                                        <option value="{{ $material->id }}" {{ $detalle['material_id'] == $material->id ? 'selected' : '' }}>{{ $material->nombre }}</option>
                                    @endforeach
                                </select>
                                @error('detalles.'.$index.'.material_id')
                                    <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="detalles_{{ $index }}_cantidad" class="block text-sm font-semibold text-gray-700 mb-2">Cantidad</label>
                                <input type="number" name="detalles[{{ $index }}][cantidad]" id="detalles_{{ $index }}_cantidad" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('detalles.'.$index.'.cantidad') border-red-500 @enderror" value="{{ $detalle['cantidad'] }}" min="1" required>
                                @error('detalles.'.$index.'.cantidad')
                                    <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="detalles_{{ $index }}_precio_unitario" class="block text-sm font-semibold text-gray-700 mb-2">Precio unitario (S/)</label>
                                <input type="number" name="detalles[{{ $index }}][precio_unitario]" id="detalles_{{ $index }}_precio_unitario" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('detalles.'.$index.'.precio_unitario') border-red-500 @enderror" value="{{ $detalle['precio_unitario'] }}" step="0.01" min="0" required>
                                @error('detalles.'.$index.'.precio_unitario')
                                    <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex items-end">
                                <div class="bg-white rounded-lg px-4 py-3 w-full text-center border border-gray-200">
                                    <p class="text-xs uppercase tracking-wide text-gray-500">Total línea</p>
                                    <p class="text-lg font-semibold text-gray-900">S/ <span class="total-linea">{{ number_format($detalle['cantidad'] * $detalle['precio_unitario'], 2) }}</span></p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            <button type="button" id="add_detalle" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Añadir material
            </button>
        </div>

        <!-- Bonificación -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Bonificación / Descuentos</h2>
                    <p class="text-sm text-gray-500">Registra descuentos fijos o porcentuales y deja observaciones.</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Opcional</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="bonificacion_cantidad" class="block text-sm font-semibold text-gray-700 mb-2">Monto de bonificación</label>
                    <input type="number" name="bonificacion[cantidad]" id="bonificacion_cantidad" value="{{ old('bonificacion.cantidad') }}" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200" step="0.01" min="0" placeholder="Ej: 150.00">
                    <p class="text-xs text-gray-500 mt-2">Aplica un descuento fijo en soles.</p>
                </div>
                <div>
                    <label for="bonificacion_porcentaje" class="block text-sm font-semibold text-gray-700 mb-2">Porcentaje de descuento (%)</label>
                    <input type="number" name="bonificacion[porcentaje]" id="bonificacion_porcentaje" value="{{ old('bonificacion.porcentaje') }}" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200" step="0.01" min="0" max="100" placeholder="Ej: 10.5">
                    <p class="text-xs text-gray-500 mt-2">Calculamos el descuento tomando como base el subtotal.</p>
                </div>
            </div>
            <div class="mt-6">
                <label for="bonificacion_observacion" class="block text-sm font-semibold text-gray-700 mb-2">Observaciones</label>
                <textarea name="bonificacion[observacion]" id="bonificacion_observacion" rows="3" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200" placeholder="Detalle el motivo del descuento, condiciones especiales, etc.">{{ old('bonificacion.observacion') }}</textarea>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Documentos adjuntos</h2>
                    <p class="text-sm text-gray-500">Sube comprobantes, fotos del despacho u otros documentos (PDF o imágenes, máximo 10 MB cada uno).</p>
                </div>
            </div>
            <div>
                <label for="attachments" class="block text-sm font-semibold text-gray-700 mb-2">Archivos</label>
                <input type="file" name="attachments[]" id="attachments" accept=".pdf,image/*" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                @error('attachments.*')
                    <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Acciones -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pt-4">
            <div class="flex items-center gap-4 text-sm text-gray-500">
                <div class="flex items-center">
                    <span class="w-2 h-2 rounded-full bg-purple-500 mr-2"></span>
                    Campos obligatorios
                </div>
                <div class="flex items-center">
                    <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                    Guardado seguro
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('facturas.index') }}" class="inline-flex items-center px-5 py-3 bg-white border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400">
                    Cancelar
                </a>
                <button type="submit" id="submit-btn" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-semibold rounded-lg shadow-lg hover:from-purple-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                    Guardar Factura
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tipoFacturaSelect = document.getElementById('tipo_factura');
        const clienteField = document.getElementById('cliente_field');
        const proveedorField = document.getElementById('proveedor_field');
        const detallesContainer = document.getElementById('detalles_container');
        const addDetalleButton = document.getElementById('add_detalle');
        const subtotalPreview = document.getElementById('subtotal-preview');
        let detalleIndex = document.querySelectorAll('.detalle-item').length;

        function toggleClientProviderFields() {
            if (tipoFacturaSelect.value === 'venta') {
                clienteField.classList.remove('hidden');
                proveedorField.classList.add('hidden');
                // Clear provider selection and remove required attribute
                document.getElementById('proveedor_id').value = '';
                document.getElementById('proveedor_id').removeAttribute('required');
                // Ensure client field has required attribute
                document.getElementById('cliente_id').setAttribute('required', 'required');
            } else if (tipoFacturaSelect.value === 'compra') {
                proveedorField.classList.remove('hidden');
                clienteField.classList.add('hidden');
                // Clear client selection and remove required attribute
                document.getElementById('cliente_id').value = '';
                document.getElementById('cliente_id').removeAttribute('required');
                // Ensure provider field has required attribute
                document.getElementById('proveedor_id').setAttribute('required', 'required');
            } else {
                clienteField.classList.add('hidden');
                proveedorField.classList.add('hidden');
                // Remove required attributes from both
                document.getElementById('cliente_id').removeAttribute('required');
                document.getElementById('proveedor_id').removeAttribute('required');
                document.getElementById('cliente_id').value = '';
                document.getElementById('proveedor_id').value = '';
            }
            
            // Trigger change event to ensure form validation updates
            document.getElementById('cliente_id').dispatchEvent(new Event('change'));
            document.getElementById('proveedor_id').dispatchEvent(new Event('change'));
        }

        function updateSubtotal() {
            let subtotal = 0;
            document.querySelectorAll('.detalle-item').forEach(item => {
                const cantidad = parseFloat(item.querySelector('[name$="[cantidad]"]').value) || 0;
                const precio = parseFloat(item.querySelector('[name$="[precio_unitario]"]').value) || 0;
                subtotal += cantidad * precio;
            });
            subtotalPreview.textContent = `S/ ${subtotal.toFixed(2)}`;
        }

        function addDetalleItem() {
            const newDetalleItem = document.createElement('div');
            newDetalleItem.classList.add('detalle-item', 'relative', 'grid', 'grid-cols-1', 'md:grid-cols-4', 'gap-4', 'p-5', 'border', 'border-gray-200', 'rounded-xl', 'bg-gray-50');
            newDetalleItem.innerHTML = `
                <button type="button" class="remove-detalle absolute -top-3 -right-3 bg-red-500 text-white rounded-full p-1 shadow hover:bg-red-600" title="Eliminar fila">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <div>
                    <label for="detalles_${detalleIndex}_material_id" class="block text-sm font-semibold text-gray-700 mb-2">Material</label>
                    <select name="detalles[${detalleIndex}][material_id]" id="detalles_${detalleIndex}_material_id" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200" required>
                        <option value="">Seleccione un material</option>
                        @foreach ($materiales as $material)
                            <option value="{{ $material->id }}">{{ $material->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="detalles_${detalleIndex}_cantidad" class="block text-sm font-semibold text-gray-700 mb-2">Cantidad</label>
                    <input type="number" name="detalles[${detalleIndex}][cantidad]" id="detalles_${detalleIndex}_cantidad" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200" min="1" required>
                </div>
                <div>
                    <label for="detalles_${detalleIndex}_precio_unitario" class="block text-sm font-semibold text-gray-700 mb-2">Precio unitario (S/)</label>
                    <input type="number" name="detalles[${detalleIndex}][precio_unitario]" id="detalles_${detalleIndex}_precio_unitario" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200" step="0.01" min="0" required>
                </div>
                <div class="flex items-end">
                    <div class="bg-white rounded-lg px-4 py-3 w-full text-center border border-gray-200">
                        <p class="text-xs uppercase tracking-wide text-gray-500">Total línea</p>
                        <p class="text-lg font-semibold text-gray-900">S/ <span class="total-linea">0.00</span></p>
                    </div>
                </div>
            `;
            detallesContainer.appendChild(newDetalleItem);
            detalleIndex++;
            attachDetalleListeners(newDetalleItem);
            updateSubtotal();
        }

        function attachDetalleListeners(item) {
            const cantidadInput = item.querySelector('[name$="[cantidad]"]');
            const precioInput = item.querySelector('[name$="[precio_unitario]"]');
            const totalLineaSpan = item.querySelector('.total-linea');
            const removeButton = item.querySelector('.remove-detalle');

            const calculateLineTotal = () => {
                const cantidad = parseFloat(cantidadInput.value) || 0;
                const precio = parseFloat(precioInput.value) || 0;
                totalLineaSpan.textContent = (cantidad * precio).toFixed(2);
                updateSubtotal();
            };

            cantidadInput.addEventListener('input', calculateLineTotal);
            precioInput.addEventListener('input', calculateLineTotal);
            removeButton.addEventListener('click', function() {
                item.remove();
                updateSubtotal();
            });

            calculateLineTotal(); // Initial calculation
        }

        // Initial setup
        toggleClientProviderFields();
        tipoFacturaSelect.addEventListener('change', toggleClientProviderFields);

        addDetalleButton.addEventListener('click', function() {
            addDetalleItem();
        });

        // Form submission handler
        document.querySelector('form').addEventListener('submit', function(e) {
            // Clean up hidden fields before submission
            if (tipoFacturaSelect.value === 'venta') {
                document.getElementById('proveedor_id').value = '';
            } else if (tipoFacturaSelect.value === 'compra') {
                document.getElementById('cliente_id').value = '';
            }
        });

        // Attach listeners to existing items (for old() values)
        document.querySelectorAll('.detalle-item').forEach(item => {
            attachDetalleListeners(item);
        });
        updateSubtotal();
    });
</script>
@endsection
