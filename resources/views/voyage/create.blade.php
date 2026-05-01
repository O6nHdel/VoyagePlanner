@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-8 bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
    <h1 class="text-2xl font-bold mb-6">✈️ Planifier un nouveau voyage</h1>

    <form action="{{ route('voyage.store') }}" method="POST" class="space-y-6">
        @csrf {{-- Sécurité obligatoire dans Laravel --}}

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Destination</label>
            <input type="text" name="destination" placeholder="Ex: Tokyo, Japon" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                <input type="date" name="start_date" class="w-full p-3 border border-gray-100 rounded-xl outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                <input type="date" name="end_date" class="w-full p-3 border border-gray-100 rounded-xl outline-none" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Budget total (€)</label>
            <input type="number" name="budget" placeholder="3000" class="w-full p-3 border border-gray-100 rounded-xl outline-none" required>
        </div>

        <div class="flex gap-4 pt-4">
            <a href="{{ route('voyage.index') }}" class="flex-1 text-center py-3 text-gray-500 font-bold hover:bg-gray-50 rounded-xl transition">Annuler</a>
            <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                Créer le voyage
            </button>
        </div>
    </form>
</div>
@endsection