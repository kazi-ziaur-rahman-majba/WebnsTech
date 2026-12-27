<section class="pl-section pl-highlights">
    <div class="container">
        <h2 class="pl-title">{{ $group['title'] }}</h2>
        <p class="pl-subtitle">{{ $group['subtitle'] }}</p>
        <div class="row">
            @foreach($group['items'] as $item)
                <div class="col-lg-4">
                    <div class="pl-highlight">
                        <span class="pl-module-icon"><i class="{{ $item['icon'] }}" aria-hidden="true"></i></span>
                        <div>
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['desc'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
