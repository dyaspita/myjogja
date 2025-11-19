<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kuliner Jogja</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    .card-hover { transition: all 0.3s ease; }
    .card-hover:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 28px rgba(0,0,0,0.08);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(8px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .fade-in { animation: fadeIn 0.45s ease-out forwards; }

    /* Loading spinner */
    .loading {
      display:inline-block;
      width:18px;height:18px;border:3px solid rgba(255,255,255,.3);
      border-radius:50%;border-top-color:#fff;animation:spin 1s linear infinite;
    }
    @keyframes spin { to { transform:rotate(360deg); } }
    .no-results { padding:40px; text-align:center; color:#6b7280; }
  </style>
</head>
<body class="bg-white text-gray-800">

  
<section 
  class="relative text-white py-16 md:py-24 overflow-hidden bg-cover bg-center bg-no-repeat"
  style="background-image: url('../gambar/bg_kuliner.jpg');"
>
  <div class="absolute inset-0 bg-black opacity-40"></div>
  <div class="absolute top-0 right-0 w-64 h-64 bg-white rounded-full -translate-y-32 translate-x-32 opacity-10"></div>
  <div class="absolute bottom-0 left-0 w-48 h-48 bg-white rounded-full translate-y-24 -translate-x-24 opacity-10"></div>
  <div class="max-w-6xl mx-auto px-4 relative z-10">
    <div class="text-center">
      <h1 class="text-4xl md:text-5xl font-bold mb-4">Kuliner Jogja</h1>
      <p class="text-lg text-blue-100 max-w-2xl mx-auto">
        Jelajahi kuliner khas Yogyakarta: gudeg, kopi, soto, angkringan, dan banyak lagi.
      </p>
    </div>
  </div>
</section>


  <div class="max-w-6xl mx-auto px-4 -mt-10 relative z-20">
    <div class="w-full bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
      <div class="flex flex-col md:flex-row md:items-center md:space-x-4 space-y-4 md:space-y-0">

        <div class="flex-1 relative">
          <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
          <input id="searchInput" type="text" placeholder="Cari Kuliner yang Anda Inginkan!"
            class="w-full border border-gray-300 rounded-full py-3 px-6 pl-12 focus:ring-2 focus:ring-blue-400 transition-all duration-200" />
        </div>

        <div class="w-60">
          <p class="text-sm mb-1 font-semibold text-gray-600">Kategori</p>
          <select id="categoryFilter" class="w-full border border-gray-300 rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-400">
            <option value="all">Semua Kategori</option>
            <option value="tradisional">Tradisional</option>
            <option value="minuman">Minuman</option>
            <option value="mie">Mie</option>
            <option value="soto">Soto</option>
            <option value="angkringan">Angkringan</option>
          </select>
        </div>

        <div class="w-60">
          <p class="text-sm mb-1 font-semibold text-gray-600">Kabupaten / Kota</p>
          <select id="locationFilter" class="w-full border border-gray-300 rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-400">
            <option value="all">Semua Kabupaten</option>
            <option value="yogyakarta">Kota Yogyakarta</option>
            <option value="sleman">Sleman</option>
            <option value="bantul">Bantul</option>
            <option value="gunungkidul">Gunung Kidul</option>
            <option value="kulonprogo">Kulon Progo</option>
          </select>
        </div>

        <button id="searchButton" class="bg-blue-600 text-white px-6 h-12 rounded-lg hover:bg-blue-700 flex items-center justify-center shadow-md hover:shadow-lg transform hover:-translate-y-1 transition-all duration-300">
          <span id="buttonText">Cari</span>
          <div id="loadingSpinner" class="loading ml-2 hidden"></div>
        </button>
      </div>

      <div id="filterTags" class="flex flex-wrap gap-2 mt-4 hidden"></div>
    </div>
    <div class="mb-6">
      <h3 class="text-lg font-semibold text-gray-700 mb-3">Filter Cepat:</h3>
      <div class="flex flex-wrap gap-2">
        <button class="quick-filter bg-blue-100 text-blue-700 px-4 py-2 rounded-full" data-category="all">Semua</button>
        <button class="quick-filter bg-gray-100 text-gray-700 px-4 py-2 rounded-full" data-category="tradisional"><i class="fas fa-utensils mr-2"></i>Tradisional</button>
        <button class="quick-filter bg-gray-100 text-gray-700 px-4 py-2 rounded-full" data-category="minuman"><i class="fas fa-coffee mr-2"></i>Minuman</button>
        <button class="quick-filter bg-gray-100 text-gray-700 px-4 py-2 rounded-full" data-category="mie"><i class="fas fa-bowl-food mr-2"></i>Mie</button>
        <button class="quick-filter bg-gray-100 text-gray-700 px-4 py-2 rounded-full" data-category="soto"><i class="fas fa-bowl-soup mr-2"></i>Soto</button>
        <button class="quick-filter bg-gray-100 text-gray-700 px-4 py-2 rounded-full" data-category="angkringan"><i class="fas fa-fire-flame-curved mr-2"></i>Angkringan</button>
      </div>
    </div>
    <div class="text-center mt-8 mb-6">
      <h2 class="text-3xl font-bold">Rekomendasi Kuliner Populer</h2>
      <p class="mt-2 text-gray-600">Cicipi cita rasa terbaik dari Jogja.</p>
    </div>

    <div class="p-6 rounded-2xl mb-12 bg-white shadow-sm fade-in">

      <div id="kulinerContainer" class="grid gap-8 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
        <div class="kuliner-card bg-white rounded-xl shadow-md border overflow-hidden card-hover" data-category="tradisional" data-location="yogyakarta" data-title="Gudeg Yu Djum">
          <div class="relative overflow-hidden">
            <img src="../gambar/gudeg.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105" />
            <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded-full">
              <i class="fas fa-utensils mr-1"></i> Tradisional
            </div>
          </div>
          <div class="p-4">
            <h3 class="font-bold text-lg mb-2">Gudeg Yu Djum</h3>
            <p class="text-gray-600 text-sm mb-3">Gudeg manis khas Jogja yang legendaris dengan nangka muda dimasak dengan santan.</p>
            <div class="flex justify-between items-center">
              <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i></a>
              <span class="text-xs text-gray-500"><i class="fas fa-clock mr-1"></i> 10.00-20.00</span>
            </div>
          </div>
        </div>

        <div class="kuliner-card bg-white rounded-xl shadow-md border overflow-hidden card-hover" data-category="minuman" data-location="sleman" data-title="Kopi Klotok">
          <div class="relative overflow-hidden">
            <img src="../gambar/kopi.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105" />
            <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded-full">
              <i class="fas fa-coffee mr-1"></i> Minuman
            </div>
          </div>
          <div class="p-4">
            <h3 class="font-bold text-lg mb-2">Kopi Klotok</h3>
            <p class="text-gray-600 text-sm mb-3">Kopi khas dengan suasana pedesaan yang menenangkan dan cita rasa autentik.</p>
            <div class="flex justify-between items-center">
              <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i></a>
              <span class="text-xs text-gray-500"><i class="fas fa-clock mr-1"></i> 07.00-22.00</span>
            </div>
          </div>
        </div>


        <div class="kuliner-card bg-white rounded-xl shadow-md border overflow-hidden card-hover" data-category="mie" data-location="yogyakarta" data-title="Bakmi Jawa Mbah Gito">
          <div class="relative overflow-hidden">
            <img src="../gambar/bakmi.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105" />
            <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded-full">
              <i class="fas fa-utensils mr-1"></i> Mie
            </div>
          </div>
          <div class="p-4">
            <h3 class="font-bold text-lg mb-2">Bakmi Jawa Mbah Gito</h3>
            <p class="text-gray-600 text-sm mb-3">Bakmi khas Jawa dengan cita rasa autentik dan bumbu rahasia turun temurun.</p>
            <div class="flex justify-between items-center">
              <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i></a>
              <span class="text-xs text-gray-500"><i class="fas fa-clock mr-1"></i> 08.00-21.00</span>
            </div>
          </div>
        </div>

        <div class="kuliner-card bg-white rounded-xl shadow-md border overflow-hidden card-hover" data-category="soto" data-location="yogyakarta" data-title="Soto Kadipiro">
          <div class="relative overflow-hidden">
            <img src="../gambar/soto.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105" />
            <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded-full">
              <i class="fas fa-utensils mr-1"></i> Soto
            </div>
          </div>
          <div class="p-4">
            <h3 class="font-bold text-lg mb-2">Soto Kadipiro</h3>
            <p class="text-gray-600 text-sm mb-3">Soto legendaris khas Yogyakarta dengan kuah bening dan cita rasa yang khas.</p>
            <div class="flex justify-between items-center">
              <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i></a>
              <span class="text-xs text-gray-500"><i class="fas fa-clock mr-1"></i> 06.00-14.00</span>
            </div>
          </div>
        </div>
      </div>

      <div class="text-center mt-8">
        <button id="loadMoreKuliner" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 shadow-md hover:shadow-lg transform hover:-translate-y-1 transition-all duration-300">Muat Lebih Banyak Kuliner</button>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function(){
      const searchInput = document.getElementById('searchInput');
      const categoryFilter = document.getElementById('categoryFilter');
      const locationFilter = document.getElementById('locationFilter');
      const searchButton = document.getElementById('searchButton');
      const buttonText = document.getElementById('buttonText');
      const loadingSpinner = document.getElementById('loadingSpinner');
      const filterTags = document.getElementById('filterTags');
      const kulinerContainer = document.getElementById('kulinerContainer');
      const quickFilters = document.querySelectorAll('.quick-filter');
      const loadMoreButton = document.getElementById('loadMoreKuliner');

      const moreKuliner = [
        {
          title: "Angkringan Lik Man",
          category: "angkringan",
          location: "yogyakarta",
          hours: "18.00-24.00",
          image: "../gambar/angkringan.jpg",
          description: "Angkringan ikonik dengan kopi joss yang terkenal dan berbagai jajanan murah."
        },
        {
          title: "Bakpia Pathok 25",
          category: "tradisional",
          location: "yogyakarta",
          hours: "08.00-20.00",
          image: "../gambar/bakpia.jpg",
          description: "Bakpia khas Jogja yang manis dan populer sebagai oleh-oleh."
        },
        {
          title: "Sate Klatak Pak Pong",
          category: "tradisional",
          location: "sleman",
          hours: "17.00-23.00",
          image: "../gambar/sateklatak.jpg",
          description: "Sate kambing khas dengan tusukan jeruji grill yang unik dan rasa gurih."
        },
        {
          title: "Gudeg Pawon",
          category: "tradisional",
          location: "yogyakarta",
          hours: "00.00-06.00",
          image: "../gambar/gudegpawon.jpg",
          description: "Gudeg malam legendaris yang disajikan langsung dari pawon."
        },
        {
          title: "Wedang Ronde Mbah Payem",
          category: "minuman",
          location: "bantul",
          hours: "18.00-22.00",
          image: "../gambar/wedang.jpg",
          description: "Minuman hangat populer untuk menghangatkan badan di malam hari."
        },
        {
          title: "Mie Lethek Pak Djoyo",
          category: "mie",
          location: "sleman",
          hours: "10.00-20.00",
          image: "../gambar/mielethek.jpg",
          description: "Mie khas dengan tekstur unik dan cita rasa lokal."
        }
      ];

      function getAllCards() {
        return Array.from(kulinerContainer.querySelectorAll('.kuliner-card'));
      }
      function attachCardListeners() {
        getAllCards().forEach(card => {
          if (!card.dataset.listenerAttached) {
            card.addEventListener('click', function(){
              this.classList.toggle('ring-2');
              this.classList.toggle('ring-blue-500');
            });
            card.dataset.listenerAttached = 'true';
          }
        });
      }

      function showNoResults() {
        hideNoResults();
        const el = document.createElement('div');
        el.className = 'no-results col-span-full';
        el.id = 'noResultsBox';
        el.innerHTML = `
          <i class="fas fa-search text-5xl text-gray-300 mb-4"></i>
          <h3 class="text-xl font-semibold text-gray-600 mt-4">Tidak ada kuliner yang ditemukan</h3>
          <p class="text-gray-500 mt-2">Coba ubah kata kunci atau filter pencarian Anda</p>
        `;
        kulinerContainer.appendChild(el);
      }

      function hideNoResults() {
        const prev = document.getElementById('noResultsBox');
        if (prev) prev.remove();
      }

      function updateFilterTags(searchTerm, category, location) {
        filterTags.innerHTML = '';
        const anyActive = searchTerm || category !== 'all' || location !== 'all';

        if (!anyActive) {
          filterTags.classList.add('hidden');
          return;
        }
        filterTags.classList.remove('hidden');

        if (searchTerm) {
          const tag = document.createElement('div');
          tag.className = 'bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm flex items-center';
          const span = document.createElement('span'); span.textContent = `Pencarian: "${searchTerm}"`;
          const btn = document.createElement('button'); btn.className = 'ml-2 text-blue-500'; btn.type='button';
          btn.innerHTML = '<i class="fas fa-times"></i>'; btn.addEventListener('click', clearSearch);
          tag.appendChild(span); tag.appendChild(btn);
          filterTags.appendChild(tag);
        }

        if (category !== 'all') {
          const tag = document.createElement('div');
          tag.className = 'bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm flex items-center';
          const span = document.createElement('span'); span.textContent = `Kategori: ${categoryFilter.options[categoryFilter.selectedIndex].text}`;
          const btn = document.createElement('button'); btn.className = 'ml-2 text-green-500'; btn.type='button';
          btn.innerHTML = '<i class="fas fa-times"></i>'; btn.addEventListener('click', clearCategory);
          tag.appendChild(span); tag.appendChild(btn);
          filterTags.appendChild(tag);
        }

        if (location !== 'all') {
          const tag = document.createElement('div');
          tag.className = 'bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm flex items-center';
          const span = document.createElement('span'); span.textContent = `Lokasi: ${locationFilter.options[locationFilter.selectedIndex].text}`;
          const btn = document.createElement('button'); btn.className = 'ml-2 text-purple-600'; btn.type='button';
          btn.innerHTML = '<i class="fas fa-times"></i>'; btn.addEventListener('click', clearLocation);
          tag.appendChild(span); tag.appendChild(btn);
          filterTags.appendChild(tag);
        }

        const clearAll = document.createElement('button');
        clearAll.className = 'text-gray-500 text-sm hover:text-gray-700 ml-2';
        clearAll.type = 'button'; clearAll.textContent = 'Hapus Semua Filter';
        clearAll.addEventListener('click', clearAllFilters);
        filterTags.appendChild(clearAll);
      }


      async function filterKuliner() {
        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedCategory = categoryFilter.value;
        const selectedLocation = locationFilter.value;
        buttonText.textContent = 'Mencari...';
        loadingSpinner.classList.remove('hidden');

        await new Promise(r => setTimeout(r, 250));

        let visibleCount = 0;
        const cards = getAllCards();

        cards.forEach(card => {
          const title = (card.getAttribute('data-title') || '').toLowerCase();
          const category = (card.getAttribute('data-category') || '').toLowerCase();
          const location = (card.getAttribute('data-location') || '').toLowerCase();

          const matchesSearch = !searchTerm || title.includes(searchTerm);
          const matchesCategory = selectedCategory === 'all' || category === selectedCategory;
          const matchesLocation = selectedLocation === 'all' || location === selectedLocation;

          if (matchesSearch && matchesCategory && matchesLocation) {
            card.style.display = 'block';
            card.classList.add('fade-in');
            visibleCount++;
          } else {
            card.style.display = 'none';
          }
        });

        updateFilterTags(searchTerm, selectedCategory, selectedLocation);

        buttonText.textContent = 'Cari';
        loadingSpinner.classList.add('hidden');

        if (visibleCount === 0) showNoResults();
        else hideNoResults();
      }

      function clearAllFilters() {
        searchInput.value = '';
        categoryFilter.value = 'all';
        locationFilter.value = 'all';
        filterKuliner();
      }
      function clearSearch() { searchInput.value = ''; filterKuliner(); }
      function clearCategory() { categoryFilter.value = 'all'; filterKuliner(); }
      function clearLocation() { locationFilter.value = 'all'; filterKuliner(); }

      function loadMore() {
        loadMoreButton.innerHTML = '<div class="loading"></div> Memuat...';
        loadMoreButton.disabled = true;

        setTimeout(() => {
          moreKuliner.forEach(k => {

            const badgeColor = '#2563eb'; 

            const iconClass = k.category === 'minuman' ? 'fas fa-coffee' : 'fas fa-utensils';

            const card = document.createElement('div');
            card.className = 'kuliner-card bg-white rounded-xl shadow-md border overflow-hidden card-hover fade-in';
            card.setAttribute('data-category', k.category);
            card.setAttribute('data-location', k.location);
            card.setAttribute('data-title', k.title);

            card.innerHTML = `
              <div class="relative overflow-hidden">
                <img src="${k.image}" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105" />
                <div class="absolute top-4 right-4 text-white text-xs font-bold px-2 py-1 rounded-full" style="background:${badgeColor};">
                  <i class="${iconClass} mr-1"></i> ${k.category.charAt(0).toUpperCase() + k.category.slice(1)}
                </div>
              </div>
              <div class="p-4">
                <h3 class="font-bold text-lg mb-2">${k.title}</h3>
                <p class="text-gray-600 text-sm mb-3">${k.description}</p>
                <div class="flex justify-between items-center">
                  <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i></a>
                  <span class="text-xs text-gray-500"><i class="fas fa-clock mr-1"></i> ${k.hours}</span>
                </div>
              </div>
            `;
            kulinerContainer.appendChild(card);
          });
          attachCardListeners();
          filterKuliner();
          loadMoreButton.style.display = 'none';
        }, 700);
      }
      searchButton.addEventListener('click', filterKuliner);
      searchInput.addEventListener('keyup', function(e){ if (e.key === 'Enter') filterKuliner(); });
      categoryFilter.addEventListener('change', filterKuliner);
      locationFilter.addEventListener('change', filterKuliner);
      loadMoreButton.addEventListener('click', loadMore);

      quickFilters.forEach(btn => {
        btn.addEventListener('click', function(){
          quickFilters.forEach(b => { b.classList.remove('bg-blue-100','text-blue-700'); b.classList.add('bg-gray-100','text-gray-700'); });
          this.classList.remove('bg-gray-100','text-gray-700');
          this.classList.add('bg-blue-100','text-blue-700');
          categoryFilter.value = this.dataset.category;
          filterKuliner();
        });
      });
      attachCardListeners();
      filterKuliner();
    });
  </script>

<?php include 'footer.php'; ?>
</html>