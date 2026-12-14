@extends('admin.master')

@section('title')
    Header & Footer CMS
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Header & Footer CMS</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Header & Footer CMS</li>
            </ol>
        </div>
    </div>

    @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.header-footer-cms.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Header Settings -->
        <div class="card mb-3">
            <div class="card-header py-2">
                <h3 class="card-title mb-0">Header Settings</h3>
            </div>
            <div class="card-body py-3">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label">Header Phone</label>
                        <input type="text" name="header_phone" class="form-control" value="{{ old('header_phone', $cms->header_phone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Header Email</label>
                        <input type="email" name="header_email" class="form-control" value="{{ old('header_email', $cms->header_email) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Navbar Button Text <span class="text-danger">*</span></label>
                        <input type="text" name="header_button_text" class="form-control" value="{{ old('header_button_text', $cms->header_button_text ?? 'Book a Demo') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Navbar Button URL (Optional - defaults to Demo Request)</label>
                        <input type="text" name="header_button_url" class="form-control" placeholder="{{ route('demo.request') }}" value="{{ old('header_button_url', $cms->header_button_url) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Header Logo</label>
                        <div class="d-flex align-items-center gap-3">
                            <input type="file" name="header_logo" class="form-control">
                            @if($cms->header_logo)
                                <img src="{{ asset($cms->header_logo) }}" alt="Header Logo" class="border rounded p-1 bg-white" style="height: 38px; width: auto; flex-shrink: 0;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media Links -->
        <div class="card mb-3">
            <div class="card-header py-2">
                <h3 class="card-title mb-0">Social Media Links (Top Bar & Footer)</h3>
            </div>
            <div class="card-body py-3">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label">LinkedIn URL</label>
                        <input type="url" name="linkedin_url" class="form-control" value="{{ old('linkedin_url', $cms->linkedin_url) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Facebook URL</label>
                        <input type="url" name="facebook_url" class="form-control" value="{{ old('facebook_url', $cms->facebook_url) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">YouTube URL</label>
                        <input type="url" name="youtube_url" class="form-control" value="{{ old('youtube_url', $cms->youtube_url) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pinterest URL</label>
                        <input type="url" name="pinterest_url" class="form-control" value="{{ old('pinterest_url', $cms->pinterest_url) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">X (Twitter) URL</label>
                        <input type="url" name="twitter_url" class="form-control" value="{{ old('twitter_url', $cms->twitter_url) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Quora URL</label>
                        <input type="url" name="quora_url" class="form-control" value="{{ old('quora_url', $cms->quora_url) }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Settings -->
        <div class="card mb-3">
            <div class="card-header py-2">
                <h3 class="card-title mb-0">Footer Settings</h3>
            </div>
            <div class="card-body py-3">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label">Footer Contact Title <span class="text-danger">*</span></label>
                        <input type="text" name="footer_contact_title" class="form-control" value="{{ old('footer_contact_title', $cms->footer_contact_title ?? 'Contact Us') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Footer Phone</label>
                        <input type="text" name="footer_phone" class="form-control" value="{{ old('footer_phone', $cms->footer_phone) }}">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Footer Address</label>
                        <textarea name="footer_address" class="form-control" rows="2">{{ old('footer_address', $cms->footer_address) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Subscribe Title <span class="text-danger">*</span></label>
                        <input type="text" name="footer_subscribe_title" class="form-control" value="{{ old('footer_subscribe_title', $cms->footer_subscribe_title ?? 'Subscribe') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Footer Logo</label>
                        <div class="d-flex align-items-center gap-3">
                            <input type="file" name="footer_logo" class="form-control">
                            @if($cms->footer_logo)
                                <img src="{{ asset($cms->footer_logo) }}" alt="Footer Logo" class="border rounded p-1 bg-white" style="height: 38px; width: auto; flex-shrink: 0;">
                            @endif
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Subscribe Subtitle (HTML allowed)</label>
                        <textarea name="footer_subscribe_subtitle" class="form-control" rows="2">{{ old('footer_subscribe_subtitle', $cms->footer_subscribe_subtitle) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NBR URL</label>
                        <input type="url" name="footer_nbr_url" class="form-control" value="{{ old('footer_nbr_url', $cms->footer_nbr_url) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NBR Logo</label>
                        <div class="d-flex align-items-center gap-3">
                            <input type="file" name="footer_nbr_logo" class="form-control">
                            @if($cms->footer_nbr_logo)
                                <img src="{{ asset($cms->footer_nbr_logo) }}" alt="NBR Logo" class="border rounded p-1 bg-white" style="height: 38px; width: auto; flex-shrink: 0;">
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">BASIS URL</label>
                        <input type="url" name="footer_basis_url" class="form-control" value="{{ old('footer_basis_url', $cms->footer_basis_url) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">BASIS Logo</label>
                        <div class="d-flex align-items-center gap-3">
                            <input type="file" name="footer_basis_logo" class="form-control">
                            @if($cms->footer_basis_logo)
                                <img src="{{ asset($cms->footer_basis_logo) }}" alt="BASIS Logo" class="border rounded p-1 bg-white" style="height: 38px; width: auto; flex-shrink: 0;">
                            @endif
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Copyright Text (HTML allowed)</label>
                        <textarea name="footer_copyright" class="form-control" rows="2">{{ old('footer_copyright', $cms->footer_copyright) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
            </div>
        </div>

        <div class="pb-5 mb-5"></div>
    </form>
@endsection
