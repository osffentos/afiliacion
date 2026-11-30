<x-app-layout>
    <x-slot name="header">
        <h2>Aportes - Empresas No AFIP</h2>
    </x-slot>
    @if ($viewData['items'] && count($viewData['items']))
    <div class="table-responsive spacious-container" data-fl-scrolls>
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th>CUIT</th>
                    <th>Denominacion</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>{{$item['cuit']}}</td>
                        <td>{{$item['denominacion']}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $viewData['items']->withQueryString()->links() }}
    </div>
    @endif
</x-app-layout>