@extends('layouts.app')

@section('content')
<div class="mb-6 flex items-center">
    <a href="{{ route('fournisseurs.index') }}" class="text-gray-500 hover:text-gray-800 mr-4 transition-colors">
        <i class="fas fa-arrow-left text-xl"></i>
    </a>
    <h1 class="text-3xl font-bold text-gray-800">Add Supplier</h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 max-w-3xl">
    <form action="{{ route('fournisseurs.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nom" class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom') }}" required class="w-full px-4 py-2 rounded-lg border-gray-300 border focus:border-blue-500 focus:ring focus:ring-blue-200 transition" placeholder="Ahmed Farm">
                @error('nom') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label for="telephone" class="block text-sm font-semibold text-gray-700 mb-1">Phone Number</label>
                <input type="text" name="telephone" id="telephone" value="{{ old('telephone') }}" required class="w-full px-4 py-2 rounded-lg border-gray-300 border focus:border-blue-500 focus:ring focus:ring-blue-200 transition" placeholder="06XXXXXXXX">
                @error('telephone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label for="adresse" class="block text-sm font-semibold text-gray-700 mb-1">Address</label>
            <textarea name="adresse" id="adresse" rows="3" required class="w-full px-4 py-2 rounded-lg border-gray-300 border focus:border-blue-500 focus:ring focus:ring-blue-200 transition" placeholder="123 Farmville Route">{{ old('adresse') }}</textarea>
            @error('adresse') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-end pt-4 border-t border-gray-100 border-dashed">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition-colors">Save Supplier</button>
        </div>
    </form>
</div>
@endsection
