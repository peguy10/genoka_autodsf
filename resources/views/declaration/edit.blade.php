<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Modifier la déclaration') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    <form method="POST" action="{{ route('declarations.update', $declaration) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Type de déclaration -->
                        <div>
                            <x-input-label for="declaration_type" :value="__('Type de déclaration')" />
                            <select name="declaration_type" id="declaration_type"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                @foreach($declarationTypes as $key => $label)
                                    <option value="{{ $key }}" {{ old('declaration_type', $declaration->declaration_type) === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('declaration_type')" class="mt-2" />
                        </div>

                        <!-- Année fiscale -->
                        <div>
                            <x-input-label for="fiscal_year" :value="__('Année fiscale')" />
                            <select name="fiscal_year" id="fiscal_year"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                @foreach($years as $year)
                                    <option value="{{ $year }}" {{ old('fiscal_year', $declaration->fiscal_year) == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('fiscal_year')" class="mt-2" />
                        </div>

                        <!-- Période -->
                        <div>
                            <x-input-label for="period" :value="__('Période')" />
                            <select name="period" id="period"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                @foreach($periods as $period)
                                    <option value="{{ $period }}" {{ old('period', $declaration->period) === $period ? 'selected' : '' }}>
                                        {{ $period }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('period')" class="mt-2" />
                        </div>

                        <!-- Date de début -->
                        <div>
                            <x-input-label for="start_date" :value="__('Date de début')" />
                            <x-text-input id="start_date" name="start_date" type="date"
                                :value="old('start_date', $declaration->start_date ? $declaration->start_date->format('Y-m-d') : '')"
                                class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                        </div>

                        <!-- Date de fin -->
                        <div>
                            <x-input-label for="end_date" :value="__('Date de fin')" />
                            <x-text-input id="end_date" name="end_date" type="date"
                                :value="old('end_date', $declaration->end_date ? $declaration->end_date->format('Y-m-d') : '')"
                                class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                        </div>

                        <!-- Notes -->
                        <div>
                            <x-input-label for="notes" :value="__('Notes')" />
                            <textarea id="notes" name="notes" rows="4"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                placeholder="Notes additionnelles...">{{ old('notes', $declaration->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <!-- Données du formulaire (JSON) -->
                        <div>
                            <x-input-label for="form_data" :value="__('Données du formulaire (JSON)')" />
                            <textarea id="form_data" name="form_data" rows="6"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm font-mono text-sm"
                                placeholder='{"total_revenue": 0, "total_expenses": 0, ...}'>{{ old('form_data', $declaration->form_data ? json_encode($declaration->form_data, JSON_PRETTY_PRINT) : '') }}</textarea>
                            <x-input-error :messages="$errors->get('form_data')" class="mt-2" />
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Format JSON valide requis pour les données financières.</p>
                        </div>

                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('declarations.show', $declaration) }}"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Annuler
                            </a>

                            <x-primary-button>
                                {{ __('Mettre à jour la déclaration') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
