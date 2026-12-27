<svg class="wn-product-art" viewBox="0 0 144 132" aria-hidden="true" focusable="false" fill="currentColor">
    <circle cx="76" cy="65" r="58" fill="#fff4d8"/>
    <ellipse cx="75" cy="111" rx="52" ry="5" opacity=".08"/>
    <g stroke-linecap="round" stroke-linejoin="round">
        @switch($icon ?? \App\Models\Admin\Software\SoftwareCard::ICONS[$product->short_name] ?? 'LayoutGrid')
            @case('LayoutGrid')
                <rect x="16" y="35" width="108" height="71" rx="8" fill="#203856"/>
                <rect x="21" y="40" width="98" height="59" rx="4" fill="white"/>
                <path d="M21 44q0-4 4-4h18v59H25q-4 0-4-4z"/>
                <path d="M28 52h8m-8 10h8m-8 10h5" stroke="white" stroke-width="3"/>
                <path d="M54 52h25M54 90h54" stroke="#d9e0ec" stroke-width="4"/>
                <path d="M56 82v-9m12 9V64m12 18V69m12 13V59" stroke="currentColor" stroke-width="7"/>
                <path d="M7 104h126q0 7-9 7H16q-9 0-9-7" fill="#61728b"/>
                <circle cx="105" cy="43" r="23" fill="#fff"/>
                <circle cx="105" cy="43" r="15" fill="none" stroke="#203856" stroke-width="8"/>
                <circle cx="105" cy="43" r="15" fill="none" stroke="#ffbf35" stroke-width="8" stroke-dasharray="60 95" transform="rotate(-90 105 43)"/>
                @break
            @case('Users')
                <g transform="rotate(13 82 70)">
                    <rect x="59" y="29" width="58" height="75" rx="9" fill="#ffcb55"/>
                    <path d="M97 46h12m-12 8h12m-12 8h8" stroke="#fff" stroke-width="3"/>
                </g>
                <g transform="rotate(-7 61 68)">
                    <rect x="28" y="24" width="70" height="87" rx="10"/>
                    <rect x="29" y="25" width="68" height="83" rx="9" fill="white"/>
                    <rect x="49" y="19" width="28" height="12" rx="4" fill="#203856"/>
                    <circle cx="63" cy="53" r="12"/>
                    <path d="M42 81a21 14 0 0 1 42 0z"/>
                    <path d="M46 92h34M53 99h20" stroke="#d1d9e9" stroke-width="3"/>
                </g>
                <circle cx="103" cy="89" r="19" fill="#ffc343" stroke="white" stroke-width="3"/>
                <path d="m95 89 6 6 10-12" fill="none" stroke="#fff" stroke-width="4"/>
                @break
            @case('Wallet')
                <rect x="27" y="28" width="82" height="78" rx="9" fill="#fff" stroke="currentColor" stroke-width="1.5"/>
                <path d="M37 42h23M37 50h13" stroke="#c8d5e3" stroke-width="4"/>
                <path d="M43 91V80m15 11V70m15 21V75m15 16V61" stroke="currentColor" opacity=".55" stroke-width="9"/>
                <path d="m39 70 21-14 12 4 23-22m-14 0h14v14" fill="none" stroke="#203856" stroke-width="4"/>
                <circle cx="105" cy="87" r="24" fill="#e5a126"/>
                <circle cx="103" cy="85" r="22" fill="#ffd261" stroke="#fff" stroke-width="2"/>
                <path d="M110 76h-10a5 5 0 0 0 0 10h6a5 5 0 0 1 0 10H96m7-24v28" fill="none" stroke="#a3630e" stroke-width="3.5"/>
                @break
            @case('Truck')
                <path d="M23 52Q42 9 91 38" fill="none" stroke="currentColor" stroke-dasharray="4 6" stroke-width="2"/>
                <path fill="#f7b723" d="M96 57q-16-16-16-25a16 16 0 0 1 32 0q0 9-16 25"/>
                <circle cx="96" cy="32" r="6" fill="#fff"/>
                <path d="M77 61h29l18 21v16H77z" fill="#203856"/>
                <path d="M91 68h13l10 13H91z" fill="#fff4d8"/>
                <rect x="19" y="49" width="66" height="48" rx="6"/>
                <path d="M119 92h5" stroke="#ffc343" stroke-width="5"/>
                <path d="M13 64h33M9 74h27M17 84h12" stroke="white" stroke-width="5"/>
                @foreach([40,104] as $x)
                    <circle cx="{{ $x }}" cy="99" r="12" fill="#203856"/>
                    <circle cx="{{ $x }}" cy="99" r="5" fill="#fff"/>
                @endforeach
                @break
            @case('Boxes')
                @foreach([[72,19],[46,61],[98,61]] as [$x,$y])
                    <g transform="translate({{ $x }} {{ $y }})" stroke="white" stroke-width="1.6">
                        <path d="M0 0 25 12 0 24-25 12z" fill="#ffe297"/>
                        <path fill="#f4b329" d="M-25 12 0 24v28l-25-13z"/>
                        <path d="M25 12 0 24v28l25-13z" fill="#203856"/>
                        <path d="m-14 7 25 12v10" fill="none" stroke="#fff2d6" stroke-width="5"/>
                    </g>
                @endforeach
                <circle cx="112" cy="47" r="15" fill="#203856" stroke="#fff" stroke-width="2"/>
                <path d="m105 47 5 5 9-10" stroke="white" stroke-width="3" fill="none"/>
                @break
            @case('Factory')
                <path d="M30 95 34 32h16l4 63" fill="#203856"/>
                <path d="M35 43h14" stroke="#fff" stroke-width="5"/>
                <path d="M20 107V74l34-21v21l33-21v21l32-21v54z"/>
                <path d="M30 85h10m11 0h10m11 0h10" stroke="white" stroke-width="8"/>
                <path d="M94 107V83h16v24M18 108h105" fill="#203856" stroke="#203856" stroke-width="4"/>
                <g transform="translate(82 34)">
                    <circle r="17" fill="none" stroke="#ffc343" stroke-width="9" stroke-dasharray="6.7 6.65" stroke-linecap="butt"/>
                    <circle r="16" fill="#ffc343"/>
                    <circle r="7" fill="white"/>
                </g>
                @break
            @case('ChartNoAxesCombined')
                <path d="M23 108h98" stroke="currentColor" stroke-width="5"/>
                <rect x="29" y="78" width="18" height="28" rx="3"/>
                <rect x="53" y="59" width="18" height="47" rx="3" fill="#ffc343"/>
                <rect x="77" y="69" width="18" height="37" rx="3"/>
                <rect x="101" y="48" width="18" height="58" rx="3" fill="#ffc343"/>
                <path d="m28 61 32-25 24 12 30-27m-19 0h19v18" fill="none" stroke="currentColor" stroke-width="7"/>
                @break
            @case('Warehouse')
                <path d="M26 108V49l46-25 46 25v59z"/>
                <path d="M16 51 72 20l56 31" fill="none" stroke="#ffc343" stroke-width="9"/>
                <path d="M40 108V58h64v50" fill="#fff"/>
                <path d="M60 45h24" stroke="#fff" stroke-width="5"/>
                <path d="M45 65h54m-54 8h54" stroke="#aebed0" stroke-width="4"/>
                @foreach([47,74,101] as $x)
                    <rect x="{{ $x }}" y="83" width="24" height="24" rx="2" fill="#ffc343"/>
                    <path d="M{{ $x + 12 }} 84v8" stroke="#fff" stroke-width="5" stroke-linecap="butt"/>
                @endforeach
                <path d="M18 109h112" stroke="currentColor" stroke-width="4"/>
                @break
            @case('Handshake')
                <g fill="#647b95">
                    <circle cx="36" cy="58" r="13"/>
                    <circle cx="108" cy="58" r="13"/>
                    <path d="M13 96a23 22 0 0 1 46 0zm72 0a23 22 0 0 1 46 0z"/>
                </g>
                <circle cx="72" cy="50" r="18" stroke="#fff" stroke-width="3"/>
                <path d="M39 108v-6a33 31 0 0 1 66 0v6z" stroke="#fff" stroke-width="3"/>
                <path d="M92 21q0-6 6-6h26q6 0 6 6v16q0 6-6 6h-15l-11 9v-9q-6 0-6-6z" fill="#ffc343"/>
                <path d="M102 29h18" stroke="white" stroke-width="5" stroke-dasharray="1 7"/>
                @break
            @case('Building2')
                <path d="M25 108V37l52-17v88z"/>
                <path d="M77 108V20l23 15v73" fill="#667d96"/>
                <path d="M38 49h22M38 64h22M38 79h22" stroke="white" stroke-width="6" stroke-dasharray="5 13"/>
                <path d="M18 108h109" stroke="currentColor" stroke-width="5"/>
                <path d="M69 83 97 68l29 15v21l-29 13-28-13z" fill="#ffbf33" stroke="#fff" stroke-width="3"/>
                <path d="m69 83 28 13 29-13m-29 13v19M84 76l28 13v10" fill="none" stroke="#fff" stroke-width="3"/>
                @break
            @case('Landmark')
                <path d="M16 48 71 18l55 30v6H16z"/>
                <circle cx="71" cy="37" r="7" fill="#ffc343"/>
                <path d="M31 62v34m25-34v34m25-34v34m25-34v34" stroke="currentColor" stroke-width="13" stroke-linecap="butt"/>
                <path d="M23 99h96m-102 9h108" stroke="currentColor" stroke-width="7"/>
                <circle cx="107" cy="89" r="23" fill="#ffc343" stroke="white" stroke-width="3"/>
                <path d="M99 82h16m-12-4 3 4v12q0 6 6 3l3-3" fill="none" stroke="#80500e" stroke-width="4"/>
                @break
            @case('Car')
                <path d="M20 93V78l12-10 16-22h41l19 22 17 7q5 2 5 9v9q0 5-6 5H26q-6 0-6-5z"/>
                <path d="m42 68 11-16h12v16zm29 0V52h14l14 16z" fill="white"/>
                <path d="M118 81h10M20 81h8" stroke="#ffc343" stroke-width="6"/>
                @foreach([44,105] as $x)
                    <circle cx="{{ $x }}" cy="98" r="13" stroke="white" stroke-width="3"/>
                    <circle cx="{{ $x }}" cy="98" r="5" fill="white"/>
                @endforeach
                <path d="M112 60Q94 40 94 30a18 18 0 1 1 36 0q0 10-18 30" fill="#ffba28" stroke="#fff" stroke-width="2"/>
                <circle cx="112" cy="30" r="7" fill="white"/>
                @break
            @case('ShoppingCart')
                <rect x="19" y="27" width="84" height="58" rx="7"/>
                <rect x="25" y="33" width="72" height="43" rx="3" fill="white"/>
                <path d="M32 42h25m-25 10h14m-14 10h18" stroke="#89a0b7" stroke-width="4"/>
                <rect x="65" y="40" width="25" height="29" rx="3" fill="#ffc343"/>
                <path d="M51 83h20v15H51z"/>
                <rect x="15" y="95" width="93" height="15" rx="4"/>
                <path d="M42 102h20" stroke="white" stroke-width="3"/>
                <g transform="rotate(10 106 83)">
                    <rect x="85" y="53" width="43" height="58" rx="7" fill="#ffc343" stroke="white" stroke-width="3"/>
                    <rect x="92" y="62" width="29" height="14" rx="2"/>
                    <path d="M96 85h21m-21 10h21" stroke="currentColor" stroke-width="5" stroke-dasharray="1 9"/>
                </g>
                @break
            @case('FileCheck')
                <rect x="32" y="18" width="74" height="93" rx="9" fill="white" stroke="currentColor" stroke-width="5"/>
                <rect x="48" y="12" width="42" height="14" rx="4"/>
                <path d="M48 43h42M48 56h29M48 69h19M48 82h13" stroke="currentColor" stroke-width="5"/>
                <circle cx="99" cy="85" r="28" fill="#ffc343" stroke="#fff" stroke-width="3"/>
                <path d="m86 85 9 9 18-20" fill="none" stroke="currentColor" stroke-width="6"/>
                @break
            @case('ReceiptText')
                <path d="M31 19l9 6 10-6 10 6 10-6 10 6 10-6 10 6 9-6v90l-9-6-10 6-10-6-10 6-10-6-10 6-10-6-9 6z" fill="white" stroke="currentColor" stroke-width="4"/>
                <path d="M45 42h43M45 56h31M45 70h19M45 86h13" stroke="currentColor" stroke-width="6"/>
                <circle cx="101" cy="84" r="27" fill="#ffc343" stroke="#fff" stroke-width="3"/>
                <path d="m92 96 18-24" stroke="currentColor" stroke-width="4"/>
                <circle cx="92" cy="76" r="4.5"/>
                <circle cx="110" cy="92" r="4.5"/>
                @break
        @endswitch
    </g>
</svg>
