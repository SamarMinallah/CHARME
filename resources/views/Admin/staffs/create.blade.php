@extends('Admin.layout.admin')

@section('content')

<div class="staff-form-page">

    <div class="page-heading">

        <h1>Add Staff Member</h1>

        <p>
            Create a professional profile for your CHARME team.
        </p>

    </div>

    <form
        action="{{ route('staffs.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="staff-form">

        @csrf

        <div class="form-section">

            <h3>Personal Information</h3>

            <div class="form-grid">

                <div class="field">

                    <label>Full Name</label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Sarah Williams"
                        required>

                </div>

                <div class="field">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="sarah@charme.com">

                </div>

                <div class="field">

                    <label>Phone Number</label>

                    <input
                        type="text"
                        name="phone"
                        placeholder="+92 300 1234567">

                </div>

                <div class="field">

                    <label>Position</label>

                    <select name="position">

                        <option>
                            Select Position
                        </option>

                        <option>
                            Senior Stylist
                        </option>

                        <option>
                            Hair Specialist
                        </option>

                        <option>
                            Skin Therapist
                        </option>

                        <option>
                            Nail Artist
                        </option>

                        <option>
                            Makeup Artist
                        </option>

                    </select>

                </div>

            </div>

        </div>

        <div class="form-section">

            <h3>Profile Photo</h3>

            <div class="field">

                <input
                    type="file"
                    name="image">

            </div>

        </div>

        <div class="form-section">

            <h3>Professional Bio</h3>

            <div class="field">

                <textarea
                    rows="6"
                    name="bio"
                    placeholder="Tell customers about this professional..."></textarea>

            </div>

        </div>

        <div class="form-section">

            <h3>Status</h3>

            <div class="field">

                <select name="status">

                    <option value="active">
                        Active
                    </option>

                    <option value="inactive">
                        Inactive
                    </option>

                </select>

            </div>

        </div>

        <div class="form-actions">

            <a
                href="{{ route('staffs.index') }}"
                class="btn-secondary">

                Cancel

            </a>

            <button
                type="submit"
                class="btn-primary">

                Save Staff Member

            </button>

        </div>

    </form>

</div>

@endsection