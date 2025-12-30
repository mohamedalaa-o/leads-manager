@extends('layout')

@section('content')

<h3 class="mb-3">
    {{ isset($lead) ? 'Edit Lead' : 'Add Lead' }}
</h3>

<form method="POST"
      action="{{ isset($lead) ? route('leads.update',$lead) : route('leads.store') }}">

    @csrf
    @isset($lead)
        @method('PUT')
    @endisset

    <div class="mb-3">
        <label class="form-label">Name *</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ old('name', $lead->name ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Email *</label>
        <input type="email"
               name="email"
               class="form-control"
               value="{{ old('email', $lead->email ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text"
               name="phone"
               class="form-control"
               value="{{ old('phone', $lead->phone ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
            @foreach(['new','contacted','closed'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $lead->status ?? 'new') == $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success">
        Save
    </button>

    <a href="{{ route('home') }}" class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection
