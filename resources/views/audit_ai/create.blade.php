@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Créer un audit</h1>

    <form action="{{ route('audit-ai.store') }}" method="POST">
        @include('audit_ai._form')
    </form>

    <a href="{{ route('audit-ai.index') }}" class="btn btn-secondary mt-3">Retour</a>
</div>
@endsection
