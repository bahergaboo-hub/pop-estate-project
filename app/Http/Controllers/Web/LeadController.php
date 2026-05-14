<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Property;
use App\Services\LeadAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web')->except(['save']);
    }

    public function list(Request $request, ?Lead $lead = null): View
    {
        if (! auth()->check() || ! auth()->user()->hasPermissionTo('manage leads')) {
            abort(403);
        }

        $query = Lead::query()->with(['property', 'assignedAgent']);

        if (auth()->check() && auth()->user()->hasRole('agent')) {
            $query->assignedTo(auth()->id());
        }

        if (filled($request->query('stage'))) {
            $query->where('stage', $request->query('stage'));
        }

        return view('leads.index', [
            'leads' => $query->latest()->get(),
            'lead' => $lead,
        ]);
    }

    public function edit(Lead $lead): View
    {
        $this->ensureCanManageLeads();

        return view('leads.form', [
            'lead' => $lead->load('property', 'assignedAgent', 'tasks'),
        ]);
    }

    public function save(
        Request $request,
        ?Property $property = null,
        ?Lead $lead = null,
        ?LeadAssignmentService $leadAssignmentService = null
    ): RedirectResponse|View {
        $leadAssignmentService ??= app(LeadAssignmentService::class);

        if ($property && ! $lead) {
            $validated = $request->validate([
                'buyer_name' => ['required', 'string', 'max:255'],
                'buyer_email' => ['required', 'email', 'max:255'],
                'buyer_phone' => ['nullable', 'string', 'max:30'],
                'budget_min' => ['nullable', 'numeric', 'min:0'],
                'budget_max' => ['nullable', 'numeric', 'min:0'],
                'notes' => ['nullable', 'string'],
            ]);

            $lead = Lead::create([
                'property_id' => $property->id,
                'buyer_name' => $validated['buyer_name'],
                'buyer_email' => $validated['buyer_email'],
                'buyer_phone' => $validated['buyer_phone'] ?? null,
                'budget_min' => $validated['budget_min'] ?? null,
                'budget_max' => $validated['budget_max'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'source' => 'website',
                'stage' => Lead::STAGE_NEW,
            ]);

            $leadAssignmentService->assign($lead);

            return redirect()->route('properties.list', $property)
                ->with('success', 'Your inquiry was sent successfully. An agent will contact you soon.');
        }

        $this->ensureCanManageLeads();

        if ($lead) {
            $validated = $request->validate([
                'stage' => ['required', 'string'],
                'assigned_agent_id' => ['nullable', 'exists:users,id'],
                'follow_up_at' => ['nullable', 'date'],
                'notes' => ['nullable', 'string'],
            ]);

            $lead->update([
                'stage' => $validated['stage'],
                'assigned_agent_id' => $validated['assigned_agent_id'] ?? $lead->assigned_agent_id,
                'follow_up_at' => $validated['follow_up_at'] ?? $lead->follow_up_at,
                'notes' => $validated['notes'] ?? $lead->notes,
            ]);

            return redirect()->route('leads.list')
                ->with('success', 'Lead updated successfully.');
        }

        return redirect()->route('leads.list');
    }

    public function delete(Lead $lead): RedirectResponse
    {
        $this->ensureCanManageLeads();

        $lead->delete();

        return redirect()->route('leads.list')
            ->with('success', 'Lead deleted successfully.');
    }

    protected function ensureCanManageLeads(): void
    {
        if (! auth()->check() || ! auth()->user()->hasPermissionTo('manage leads')) {
            abort(403);
        }
    }
}
