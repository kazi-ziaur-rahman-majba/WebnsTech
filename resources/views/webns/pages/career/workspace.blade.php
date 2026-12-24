<svg class="cr-workspace" viewBox="0 0 480 218" fill="none" aria-hidden="true" focusable="false">
    <defs>
        <pattern id="cr-dots" width="11" height="11" patternUnits="userSpaceOnUse">
            <circle cx="2" cy="2" r="1.5" fill="#e9a722"/>
        </pattern>
        <linearGradient id="cr-sun" x2="0" y2="1">
            <stop stop-color="#ffe099"/><stop offset="1" stop-color="#ffecc0"/>
        </linearGradient>
    </defs>
    <path d="M62 185a86 86 0 0 1 87-98 115 115 0 0 1 217 21 69 69 0 0 1 67 77" fill="url(#cr-sun)"/>
    <path d="M70 94c20-64 123-95 225-73s161 89 133 146" stroke="#e5aa3a" stroke-dasharray="4 6" stroke-linecap="round"/>
    <path fill="url(#cr-dots)" d="M80 55h78v48H80zM354 104h66v42h-66z"/>
    <path d="M47 85q2 12 12 14-10 2-12 14-2-12-12-14 10-2 12-14M409 44q2 9 10 11-8 2-10 11-2-9-10-11 8-2 10-11" fill="#ecaa13"/>
    <path d="M113 15v13m-6-6h12m329 66v12m-6-6h12" stroke="#233e5d" stroke-width="3" stroke-linecap="round"/>
    <ellipse cx="244" cy="191" rx="211" ry="11" fill="#efd7a2"/>
    <path d="M23 187h433" stroke="#253c58" stroke-width="2.5" stroke-linecap="round"/>

    {{-- Plant --}}
    <path d="M85 157c-25 0-40-16-41-32 22 1 36 14 41 32M85 152c-19-24-19-47-9-60 18 14 18 42 9 60" fill="#345571"/>
    <path d="M85 156c0-29 15-43 32-45 0 20-12 39-32 45" fill="#152e49"/>
    <path d="M85 160l-7-52m7 49 20-31m-21 33-27-24" stroke="#ffc343" stroke-width="1.5"/>
    <path d="M65 156h40l-5 27q-1 4-6 4H76q-5 0-6-4z" fill="#ffbd30" stroke="#162d48" stroke-width="2"/>
    <rect x="61" y="152" width="48" height="9" rx="3" fill="#ffdf86" stroke="#162d48" stroke-width="2"/>

    {{-- Laptop --}}
    <rect x="138" y="45" width="210" height="138" rx="11" fill="#132944"/>
    <rect x="146" y="54" width="194" height="116" rx="4" fill="#fff"/>
    <path d="M146 59q0-5 5-5h184q5 0 5 5v12H146" fill="#dfe9f4"/>
    <circle cx="156" cy="62" r="3" fill="#ffb421"/><circle cx="166" cy="62" r="3" fill="#7594b6"/><circle cx="176" cy="62" r="3" fill="#203a59"/>
    <path d="M116 177h254v3c0 6-6 10-13 10H129c-7 0-13-4-13-10z" fill="#526c87" stroke="#132944" stroke-width="2.5"/>
    <path d="M217 177h52l-4 5h-44z" fill="#132944"/>
    <rect x="161" y="85" width="72" height="70" rx="6" fill="#fff1c8"/>
    @if($job->career_department?->slug === 'it')
        <path d="m183 109-12 11 12 11m28-22 12 11-12 11m-9-30-10 38" stroke="#162d48" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
    @else
        <circle cx="197" cy="109" r="11" fill="#162d48"/>
        <path d="M175 142a22 17 0 0 1 44 0" fill="#162d48"/>
    @endif
    <g stroke-linecap="round" stroke-width="6">
        <path d="M250 92h35m-35 46h27" stroke="#203a59"/>
        <path d="M250 108h63m-63 13h50m-50 30h58" stroke="#b4c9dd"/>
        <path d="M295 92h17m-25 46h25" stroke="#ffbc28"/>
    </g>

    {{-- Floating check and mug --}}
    <g transform="rotate(10 346 55)">
        <rect x="319" y="28" width="57" height="53" rx="13" fill="#162d48"/>
        <rect x="315" y="24" width="57" height="53" rx="13" fill="#ffc343" stroke="#162d48" stroke-width="2.5"/>
        <path d="m331 50 9 9 16-18" stroke="#162d48" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
    </g>
    <path d="M416 153q21-3 17 11-2 10-18 9" stroke="#162d48" stroke-width="5"/>
    <path d="M379 145h42l-3 32q-1 10-11 10h-14q-10 0-11-10z" fill="#fff" stroke="#162d48" stroke-width="2.5"/>
    <path d="M396 136c7-7-7-9 1-18m10 17c4-5-4-7 1-13" stroke="#ac7630" stroke-width="2" stroke-linecap="round"/>
    <circle cx="400" cy="165" r="9" fill="#ffc343"/>
</svg>
