<?php
    $modalId = 'm_padron_checkbox_' . $name;
    $triggerId = 'btn_' . $modalId;
    $searchId = 'search_' . $modalId;
    $summaryId = 'summary_' . $modalId;
    $listId = 'list_' . $modalId;
    $emptyId = 'empty_' . $modalId;
    $placeholder = isset($placeholder) ? $placeholder : ('Seleccionar ' . strtolower($label));
?>

<div class="border p-1 text-center col padron-select-card">
    <label><b>{{ $label }}@if(isset($help))<span title="<?php echo $help; ?>"> (?)</span>@endif</b></label>
    <button
        disabled
        type="button"
        id="{{ $triggerId }}"
        class="form-control text-left checkbox-modal-trigger padron-select-trigger"
        data-toggle="modal"
        data-target="#{{ $modalId }}"
    >
        {{ $placeholder }}
    </button>
    <small id="{{ $summaryId }}" class="d-block text-muted mt-1 padron-select-summary"></small>

    <div class="modal fade" id="{{ $modalId }}" tabindex="-1" role="dialog" aria-labelledby="{{ $modalId }}_label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content padron-select-modal">
                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $modalId }}_label">{{ $label }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-left">
                    <input
                        type="text"
                        id="{{ $searchId }}"
                        class="form-control mb-2 padron-select-search"
                        placeholder="Buscar por codigo o descripcion"
                        autocomplete="off"
                    />
                    <div id="{{ $listId }}" class="padron-modal-checkbox-list padron-select-list"></div>
                    <div id="{{ $emptyId }}" class="padron-select-empty d-none">Sin coincidencias para la busqueda.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    (function () {
        var $modal = $('#{{ $modalId }}');
        var $search = $('#{{ $searchId }}');
        var $list = $('#{{ $listId }}');
        var $empty = $('#{{ $emptyId }}');
        var $summary = $('#{{ $summaryId }}');
        var $trigger = $('#{{ $triggerId }}');
        var itemName = @json($name . '[]');
        var itemsData = @json($items);

        @if(Auth::user()->role == '20' && $label === 'Grupo')
            itemsData = itemsData.filter(function(item) {
                return item.codigo == '01' || item.codigo == 'S';
            });
        @endif
        var selectedValues = @json(is_array($selected ?? null) ? $selected : []);
        var placeholder = @json($placeholder);
        var selectedSet = new Set(selectedValues.map(function (value) { return String(value); }));



        function escapeHtml(value) {
            return String(value == null ? '' : value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function normalizeText(value) {
            var text = (value || '').toString().toLowerCase();
            if (text.normalize) {
                text = text.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            }
            return text;
        }

        function renderOptions() {
            var html = '';

            itemsData.forEach(function (item) {
                var code = String(item.codigo == null ? '' : item.codigo);
                var description = String(item.descripcion == null ? '' : item.descripcion);
                var checked = selectedSet.has(code) ? 'checked' : '';

                html += ''
                    + '<label class="d-flex align-items-start mb-2 padron-modal-checkbox-item padron-select-item" data-search="'
                    + escapeHtml(code + ' ' + description)
                    + '">'
                    + '<input disabled type="checkbox" class="mt-1 mr-2" value="' + escapeHtml(code) + '" name="' + escapeHtml(itemName) + '" ' + checked + ' />'
                    + '<span><span class="padron-option-description">' + escapeHtml(description) + '</span>'
                    + '<span class="text-muted"> - <strong class="padron-option-code">' + escapeHtml(code) + '</strong></span></span>'
                    + '</label>';
            });

            $list.html(html);
        }

        function updateSummary() {
            var selectedCodes = [];
            var $checkboxes = $list.find('input[type="checkbox"]');

            $checkboxes.each(function () {
                if ($(this).is(':checked')) {
                    selectedCodes.push($(this).val());
                }
            });

            if (!selectedCodes.length) {
                $summary.text('Sin seleccion');
                $trigger.text(placeholder);
                return;
            }

            var preview = selectedCodes.slice(0, 3).join(', ');
            if (selectedCodes.length > 3) {
                preview += ' +' + (selectedCodes.length - 3);
            }

            $summary.text(selectedCodes.length + ' seleccionado(s)');
            $trigger.text(preview);
        }

        function filterItems() {
            var term = normalizeText($search.val());
            var $items = $list.find('.padron-modal-checkbox-item');
            var visibleCount = 0;

            $items.each(function () {
                var searchable = normalizeText($(this).attr('data-search'));
                if (searchable.indexOf(term) !== -1) {
                    $(this).removeClass('d-none');
                    $(this).addClass('d-flex');
                    visibleCount++;
                } else {
                    $(this).removeClass('d-flex');
                    $(this).addClass('d-none');
                }
            });

            if (visibleCount === 0) {
                $empty.removeClass('d-none');
            } else {
                $empty.addClass('d-none');
            }
        }

        $search.on('input keyup change', filterItems);
        $list.on('change', 'input[type="checkbox"]', function () {
            var code = String($(this).val());
            if ($(this).is(':checked')) {
                selectedSet.add(code);
            } else {
                selectedSet.delete(code);
            }
            updateSummary();
        });
        $modal.on('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                event.stopPropagation();
            }
        });
        $modal.on('shown.bs.modal', function () {
            $search.trigger('focus');
        });

        renderOptions();
        updateSummary();
        filterItems();
    })();
</script>
