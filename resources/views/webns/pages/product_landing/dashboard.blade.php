<div class="pl-dashboard-card pl-vat">
    <div class="pl-dash-header">
        <span class="pl-dash-title"><i class="fa-solid fa-chart-column me-2"></i>{{ $dashboard['title'] }}</span>
        <span class="pl-dash-note">{{ $dashboard['subtitle'] }}</span>
    </div>
    <div class="pl-vat-metrics">
        @foreach($dashboard['items'] as $metric)
            <div class="pl-dash-kpi">
                <span class="pl-dash-kpi-label">{{ $metric['label'] }}</span>
                <strong class="pl-dash-kpi-val">{{ $metric['value'] }}</strong>
            </div>
        @endforeach
    </div>
    @if(!empty($dashboard['chart']))
        <div class="pl-vat-chart">
            @foreach($dashboard['chart'] as $bar)
                <div>
                    <span style="height: {{ min(100, max(0, (int) $bar['value'])) }}%"></span>
                    <small>{{ $bar['label'] }}</small>
                </div>
            @endforeach
        </div>
    @endif
</div>
