<div class="modal fade" id="modal-advise-consulta-user" tabindex="-1" role="dialog"
    aria-labelledby="modal-advise-consulta-user-label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-advise-consulta-user-label">Informar a las siguientes areas:
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cancelar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="border p-2 mt-1 text-white" style="background-color: green;">
                    @if ($user->role != 10)
                        <h4 class="m-0">Administrador</h4>
                        @foreach ($viewData['user'] as $item)
                            @if ($item['role'] == 10)
                                <div class="form-check">
                                    <input form="form-consulta" class="form-check-input" type="checkbox"
                                        value="{{ $item['id'] }}" name="userConsulta[]" id="userConsulta">
                                    <label class="form-check-label">
                                        {{ $item['name'] }}
                                    </label>
                                </div>
                            @endif
                        @endforeach
                    @endif

                    @if ($user->filial != $viewData['item']['filial_code'])
                        @if ($user->role != 10)
                            <hr />
                        @endif
                        <?php
                        $userOwner = \App\Models\User::select('id', 'name')
                            ->where('filial', '=', $viewData['item']['filial_code'])
                            ->limit(1)
                            ->get();
                        ?>
                        @if (count($userOwner))
                            <h4 class="m-0">Pertenece</h4>
                            <div class="form-check">
                                <input form="form-consulta" class="form-check-input" type="checkbox"
                                    value="{{ $userOwner[0]['id'] }}" name="userConsulta[]" id="userConsulta">
                                <label class="form-check-label">
                                    {{ $userOwner[0]['name'] }}
                                </label>
                            </div>
                        @endif
                    @endif
                </div>
                <div class="border p-2 mt-1 bg-secondary text-white">

                    @foreach ($viewData['user'] as $item)
                        @if ($user->id != $item->id && ($item->role == 0 || ($viewData['action'] == 'afiliado-show' || $viewData['action'] == 'mov-alta-titular' || $viewData['action'] == 'mov-alta-adherente' || $viewData['action'] == 'mov-modificacion')))
                            <div class="form-check">
                                <input form="form-consulta" class="form-check-input" type="checkbox"
                                    value="{{ $item->id }}" name="userConsulta[]" id="userConsulta">
                                <label class="form-check-label">
                                    {{ $item->name }}
                                </label>
                            </div>
                        @endif
                    @endforeach

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button data-dismiss="modal" type="button" class="btn btn-success"
                    id="btn_cons_submit">Enviar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    var consultas = [];

    $('#btn_cons_submit').on('click', function() {

        if (action == 'mov-alta-titular' || action == 'mov-alta-adherente' || action == 'mov-modificacion') {
            $myConsulta = '<div class="text-right">' + '<b>' + user_name + '</b><br/>' + $(
                '#consulta_descripcion').val() + '</div>';
            $('#box-consultas').append($myConsulta);

            let users = [];
            $.each($("input[name='userConsulta[]']:checked"), function() {
                users.push($(this).val());
            });
            consultas.push({
                consulta_descripcion: $('#consulta_descripcion').val(),
                users: users
            });
            $('#consulta_descripcion').val('');
        } else {

            let formElement = document.getElementById("formConsulta");
            let formData = new FormData(formElement);
            let users = [];
            $.each($("input[name='userConsulta[]']:checked"), function() {
                users.push($(this).val());
            });

            formData.append('users', users);

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "<?php echo route('consulta.store'); ?>",
                type: 'POST',
                data: formData,
                success: function(response) {
                    $('#cons-btn-modal-close').trigger('click');
                    $('#consulta_descripcion').val('');

                    $('#box-consultas').html('');
                    response.forEach(consulta => {
                        let my_consulta = false;
                        let other_consulta = false;
                        let date = new Date(consulta.created_at);
                        if (consulta.user_id == user_id) {
                            $myConsulta = '<div class="text-right">' + '[' + date
                                .getDate() + '-' + date.getMonth() + '-' + date
                                .getFullYear() +
                                ' ' + date.getHours() + ':' + date.getMinutes() + ':' + date
                                .getSeconds() + '] <b>' + consulta.name + '</b><br/>' +
                                consulta.descripcion + '</div>';
                            $('#box-consultas').append($myConsulta);
                        } else {
                            $otherConsulta = '<div>' + '[' + date.getDate() + '-' + date
                                .getMonth() + '-' + date.getFullYear() + ' ' + date
                                .getHours() + ':' + date.getMinutes() + ':' + date
                                .getSeconds() + '] <b>' + consulta.name + '</b><br/>' +
                                consulta.descripcion + '</div>';
                            $('#box-consultas').append($otherConsulta);
                        }

                    });
                },
                cache: false,
                processData: false,
                contentType: false
            });
        }
    });
</script>