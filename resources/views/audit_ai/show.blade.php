@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails Audit #{{ $auditAI->id }}</h1>

    <ul class="list-group mb-3">
        <li class="list-group-item"><strong>Déclaration :</strong> {{ $auditAI->declaration_id }}</li>
        <li class="list-group-item"><strong>Niveau de risque :</strong> {{ $auditAI->risk_level }}</li>
        <li class="list-group-item"><strong>Message :</strong> <pre>{{ $auditAI->message }}</pre></li>
    </ul>

    <a href="{{ route('audit-ai.index') }}" class="btn btn-secondary">Retour</a>
</div>
@endsection
