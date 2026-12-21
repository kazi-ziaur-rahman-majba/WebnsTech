@extends('admin.master')

@section('title')
    CashBoi Header & Footer CMS
@endsection

@section('content')
    <div class="page-header mt-0 pt-0">
        <div>
            <h1 class="page-title">CashBoi Header &amp; Footer CMS</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <a href="{{ route('admin.cashboi.home.index') }}" class="btn btn-outline-secondary me-2">
                <i class="fa fa-list me-1"></i> Home Sections
            </a>
            <a href="{{ route('cashboi.home') }}" target="_blank" class="btn btn-outline-primary me-2">
                <i class="fa fa-external-link me-1"></i> View /cashBoi/home
            </a>
            <button type="submit" form="cashboi-layout-form" class="btn btn-primary">
                <i class="fa fa-save me-1"></i> Save All Changes
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form id="cashboi-layout-form" action="{{ route('admin.cashboi.layout.update') }}" method="POST" enctype="multipart/form-data" style="margin-bottom: 90px;">
        @csrf
        @method('PUT')

        <!-- ================= HEADER SETTINGS ================= -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title mb-0"><i class="fa fa-window-maximize me-2 text-primary"></i>Header Settings</h3>
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h4 class="mb-0">Top Bar Settings</h4>
                        <small class="text-muted">Shows phone, email, and active social links above the main navbar (matches CashBoi logo colors).</small>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input type="hidden" name="content[showTopBar]" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="showTopBar" name="content[showTopBar]" value="1"
                            {{ ($layout['showTopBar'] ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="showTopBar">Show Top Bar</label>
                    </div>
                </div>
                <div class="row g-3 mb-2">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Top Bar Phone</label>
                        <input type="text" name="content[topBarPhone]" class="form-control" value="{{ $layout['topBarPhone'] ?? ($layout['phone'] ?? '') }}" placeholder="+880 1988-000800">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Top Bar Email</label>
                        <input type="email" name="content[topBarEmail]" class="form-control" value="{{ $layout['topBarEmail'] ?? ($layout['email'] ?? '') }}" placeholder="support@cashboi.com">
                    </div>
                </div>

                <hr class="my-4">
                <h4 class="mb-3">Navbar &amp; Logo Settings</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Header Logo URL</label>
                        <div class="d-flex align-items-center gap-3">
                            @if(!empty($layout['headerLogo']))
                                <img src="{{ $layout['headerLogo'] }}" alt="Header Logo" style="height: 40px; width: auto; object-fit: contain; border: 1px solid #dee2e6; border-radius: 6px; padding: 4px; background: #fff;">
                            @endif
                            <input type="text" name="content[headerLogo]" class="form-control" value="{{ $layout['headerLogo'] ?? '' }}" placeholder="/logo.jpeg">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Upload New Header Logo</label>
                        <input type="file" name="header_logo_file" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Header Logo Alt Text</label>
                        <input type="text" name="content[headerLogoAlt]" class="form-control" value="{{ $layout['headerLogoAlt'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Login Button Text</label>
                        <input type="text" name="content[loginText]" class="form-control" value="{{ $layout['loginText'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Login Button URL <small class="text-muted">(leave empty to hide)</small></label>
                        <input type="text" name="content[clientLoginUrl]" class="form-control" value="{{ $layout['clientLoginUrl'] ?? '' }}" placeholder="https://...">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Download CTA Button Text</label>
                        <input type="text" name="content[ctaText]" class="form-control" value="{{ $layout['ctaText'] ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Download / Play Store URL</label>
                        <input type="text" name="content[googlePlayUrl]" class="form-control" value="{{ $layout['googlePlayUrl'] ?? '' }}">
                    </div>
                </div>

                <hr class="my-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-1">Header Navigation Links</h4>
                        <small class="text-muted">Available CashBoi routes: <code>/home</code>, <code>/business</code>, <code>/personal</code>, <code>/pricing</code>, <code>/blog</code>, <code>/contact</code> (or full <code>https://...</code> URL)</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-nav-link">
                        <i class="fa fa-plus me-1"></i> Add Nav Link
                    </button>
                </div>

                <div id="nav-links-container">
                    @foreach(array_values($layout['navLinks'] ?? []) as $idx => $nav)
                        <div class="row g-2 align-items-center mb-2 link-row">
                            <div class="col-md-5">
                                <input type="text" name="content[navLinks][{{ $idx }}][label]" class="form-control" value="{{ $nav['label'] ?? '' }}" placeholder="Menu Label (e.g. হোম)">
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="content[navLinks][{{ $idx }}][url]" class="form-control" value="{{ $nav['url'] ?? '' }}" placeholder="Route / URL (e.g. /home)">
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-link-row"><i class="fa fa-trash"></i></button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ================= FOOTER SETTINGS ================= -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title mb-0"><i class="fa fa-columns me-2 text-primary"></i>Footer Settings</h3>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Footer Logo URL</label>
                        <div class="d-flex align-items-center gap-3">
                            @if(!empty($layout['footerLogo']))
                                <img src="{{ $layout['footerLogo'] }}" alt="Footer Logo" style="height: 40px; width: auto; object-fit: contain; border: 1px solid #dee2e6; border-radius: 6px; padding: 4px; background: #fff;">
                            @endif
                            <input type="text" name="content[footerLogo]" class="form-control" value="{{ $layout['footerLogo'] ?? '' }}" placeholder="/logo.jpeg">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Upload New Footer Logo</label>
                        <input type="file" name="footer_logo_file" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Footer Logo Alt Text</label>
                        <input type="text" name="content[footerLogoAlt]" class="form-control" value="{{ $layout['footerLogoAlt'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Footer Top CTA Title</label>
                        <input type="text" name="content[footerCtaTitle]" class="form-control" value="{{ $layout['footerCtaTitle'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Footer Top CTA Subtitle</label>
                        <input type="text" name="content[footerCtaText]" class="form-control" value="{{ $layout['footerCtaText'] ?? '' }}">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Footer About Text</label>
                        <textarea name="content[footerAboutBn]" class="form-control" rows="2">{{ $layout['footerAboutBn'] ?? '' }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="content[phone]" class="form-control" value="{{ $layout['phone'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="content[email]" class="form-control" value="{{ $layout['email'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Address</label>
                        <input type="text" name="content[address]" class="form-control" value="{{ $layout['address'] ?? '' }}">
                    </div>
                </div>

                <hr class="my-4">
                <h4 class="mb-3">Social Links (Top Bar &amp; Footer)</h4>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Facebook URL</label>
                        <input type="text" name="content[facebookUrl]" class="form-control" value="{{ $layout['facebookUrl'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">YouTube URL</label>
                        <input type="text" name="content[youtubeUrl]" class="form-control" value="{{ $layout['youtubeUrl'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Instagram URL</label>
                        <input type="text" name="content[instagramUrl]" class="form-control" value="{{ $layout['instagramUrl'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">LinkedIn URL</label>
                        <input type="text" name="content[linkedinUrl]" class="form-control" value="{{ $layout['linkedinUrl'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Pinterest URL</label>
                        <input type="text" name="content[pinterestUrl]" class="form-control" value="{{ $layout['pinterestUrl'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">X (Twitter) URL</label>
                        <input type="text" name="content[twitterUrl]" class="form-control" value="{{ $layout['twitterUrl'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Quora URL</label>
                        <input type="text" name="content[quoraUrl]" class="form-control" value="{{ $layout['quoraUrl'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">TikTok URL</label>
                        <input type="text" name="content[tiktokUrl]" class="form-control" value="{{ $layout['tiktokUrl'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">WhatsApp Number</label>
                        <input type="text" name="content[whatsappNumber]" class="form-control" value="{{ $layout['whatsappNumber'] ?? '' }}" placeholder="8801...">
                    </div>
                </div>

                <hr class="my-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-1">Footer Links (Grouped Columns)</h4>
                        <small class="text-muted">Available CashBoi routes: <code>/home</code>, <code>/business</code>, <code>/personal</code>, <code>/pricing</code>, <code>/blog</code>, <code>/contact</code></small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-footer-link">
                        <i class="fa fa-plus me-1"></i> Add Footer Link
                    </button>
                </div>

                <div id="footer-links-container">
                    @foreach(array_values($layout['footerLinks'] ?? []) as $idx => $fl)
                        <div class="row g-2 align-items-center mb-2 link-row">
                            <div class="col-md-3">
                                <input type="text" name="content[footerLinks][{{ $idx }}][group]" class="form-control" value="{{ $fl['group'] ?? '' }}" placeholder="Group (e.g. প্রোডাক্ট)">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="content[footerLinks][{{ $idx }}][label]" class="form-control" value="{{ $fl['label'] ?? '' }}" placeholder="Link Label">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="content[footerLinks][{{ $idx }}][url]" class="form-control" value="{{ $fl['url'] ?? '' }}" placeholder="Route / URL (e.g. /pricing)">
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-link-row"><i class="fa fa-trash"></i></button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <hr class="my-4">
                <h4 class="mb-3">Payment Gateway Banner</h4>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Payment Label</label>
                        <input type="text" name="content[paymentLabel]" class="form-control" value="{{ $layout['paymentLabel'] ?? 'পেমেন্ট' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Desktop Payment Image URL</label>
                        <div class="d-flex align-items-center gap-2">
                            @if(!empty($layout['paymentDesktopImage']))
                                <img src="{{ $layout['paymentDesktopImage'] }}" alt="Payment Desktop" style="height: 34px; width: auto; object-fit: contain; border: 1px solid #dee2e6; border-radius: 4px; padding: 2px; background: #fff;">
                            @endif
                            <input type="text" name="content[paymentDesktopImage]" class="form-control" value="{{ $layout['paymentDesktopImage'] ?? '' }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Upload Desktop Payment Image</label>
                        <input type="file" name="payment_desktop_file" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mobile Payment Image URL</label>
                        <div class="d-flex align-items-center gap-2">
                            @if(!empty($layout['paymentMobileImage']))
                                <img src="{{ $layout['paymentMobileImage'] }}" alt="Payment Mobile" style="height: 34px; width: auto; object-fit: contain; border: 1px solid #dee2e6; border-radius: 4px; padding: 2px; background: #fff;">
                            @endif
                            <input type="text" name="content[paymentMobileImage]" class="form-control" value="{{ $layout['paymentMobileImage'] ?? '' }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Upload Mobile Payment Image</label>
                        <input type="file" name="payment_mobile_file" class="form-control" accept="image/*">
                    </div>
                </div>

                <hr class="my-4">
                <div class="row">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Copyright Text</label>
                        <input type="text" name="content[copyright]" class="form-control" value="{{ $layout['copyright'] ?? '' }}">
                    </div>
                </div>
            </div>

            <div class="card-footer text-end p-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save me-1"></i> Save All Changes
                </button>
            </div>
        </div>
    </form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let navIdx = {{ count($layout['navLinks'] ?? []) }};
    let footerIdx = {{ count($layout['footerLinks'] ?? []) }};

    document.getElementById('add-nav-link').addEventListener('click', function () {
        const idx = navIdx++;
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center mb-2 link-row';
        row.innerHTML = `
            <div class="col-md-5"><input type="text" name="content[navLinks][${idx}][label]" class="form-control" placeholder="Menu Label"></div>
            <div class="col-md-6"><input type="text" name="content[navLinks][${idx}][url]" class="form-control" placeholder="Route / URL (e.g. /home)"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger remove-link-row"><i class="fa fa-trash"></i></button></div>
        `;
        document.getElementById('nav-links-container').appendChild(row);
    });

    document.getElementById('add-footer-link').addEventListener('click', function () {
        const idx = footerIdx++;
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center mb-2 link-row';
        row.innerHTML = `
            <div class="col-md-3"><input type="text" name="content[footerLinks][${idx}][group]" class="form-control" placeholder="Group (e.g. প্রোডাক্ট)"></div>
            <div class="col-md-4"><input type="text" name="content[footerLinks][${idx}][label]" class="form-control" placeholder="Link Label"></div>
            <div class="col-md-4"><input type="text" name="content[footerLinks][${idx}][url]" class="form-control" placeholder="Route / URL (e.g. /pricing)"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger remove-link-row"><i class="fa fa-trash"></i></button></div>
        `;
        document.getElementById('footer-links-container').appendChild(row);
    });

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-link-row');
        if (btn) {
            btn.closest('.link-row').remove();
        }
    });
});
</script>
@endsection
