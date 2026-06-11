<x-layouts.gestasso>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Documents & IA</h2>
        </div>

        {{-- Statistiques PV --}}
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 32px;">
            <div style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; border-radius: 12px; padding: 20px;">
                <div style="font-size: 0.75rem; opacity: 0.8; margin-bottom: 8px;">Total PV generes</div>
                <div style="font-size: 2rem; font-weight: 700;">{{ $totalPv }}</div>
                <div style="font-size: 0.75rem; opacity: 0.7; margin-top: 4px;">Par l'IA Gemini</div>
            </div>
            <div style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border-radius: 12px; padding: 20px;">
                <div style="font-size: 0.75rem; opacity: 0.8; margin-bottom: 8px;">Reunions AG</div>
                <div style="font-size: 2rem; font-weight: 700;">{{ $totalAG }}</div>
                <div style="font-size: 0.75rem; opacity: 0.7; margin-top: 4px;">Assemblee Generale</div>
            </div>
            <div style="background: linear-gradient(135deg, #10b981, #059669); color: white; border-radius: 12px; padding: 20px;">
                <div style="font-size: 0.75rem; opacity: 0.8; margin-bottom: 8px;">Reunions CA</div>
                <div style="font-size: 2rem; font-weight: 700;">{{ $totalCA }}</div>
                <div style="font-size: 0.75rem; opacity: 0.7; margin-top: 4px;">Conseil d Administration</div>
            </div>
        </div>

        {{-- Liste des PV --}}
        <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3 style="font-weight: 700; color: #1e293b; margin-bottom: 16px;">Tous les PV generes</h3>

            @if($meetings->isEmpty())
                <p style="color: #94a3b8; text-align: center; padding: 40px;">Aucun PV genere pour le moment.</p>
            @else
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Titre</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Type</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Date</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Statut PV</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($meetings as $meeting)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 16px; font-weight: 600; color: #1e293b;">{{ $meeting->title }}</td>
                                <td style="padding: 12px 16px;">
                                    <span style="background: #eef2ff; color: #4f46e5; padding: 2px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">{{ $meeting->type }}</span>
                                </td>
                                <td style="padding: 12px 16px; color: #64748b; font-size: 0.875rem;">{{ \Carbon\Carbon::parse($meeting->date_meeting)->format('d/m/Y') }}</td>
                                <td style="padding: 12px 16px;">
                                    @if($meeting->generated_pv && $meeting->generated_pv != 'PV non genere.')
                                        <span style="background: #dcfce7; color: #166534; padding: 2px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">Genere</span>
                                    @else
                                        <span style="background: #fee2e2; color: #991b1b; padding: 2px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">Non genere</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 16px; display: flex; gap: 8px;">
                                    <a href="{{ route('meetings.show', $meeting->id) }}"
                                        style="background-color: #4f46e5; color: white; padding: 4px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: bold; text-decoration: none;">
                                        Voir PV
                                    </a>
                                    <a href="{{ route('meetings.pdf', $meeting->id) }}"
                                        style="background-color: #10b981; color: white; padding: 4px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: bold; text-decoration: none;">
                                        PDF
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>
</x-layouts.gestasso>