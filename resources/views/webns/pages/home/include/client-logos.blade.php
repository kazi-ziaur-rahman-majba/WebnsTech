@php
    $clients = [
        'Astra_Biopharmaceuticals_Ltd' => 'https://astrabiopharma.com',
        'Chhuya_Agro_Products_Ltd' => 'https://chhuyaagro.com',
        'Everest_Pharmaceuticals_Ltd' => 'https://www.everestpharmabd.com',
        'Ibn_Sina_Trust' => 'https://www.ibnsinatrust.com',
        'The_IBN_SINA_Pharmaceutical_Industry_Ltd' => 'https://ibnsinapharma.com',
        'Islami_Bank_Foundation' => 'https://www.ibfbd.org',
        'Jayson_Pharmaceuticals_Ltd' => 'https://jaysonbd.com',
        'ORION_GROUP' => 'https://www.orion-group.net',
        'Pharma_&_Firm' => 'https://pf.com.bd',
        'Popular_Diagnostic_Centre_Ltd' => 'https://www.populardiagnostic.com',
        'Popular_Pharmaceuticals_Ltd' => 'https://www.popular-pharma.com',
        'Rangs_Pharmaceuticals_Ltd' => 'https://www.rangspharmaceuticalsltd.com',
        'Shombhob_Health_Ltd' => 'https://shombhob.com',
        'talukdar' => 'https://www.talukder-group.com.bd',
        'Team_Pharmaceuticals_Ltd' => 'https://www.teampharmabd.com',
        'UniMed_UniHealth_Pharmaceuticals_Ltd' => 'https://unimedunihealth.com',
    ];
@endphp
@if($heading = $homeSections->get('clients_header'))
<section class="wn-clients" aria-label="{{ $heading->title }}">
    <div class="wn-wrap">
        <div class="wn-client-label">
            <strong>{{ $heading->title === 'Clients' ? 'Our clients' : $heading->title }}</strong>
            <div>
                <button type="button" data-scroll="-1" aria-label="Previous clients"><x-webns-icon name="ArrowLeft" /></button>
                <button type="button" data-scroll="1" aria-label="Next clients"><x-webns-icon name="ArrowRight" /></button>
            </div>
        </div>
        <div class="wn-logos">
            @foreach($clients as $name => $url)
                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                    <img src="{{ asset('company/clients/'.$name.'.png') }}" width="150" height="100" alt="{{ str_replace('_', ' ', $name) }}">
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
