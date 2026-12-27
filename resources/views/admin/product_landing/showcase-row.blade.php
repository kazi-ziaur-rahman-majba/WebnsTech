<div class="pl-repeater-row border rounded p-2 mb-2 bg-light">
    <div class="row g-2 align-items-center">
        @php $prefix = "sections[$key][$list][$i]"; @endphp
        @if(!$columns)
            <div class="col">
                <input class="form-control" aria-label="{{ $heading }}" name="{{ $prefix }}" value="{{ $item }}">
            </div>
        @endif
        @foreach($columns as $column)
            @php $name = $prefix.'['.$column.']'; @endphp
            @if($column === 'image')
                <div class="col-md-5 d-flex align-items-center gap-2">
                    @if(isset($section[$list][$i]['image']))
                        <img width="92" height="60" style="object-fit:contain" alt="Current image" src="{{ asset($section[$list][$i]['image']) }}">
                    @endif
                    <input type="file" aria-label="Choose image" class="form-control form-control-sm" name="uploads[{{ $key }}][{{ $i }}]" accept=".png,.jpg,.jpeg,.webp">
                </div>
            @else
                <label class="{{ in_array($column, ['a', 'desc']) ? 'col-md-4' : 'col-md' }}">
                    <span class="form-label mb-1">{{ $labels[$column] ?? ucfirst($column) }}</span>
                    @if(in_array($column, ['a', 'desc']))
                        <textarea class="form-control form-control-sm" rows="2" name="{{ $name }}">{{ $item[$column] ?? '' }}</textarea>
                    @else
                        <input class="form-control form-control-sm" name="{{ $name }}" value="{{ $item[$column] ?? '' }}">
                    @endif
                </label>
            @endif
        @endforeach
        <div class="col-auto">
            <button type="button" data-move="up" class="btn btn-sm btn-outline-secondary" aria-label="Move up"><i class="fe fe-arrow-up"></i></button>
            <button type="button" data-move="down" class="btn btn-sm btn-outline-secondary" aria-label="Move down"><i class="fe fe-arrow-down"></i></button>
            <button type="button" class="btn btn-sm btn-outline-danger pl-remove-row" aria-label="Remove row"><i class="fe fe-trash-2"></i></button>
        </div>
    </div>
</div>
