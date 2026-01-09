@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-br from-[#fdf8f6] via-white to-[#f5ede8] min-h-screen py-8 px-4">
    <div class="max-w-7xl mx-auto">
        
        {{-- Navigation: Back to the race list --}}
        <div class="mb-8">
            <a href="{{ route('my-races.index') }}" class="inline-flex items-center text-[#4a342e] hover:text-[#6b4f45] transition font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                Retour à mes courses
            </a>
        </div>

        {{-- Page Header: Displays dynamic race and raid information --}}
        <div class="text-center mb-10">
            <h1 class="text-5xl font-bold text-[#4a342e] mb-3">Gestion des Résultats</h1>
            <p class="text-xl text-gray-600">{{ $race->race_name }}</p>
            <p class="text-gray-500 mt-2">{{ $race->raid->raid_name }} - {{ \Carbon\Carbon::parse($race->race_start)->format('d/m/Y à H:i') }}</p>
        </div>

        {{-- Flash Messages: Feedback for success (green) or error (red) operations --}}
        @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded shadow-sm">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-500 mr-3"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                    <p class="text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded shadow-sm">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-500 mr-3"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                    <p class="text-red-700">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        {{-- Action Card: Triggers for CSV Import and Template Download --}}
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border-2 border-[#4a342e]">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-[#4a342e] mb-2 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                        Import des résultats par CSV
                    </h2>
                    <p class="text-gray-600 text-sm">
                        Importez les résultats de toutes les équipes en une seule fois depuis un fichier CSV
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('race.results.download-template', $race->race_id) }}" 
                       class="inline-flex items-center justify-center gap-2 bg-gray-100 text-gray-700 px-5 py-3 rounded-xl font-semibold hover:bg-gray-200 transition shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                        Télécharger template
                    </a>
                    {{-- Triggers the hidden import modal via JS --}}
                    <button onclick="document.getElementById('importModal').classList.remove('hidden')" 
                            class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#4a342e] to-[#6b4f45] text-white px-5 py-3 rounded-xl font-bold hover:opacity-90 transition shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                        Importer CSV
                    </button>
                </div>
            </div>
        </div>

        {{-- Main Results Table --}}
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#4a342e] text-white">
                            <th class="px-6 py-4 font-bold uppercase text-sm">Rang</th>
                            <th class="px-6 py-4 font-bold uppercase text-sm">Équipe & Dossard</th>
                            <th class="px-6 py-4 font-bold uppercase text-sm text-center">Membres</th>
                            <th class="px-6 py-4 font-bold uppercase text-sm">Temps (sec)</th>
                            <th class="px-6 py-4 font-bold uppercase text-sm">Points</th>
                            <th class="px-6 py-4 font-bold uppercase text-sm text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($teams as $team)
                        <tr class="hover:bg-gray-50 transition">
                            {{-- Ranking Logic: Special styling for 1st place --}}
                            <td class="px-6 py-4">
                                @if($team->rank === 1)
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-yellow-400 text-white rounded-full font-bold shadow-sm">1</span>
                                @elseif($team->rank)
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-200 text-gray-700 rounded-full font-bold">{{ $team->rank }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $team->team_name }}</div>
                                <div class="text-xs text-gray-500">Dossard: {{ $team->team_bib_number ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{-- Toggle Button: Reveals the hidden participant row below --}}
                                <button onclick="toggleParticipants('{{ $team->team_id }}')" class="text-blue-600 hover:text-blue-800 flex items-center gap-1 mx-auto font-medium">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    {{ $team->participants->count() }} coureurs
                                </button>
                            </td>
                            <td class="px-6 py-4 font-mono text-gray-700">
                                {{ $team->team_total_time ?? '--' }}
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900">
                                {{ $team->team_total_point ?? '0' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                {{-- Edit Button: Opens the modal and populates it with current team data --}}
                                <button onclick="openEditModal('{{ $team->team_id }}', '{{ addslashes($team->team_name) }}', '{{ $team->team_total_time }}', '{{ $team->team_total_point }}')" 
                                        class="bg-gray-100 hover:bg-[#4a342e] hover:text-white text-gray-700 p-2 rounded-lg transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                </button>
                            </td>
                        </tr>
                        
                        {{-- Hidden Participant Row: Toggled by JS --}}
                        <tr id="participants-{{ $team->team_id }}" class="hidden bg-gray-50">
                            <td colspan="6" class="px-12 py-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($team->participants as $participant)
                                        <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm flex gap-3">
                                            <div class="p-2 bg-blue-50 rounded-full h-fit text-blue-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                            </div>
                                            <div>
                                                <div class="font-bold text-sm">{{ $participant->user_firstname }} {{ $participant->user_name }}</div>
                                                <div class="text-xs text-gray-500 space-y-1 mt-1">
                                                    <p class="flex items-center gap-1">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                                                        Âge : {{ \Carbon\Carbon::parse($participant->user_birth_date)->age }} ans
                                                    </p>
                                                    {{-- Conditional Status Badges (Licensed / Medical Cert / Missing) --}}
                                                    @if($participant->hasLicence())
                                                        <span class="text-green-600 font-semibold flex items-center gap-1">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                                            Licencié
                                                        </span>
                                                    @elseif($participant->user_medical_doc_path)
                                                        <span class="text-blue-600 font-semibold flex items-center gap-1">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                                                            PPS fourni
                                                        </span>
                                                    @else
                                                        <span class="text-red-500 font-semibold flex items-center gap-1">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                                                            Doc. Manquant
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500 italic">
                                Aucune équipe avec un dossard n'est disponible.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 
    EDIT MODAL 
    Overlay form for manually updating time and points for a specific team.
    Form action is updated via JS when opening.
--}}
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-8 shadow-2xl transform transition-all">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-[#4a342e]">Modifier les résultats</h2>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        
        <p class="text-gray-600 mb-6 font-medium">Équipe : <span id="modalTeamName" class="text-[#4a342e]"></span></p>

        <form id="editForm" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Temps total (secondes)</label>
                <input type="number" name="total_time" id="modalTime" 
                       class="w-full border-2 border-gray-100 rounded-xl px-4 py-3 focus:border-[#4a342e] focus:ring-0 transition outline-none" 
                       placeholder="Ex: 3600">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Points bonus/malus</label>
                <input type="number" name="total_point" id="modalPoints" 
                       class="w-full border-2 border-gray-100 rounded-xl px-4 py-3 focus:border-[#4a342e] focus:ring-0 transition outline-none" 
                       placeholder="Ex: 50">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-bold hover:bg-gray-200 transition">
                    Annuler
                </button>
                <button type="submit" class="flex-1 bg-[#4a342e] text-white px-6 py-3 rounded-xl font-bold hover:opacity-90 transition shadow-lg">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

{{-- 
    IMPORT MODAL 
    Overlay form for uploading a CSV file.
    Includes Drag & Drop functionality via JS.
--}}
<div id="importModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-8 shadow-2xl transform transition-all">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-[#4a342e] flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                Importer les résultats (CSV)
            </h2>
            <button onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        
        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6 rounded">
            <div class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600 mr-3 mt-0.5 flex-shrink-0"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                <div class="text-sm">
                    <p class="font-bold text-blue-900 mb-1">Format du fichier CSV :</p>
                    <ul class="list-disc list-inside text-blue-800 space-y-1">
                        <li><strong>Format :</strong> CLT;PUCE;EQUIPE;CATÉGORIE;TEMPS;PTS</li>
                        <li><strong>CLT</strong> : ID de l'équipe (obligatoire)</li>
                        <li><strong>TEMPS</strong> : Temps en secondes (3600) ou HH:MM:SS (01:00:00)</li>
                        <li><strong>PTS</strong> : Points bonus/malus</li>
                        <li>Séparateur : <strong>point-virgule (;) ou virgule (,)</strong> détecté automatiquement</li>
                        <li>Encodage : UTF-8 avec BOM (pour Excel)</li>
                    </ul>
                    <p class="mt-2 text-blue-700 italic">💡 Seuls CLT, TEMPS et PTS sont utilisés - les autres colonnes sont informatives</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('race.results.import-csv', $race->race_id) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-3">Sélectionner le fichier CSV</label>
                {{-- Drag and Drop Area --}}
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-[#4a342e] transition cursor-pointer" id="dropzone">
                    <input type="file" name="csv_file" id="csvFile" accept=".csv,.txt" class="hidden" required onchange="updateFileName(this)">
                    <label for="csvFile" class="cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto text-gray-400 mb-3"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                        <p class="text-gray-600 font-semibold mb-1">Cliquez pour sélectionner un fichier</p>
                        <p class="text-gray-400 text-sm">ou glissez-déposez votre fichier CSV ici</p>
                        {{-- File Name Display (Hidden until file selected) --}}
                        <p id="selectedFile" class="mt-3 text-[#4a342e] font-bold hidden"></p>
                    </label>
                </div>
            </div>

            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                <p class="text-sm text-yellow-800">
                    <strong>⚠️ Attention :</strong> L'import écrasera les résultats existants pour les dossards correspondants.
                </p>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="button" onclick="closeImportModal()" class="flex-1 bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-bold hover:bg-gray-200 transition">
                    Annuler
                </button>
                <button type="submit" class="flex-1 bg-gradient-to-r from-[#4a342e] to-[#6b4f45] text-white px-6 py-3 rounded-xl font-bold hover:opacity-90 transition shadow-lg">
                    Importer les résultats
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Toggle visibility of participant rows
function toggleParticipants(teamId) {
    const row = document.getElementById(`participants-${teamId}`);
    row.classList.toggle('hidden');
}

// Opens the Edit Modal and populates it with specific team data
function openEditModal(teamId, teamName, currentTime, currentPoints) {
    document.getElementById('modalTeamName').textContent = teamName;
    document.getElementById('modalTime').value = currentTime || '';
    document.getElementById('modalPoints').value = currentPoints || '';
    document.getElementById('editForm').action = `/race/team/${teamId}/results`; // Sets dynamic form action
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editModal').classList.add('flex');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.getElementById('editModal').classList.remove('flex');
}

function closeImportModal() {
    document.getElementById('importModal').classList.add('hidden');
    document.getElementById('csvFile').value = ''; // Reset input
    document.getElementById('selectedFile').classList.add('hidden');
}

// Updates UI when a file is selected
function updateFileName(input) {
    const fileNameDisplay = document.getElementById('selectedFile');
    if (input.files && input.files[0]) {
        fileNameDisplay.textContent = '📄 ' + input.files[0].name;
        fileNameDisplay.classList.remove('hidden');
    } else {
        fileNameDisplay.classList.add('hidden');
    }
}

// Close modals when clicking outside content area
window.onclick = function(event) {
    const editModal = document.getElementById('editModal');
    const importModal = document.getElementById('importModal');
    if (event.target == editModal) closeEditModal();
    if (event.target == importModal) closeImportModal();
}

// DRAG AND DROP Logic for CSV Import
const dropzone = document.getElementById('dropzone');
const fileInput = document.getElementById('csvFile');

// Prevent default browser behavior (opening file)
['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropzone.addEventListener(eventName, preventDefaults, false);
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

// Visual feedback on drag hover
['dragenter', 'dragover'].forEach(eventName => {
    dropzone.addEventListener(eventName, () => {
        dropzone.classList.add('border-[#4a342e]', 'bg-gray-50');
    });
});

// Remove visual feedback
['dragleave', 'drop'].forEach(eventName => {
    dropzone.addEventListener(eventName, () => {
        dropzone.classList.remove('border-[#4a342e]', 'bg-gray-50');
    });
});

// Handle the actual file drop
dropzone.addEventListener('drop', (e) => {
    const files = e.dataTransfer.files;
    fileInput.files = files; // Assign dropped files to input
    updateFileName(fileInput); // Trigger UI update
});
</script>
@endsection