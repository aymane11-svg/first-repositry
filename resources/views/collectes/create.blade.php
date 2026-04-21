@extends('layouts.app')

@section('content')
<div class="mb-6 flex items-center">
    <a href="{{ route('collectes.index') }}" class="text-gray-500 hover:text-gray-800 mr-4 transition-colors">
        <i class="fas fa-arrow-left text-xl"></i>
    </a>
    <h1 class="text-3xl font-bold text-gray-800">Add Collection</h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 max-w-3xl">
    <form action="{{ route('collectes.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div>
            <label for="fournisseur_id" class="block text-sm font-semibold text-gray-700 mb-1">Supplier</label>
            <select name="fournisseur_id" id="fournisseur_id" required class="w-full px-4 py-2 rounded-lg border-gray-300 border focus:border-blue-500 focus:ring focus:ring-blue-200 transition bg-white">
                <option value="" disabled selected>Select a supplier...</option>
                @foreach($fournisseurs as $fournisseur)
                    <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>
                        {{ $fournisseur->nom }} - {{ $fournisseur->telephone }}
                    </option>
                @endforeach
            </select>
            @error('fournisseur_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label for="quantite" class="block text-sm font-semibold text-gray-700 mb-1">Quantity (Liters)</label>
                <div class="relative">
                    <input type="number" step="0.1" min="0.1" name="quantite" id="quantite" value="{{ old('quantite') }}" required class="w-full pl-4 pr-10 py-2 rounded-lg border-gray-300 border focus:border-blue-500 focus:ring focus:ring-blue-200 transition" placeholder="100.5">
                    <span class="absolute right-3 top-2 text-gray-400">L</span>
                </div>
                @error('quantite') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label for="qualite" class="block text-sm font-semibold text-gray-700 mb-1">Quality</label>
                <select name="qualite" id="qualite" required class="w-full px-4 py-2 rounded-lg border-gray-300 border focus:border-blue-500 focus:ring focus:ring-blue-200 transition bg-white">
                    <option value="Excellent" {{ old('qualite') == 'Excellent' ? 'selected' : '' }}>Excellent</option>
                    <option value="Good" {{ old('qualite') == 'Good' ? 'selected' : '' }}>Good</option>
                    <option value="Average" {{ old('qualite') == 'Average' ? 'selected' : '' }}>Average</option>
                    <option value="Poor" {{ old('qualite') == 'Poor' ? 'selected' : '' }}>Poor</option>
                </select>
                @error('qualite') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="date" class="block text-sm font-semibold text-gray-700 mb-1">Collection Date</label>
                <input type="date" name="date" id="date" value="{{ old('date', now()->format('Y-m-d')) }}" required class="w-full px-4 py-2 rounded-lg border-gray-300 border focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                @error('date') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex justify-end pt-4 border-t border-gray-100 border-dashed">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition-colors">Register Collection</button>
        </div>
    </form>
</div>
@endsection
