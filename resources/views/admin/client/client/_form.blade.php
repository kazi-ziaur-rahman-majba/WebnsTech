<section class="py-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h4 mb-4">{{ $heading }}</h2>
            @if(session('message'))
                <div role="status" class="alert alert-success">{{ session('message') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif
            <form class="row g-3" method="post" enctype="multipart/form-data"
                  action="{{ $client->exists ? route('client.update', $client) : route('client.store') }}">
                @csrf
                @if($client->exists)
                    @method('PUT')
                @endif
                <label class="col-md-6">Company
                    <input class="form-control" name="company_name" required value="{{ old('company_name', $client->company_name) }}">
                </label>
                <label class="col-md-6">Category
                    <select class="form-select" name="client_category_id" required>
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('client_category_id', $client->client_category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="col-md-6">Website
                    <input type="url" class="form-control" name="website_url" required value="{{ old('website_url', $client->website_url) }}">
                </label>
                <label class="col-md-6">Status
                    <select class="form-select" name="status">
                        @foreach(['Draft', 'Publish'] as $status)
                            <option @selected(old('status', $client->status) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="col-md-6">Logo (PNG, JPEG or WebP, up to 4 MB)
                    <input class="form-control" name="company_logo" type="file" accept="image/png,image/jpeg,image/webp" @required(!$client->exists)>
                </label>
                <label class="col-md-6">Logo alternative text
                    <input class="form-control" name="company_logo_alt" required value="{{ old('company_logo_alt', $client->company_logo_alt) }}">
                </label>
                <label>Description
                    <textarea class="form-control" name="description" rows="4" required>{{ old('description', $client->description) }}</textarea>
                </label>
                <div>
                    <button class="btn btn-primary">Save client</button>
                    <a class="btn btn-light" href="{{ route('client.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>
