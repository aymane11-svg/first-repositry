@extends('layouts.app')

@section('content')
<div class="mb-6 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
    <h1 class="text-3xl font-bold text-gray-800">Collections</h1>
    
    <div class="flex space-x-4 w-full md:w-auto">
        <!-- Filter Form -->
        <form action="{{ route('collectes.index') }}" method="GET" class="flex items-center">
            <input type="date" name="date" value="{{ request('date') }}" class="px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring focus:border-blue-300">
            <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 border-y border-r border-gray-300 rounded-r-lg transition">Filter</button>
            @if(request('date'))
                <a href="{{ route('collectes.index') }}" class="ml-2 text-sm text-red-500 hover:underline">Clear</a>
            @endif
        </form>

        <a href="{{ route('collectes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow transition-colors duration-200 flex items-center whitespace-nowrap">
            <i class="fas fa-plus mr-2"></i> Add Collection
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm uppercase tracking-wider">
                    <th class="py-4 px-6 font-semibold">Date</th>
                    <th class="py-4 px-6 font-semibold">Supplier</th>
                    <th class="py-4 px-6 font-semibold">Quantity (L)</th>
                    <th class="py-4 px-6 font-semibold">Quality</th>
                    <th class="py-4 px-6 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($collectes as $collecte)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="py-4 px-6 text-gray-600 font-medium">
                        <i class="far fa-calendar-alt text-gray-400 mr-2"></i>{{ \Carbon\Carbon::parse($collecte->date)->format('M d, Y') }}
                    </td>
                    <td class="py-4 px-6 font-bold text-gray-800">{{ $collecte->fournisseur->nom }}</td>
                    <td class="py-4 px-6 text-blue-600 font-semibold">{{ number_format($collecte->quantite, 1) }} L</td>
                    <td class="py-4 px-6">
                        @if($collecte->qualite == 'Excellent')
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full">Excellent</span>
                        @elseif($collecte->qualite == 'Good' || $collecte->qualite == 'Bon')
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full">Good</span>
                        @else
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full">{{ $collecte->qualite }}</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 flex justify-end">
                        <form action="{{ route('collectes.destroy', $collecte) }}" method="POST" onsubmit="return confirmDelete()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 p-2 rounded hover:bg-red-50 transition-colors" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-12 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-beer text-4xl mb-3 text-gray-200"></i>
                            <p class="text-lg">No collections found.</p>
                            @if(request('date'))
                                <p class="text-sm text-gray-400 mt-1">Try selecting a different date.</p>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
