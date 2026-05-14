<p>Hello {{ $agent->name }},</p>
<p>A new lead has been assigned to you for <strong>{{ $lead->property?->title }}</strong>.</p>
<ul>
    <li>Buyer: {{ $lead->buyer_name }}</li>
    <li>Email: {{ $lead->buyer_email }}</li>
    <li>Phone: {{ $lead->buyer_phone ?? 'N/A' }}</li>
    <li>Stage: {{ ucfirst($lead->stage) }}</li>
</ul>
<p>Please follow up as soon as possible.</p>
