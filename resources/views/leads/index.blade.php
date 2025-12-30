@extends('layout')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Leads</h3>
    <a href="{{ route('leads.create') }}" class="btn btn-primary">
        + Add Lead
    </a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Status</th>
            <th width="150">Actions</th>
        </tr>
    </thead>

    <tbody>
    @forelse($leads as $lead)
        <tr>
            <td>{{ $lead->name }}</td>
            <td>{{ $lead->email }}</td>
            <td>{{ $lead->phone ?? '-' }}</td>
            <td>
                <span class="badge bg-secondary">
                    {{ ucfirst($lead->status) }}
                </span>
            </td>
            <td>
                <a href="{{ route('leads.edit',$lead) }}" class="btn btn-sm btn-warning">
                    Edit
                </a>

                <form action="{{ route('leads.destroy',$lead) }}"
                      method="POST"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                        onclick="return confirm('Delete this lead?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center">No Leads Found</td>
        </tr>
    @endforelse
    </tbody>
</table>

@endsection
