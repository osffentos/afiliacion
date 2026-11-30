<div class="border p-1 text-center col">
    <label><b>{{$label}}@if(isset($help))<span title="<?php echo $help; ?>"> (?)</span>@endif</b></label><br/>
    <div class="d-flex justify-content-center">
        @foreach ($items as $item)
        <?php
        $checked = false;
        if ($selected) {
            $checked =  array_search($item['codigo'], $selected);
            $checked = ($checked || $checked === 0) ? 'checked' : '';

        }
        ?>
        <div title="{{$item['descripcion']}}" class="mx-1">
            <label class="m-0">{{$item['codigo']}}</label><br/>
            <input disabled type="checkbox" value="{{$item['codigo']}}" name="{{$name.'[]'}}" {{$checked}}/>
        </div>
        @endforeach
    </div>
</div>