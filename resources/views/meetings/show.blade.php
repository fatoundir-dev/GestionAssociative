<x-layouts.gestasso>
    

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">

                <div class="flex justify-between items-center mb-6">
    <div>
        <span class="inline-block bg-indigo-100 text-indigo-800 text-xs font-semibold px-3 py-1 rounded-full">{{ $meeting->type }}</span>
        <span class="ml-3 text-sm text-gray-500">{{ \Carbon\Carbon::parse($meeting->date_meeting)->format('d/m/Y') }}</span>
    </div>
    <div style="display: flex; gap: 12px; align-items: center;">
        <a href="{{ route('meetings.pdf', $meeting->id) }}"
            style="background-color: #4f46e5; color: white; padding: 8px 16px; border-radius: 6px; font-size: 0.875rem; font-weight: bold; text-decoration: none;">
            Exporter en PDF
        </a>
        <a href="{{ route('dashboard') }}"
            style="color: #4f46e5; text-decoration: underline; font-size: 0.875rem;">
            ← Retour au tableau de bord
        </a>
    </div>
</div>

                <div class="mb-6">
                    <h3 style="font-weight: bold; color: #374151; margin-bottom: 8px;">Notes brutes :</h3>
                    <div style="background: #f9fafb; border-radius: 6px; padding: 16px; font-size: 0.875rem; color: #374151; white-space: pre-wrap;">{{ $meeting->raw_notes ?? 'Aucune note.' }}</div>
                </div>

                <div>
                    <h3 style="font-weight: bold; color: #374151; margin-bottom: 8px;">PV généré par l IA :</h3>
                    <div style="background: #eef2ff; border: 1px solid #c7d2fe; border-radius: 6px; padding: 16px; font-size: 0.875rem; color: #1e1b4b; white-space: pre-wrap;">{{ $meeting->generated_pv ?? 'PV non disponible.' }}</div>
                </div>

            </div>

        </div>
    </div>
</x-layouts.gestasso>
