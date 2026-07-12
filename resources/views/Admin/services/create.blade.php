@extends('Admin.layout.admin')

@section('content')

<div class="form-wrapper">

<h1>Add New Service</h1>

<form
action="{{ route('services.store') }}"
method="POST"
enctype="multipart/form-data">

@csrf

<div class="form-grid">

<div class="field">

<label>Service Name</label>

<input type="text"
name="name"
required>

</div>

<div class="field">

<label>Category</label>

<input type="text"
name="category">

</div>

<div class="field">

<label>Price</label>

<input type="number"
step="0.01"
name="price">

</div>

<div class="field">

<label>Duration (Minutes)</label>

<input type="number"
name="duration">

</div>

</div>

<div class="field">

<label>Description</label>

<textarea
rows="6"
name="description"></textarea>

</div>

<div class="field">

<label>Featured Image</label>

<input type="file"
name="image">

</div>

<div class="switches">

<label>

<input type="checkbox"
name="featured">

Featured Service

</label>

</div>
<div class="form-section">

    <h3>Assign Staff Members</h3>

    <div class="staff-grid">

        @foreach($staffs as $staff)

        <label class="staff-checkbox">

            <input
                type="checkbox"
                name="staffs[]"
                value="{{ $staff->id }}">

            <span>

                {{ $staff->name }}

            </span>

        </label>

        @endforeach

    </div>

</div>
<div class="field">

<label>Status</label>

<select name="status">

<option value="published">
Published
</option>

<option value="draft">
Draft
</option>

</select>

</div>

<button class="btn-primary">

Create Service

</button>

</form>

</div>

@endsection