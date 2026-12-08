{{-- SEO fields for an admin form. Pass $seo (App\Models\Admin\PageSeo) and optionally $seoNote. Saved with PageSeo::saveFor(). --}}
<div class="col-12">
    <h5 class="fw-semibold mb-0 mt-2">SEO (Google)</h5>
    <small class="text-muted">{{ $seoNote ?? 'Leave empty to use the default page title.' }}</small>
</div>

<div class="col-12">
    <label for="meta_title" class="form-label">Meta Title</label>
    <input class="form-control js-seo-count" type="text" name="meta_title" id="meta_title" data-max="60" maxlength="255"
           value="{{ old('meta_title', $seo->meta_title) }}" placeholder="Title shown on Google" />
    <small class="text-muted">Recommended 50-60 characters. <span class="js-seo-count-out"></span></small>
</div>

<div class="col-12">
    <label for="meta_description" class="form-label">Meta Description</label>
    <textarea class="form-control js-seo-count" name="meta_description" id="meta_description" rows="3" data-max="160" maxlength="1000"
              placeholder="Short summary shown under the title on Google">{{ old('meta_description', $seo->meta_description) }}</textarea>
    <small class="text-muted">Recommended 150-160 characters. <span class="js-seo-count-out"></span></small>
</div>

<script>
    document.querySelectorAll('.js-seo-count').forEach(function (field) {
        var out = field.parentElement.querySelector('.js-seo-count-out');
        var update = function () {
            var len = field.value.length;
            out.textContent = '(' + len + ' now)';
            out.className = 'js-seo-count-out' + (len > Number(field.dataset.max) ? ' text-danger' : '');
        };
        field.addEventListener('input', update);
        update();
    });
</script>
