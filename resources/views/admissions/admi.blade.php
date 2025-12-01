<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admission d\'un Patient') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="text-lg font-medium text-gray-900 mb-6">
                        Admission du Patient : **{{ $patient->name }}** (IPU: {{ $patient->ipu }})
                    </h3>

                    <form method="POST" action="{{ route('patients.admissions.store', $patient) }}">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="admission_date" :value="__('Date et Heure de l\'Admission')" />
                            <x-text-input id="admission_date" class="block mt-1 w-full" type="datetime-local" name="admission_date" :value="old('admission_date', now()->format('Y-m-d\TH:i'))" required />
                            <x-input-error :messages="$errors->get('admission_date')" class="mt-2" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="room_id" :value="__('Affectation à la Chambre / Lit')" />
                            
                            <select id="room_id" name="room_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">-- Sélectionner une Chambre / Lit --</option>
                                @foreach ($availableRooms as $room)
                                    <option value="{{ $room->id }}">Chambre N° {{ $room->room_number }} (Capacité: {{ $room->bed_capacity }})</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('room_id')" class="mt-2" />

                            @if($availableRooms->isEmpty())
                                <p class="text-sm text-red-600 mt-2">Attention : Aucune chambre enregistrée dans le système.</p>
                            @endif
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Confirmer l\'Admission') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>