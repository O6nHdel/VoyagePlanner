<div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-50">
    <div class="flex justify-between items-center mb-8">
        <h3 class="text-xl font-bold text-gray-800">Détails des dépenses</h3>
    </div>

    <table class="w-full text-left">
        <thead>
            <tr class="text-gray-400 text-xs uppercase tracking-widest border-b border-gray-50">
                <th class="pb-4 font-bold">Libellé</th>
                <th class="pb-4 font-bold">Catégorie</th>
                <th class="pb-4 font-bold text-right">Montant</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($trip->expenses as $expense)
            <tr>
                <td class="py-4 text-gray-700 font-medium">{{ $expense->label }}</td>
                <td class="py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-bold 
                        {{ $expense->category == 'flight' ? 'bg-orange-50 text-orange-600' : '' }}
                        {{ $expense->category == 'activity' ? 'bg-purple-50 text-purple-600' : '' }}
                        {{ $expense->category == 'accommodation' ? 'bg-blue-50 text-blue-600' : '' }}">
                        {{ ucfirst($expense->category) }}
                    </span>
                </td>
                <td class="py-4 text-right font-bold text-gray-900">{{ number_format($expense->amount, 2) }}€</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>