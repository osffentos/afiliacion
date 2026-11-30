<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
        $view_id = 'afip_ddjj_padron_panel_convenio';
    ?>
    <style>
        #table_{{$view_id}} td, #table_{{$view_id}} th, #table_{{$view_id}} tr {
            min-width:100%;
            white-space:nowrap;
        }
        #table_{{$view_id}} table {
            height: 100%;
        }
        #table_{{$view_id}} td input, #table_{{$view_id}} td select{
            min-width: max-content;
            min-height: max-content;
            vertical-align: middle;
        }
    </style>
    <x-slot name="header">
      <h2>
        AFIP - DDJJ Padron - Panel Convenio
      </h2>
    </x-slot>

    <div class="table-responsive spacious-container" data-fl-scrolls>
        @if ($viewData['items']->count())
        <table id="table_{{$view_id}}" class="table">
            <thead class="thead-dark">
                <?php 
                    $columns = $viewData['items'][0];
                    $itemsIndex = array_keys($columns->toArray());
                ?>
                @foreach ($itemsIndex as $itemIndex)
                    <th class="{{str_contains($itemIndex,'afip') ? 'bg-primary' : ''}}">{{$itemIndex}}</th>
                @endforeach
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <?php $values = $item->toArray(); ?>
                    <tr>
                        @foreach ($values as $value)
                            <td>{{$value}}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</x-app-layout>