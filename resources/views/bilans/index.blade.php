<x-layouts.gestasso>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Bilans des Activites</h2>
        </div>

        @if($activites->isEmpty())
            <div style="background: white; border-radius: 12px; padding: 40px; text-align: center; color: #94a3b8;">
                Aucune activite enregistree.
            </div>
        @else
            <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Activite</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Type</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Date</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Statut Bilan</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activites as $activite)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 16px; font-weight: 600; color: #1e293b;">{{ $activite->titre }}</td>
                                <td style="padding: 12px 16px;">
                                    <span style="background: #fef3c7; color: #92400e; padding: 2px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">{{ $activite->type ?? 'N/A' }}</span>
                                </td>
                                <td style="padding: 12px 16px; color: #64748b; font-size: 0.875rem;">{{ \Carbon\Carbon::parse($activite->date_activite)->format('d/m/Y') }}</td>
                                <td style="padding: 12px 16px;">
                                    @if($activite->bilan_genere && $activite->bilan_genere != 'Bilan non genere.')
                                        <span style="background: #dcfce7; color: #166534; padding: 2px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">Genere</span>
                                    @else
                                        <span style="background: #fee2e2; color: #991b1b; padding: 2px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">Non genere</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 16px; display: flex; gap: 8px;">
                                    <a href="{{ route('activites.show', $activite->id) }}"
                                        style="background-color: #f59e0b; color: white; padding: 4px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: bold; text-decoration: none;">
                                        Voir / Generer
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</x-layouts.gestasso>