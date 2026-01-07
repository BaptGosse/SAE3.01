window.loadMore = function(type) {
    const btn = document.getElementById('btn-' + type);
    const container = document.getElementById(type + '-container');
    const page = btn.getAttribute('data-page');
    const routeUrl = btn.getAttribute('data-url');
    const originalText = btn.innerText;
    
    // On définit l'image de secours ici (chemin vers le dossier public)
    const fallbackImage = '/images/default.jpg'; 

    btn.innerText = "Chargement...";
    btn.disabled = true;

    const currentParams = new URLSearchParams(window.location.search);
    currentParams.set('page_' + type, page);
    
    const url = routeUrl + "?" + currentParams.toString();

    fetch(url, { headers: { "X-Requested-With": "XMLHttpRequest" } })
        .then(res => res.json())
        .then(data => {
            data.data.forEach(item => {
                let html = '';

                if (type === 'raids') {
                    // Gestion du bouton Admin
                    let adminBtn = '';
                    if (item.is_admin) {
                        adminBtn = `
                        <a href="/raids/${item.id}/stats" 
                           class="block mt-2 text-center w-full bg-gray-900 text-white py-2 rounded hover:bg-gray-700 transition flex items-center justify-center gap-2 text-sm font-bold">
                            📊 Admin Stats
                        </a>`;
                    }

                    // HTML du RAID avec la correction sur l'image (onerror)
                    html = `
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition border border-gray-100">
                        <div class="h-40 bg-gray-200 w-full object-cover relative">
                            <img src="${item.image}" 
                                 alt="${item.name}" 
                                 class="w-full h-full object-cover"
                                 onerror="this.onerror=null; this.src='${fallbackImage}';">
                            <span class="absolute top-2 right-2 bg-white px-2 py-1 text-xs font-bold rounded text-green-800">
                                ${item.date}
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-bold text-lg text-gray-900 mb-2">${item.name}</h3>
                            <p class="text-gray-600 text-sm mb-4">📍 ${item.address}</p>
                            
                            <a href="/raid/${item.id}" class="block text-center w-full border border-green-600 text-green-600 py-2 rounded hover:bg-green-50 transition">
                                Voir le détail
                            </a>
                            ${adminBtn}
                        </div>
                    </div>`;
                } else {
                    // HTML des courses (si tu décides de les remettre un jour)
                    let btnHtml = item.auth 
                        ? `<button class="bg-black text-white px-4 py-2 rounded text-sm hover:bg-gray-800">S'inscrire</button>`
                        : `<span class="text-xs text-gray-400 italic">Connexion requise</span>`;

                    html = `
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:border-green-500 transition relative">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="text-xs font-bold text-orange-600 uppercase tracking-wide">${item.difficulty}</span>
                                <h3 class="font-bold text-xl mt-1">${item.name}</h3>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold text-gray-800">${item.time}</div>
                                <div class="text-xs text-gray-500">${item.date_day}</div>
                            </div>
                        </div>
                        <div class="mt-6 pt-4 border-t border-gray-100 flex justify-between items-center">
                            <span class="text-sm text-gray-600">${item.participants} pers/équipe</span>
                            ${btnHtml}
                        </div>
                    </div>`;
                }

                container.insertAdjacentHTML('beforeend', html);
            });

            if (data.hasMore) {
                btn.setAttribute('data-page', parseInt(page) + 1);
                btn.innerText = originalText;
                btn.disabled = false;
            } else {
                btn.remove();
            }
        })
        .catch(err => {
            console.error(err);
            btn.innerText = "Erreur !";
        });
};