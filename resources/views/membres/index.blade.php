<x-layouts.gestasso>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Membres</h2>
            <a href="{{ route('membres.create') }}"
                style="background-color: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 0.875rem;">
                + Nouveau Membre
            </a>
        </div>

        @if($membres->isEmpty())
            <div style="background: white; border-radius: 12px; padding: 40px; text-align: center; color: #94a3b8;">
                Aucun membre enregistre.
            </div>
        @else
            <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Nom</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Email</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Role</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Association</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Statut</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($membres as $membre)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 16px; font-weight: 600; color: #1e293b;">{{ $membre->prenom }} {{ $membre->nom }}</td>
                                <td style="padding: 12px 16px; color: #64748b; font-size: 0.875rem;">{{ $membre->email ?? '-' }}</td>
                                <td style="padding: 12px 16px; color: #64748b; font-size: 0.875rem;">{{ $membre->role }}</td>
                                <td style="padding: 12px 16px; color: #64748b; font-size: 0.875rem;">{{ $membre->association->nom ?? '-' }}</td>
                                <td style="padding: 12px 16px;">
                                    <span style="background: {{ $membre->statut == 'Actif' ? '#dcfce7' : '#fee2e2' }}; color: {{ $membre->statut == 'Actif' ? '#166534' : '#991b1b' }}; padding: 2px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">
                                        {{ $membre->statut }}
                                    </span>
                                </td>
                                <td style="padding: 12px 16px;">
                                    <form action="{{ route('membres.destroy', $membre->id) }}" method="POST"
                                        onsubmit="return confirm('Supprimer ce membre ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            style="background-color: #ef4444; color: white; padding: 4px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: bold; border: none; cursor: pointer;">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</x-layouts.gestasso>