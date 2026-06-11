<x-layouts.gestasso>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Reunions</h2>
<a href="{{ route('meetings.create') }}"
                style="background-color: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 0.875rem;">
                + Nouvelle Reunion
            </a>
        </div>

        @if($meetings->isEmpty())
            <div style="background: white; border-radius: 12px; padding: 40px; text-align: center; color: #94a3b8;">
                Aucune reunion enregistree.
            </div>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px;">
                @foreach($meetings as $meeting)
                    <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #6366f1;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                            <h3 style="font-weight: 700; color: #1e293b; font-size: 1rem;">
                                <a href="{{ route('meetings.show', $meeting->id) }}" style="text-decoration: underline; color: #4f46e5;">
                                    {{ $meeting->title }}
                                </a>
                            </h3>
                            <span style="background: #eef2ff; color: #4f46e5; padding: 2px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">{{ $meeting->type }}</span>
                        </div>
                        <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 12px;">Date : {{ \Carbon\Carbon::parse($meeting->date_meeting)->format('d/m/Y') }}</p>
                        <div style="display: flex; gap: 8px;">
<a href="{{ route('meetings.create') }}"
                                style="background-color: #4f46e5; color: white; padding: 6px 14px; border-radius: 6px; font-size: 0.75rem; font-weight: bold; text-decoration: none;">
                                Voir PV
                            </a>
                            <form action="{{ route('meetings.destroy', $meeting->id) }}" method="POST"
                                onsubmit="return confirm('Supprimer cette reunion ?')">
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