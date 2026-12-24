@php
    $editing = isset($career_job_post);
    $job = $career_job_post ?? new \App\Models\Admin\Career\CareerJobPost();
    $departmentId = old('career_department_id', $job->career_department_id);
    $designationId = old('career_designation_id', $job->career_designation_id);
    $jobType = old('job_type', $job->job_type);
@endphp

<form class="row" method="post" enctype="multipart/form-data"
      action="{{ $editing ? route('career-job.update', $job->id) : route('career-job.store') }}">
    @csrf
    @if($editing)
        @method('patch')
    @endif

    <div class="mb-3 row">
        <label for="career_department" class="col-sm-2 col-form-label">Department</label>
        <div class="col-sm-10 form-group">
            <select class="form-control select2 form-select" name="career_department_id" id="career_department" required>
                <option value="">Choose a department</option>
                @foreach($career_departments as $department)
                    <option value="{{ $department->id }}" @selected($departmentId == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('career_department_id')" class="mt-2" />
        </div>
    </div>

    <div class="mb-3 row">
        <label for="career_designation" class="col-sm-2 col-form-label">Designation</label>
        <div class="col-sm-10 form-group">
            <select class="form-control select2 form-select" name="career_designation_id" id="career_designation" required>
                <option value="">Select a designation</option>
                @foreach($career_designations->where('career_department_id', $departmentId) as $designation)
                    <option value="{{ $designation->id }}" @selected($designationId == $designation->id)>{{ $designation->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('career_designation_id')" class="mt-2" />
        </div>
    </div>

    <div class="mb-3 row">
        <label for="prefix_id" class="col-sm-2 col-form-label">Job ID</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" value="{{ old('prefix_id', $job->prefix_id) }}" name="prefix_id" id="prefix_id" readonly>
        </div>
    </div>

    <div class="mb-3 row">
        <label for="job_title" class="col-sm-2 col-form-label">Job Title</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" value="{{ old('job_title', $job->job_title) }}" name="job_title" id="job_title" maxlength="255" required>
            <x-input-error :messages="$errors->get('job_title')" class="mt-2" />
        </div>
    </div>

    <div class="mb-3 row">
        <label for="job_type" class="col-sm-2 col-form-label">Job Type</label>
        <div class="col-sm-10 form-group">
            <select class="form-control select2 form-select" name="job_type" id="job_type" required>
                <option value="">Choose a job type</option>
                @foreach(array_unique(array_filter(['Full Time', 'Part Time', 'Contractual', 'Remote', $job->job_type])) as $type)
                    <option value="{{ $type }}" @selected($type === $jobType)>{{ $type }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('job_type')" class="mt-2" />
        </div>
    </div>

    @foreach(['vacancy' => 'No. of Vacancies', 'experience' => 'Years of Experience', 'location' => 'Job Locations', 'salary' => 'Salary Range'] as $field => $label)
        <div class="mb-3 row">
            <label for="{{ $field }}" class="col-sm-2 col-form-label">{{ $label }}</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" value="{{ old($field, $job->$field) }}" name="{{ $field }}" id="{{ $field }}" maxlength="255" required>
                <x-input-error :messages="$errors->get($field)" class="mt-2" />
            </div>
        </div>
    @endforeach

    <div class="mb-3 row">
        <label for="editor" class="col-sm-2 col-form-label">Job Post Details</label>
        <div class="col-sm-10">
            <textarea class="form-control summernote" name="job_description" id="editor" placeholder="Enter description">{{ old('job_description', $job->job_description) }}</textarea>
            <x-input-error :messages="$errors->get('job_description')" class="mt-2" />
        </div>
    </div>

    <div class="mb-3 row">
        <label for="deadline" class="col-sm-2 col-form-label">Application Deadline</label>
        <div class="col-sm-10">
            <input class="form-control" type="date" name="deadline" id="deadline" value="{{ old('deadline', $job->deadline) }}" required>
            <small>Applications close at the end of this day in Bangladesh.</small>
            <x-input-error :messages="$errors->get('deadline')" class="mt-2" />
        </div>
    </div>

    <div class="mb-3 row">
        <label for="image" class="col-sm-2 col-form-label">Job Image (Optional)</label>
        <div class="col-sm-10">
            <input class="form-control" name="image" id="image" type="file" accept="image/jpeg,image/png,image/gif,image/webp,image/bmp">
            <small>Shown below the job banner. If you add a video, this image becomes its cover.</small>
            @if($job->image)
                <div class="mt-2">
                    <img src="{{ asset($job->image) }}" alt="Current job thumbnail" class="rounded me-2" height="100">
                    <label><input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))> Remove current thumbnail</label>
                </div>
            @endif
            <x-input-error :messages="$errors->get('image')" class="mt-2" />
        </div>
    </div>

    <div class="mb-3 row">
        <label for="video_url" class="col-sm-2 col-form-label">Video URL (Optional)</label>
        <div class="col-sm-10">
            <input class="form-control" value="{{ old('video_url', $job->video_url) }}" name="video_url" id="video_url" type="url" maxlength="255" placeholder="https://www.youtube.com/watch?v=...">
            <x-input-error :messages="$errors->get('video_url')" class="mt-2" />
        </div>
    </div>

    <div class="mb-3 row">
        <label for="status" class="col-sm-2 col-form-label">Job Post Status</label>
        <div class="col-sm-10">
            <input type="hidden" name="status" value="Publish">
            <input class="form-check-input m-2" type="checkbox" value="Draft" name="status" id="status"
                   @checked(old('status', $job->status ?? 'Publish') !== 'Publish')>
            <label class="form-check-label ms-5 ps-1 pt-1" for="status">Draft</label>
            <x-input-error :messages="$errors->get('status')" class="mt-2" />
        </div>
    </div>
    <div class="col-12 text-center my-3">
        <button class="btn all-btn-same px-4" type="submit">{{ $editing ? 'Update' : 'Create' }}</button>
    </div>
</form>
