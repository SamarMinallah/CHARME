@extends('Admin.layout.admin')

@section('content')

<div class="form-wrapper">

<h1>Edit Service</h1>

<form
action="{{ route('services.update',$service) }}"
method="POST"
enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="form-grid">

<div class="field">

<label>Service Name</label>

<input
type="text"
name="name"
value="{{ $service->name }}">

</div>

<div class="field">

<label>Category</label>

<input
type="text"
name="category"
value="{{ $service->category }}">

</div>

<div class="field">

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
value="{{ $service->price }}">

</div>

<div class="field">

<label>Duration</label>

<input
type="number"
name="duration"
value="{{ $service->duration }}">

</div>

</div>

<div class="field">

<label>Description</label>

<textarea
rows="6"
name="description">{{ $service->description }}</textarea>

</div>

@if($service->image)



@endif

<div class="field">

<label>Replace Image</label>

<input type="file"
name="image">

</div>

<div class="field">

<label>Status</label>
<select name="status">

    <option
        value="published"
        {{ $service->status == 'published' ? 'selected' : '' }}>
        Published
    </option>

    <option
        value="draft"
        {{ $service->status == 'draft' ? 'selected' : '' }}>
        Draft
    </option>

</select>
<div class="form-section">

    <h3>
        Assign Staff Members
    </h3>

    <div class="staff-grid">

        @foreach($staffs as $staff)

            <label class="staff-checkbox">

                <input
                    type="checkbox"
                    name="staffs[]"
                    value="{{ $staff->id }}"

                    {{ $service->staffs->contains($staff->id)
                        ? 'checked'
                        : '' }}>

                <span>

                    {{ $staff->name }}

                </span>

            </label>

        @endforeach

    </div>

</div>
</div>

<button class="btn-primary">

Update Service

</button>

</form>

</div>

@endsection
