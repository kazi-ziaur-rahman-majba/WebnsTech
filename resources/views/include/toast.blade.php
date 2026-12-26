<div class="app-toast app-toast-{{ $type }}" role="{{ $type === 'error' ? 'alert' : 'status' }}" aria-atomic="true">
    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"
         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="{{ $type === 'error' ? 'M12 5v9m0 4v.5' : 'm5 12 4 4L19 6' }}"/>
    </svg>
    <span>{{ $text }}</span>
    <button type="button" aria-label="Dismiss notification">&times;</button>
</div>
