<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Détails de la déclaration') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold">Déclaration {{ $declaration->declaration_type }} - {{ $declaration->period }} {{ $declaration->fiscal_year }}</h3>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                            @if($declaration->status === 'draft') bg-gray-100 text-gray-800
                            @elseif($declaration->status === 'submitted') bg-blue-100 text-blue-800
                            @elseif($declaration->status === 'validated') bg-green-100 text-green-800
                            @elseif($declaration->status === 'accepted') bg-emerald-100 text-emerald-800
                            @elseif($declaration->status === 'rejected') bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($declaration->status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h4 class="font-semibold text-lg mb-4">Informations générales</h4>
                            <div class="space-y-2">
                                <p><strong>Type:</strong> {{ ucfirst($declaration->declaration_type) }}</p>
                                <p><strong>Période:</strong> {{ $declaration->period }} {{ $declaration->fiscal_year }}</p>
                                <p><strong>Date de début:</strong> {{ $declaration->start_date->format('d/m/Y') }}</p>
                                <p><strong>Date de fin:</strong> {{ $declaration->end_date->format('d/m/Y') }}</p>
                                <p><strong>Utilisateur:</strong> {{ $declaration->user->name }}</p>
                                @if($declaration->submitted_at)
                                    <p><strong>Soumise le:</strong> {{ $declaration->submitted_at->format('d/m/Y H:i') }}</p>
                                @endif
                            </div>
                        </div>

                        @if($declaration->total_revenue || $declaration->total_expenses || $declaration->tax_amount)
                        <div>
                            <h4 class="font-semibold text-lg mb-4">Données financières</h4>
                            <div class="space-y-2">
                                @if($declaration->total_revenue)
                                    <p><strong>Total recettes:</strong> {{ number_format($declaration->total_revenue, 2) }} €</p>
                                @endif
                                @if($declaration->total_expenses)
                                    <p><strong>Total dépenses:</strong> {{ number_format($declaration->total_expenses, 2) }} €</p>
                                @endif
                                @if($declaration->tax_amount)
                                    <p><strong>Montant de la taxe:</strong> {{ number_format($declaration->tax_amount, 2) }} €</p>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>

                    @if($declaration->notes)
                    <div class="mb-6">
                        <h4 class="font-semibold text-lg mb-2">Notes</h4>
                        <p class="text-gray-700 dark:text-gray-300">{{ $declaration->notes }}</p>
                    </div>
                    @endif

                    @if($declaration->form_data)
                    <div class="mb-6">
                        <h4 class="font-semibold text-lg mb-4">Données du formulaire</h4>
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <pre class="text-sm">{{ json_encode($declaration->form_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    </div>
                    @endif

                    @if($declaration->audit_results)
                    <div class="mb-6">
                        <h4 class="font-semibold text-lg mb-4">Résultats de l'audit</h4>
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <pre class="text-sm">{{ json_encode($declaration->audit_results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    </div>
                    @endif

                    <div class="flex space-x-4">
                        @can('update', $declaration)
                            <a href="{{ route('declarations.edit', $declaration) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Modifier
                            </a>
                        @endcan

                        @if($declaration->status === 'validated')
                            <form action="{{ route('declarations.submit', $declaration) }}" method="POST" class="inline">
                                @csrf
                                @method('POST')
                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                    Soumettre
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('declarations.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
