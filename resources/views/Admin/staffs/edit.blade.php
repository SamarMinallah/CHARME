@extends('Admin.layout.admin')

@section('content')

<div class="staff-form-page">

    <div class="page-heading">

        <div>

            <h1>Edit Staff Member</h1>

            <p>
                Update professional details, profile image and account status.
            </p>

        </div>

        <a href="{{ route('staffs.index') }}"
           class="btn-secondary">

            Back to Staff

        </a>

    </div>

    <form
        action="{{ route('staffs.update',$staff) }}"
        method="POST"
        enctype="multipart/form-data"
        class="staff-form">

        @csrf
        @method('PUT')

        <!-- Profile Preview -->

        <div class="profile-banner">

            <div class="profile-image">

                @if($staff->image)

                    <img
                        src="{{ asset('storage/'.$staff->image) }}"
                        alt="{{ $staff->name }}">

                @else

                    <div class="avatar-placeholder">

                        {{ strtoupper(substr($staff->name,0,1)) }}

                    </div>

                @endif

            </div>

            <div>

                <h2>{{ $staff->name }}</h2>

                <span>{{ $staff->position }}</span>

            </div>

        </div>

        <!-- Personal Information -->

        <div class="form-section">

            <h3>Personal Information</h3>

            <div class="form-grid">

                <div class="field">

                    <label>Full Name</label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name',$staff->name) }}">

                </div>

                <div class="field">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email',$staff->email) }}">

                </div>

                <div class="field">

                    <label>Phone Number</label>

                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone',$staff->phone) }}">

                </div>

                <div class="field">

                    <label>Position</label>

                    <select name="position">

                        <option value="Senior Stylist"
                            {{ $staff->position == 'Senior Stylist' ? 'selected' : '' }}>
                            Senior Stylist
                        </option>

                        <option value="Hair Specialist"
                            {{ $staff->position == 'Hair Specialist' ? 'selected' : '' }}>
                            Hair Specialist
                        </option>

                        <option value="Skin Therapist"
                            {{ $staff->position == 'Skin Therapist' ? 'selected' : '' }}>
                            Skin Therapist
                        </option>

                        <option value="Nail Artist"
                            {{ $staff->position == 'Nail Artist' ? 'selected' : '' }}>
                            Nail Artist
                        </option>

                    </select>

                </div>

            </div>

        </div>

        <!-- Image Upload -->

        <div class="form-section">

            <h3>Profile Photo</h3>

            <input
                type="file"
                name="image">

        </div>

        <!-- Bio -->

        <div class="form-section">

            <h3>Professional Bio</h3>

            <textarea
                rows="6"
                name="bio">{{ old('bio',$staff->bio) }}</textarea>

        </div>

        <!-- Status -->

        <div class="form-section">

            <h3>Account Status</h3>

            <select name="status">

                <option value="active"
                    {{ $staff->status == 'active' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="inactive"
                    {{ $staff->status == 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>

            </select>

        </div>

        <div class="form-actions">

            <a href="{{ route('staffs.index') }}"
               class="btn-secondary">

                Cancel

            </a>

            <button
                type="submit"
                class="btn-primary">

                Update Staff Member

            </button>

        </div>

    </form>

    <!-- Danger Zone -->

    <div class="danger-zone">

        <h3>Danger Zone</h3>

        <p>
            Permanently remove this staff member.
        </p>

        <form
            action="{{ route('staffs.destroy',$staff) }}"
            method="POST">

            @csrf
            @method('DELETE')

            <button
                type="submit"
                onclick="return confirm('Delete this staff member?')"
                class="btn-danger">

                Delete Staff Member

            </button>

        </form>

    </div>

</div>

@endsection