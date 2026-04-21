@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-gray-800">Suppliers</h1>
    <a href="{{ route('fournisseurs.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow transition-colors duration-200 flex items-center">
        <i class="fas fa-plus mr-2"></i> Add Supplier
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm uppercase tracking-wider">
                    <th class="py-4 px-6 font-semibold">Name</th>
                    <th class="py-4 px-6 font-semibold">Phone</th>
                    <th class="py-4 px-6 font-semibold">Address</th>
                    <th class="py-4 px-6 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($fournisseurs as $fournisseur)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="py-4 px-6 text-gray-800 font-medium">{{ $fournisseur->nom }}</td>
                    <td class="py-4 px-6 text-gray-600">{{ $fournisseur->telephone }}</td>
                    <td class="py-4 px-6 text-gray-600">{{ Str::limit($fournisseur->adresse, 40) }}</td>
                    <td class="py-4 px-6 flex justify-end space-x-3">
                        <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="text-blue-500 hover:text-blue-700 p-2 rounded hover:bg-blue-50 transition-colors" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST" onsubmit="return confirmDelete()">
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
                    <td colspan="4" class="py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-inbox text-4xl mb-3 text-gray-300"></i>
                            <p>No suppliers registered. Add one to get started!</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
