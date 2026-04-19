<div class="space-y-3 text-sm">

    <div>
        <strong>User:</strong>
        {{ $audit->user->name ?? 'System' }}
    </div>

    <div>
        <strong>Event:</strong>
        {{ $audit->event }}
    </div>

    <div>
        <strong>Model:</strong>
        {{ class_basename($audit->auditable_type) }}
        (ID: {{ $audit->auditable_id }})
    </div>

    <div>
        <strong>IP Address:</strong>
        {{ $audit->ip_address ?? '-' }}
    </div>

    <div>
        <strong>URL:</strong>
        {{ $audit->url ?? '-' }}
    </div>

    <div>
        <strong>Old Values:</strong>
        <pre class="bg-gray-100 p-2 rounded text-xs overflow-auto">
{{ json_encode($audit->old_values, JSON_PRETTY_PRINT) }}
        </pre>
    </div>

    <div>
        <strong>New Values:</strong>
        <pre class="bg-gray-100 p-2 rounded text-xs overflow-auto">
{{ json_encode($audit->new_values, JSON_PRETTY_PRINT) }}
        </pre>
    </div>

</div>
