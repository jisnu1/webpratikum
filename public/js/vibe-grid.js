let mediaList = [];
let activeGenre = 'all';
let searchQuery = '';

const searchInput = document.getElementById('vibe-search-input');
const auraButtons = document.querySelectorAll('.aura-btn');
const cardsContainer = document.getElementById('vibe-cards-container');
const loadingState = document.getElementById('vibe-loading-state');
const errorState = document.getElementById('vibe-error-state');
const errorMessageEl = document.getElementById('vibe-error-message');
const retryBtn = document.getElementById('vibe-btn-retry');
const simulateErrorBtn = document.getElementById('vibe-btn-simulate-error');
const countDisplay = document.getElementById('vibe-count-display');


async function fetchVibeData(forceError = false) {
  loadingState.classList.remove('hidden');
  errorState.classList.add('hidden');
  cardsContainer.classList.add('hidden');

  try {
    if (forceError) {
      throw new Error('Server tidak dapat dijangkau (Network Error).');
    }

    let rawItems = [];
    try {
      const controller = new AbortController();
      const timeoutId = setTimeout(() => controller.abort(), 2500);

      const res = await fetch('https://api.jikan.moe/v4/top/anime?limit=20', {
        signal: controller.signal
      });
      clearTimeout(timeoutId);

      if (res.ok) {
        const json = await res.json();
        if (json.data && Array.isArray(json.data)) {
          rawItems = json.data.map(item => ({
            id: item.mal_id,
            title: item.title,
            image: item.images?.jpg?.large_image_url || item.images?.jpg?.image_url,
            score: item.score ? item.score.toFixed(1) : '8.0',
            type: item.type || 'Anime',
            genres: (item.genres || []).map(g => g.name),
            synopsis: item.synopsis || 'Sinopsis belum tersedia.'
          }));
        }
      }
    } catch (e) {
      console.warn('server down, beralih ke server lain:', e);
    }

    if (rawItems.length === 0) {
      const res = await fetch('https://api.tvmaze.com/search/shows?q=anime');
      if (!res.ok) throw new Error(`HTTP Error status: ${res.status}`);
      const json = await res.json();

      rawItems = json.map(entry => {
        const s = entry.show || entry;
        return {
          id: s.id,
          title: s.name,
          image: s.image?.medium || s.image?.original || 'https://via.placeholder.com/300x420?text=FlipPlay',
          score: s.rating?.average ? s.rating.average.toFixed(1) : '7.8',
          type: s.type || 'Series',
          genres: s.genres || ['Anime'],
          synopsis: s.summary ? s.summary.replace(/<[^>]*>?/gm, '') : 'Sinopsis belum tersedia.'
        };
      });
    }

    mediaList = rawItems.map(item => {
      return {
        ...item,
        aura: assignAura(item)
      };
    });

    loadingState.classList.add('hidden');
    cardsContainer.classList.remove('hidden');
    renderCards();

  } catch (err) {
    loadingState.classList.add('hidden');
    cardsContainer.classList.add('hidden');
    errorMessageEl.textContent = err.message || 'Gagal memuat data dari derver.';
    errorState.classList.remove('hidden');
  }
}

function assignAura(item) {
  const text = (item.title + ' ' + (item.genres || []).join(' ') + ' ' + item.synopsis).toLowerCase();

  if (/action|fight|adventure|hero|battle|shounen/i.test(text)) {
    return 'High Energy';
  } else if (/drama|romance|sad|life|tear|love/i.test(text)) {
    return 'Melancholy';
  } else {
    return 'Binge Mode';
  }
}

function renderCards() {
  const filtered = mediaList.filter(item => {
    const matchTitle = item.title.toLowerCase().includes(searchQuery.toLowerCase());
    const matchAura = activeGenre === 'all' || item.aura === activeGenre;
    return matchTitle && matchAura;
  });

  if (countDisplay) {
    countDisplay.textContent = `Menampilkan ${filtered.length} dari ${mediaList.length} judul`;
  }

  if (filtered.length === 0) {
    cardsContainer.innerHTML = `
      <div class="col-span-full py-12 text-center text-gray-500">
        <p class="font-bold text-base text-gray-700">Tidak ada judul yang sesuai</p>
        <p class="text-xs text-gray-500 mt-1">Coba gunakan kata kunci lain atau pilih genre yang berbeda.</p>
      </div>
    `;
    return;
  }

  cardsContainer.innerHTML = filtered.map(item => {
    let auraColor = 'bg-purple-100 text-purple-700 border-purple-200';

    if (item.aura === 'High Energy') {
      auraColor = 'bg-amber-100 text-amber-800 border-amber-200';
    } else if (item.aura === 'Melancholy') {
      auraColor = 'bg-blue-100 text-blue-800 border-blue-200';
    }

    const shortSynopsis = item.synopsis.length > 85
      ? item.synopsis.slice(0, 85) + '...'
      : item.synopsis;

    return `
      <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
        <!-- Poster & Badges -->
        <div class="relative h-64 overflow-hidden bg-gray-100">
          <img 
            src="${item.image}" 
            alt="${item.title}" 
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
            loading="lazy"
            onerror="this.onerror=null;this.src='https://via.placeholder.com/300x420?text=FlipPlay';"
          />
          <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
          
          <div class="absolute top-3 left-3 bg-black/70 backdrop-blur-sm text-yellow-400 text-xs font-bold px-2.5 py-1 rounded-lg">
            ★ ${item.score}
          </div>

          <div class="absolute top-3 right-3 bg-primary text-white text-[10px] font-bold px-2 py-0.5 rounded-md uppercase">
            ${item.type}
          </div>

          <div class="absolute bottom-3 left-3 right-3">
            <span class="inline-flex items-center text-[11px] font-bold px-2.5 py-0.5 rounded-full border ${auraColor}">
              ${item.aura}
            </span>
          </div>
        </div>

        <!-- Content Details -->
        <div class="p-4 flex-1 flex flex-col justify-between">
          <div>
            <h3 class="font-extrabold text-base text-gray-900 leading-snug mb-1 group-hover:text-primary transition-colors line-clamp-1">
              ${item.title}
            </h3>
            <p class="text-[11px] text-gray-400 font-semibold mb-2">
              ${item.genres.slice(0, 2).join(' • ') || 'Anime'}
            </p>
            <p class="text-xs text-gray-600 leading-relaxed mb-4">
              ${shortSynopsis}
            </p>
          </div>

          <button 
            type="button" 
            onclick="alert('Memutar judul: ${item.title.replace(/'/g, "\\'")}')"
            class="w-full bg-primary hover:bg-blue-600 text-white text-xs font-bold py-2 rounded-xl transition-colors cursor-pointer"
          >
            Tonton Sekarang ▶
          </button>
        </div>
      </div>
    `;
  }).join('');
}

document.addEventListener('DOMContentLoaded', () => {
  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      searchQuery = e.target.value.trim();
      renderCards();
    });
  }

  
  auraButtons.forEach(button => {
    button.addEventListener('click', () => {
      auraButtons.forEach(btn => {
        btn.classList.remove('bg-primary', 'text-white');
        btn.classList.add('bg-white', 'text-gray-700');
      });
      button.classList.remove('bg-white', 'text-gray-700');
      button.classList.add('bg-primary', 'text-white');

      activeGenre = button.getAttribute('data-aura');
      renderCards();
    });
  });

  if (retryBtn) {
    retryBtn.addEventListener('click', () => {
      fetchVibeData(false);
    });
  }

  if (simulateErrorBtn) {
    simulateErrorBtn.addEventListener('click', () => {
      fetchVibeData(true);
    });
  }

  fetchVibeData(false);
});
