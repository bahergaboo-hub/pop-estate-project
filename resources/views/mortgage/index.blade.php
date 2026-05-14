@extends('layouts.master')

@section('title', 'Mortgage Calculator')

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="section-card p-4 p-lg-5">
                <div class="mb-4">
                    <h1 class="h3 mb-2">Mortgage and ROI calculator</h1>
                    <p class="text-muted mb-0">Estimate payments, generate an amortization schedule, and test rental returns.</p>
                </div>

                @if($property)
                    <div class="alert alert-info">
                        Prefilled from <a href="{{ route('properties.list', $property) }}">{{ $property->title }}</a>
                    </div>
                @endif

                <form action="{{ route('mortgage.save', $property ?? null) }}" method="POST">
                    {{ csrf_field() }}
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Principal</label>
                            <input type="number" name="principal" class="form-control" value="{{ old('principal', $property?->price) }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Interest %</label>
                            <input type="number" step="0.01" name="annual_rate" class="form-control" value="{{ old('annual_rate', 7.5) }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Term years</label>
                            <input type="number" name="term_years" class="form-control" value="{{ old('term_years', 25) }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Balloon payment</label>
                            <input type="number" name="balloon_payment" class="form-control" value="{{ old('balloon_payment', 0) }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Down payment</label>
                            <input type="number" name="down_payment" class="form-control" value="{{ old('down_payment', 0) }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Monthly rent</label>
                            <input type="number" name="monthly_rent" class="form-control" value="{{ old('monthly_rent', 0) }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Monthly expenses</label>
                            <input type="number" name="monthly_expenses" class="form-control" value="{{ old('monthly_expenses', 0) }}">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gold mt-4">Calculate</button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            @if($calculation)
                <div class="section-card p-4 mb-4">
                    <h2 class="h4 mb-3">Payment summary</h2>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="glass-card p-3 h-100">
                                <div class="small-cap text-muted">Monthly payment</div>
                                <div class="h4 mb-0">${{ number_format($calculation['monthly_payment'], 2) }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="glass-card p-3 h-100">
                                <div class="small-cap text-muted">Total interest</div>
                                <div class="h4 mb-0">${{ number_format($calculation['total_interest'], 2) }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="glass-card p-3 h-100">
                                <div class="small-cap text-muted">Balloon</div>
                                <div class="h4 mb-0">${{ number_format($calculation['balloon_payment'], 2) }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="glass-card p-3 h-100">
                                <div class="small-cap text-muted">Total paid</div>
                                <div class="h4 mb-0">${{ number_format($calculation['total_payment'], 2) }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($roi)
                    <div class="section-card p-4 mb-4">
                        <h2 class="h4 mb-3">ROI summary</h2>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="glass-card p-3 h-100">
                                    <div class="small-cap text-muted">Annual net income</div>
                                    <div class="h4 mb-0">${{ number_format($roi['annual_net_income'], 2) }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="glass-card p-3 h-100">
                                    <div class="small-cap text-muted">Total investment</div>
                                    <div class="h4 mb-0">${{ number_format($roi['total_investment'], 2) }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="glass-card p-3 h-100">
                                    <div class="small-cap text-muted">ROI</div>
                                    <div class="h4 mb-0">{{ number_format($roi['roi_percent'], 2) }}%</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="glass-card p-3 h-100">
                                    <div class="small-cap text-muted">Cap rate</div>
                                    <div class="h4 mb-0">{{ number_format($roi['cap_rate_percent'], 2) }}%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="section-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h4 mb-0">Amortization schedule</h2>
                        <form method="POST" action="{{ route('mortgage.delete') }}" class="mb-0">
                            {{ csrf_field() }}
                            @method('DELETE')
                            <button class="btn btn-outline-secondary btn-sm">Clear</button>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Starting balance</th>
                                    <th>Payment</th>
                                    <th>Interest</th>
                                    <th>Principal</th>
                                    <th>Balloon</th>
                                    <th>Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($calculation['schedule'] as $row)
                                    <tr>
                                        <td>{{ $row['month'] }}</td>
                                        <td>${{ number_format($row['starting_balance'], 2) }}</td>
                                        <td>${{ number_format($row['payment'], 2) }}</td>
                                        <td>${{ number_format($row['interest'], 2) }}</td>
                                        <td>${{ number_format($row['principal'], 2) }}</td>
                                        <td>${{ number_format($row['balloon_payment'], 2) }}</td>
                                        <td>${{ number_format($row['balance'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="text-muted small mb-0">Showing all {{ count($calculation['schedule']) }} monthly rows.</p>
                </div>
            @else
                <div class="section-card p-5 text-center">
                    <h2 class="h4 mb-2">No calculation yet</h2>
                    <p class="text-muted mb-0">Submit the form to generate the payment schedule and ROI estimate.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
