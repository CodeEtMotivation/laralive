<div class="min-h-screen bg-gray-200 py-10 flex flex-col items-center font-sans">

    <!-- Barre d'outils -->
    <div class="w-full max-w-[210mm] flex justify-between items-center mb-6 px-4 print:hidden">
        <a href="/" class="flex items-center text-gray-600 hover:text-gray-900 font-bold">
            &larr; Retour
        </a>
        <button wire:click="download" class="bg-gray-800 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded shadow flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            <span>Télécharger PDF</span>
        </button>
    </div>

    <!-- FEUILLE A4 -->
    <div class="bg-white w-[210mm] min-h-[297mm] shadow-2xl p-[10mm] text-black text-[13px] leading-snug relative">
        
        <!-- LE GRAND CADRE (Bordure Or + Arrondis asymétriques) -->
        <div class="border-[3px] border-[#D4AF37] rounded-tr-[60px] rounded-bl-[60px] p-8 h-full flex flex-col justify-between relative">

            <!-- 1. EN-TÊTE (Centré) -->
            <div class="flex flex-col items-center justify-center mb-6 text-center">
                
                <!-- Logo -->
                <div class="mb-2">
                     <!-- Placeholder pour le logo carré visible sur le PDF -->
                    <div class="w-12 h-12 bg-gray-200 flex items-center justify-center mx-auto mb-1">
                        <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z"></path></svg>
                    </div>
                </div>

                <!-- Textes de l'en-tête (Police Arial/Sans stricte) -->
                <div class="font-bold text-xl tracking-tight text-gray-900" style="font-family: Arial, Helvetica, sans-serif;">CommercialBank</div>
                <div class="text-[9px] text-gray-600 uppercase tracking-widest mb-4">Let's build the future</div>
                
                <h2 class="font-bold text-xs uppercase text-gray-800">Direction de la gestion des risques</h2>
                <h1 class="font-extrabold text-2xl uppercase mt-2 italic border-b-2 border-black pb-1 px-4 inline-block">Memorandum</h1>
                <br>
                <div>
                    <h1 class="font-extrabold text-2xl uppercase mt-2 italic  border-black pb-1 px-4 inline-block">Date :</h1>
                    <h1 class="font-extrabold text-2xl uppercase mt-2 italic  border-black pb-1 px-4 inline-block">Priere De :</h1>
                    <h1 class="font-extrabold text-2xl uppercase mt-2 italic  border-black pb-1 px-4 inline-block">Destinataire :</h1>
                </div>
            </div>

            <!-- 2. LE TABLEAU DE DONNÉES -->
            <div class="border-[2px] border-black mb-6 text-sm">
                
                <!-- Ligne 2 -->
                <div class="flex">

                    <!-- 2. LE TABLEAU DE DONNÉES (Identique à l'image) -->
                        <div class="border-[2px] border-black  text-sm">
                            <table class="w-161 h-50 border-collapse border border-black text-[13px] font-sans text-black">
                                <style>
                                    /* Petit ajustement pour que les cases à cocher soient carrées */
                                    .checkbox-square {
                                        display: inline-block;
                                        width: 10px;
                                        height: 10px;
                                        border: 1px solid black;
                                        margin-right: 6px;
                                        vertical-align: middle;
                                    }
                                </style>

                                <!-- LIGNE 1 -->
                                <tr>
                                    <!-- Date -->
                                    <td class="border border-black p-1 pl-2 font-bold w-[35%]">
                                        Date : {{ $post->created_at->format('d.m.Y') }}
                                    </td>
                                    <!-- Checkbox -->
                                    <td class="border border-black p-1 pl-2 w-[30%]">
                                        <span class="checkbox-square"></span> Faire le nécessaire
                                    </td>
                                    <!-- Destinataire -->
                                    <td class="border border-black p-1 text-center font-bold w-[35%]">
                                        Toutes les Directions
                                    </td>
                                </tr>

                                <!-- LIGNE 2 -->
                                <tr>
                                    <!-- N° -->
                                    <td class="border border-black p-1 pl-2 font-bold">
                                        N° : 298/DGR/SDGR/WT
                                    </td>
                                    <!-- Checkbox -->
                                    <td class="border border-black p-1 pl-2">
                                        <span class="checkbox-square"></span> Prendre connaissance
                                    </td>
                                    <!-- Destinataire -->
                                    <td class="border border-black p-1 text-center font-bold">
                                        Direction Générale
                                    </td>
                                </tr>

                                <!-- LIGNE 3 -->
                                <tr>
                                    <!-- Emetteur -->
                                    <td class="border border-black p-1 pl-2 font-bold">
                                        Emetteur : SDGR
                                    </td>
                                    <!-- Checkbox -->
                                    <td class="border border-black p-1 pl-2">
                                        <span class="checkbox-square"></span> Prendre position
                                    </td>
                                    <!-- Vide -->
                                    <td class="border border-black p-1">
                                        &nbsp;
                                    </td>
                                </tr>

                                <!-- LIGNE 4 -->
                                <tr>
                                    <!-- Service -->
                                    <td class="border border-black p-1 pl-2 font-bold">
                                        Service : DGR
                                    </td>
                                    <!-- Checkbox -->
                                    <td class="border border-black p-1 pl-2">
                                        <span class="checkbox-square"></span> Décider
                                    </td>
                                    <!-- Vide -->
                                    <td class="border border-black p-1">
                                        &nbsp;
                                    </td>
                                </tr>
                            </table>
                    </div>

                   
                </div>

            </div>

            <!-- 3. CORPS DU TEXTE -->
            <div class="mb-4 flex-grow">
                <p class="mb-4">
                    <span class="font-bold text-[15px] underline">Objet :</span> 
                    <span class="font-bold text-[15px]">{{ $post->title }}</span>
                </p>

                <p class="mb-4 text-sm">
                    <span class="font-bold underline">Concerne :</span> 
                    Mise en œuvre des recommandations.
                </p>

                <!-- Contenu justifié, police Arial -->
                <div class="text-justify space-y-3 text-[14px] leading-normal" style="margin-top: 15px; font-family: 'Times New Roman'; font-size: 14px; line-height: 1.5;">
                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Reprehenderit accusamus, voluptatibus molestias dignissimos nihil minus illum. Atque odio corrupti nesciunt magnam facere quos, doloremque quisquam. Iste voluptate nam unde? Magni.
                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Eum exercitationem accusamus ipsa provident est iste architecto hic! Vel, quos, nihil iusto maxime sequi quo aut quis minima quia assumenda repudiandae!
                </div>
            </div>

            <!-- 4. PIED DE PAGE -->
            <div class="mt-4 pt-4">
                <p class="mb-6 text-sm">Nous restons à votre disposition pour tout besoin d'accompagnement.</p>

                <div class="flex justify-between items-end px-4 mb-2">
                    <div class="text-center">
                        <div class="font-bold text-black text-sm">Wilfried Lionel TALOM</div>
                        <div class="text-[11px] text-gray-700 mt-1 leading-tight">Chef de Département Analyse &<br>Traitement des Risques</div>
                    </div>

                    <div class="text-center">
                        <div class="font-bold text-black text-sm">Arsène TAGU TCHOUA</div>
                        <div class="text-[11px] text-gray-700 mt-1 leading-tight">Directeur de la Gestion des Risques</div>
                    </div>
                </div>

                <div class="text-right text-[10px] text-gray-500 italic mt-2">
                    FOR-ME-07-V1
                </div>
            </div>

        </div> 
    </div>
</div>