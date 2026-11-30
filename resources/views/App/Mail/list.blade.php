<x-app-layout>
    <?php $user = Illuminate\Support\Facades\Auth::user(); ?>
    <x-slot name="header">
        <h3>Mails</h3>
    </x-slot>

    <div>

        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Origen</th>
                    <th>Destinatarios</th>
                    <th>Mensaje</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <td>{{$item['descripcion']}}</td>
                    <td>{{$item['destinatarios']}}</td>
                    <td>{{$item['mensaje']}}</td>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>