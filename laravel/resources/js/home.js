/**
 * Global function to load more items via AJAX.
 * @param {string} type - The context type (e.g., 'raids' or 'races').
 */
window.loadMore = function(type) {
    // DOM Elements selection
    const btn = document.getElementById('btn-' + type);
    const container = document.getElementById(type + '-container');
    
    // Retrieve data attributes set in the Blade template
    const page = btn.getAttribute('data-page');
    const routeUrl = btn.getAttribute('data-url');
    const originalText = btn.innerText;
    
    // Define fallback image path (must exist in public folder)
    const fallbackImage = '/images/default.jpg'; 

    // UI Feedback: Set button to loading state
    btn.innerText = "Chargement...";
    btn.disabled = true;

    // URL Construction: Append the specific page number query param
    const currentParams = new URLSearchParams(window.location.search);
    currentParams.set('page_' + type, page);
    
    const url = routeUrl + "?" + currentParams.toString();

    // AJAX Request
    // Headers are crucial for Laravel to detect $request->ajax()
    fetch(url, { headers: { "X-Requested-With": "XMLHttpRequest" } })
        .then(res => res.json())
        .then(data => {
            // Iterate through received data items
            data.data.forEach(item => {
                let html = '';

                if (type === 'raids') {
                    // --- RAID CARD GENERATION ---

                    // Conditional Admin Button Logic
                    let adminBtn = '';
                    if (item.is_admin) {
                        adminBtn = `
                        <a href="/raids/${item.id}/stats" 
                           class="block mt-2 text-center w-full bg-gray-900 text-white py-2 rounded hover:bg-gray-700 transition flex items-center justify-center gap-2 text-sm font-bold">
                            📊 Admin Stats
                        </a>`;
                    }

                    // Build HTML string for Raid Card
                    // Note: 'onerror' handles broken image links inline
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
                    // --- RACE CARD GENERATION (Fallback/Future use) ---
                    
                    // Auth check for button display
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

                // Efficiently append new HTML to the container
                container.insertAdjacentHTML('beforeend', html);
            });

            // Pagination Logic: Update button or remove it
            if (data.hasMore) {
                // Prepare for next page
                btn.setAttribute('data-page', parseInt(page) + 1);
                btn.innerText = originalText;
                btn.disabled = false;
            } else {
                // No more data, remove the button
                btn.remove();
            }
        })
        .catch(err => {
            console.error('LoadMore Error:', err);
            btn.innerText = "Erreur !";
        });
};