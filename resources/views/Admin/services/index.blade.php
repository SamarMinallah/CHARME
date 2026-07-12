@extends('Admin.layout.admin')

@section('content')
<div class="page-header">

    <div>

        <h1>Services</h1>

        <p>
            Manage CHARME's premium service catalogue.
        </p>

    </div>

    <div class="header-actions">

        <a href="{{ route('services.index') }}"
           class="btn-light">

            Refresh

        </a>

        <a href="{{ route('services.create') }}"
           class="btn-primary">

            + Add Service

        </a>

    </div>

</div>
<div class="services-grid">

@foreach($services as $service)

<div class="service-card">

    <div class="card-body">

        <div class="badge-row">

            <span class="category">
                {{ $service->category }}
            </span>

            @if($service->featured)

            <span class="featured">
                Featured
            </span>

            @endif

        </div>

        <h3>
            {{ $service->name }}
        </h3>

        <p>
            {{ Str::limit($service->description,90) }}
        </p>

        <div class="service-meta">

            <span>
                {{ $service->duration }} Min
            </span>

            <strong>
                ${{ $service->price }}
            </strong>

        </div>

        <div class="actions">

            <a
              href="{{ route('services.edit',$service) }}"
              class="btn-edit">

                Edit

            </a>

            <form
              action="{{ route('services.destroy',$service) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this service?')"
              >

                @csrf
                @method('DELETE')

                <button
                 class="btn-delete">

                    Delete

                </button>

            </form>

        </div>

    </div>

</div>

@endforeach

</div>



@endsection