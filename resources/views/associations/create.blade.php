<x-layouts.gestasso>
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 py-6">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Nouvelle Association</h2>
            <a href="{{ route('associations.index') }}"
                style="color: #4f46e5; text-decoration: underline; font-size: 0.875rem;">
                Retour
            </a>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <form action="{{ route('associations.store') }}" method="POST">
                @csrf

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Nom de l'association *</label>
                    <input type="text" name="nom" required
                        style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                        placeholder="ex: Association Sportive de Dakar">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Type</label>
                        <select name="type" style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;">
                            <option value="">-- Choisir --</option>
                            <option value="Sportive">Sportive</option>
                            <option value="Culturelle">Culturelle</option>
                            <option value="Humanitaire">Humanitaire</option>
                            <option value="Educative">Educative</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Date de creation</label>
                        <input type="date" name="date_creation"
                            style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Email</label>
                        <input type="email" name="email"
                            style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                            placeholder="contact@association.com">
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Telephone</label>
                        <input type="text" name="telephone"
                            style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                            placeholder="ex: 77 000 00 00">
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Adresse</label>
                    <input type="text" name="adresse"
                        style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                        placeholder="ex: Dakar, Senegal">
                </div>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Description</label>
                    <textarea name="description" rows="4"
                        style="width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 12px; font-size: 0.875rem;"
                        placeholder="Decrivez l'association..."></textarea>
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