<x-layouts.gestasso>
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 py-6">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Nouveau Membre</h2>
            <a href="{{ route('membres.index') }}"
                style="color: #4f46e5; text-decoration: underline; font-size: 0.875rem;">
                Retour
            </a>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <form action="{{ route('membres.store') }}" method="POST">
                @csrf

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Nom *</label>
                        <input type="text" name="nom" required
                            style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                            placeholder="Nom de famille">
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Prenom *</label>
                        <input type="text" name="prenom" required
                            style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                            placeholder="Prenom">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Email</label>
                        <input type="email" name="email"
                            style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                            placeholder="email@exemple.com">
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Telephone</label>
                        <input type="text" name="telephone"
                            style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                            placeholder="ex: 77 000 00 00">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Role</label>
                        <select name="role" style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;">
                            <option value="Membre">Membre</option>
                            <option value="President">President</option>
                            <option value="Secretaire">Secretaire</option>
                            <option value="Tresorier">Tresorier</option>
                            <option value="Vice-President">Vice-President</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Statut</label>
                        <select name="statut" style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;">
                            <option value="Actif">Actif</option>
                            <option value="Inactif">Inactif</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Association</label>
                        <select name="association_id" style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;">
                            <option value="">-- Aucune --</option>
                            @foreach($associations as $association)
                                <option value="{{ $association->id }}">{{ $association->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Date d adhesion</label>
                        <input type="date" name="date_adhesion"
                            style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;">
                    </div>
                </div>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Adresse</label>
                    <input type="text" name="adresse"
                        style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                        placeholder="ex: Dakar, Senegal">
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