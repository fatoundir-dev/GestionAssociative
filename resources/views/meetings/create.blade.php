<x-layouts.gestasso>
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 py-6">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Nouvelle Reunion</h2>
            <a href="{{ route('meetings.index') }}"
                style="color: #4f46e5; text-decoration: underline; font-size: 0.875rem;">
                Retour
            </a>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <form action="{{ route('meetings.store') }}" method="POST">
                @csrf

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Titre de la reunion *</label>
                    <input type="text" name="title" required
                        style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                        placeholder="ex: AG annuelle 2026">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Type</label>
                        <select name="type" style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;">
                            <option value="AG">Assemblee Generale</option>
                            <option value="CA">Conseil d'Administration</option>
                            <option value="Bureau">Reunion de Bureau</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Date *</label>
                        <input type="date" name="date_meeting" required
                            style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;">
                    </div>
                </div>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Notes brutes (l'IA redigera a partir de ca)</label>
                    <textarea name="raw_notes" rows="6"
                        style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                        placeholder="Saisissez ici les points abordes, les votes, les decisions..."></textarea>
                </div>

                <div style="text-align: right;">
                    <button type="submit"
                        style="background-color: #4f46e5; color: white; padding: 10px 24px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; font-size: 0.875rem;">
                        Enregistrer et Generer le PV
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-layouts.gestasso>