@extends('layouts.master')

@section('title', 'Leads')

@section('content')
    <div class="section-card p-4 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
            <div>
                <h1 class="h3 mb-2">Lead pipeline</h1>
                <p class="text-muted mb-0">Track follow-ups, stages, and assignments.</p>
            </div>
            <form class="d-flex gap-2" method="GET" action="{{ route('leads.list') }}">
                <select name="stage" class="form-select">
                    <option value="">All stages</option>
                    @foreach(['new', 'contacted', 'qualified', 'proposal', 'won', 'lost'] as $stage)
                        <option value="{{ $stage }}" @selected(request('stage') === $stage)>{{ ucfirst($stage) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-gold">Filter</button>
            </form>
        </div>
    </div>

    <div class="section-card p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Lead</th>
                        <th>Property</th>
                        <th>Stage</th>
                        <th>Agent</th>
                        <th>Follow-up</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $lead->buyer_name }}</div>
                                <div class="text-muted small">{{ $lead->buyer_email }}</div>
                            </td>
                            <td>
                                <a href="{{ route('properties.list', $lead->property) }}">{{ $lead->property?->title }}</a>
                            </td>
                            <td><span class="badge badge-soft-gold rounded-pill">{{ ucfirst($lead->stage) }}</span></td>
                            <td>{{ $lead->assignedAgent?->name ?? 'Unassigned' }}</td>
                            <td>{{ optional($lead->follow_up_at)->format('M d, Y h:i A') ?? 'Not scheduled' }}</td>
                            <td class="text-end">
                                <a href="{{ route('leads.edit', $lead) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">No leads yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
