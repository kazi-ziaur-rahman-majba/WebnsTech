@php
    $cms = \App\Models\Admin\HeaderFooterCms::getSettings();
    $phone = $cms->header_phone ?: $cms->footer_phone ?: '+8801988-000800-01';
    // The published switchboard range ends in 000800-01. Dial its first line.
    $dial = preg_replace('/[^0-9+]/', '', preg_replace('/(?<=000800)-01$/', '', $phone));
    $email = $cms->header_email ?: 'info@webnstech.net';
    $address = $cms->footer_address ?: '69/1, Chandrashila Suvastu Tower, Suite #7-B, Panthapath, Dhaka-1205.';
@endphp

<section class="wc-main">
    <div class="wc-wrap wc-columns">
        <div class="wc-info">
            <nav aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a> / <span aria-current="page">Contact</span></nav>
            <h1>Contact us</h1>
            <p>Talk to our team about software, pricing or support.</p>
            <address>
                <a href="tel:{{ $dial }}">
                    <span><x-webns-icon name="Phone" size="20" /></span>
                    <div><strong>Call us</strong>{{ $phone }}</div>
                </a>
                <a href="mailto:{{ $email }}">
                    <span><x-webns-icon name="Mail" size="20" /></span>
                    <div><strong>Email us</strong>{{ $email }}</div>
                </a>
                <a href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode('WebNS Technology Ltd, '.$address) }}" target="_blank" rel="noopener">
                    <span><x-webns-icon name="Building2" size="20" /></span>
                    <div><strong>Visit our office <x-webns-icon name="ArrowUpRight" size="15" /></strong>{{ $address }}</div>
                </a>
            </address>
        </div>
        <form action="{{ route('contact.store') }}" id="contactForm" method="POST">
            @csrf
            <input type="hidden" name="note" value="">
            <h2>Send a message</h2>
            @if(session('message'))
                <p class="wc-success" role="status">{{ session('message') }}</p>
            @endif
            <div class="wc-fields">
                <label>Full name
                    <input name="name" autocomplete="name" placeholder="Your name" required>
                </label>
                <label>Email address
                    <input type="email" name="email" autocomplete="email" placeholder="you@company.com" required>
                </label>
                <label>Phone number
                    <input type="tel" name="number" autocomplete="tel" placeholder="01XXXXXXXXX" minlength="11" maxlength="14" required>
                </label>
                <label>Company name
                    <input name="company_name" autocomplete="organization" placeholder="Your company" minlength="3" maxlength="50" required>
                </label>
                <label class="wc-wide">Subject
                    <input name="subject" placeholder="What do you need help with?" minlength="30" maxlength="100" required>
                    <small>30 to 100 characters</small>
                </label>
                <label class="wc-wide">Message
                    <textarea name="message" placeholder="Tell us about your requirements..." minlength="30" maxlength="300" required></textarea>
                    <small>30 to 300 characters</small>
                </label>
            </div>
            <button type="submit">Send message <x-webns-icon name="ArrowRight" /></button>
        </form>
        <div class="wc-map">
            <iframe src="https://maps.google.com/maps?q={{ urlencode('WebNS Technology Ltd, '.$address) }}&amp;z=16&amp;output=embed" title="WebNS Technology office location" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>

@if($blogs->isNotEmpty())
    <section class="wc-wrap wc-news">
        <div class="wc-heading">
            <h2>Latest from our blog</h2>
            <a href="{{ route('home.blog') }}">View all <x-webns-icon name="ArrowRight" size="16" /></a>
        </div>
        <div class="wc-posts">
            @foreach($blogs as $blog)
                <a href="{{ route('blog.single', $blog->slug) }}">
                    @if($blog->image)
                        <img src="{{ asset($blog->image) }}" alt="{{ $blog->alt }}" loading="lazy">
                    @endif
                    <span>{{ $blog->title }}</span>
                </a>
            @endforeach
        </div>
    </section>
@endif
