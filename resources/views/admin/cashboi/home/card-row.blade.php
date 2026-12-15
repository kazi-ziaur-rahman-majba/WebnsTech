<div class="card border shadow-none mb-3 repeater-row">
    <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center">
        <span class="fw-semibold text-dark small">{{ $rowLabel }}</span>
        <button type="button"
                class="btn btn-sm btn-outline-danger rounded-2 fw-medium d-inline-flex align-items-center gap-1 remove-repeater-row"
                style="padding: 0.375rem 0.875rem; font-size: 0.8125rem;">
            <i class="fa fa-trash"></i> Remove
        </button>
    </div>
    <div class="card-body p-3">
        <div class="row g-3">
            @foreach($repConfig['fields'] as $field => $meta)
                @php $name = "content[{$repKey}][{$idx}][{$field}]"; @endphp
                <div class="col-md-{{ $meta['type'] === 'textarea' ? '12' : '6' }}">
                    <label class="form-label fw-semibold small text-muted mb-1">{{ $meta['label'] }}</label>
                    @if($meta['type'] === 'select')
                        <select class="form-select" name="{{ $name }}">
                            <option value="">Automatic</option>
                            @foreach($meta['options'] as $option)
                                <option value="{{ $option }}" @selected(($row[$field] ?? '') === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    @elseif($meta['type'] === 'textarea')
                        <textarea class="form-control" name="{{ $name }}" rows="2">{{ $row[$field] ?? '' }}</textarea>
                    @else
                        <input class="form-control" type="{{ $meta['type'] }}" name="{{ $name }}" value="{{ $row[$field] ?? '' }}">
                    @endif
                </div>
            @endforeach
            @if(array_key_exists('icon', $repConfig['fields']))
                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-muted mb-1">Or Upload Icon Image</label>
                    <div class="d-flex align-items-center gap-2">
                        @if(!empty($row['iconImage']))
                            <img src="{{ $row['iconImage'] }}" alt="" style="width: 34px; height: 34px; object-fit: contain; border-radius: 6px; border: 1px solid #dee2e6; padding: 2px; background: #fff;">
                        @endif
                        <input type="hidden" name="content[{{ $repKey }}][{{ $idx }}][iconImage]" value="{{ $row['iconImage'] ?? '' }}">
                        <input type="file" name="repeater_icons[{{ $repKey }}][{{ $idx }}]" class="form-control" accept="image/*">
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
