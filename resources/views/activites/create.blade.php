<x-layouts.gestasso>
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 py-6">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Nouvelle Activite</h2>
            <a href="{{ route('activites.index') }}"
                style="color: #4f46e5; text-decoration: underline; font-size: 0.875rem;">
                Retour
            </a>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <form action="{{ route('activites.store') }}" method="POST">
                @csrf

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Titre *</label>
                    <input type="text" name="titre" required
                        style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                        placeholder="ex: Tournoi de football">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Type</label>
                        <select name="type" style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;">
                            <option value="">-- Choisir --</option>
                            <option value="Sportive">Sportive</option>
                            <option value="Culturelle">Culturelle</option>
                            <option value="Formation">Formation</option>
                            <option value="Sociale">Sociale</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Date *</label>
                        <input type="date" name="date_activite" required
                            style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Lieu</label>
                        <input type="text" name="lieu"
                            style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                            placeholder="ex: Stade Iba Mar Diop">
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Budget (FCFA)</label>
                        <input type="number" name="budget"
                            style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                            placeholder="ex: 50000">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Statut</label>
                        <select name="statut" style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;">
                            <option value="Planifiee">Planifiee</option>
                            <option value="En cours">En cours</option>
                            <option value="Terminee">Terminee</option>
                            <option value="Annulee">Annulee</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Association</label>
                        <select name="association_id" style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;">
                            <option value="">-- Aucune --</option>
                            @foreach($associations as $association)
                                <option value="{{ $association->id }}">{{ $association->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Description</label>
                    <textarea name="description" rows="4"
                        style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                        placeholder="Decrivez l activite..."></textarea>
                </div>

                <div style="text-align: right;">
                    <button type="submit"
                        style="background-color: #4f46e5; color: white; padding: 10px 24px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; font-size: 0.875rem;">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-layouts.gestasso>