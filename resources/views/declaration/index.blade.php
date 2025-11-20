<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDSF - Liste des Déclarations</title>
    @include('admin_style.declarationcss')
</head>

<body>
    <div class="app-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">🏢 AutoDSF</div>
            </div>
            @include('layouts.nav')
        </aside>

        <main class="main-content">
            <div class="content-area">
                <div class="page-header">
                    <h1 class="page-title">📄 Déclarations Fiscales</h1>
                    <div class="action-bar">
                        <button class="btn-secondary" onclick="exportDeclarations()">🔽 Exporter</button>
                        <a href="{{ route('declarations.create') }}" class="btn-primary">+ Nouvelle Déclaration</a>
                    </div>
                </div>

                {{-- Messages --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        <span class="alert-icon">✓</span>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        <span class="alert-icon">✗</span>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                <!-- Filtres -->
                <form method="GET" action="{{ route('declarations.index') }}" id="filterForm">
                    <div class="filters-bar">
                        <div class="filter-group">
                            <label for="type">Type</label>
                            <select name="type" id="type" onchange="this.form.submit()">
                                <option value="">Tous les types</option>
                                @foreach (['dsf' => 'DSF', 'tva' => 'TVA', 'is' => 'IS'] as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ request('type') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="status">Statut</label>
                            <select name="status" id="status" onchange="this.form.submit()">
                                <option value="">Tous les statuts</option>
                                @foreach ([
        'draft' => 'Brouillon',
        'validated' => 'Validée',
        'submitted' => 'Soumise',
        'accepted' => 'Acceptée',
        'rejected' => 'Rejetée',
    ] as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ request('status') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="year">Année</label>
                            <select name="year" id="year" onchange="this.form.submit()">
                                <option value="">Toutes les années</option>
                                @foreach (range(date('Y'), date('Y') - 3) as $year)
                                    <option value="{{ $year }}"
                                        {{ request('year') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="period">Période</label>
                            <select name="period" id="period" onchange="this.form.submit()">
                                <option value="">Toutes les périodes</option>
                                @foreach (['Q1', 'Q2', 'Q3', 'Q4'] as $p)
                                    <option value="{{ $p }}"
                                        {{ request('period') == $p ? 'selected' : '' }}>
                                        {{ $p }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>

                <!-- Tableau des déclarations -->
                <div class="declarations-table">
                    @if ($declarations->isEmpty())
                        <div class="empty-state">
                            <div class="empty-icon">📄</div>
                            <h3>Aucune déclaration trouvée</h3>
                            <p>Commencez par créer votre première déclaration fiscale.</p>
                            <a href="{{ route('declarations.create') }}" class="btn-primary">+ Nouvelle Déclaration</a>
                        </div>
                    @else
                        <table>
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Année</th>
                                    <th>Période</th>
                                    <th>Statut</th>
                                    <th>Date Création</th>
                                    <th>Montant Taxe</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($declarations as $declaration)
                                    <tr>
                                        <td><strong>{{ strtoupper($declaration->declaration_type) }}</strong></td>
                                        <td>{{ $declaration->fiscal_year }}</td>
                                        <td>{{ $declaration->period }}</td>
                                        <td>
                                            <span class="status-badge status-{{ $declaration->status }}">
                                                {!! $declaration->getStatusIcon() !!}
                                                {{ $declaration->getStatusLabel() }}
                                            </span>
                                        </td>
                                        <td>{{ $declaration->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <strong>
                                                @if ($declaration->tax_amount)
                                                    {{ number_format($declaration->tax_amount, 2) }} FCFA
                                                @else
                                                    --
                                                @endif
                                            </strong>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="{{ route('declarations.show', $declaration) }}"
                                                    class="action-btn" title="Voir">
                                                    👁️ Voir
                                                </a>

                                                @if ($declaration->isEditable())
                                                    <a href="{{ route('declarations.edit', $declaration) }}"
                                                        class="action-btn" title="Modifier">
                                                        ✏️ Modifier
                                                    </a>
                                                @endif

                                                @if ($declaration->status === 'draft')
                                                    <form action="{{ route('declarations.destroy', $declaration) }}"
                                                        method="POST" style="display: inline;"
                                                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette déclaration ?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="action-btn" title="Supprimer">
                                                            🗑️ Suppr.
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($declaration->canBeSubmitted())
                                                    <form action="{{ route('declarations.submit', $declaration) }}"
                                                        method="POST" style="display: inline;"
                                                        onsubmit="return confirm('Une fois soumise, la déclaration ne pourra plus être modifiée. Continuer ?');">
                                                        @csrf
                                                        <button type="submit" class="action-btn btn-success"
                                                            title="Soumettre">
                                                            📤 Soumettre
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        {{ $declarations->appends($filters)->links() }}
                    @endif
                </div>
            </div>
        </main>
    </div>

    <script>
        function exportDeclarations() {
            // Simple redirection vers une route temporaire
            window.location.href = "{{ route('declarations.export') }}";
        }
    </script>
</body>

</html>
