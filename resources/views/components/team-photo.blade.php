{{-- Transparent portraits reveal the WEBNS mark. Existing opaque photos keep their own backdrop. --}}
<img {{ $attributes->style([
    "background: #ededed url('".asset('company/images/footer/icons/favicon.png')."') 65% 25% / auto 88% no-repeat",
    'object-fit: cover',
]) }}>
