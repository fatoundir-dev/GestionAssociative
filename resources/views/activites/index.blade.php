<x-layouts.gestasso>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Activites</h2>
            <a href="{{ route('activites.create') }}"
                style="background-color: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 0.875rem;">
                + Nouvelle Activite
            </a>
        </div>

        @if($activites->isEmpty())
            <div style="background: white; border-radius: 12px; padding: 40px; text-align: center; color: #94a3b8;">
                Aucune activite enregistree.
            </div>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px;">
                @foreach($activites as $activite)
                    <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #f59e0b;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                            <h3 style="font-weight: 700; color: #1e293b; font-size: 1rem;">{{ $activite->titre }}</h3>
                            <span style="background: {{ $activite->statut == 'Planifiee' ? '#fef3c7' : ($activite->statut == 'Terminee' ? '#dcfce7' : '#fee2e2') }}; color: {{ $activite->statut == 'Planifiee' ? '#92400e' : ($activite->statut == 'Terminee' ? '#166534' : '#991b1b') }}; padding: 2px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">
                                {{ $activite->statut }}
                            </span>
                        </div>
                        @if($activite->type)
                            <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 4px;">Type : {{ $activite->type }}</p>
                        @endif
                        <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 4px;">Date : {{ \Carbon\Carbon::parse($activite->date_activite)->format('d/m/Y') }}</p>
                        @if($activite->lieu)
                            <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 4px;">Lieu : {{ $activite->lieu }}</p>
                        @endif
                        @if($activite->budget)
                            <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 4px;">Budget : {{ number_format($activite->budget, 0, ',', ' ') }} FCFA</p>
                        @endif
                        @if($activite->association)
                            <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 12px;">Association : {{ $activite->association->nom }}</p>
                        @endif
                        <div style="display: flex; gap: 8px; margin-top: 12px;">
    <a href="{{ route('activites.show', $activite->id) }}"
        style="background-color: #f59e0b; color: white; padding: 6px 14px; border-radius: 6px; font-size: 0.75rem; font-weight: bold; text-decoration: none;">
        Voir / Bilan
    </a>
    <form action="{{ route('activites.destroy', $activite->id) }}" method="POST"
        onsubmit="return confirm('Supprimer cette activite ?')">
        @csrf
        @method('DELETE')
        <button type="submit"
            style="background-color: #ef4444; color: white; padding: 6px 14px; border-radius: 6px; font-size: 0.75rem; font-weight: bold; border: none; cursor: pointer;">
            Supprimer
        </button>
    </form>
</div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</x-layouts.gestasso>