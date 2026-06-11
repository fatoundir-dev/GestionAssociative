<x-layouts.gestasso>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Associations</h2>
            <a href="{{ route('associations.create') }}"
                style="background-color: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 0.875rem;">
                + Nouvelle Association
            </a>
        </div>

        @if($associations->isEmpty())
            <div style="background: white; border-radius: 12px; padding: 40px; text-align: center; color: #94a3b8;">
                Aucune association enregistree.
            </div>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px;">
                @foreach($associations as $association)
                    <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #4f46e5;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                            <h3 style="font-weight: 700; color: #1e293b; font-size: 1rem;">{{ $association->nom }}</h3>
                            <span style="background: #eef2ff; color: #4f46e5; padding: 2px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">{{ $association->type ?? 'N/A' }}</span>
                        </div>
                        @if($association->email)
                            <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 4px;">Email : {{ $association->email }}</p>
                        @endif
                        @if($association->telephone)
                            <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 4px;">Tel : {{ $association->telephone }}</p>
                        @endif
                        @if($association->date_creation)
                            <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 12px;">Creee le : {{ \Carbon\Carbon::parse($association->date_creation)->format('d/m/Y') }}</p>
                        @endif
                        <form action="{{ route('associations.destroy', $association->id) }}" method="POST"
                            onsubmit="return confirm('Supprimer cette association ?')"
                            style="margin-top: 12px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                style="background-color: #ef4444; color: white; padding: 6px 14px; border-radius: 6px; font-size: 0.75rem; font-weight: bold; border: none; cursor: pointer;">
                                Supprimer
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</x-layouts.gestasso>