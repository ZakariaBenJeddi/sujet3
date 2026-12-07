<div class="actions">
    <a class="btn btn-ghost btn-sm" href="{{ route('leaves.show', $leave) }}">Voir</a>
    @if ($leave->status === 'en_attente')
        <a class="btn btn-ghost btn-sm" href="{{ route('leaves.edit', $leave) }}">Modifier</a>
        <button
            type="button"
            class="btn btn-success btn-sm"
            data-confirm
            data-action="{{ route('leaves.approve', $leave) }}"
            data-method="POST"
            data-tone="success"
            data-title="Approuver la demande"
            data-message="Approuver {{ $leave->typeLabel() }} de {{ $leave->employee->full_name }} ({{ number_format((float) $leave->days_count, 0, ',', ' ') }} jour(s)) ?"
            data-confirm-label="Approuver"
        >Approuver</button>
        <button
            type="button"
            class="btn btn-danger btn-sm"
            data-confirm
            data-action="{{ route('leaves.reject', $leave) }}"
            data-method="POST"
            data-title="Refuser la demande"
            data-message="Refuser cette demande de congé ?"
            data-confirm-label="Refuser"
        >Refuser</button>
    @endif
    @if (in_array($leave->status, ['en_attente', 'approuve'], true))
        <button
            type="button"
            class="btn btn-ghost btn-sm"
            data-confirm
            data-action="{{ route('leaves.cancel', $leave) }}"
            data-method="POST"
            data-tone="ghost"
            data-title="Annuler la demande"
            data-message="La demande restera dans l'historique avec le statut Annulé. Le solde est recrédité si le congé était approuvé."
            data-confirm-label="Annuler la demande"
        >Annuler</button>
    @endif
</div>
