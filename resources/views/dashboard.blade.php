<x-layouts.gestasso>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">

        {{-- Cartes statistiques --}}
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 32px;">

            <div style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border-radius: 12px; padding: 20px;">
                <div style="font-size: 0.75rem; opacity: 0.8; margin-bottom: 8px;">Reunions</div>
                <div style="font-size: 2rem; font-weight: 700;">{{ $totalMeetings }}</div>
                <div style="font-size: 0.75rem; opacity: 0.7; margin-top: 4px;">Total enregistrees</div>
            </div>

            <div style="background: linear-gradient(135deg, #10b981, #059669); color: white; border-radius: 12px; padding: 20px;">
                <div style="font-size: 0.75rem; opacity: 0.8; margin-bottom: 8px;">Membres</div>
                <div style="font-size: 2rem; font-weight: 700;">{{ $totalMembres }}</div>
                <div style="font-size: 0.75rem; opacity: 0.7; margin-top: 4px;">Total membres</div>
            </div>

            <div style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border-radius: 12px; padding: 20px;">
                <div style="font-size: 0.75rem; opacity: 0.8; margin-bottom: 8px;">Activites</div>
                <div style="font-size: 2rem; font-weight: 700;">{{ $totalActivites }}</div>
                <div style="font-size: 0.75rem; opacity: 0.7; margin-top: 4px;">Total activites</div>
            </div>

            <div style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; border-radius: 12px; padding: 20px;">
                <div style="font-size: 0.75rem; opacity: 0.8; margin-bottom: 8px;">Documents IA</div>
                <div style="font-size: 2rem; font-weight: 700;">{{ $totalMeetings }}</div>
                <div style="font-size: 0.75rem; opacity: 0.7; margin-top: 4px;">PV generes</div>
            </div>

        </div>

        {{-- Dernières réunions et associations --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">

            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h3 style="font-weight: 700; color: #1e293b;">Dernieres reunions</h3>
                    <a href="{{ route('meetings.index') }}" style="color: #4f46e5; font-size: 0.75rem; text-decoration: underline;">Voir tout</a>
                </div>
                @forelse($meetings->take(5) as $meeting)
                    <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f5f9;">
                        <div>
                            <a href="{{ route('meetings.show', $meeting->id) }}" style="font-weight: 600; color: #4f46e5; font-size: 0.875rem; text-decoration: underline;">{{ $meeting->title }}</a>
                            <p style="font-size: 0.75rem; color: #94a3b8;">{{ $meeting->type }}</p>
                        </div>
                        <span style="font-size: 0.75rem; color: #94a3b8;">{{ \Carbon\Carbon::parse($meeting->date_meeting)->format('d/m/Y') }}</span>
                    </div>
                @empty
                    <p style="color: #94a3b8; font-size: 0.875rem;">Aucune reunion.</p>
                @endforelse
            </div>

            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h3 style="font-weight: 700; color: #1e293b;">Dernieres associations</h3>
                    <a href="{{ route('associations.index') }}" style="color: #4f46e5; font-size: 0.75rem; text-decoration: underline;">Voir tout</a>
                </div>
                @forelse($associations->take(5) as $association)
                    <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f5f9;">
                        <div>
                            <p style="font-weight: 600; color: #1e293b; font-size: 0.875rem;">{{ $association->nom }}</p>
                            <p style="font-size: 0.75rem; color: #94a3b8;">{{ $association->type ?? 'N/A' }}</p>
                        </div>
                        <span style="font-size: 0.75rem; color: #94a3b8;">{{ $association->date_creation ? \Carbon\Carbon::parse($association->date_creation)->format('d/m/Y') : '-' }}</span>
                    </div>
                @empty
                    <p style="color: #94a3b8; font-size: 0.875rem;">Aucune association.</p>
                @endforelse
            </div>

        </div>

    </div>
</x-layouts.gestasso>