@extends('layouts.master')

@section('title', 'Edit Lead')

@section('content')
    <div class="section-card p-4 p-lg-5">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h1 class="h3 mb-2">Edit lead</h1>
                <p class="text-muted mb-0">{{ $lead->buyer_name }} for {{ $lead->property?->title }}</p>
            </div>
            <a href="{{ route('leads.list') }}" class="btn btn-outline-secondary">Back</a>
        </div>

        <form action="{{ route('leads.update', $lead) }}" method="POST">
            {{ csrf_field() }}
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Stage</label>
                    <select name="stage" class="form-select">
                        @foreach(['new', 'contacted', 'qualified', 'proposal', 'won', 'lost'] as $stage)
                            <option value="{{ $stage }}" @selected(old('stage', $lead->stage) === $stage)>{{ ucfirst($stage) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Assigned agent</label>
                    <input type="number" name="assigned_agent_id" class="form-control" value="{{ old('assigned_agent_id', $lead->assigned_agent_id) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Follow up</label>
                    <input type="datetime-local" name="follow_up_at" class="form-control" value="{{ old('follow_up_at', optional($lead->follow_up_at)->format('Y-m-d\TH:i')) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="5">{{ old('notes', $lead->notes) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-gold">Save lead</button>
                <a href="{{ route('leads.list') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
