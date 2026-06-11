<x-layouts.gestasso>
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 py-6">

        @if(session('status'))
            <div style="background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('status') }}
            </div>
        @endif

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <div>
                    <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">{{ $activite->titre }}</h2>
                    <div style="margin-top: 8px;">
                        <span style="background: #fef3c7; color: #92400e; padding: 2px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">{{ $activite->type }}</span>
                        <span style="margin-left: 8px; font-size: 0.875rem; color: #64748b;">{{ \Carbon\Carbon::parse($activite->date_activite)->format('d/m/Y') }}</span>
                        @if($activite->lieu)
                            <span style="margin-left: 8px; font-size: 0.875rem; color: #64748b;">{{ $activite->lieu }}</span>
                        @endif
                    </div>
                </div>
                <a href="{{ route('activites.index') }}" style="color: #4f46e5; text-decoration: underline; font-size: 0.875rem;">Retour</a>
            </div>

            @if($activite->description)
                <div style="margin-bottom: 20px;">
                    <h3 style="font-weight: 700; color: #374151; margin-bottom: 8px;">Description :</h3>
                    <div style="background: #f9fafb; border-radius: 6px; padding: 16px; font-size: 0.875rem; color: #374151;">{{ $activite->description }}</div>
                </div>
            @endif

            <div style="margin-bottom: 24px;">
                <h3 style="font-weight: 700; color: #374151; margin-bottom: 8px;">Bilan genere par l'IA :</h3>
                @if($activite->bilan_genere)
                    <div style="background: #fef3c7; border: 1px solid #fcd34d; border-radius: 6px; padding: 16px; font-size: 0.875rem; color: #1e293b; white-space: pre-wrap;">{{ $activite->bilan_genere }}</div>
                @else
                    <div style="background: #f9fafb; border-radius: 6px; padding: 16px; font-size: 0.875rem; color: #94a3b8; text-align: center;">
                        Aucun bilan genere. Cliquez sur le bouton ci-dessous pour generer le bilan.
                    </div>
                @endif
            </div>

            <div style="text-align: right;">
                <a href="{{ route('activites.bilan', $activite->id) }}"
                    style="background-color: #f59e0b; color: white; padding: 10px 24px; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 0.875rem;">
                    Generer le Bilan IA
                </a>
            </div>

        </div>
    </div>
</x-layouts.gestasso>