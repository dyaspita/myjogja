<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wisata Jogja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .filter-item {
            transition: all 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.45s ease-out forwards;
        }
        .loading {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .no-results {
            padding: 48px 24px;
            text-align: center;
            color: #6b7280; 
        }
    </style>
</head>

<body class="bg-white text-gray-800">
<section 
    class="relative text-white py-16 md:py-24 overflow-hidden bg-cover bg-center bg-no-repeat"
    style="background-image: url('../gambar/bg_wisata.jpg');">
    <div class="absolute inset-0 bg-black bg-opacity-40"></div>
    <div class="absolute top-0 right-0 w-64 h-64 bg-white rounded-full -translate-y-32 translate-x-32 opacity-10"></div>
    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white rounded-full translate-y-24 -translate-x-24 opacity-10"></div>
    <div class="max-w-6xl mx-auto px-4 relative z-10">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-lg">
                Temukan Keindahan Wisata Jogja
            </h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto drop-shadow-md">
                Jelajahi destinasi wisata menakjubkan dari budaya, alam, hingga kuliner khas Yogyakarta
            </p>
        </div>
    </div>
</section>

    <div class="max-w-6xl mx-auto px-4 -mt-10 relative z-20">
        <div class="w-full bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
            <div class="flex flex-col md:flex-row md:items-center md:space-x-4 space-y-5 md:space-y-0">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-4 top-3.5 text-gray-500"></i>
                    <input type="text" id="searchInput"
                           placeholder="Cari Wisata Yang Anda Inginkan!"
                           class="w-full border border-gray-300 rounded-full py-3 px-6 pl-12 focus:ring-2 focus:ring-blue-400 focus:border-transparent transition-all duration-300">
                </div>
                <div class="flex-1">
                    <p class="text-sm mb-1 font-semibold text-gray-600">Pilih Kategori</p>
                    <select id="categoryFilter" class="border border-gray-300 rounded-lg py-3 px-4 w-full focus:ring-2 focus:ring-blue-400 focus:border-transparent">
                        <option value="all">Semua Kategori</option>
                        <option value="budaya">Wisata Budaya</option>
                        <option value="alam">Wisata Alam</option>
                        <option value="keluarga">Wisata Keluarga</option>
                        <option value="sejarah">Wisata Sejarah</option>
                    </select>
                </div>
                <div class="flex-1">
                    <p class="text-sm mb-1 font-semibold text-gray-600">Pilih Kabupaten</p>
                    <select id="locationFilter" class="border border-gray-300 rounded-lg py-3 px-4 w-full focus:ring-2 focus:ring-blue-400 focus:border-transparent">
                        <option value="all">Semua Kabupaten</option>
                        <option value="yogyakarta">Kota Yogyakarta</option>
                        <option value="sleman">Sleman</option>
                        <option value="bantul">Bantul</option>
                        <option value="gunungkidul">Gunung Kidul</option>
                        <option value="kulonprogo">Kulon Progo</option>
                    </select>
                </div>
                <button id="searchButton" class="bg-blue-600 text-white px-6 h-[48px] rounded-lg hover:bg-blue-700 transition md:mt-7 flex items-center justify-center shadow-md hover:shadow-lg transform hover:-translate-y-1 transition-all duration-300">
                    <span id="buttonText">Cari Wisata</span>
                    <div id="loadingSpinner" class="loading ml-2 hidden"></div>
                </button>

            </div>
            
            <div id="filterTags" class="flex flex-wrap gap-2 mt-4 hidden">
            </div>
        </div>
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Filter Cepat:</h3>
            <div class="flex flex-wrap gap-2">
                <button class="filter-item bg-blue-100 text-blue-700 px-4 py-2 rounded-full hover:bg-blue-200 transition-all duration-300" data-category="all">
                    Semua Wisata
                </button>
                <button class="filter-item bg-gray-100 text-gray-700 px-4 py-2 rounded-full hover:bg-gray-200 transition-all duration-300" data-category="budaya">
                    <i class="fas fa-landmark mr-2"></i>Budaya
                </button>
                <button class="filter-item bg-gray-100 text-gray-700 px-4 py-2 rounded-full hover:bg-gray-200 transition-all duration-300" data-category="alam">
                    <i class="fas fa-mountain mr-2"></i>Alam
                </button>
                <button class="filter-item bg-gray-100 text-gray-700 px-4 py-2 rounded-full hover:bg-gray-200 transition-all duration-300" data-category="keluarga">
                    <i class="fas fa-users mr-2"></i>Keluarga
                </button>
                <button class="filter-item bg-gray-100 text-gray-700 px-4 py-2 rounded-full hover:bg-gray-200 transition-all duration-300" data-category="sejarah">
                    <i class="fas fa-monument mr-2"></i>Sejarah
                </button>
            </div>
        </div>

        <div class="text-center mt-14 mb-6">
            <h2 class="text-3xl font-bold">Rekomendasi Wisata Populer</h2>
            <p class="mt-2 text-gray-600">Jelajahi keindahan Yogyakarta!</p>
        </div>

        <div class="p-6 rounded-2xl mb-12 fade-in"
             style="background: linear-gradient(to bottom, #ffffff, #e5f0ff);">
            <div id="wisataContainer" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="wisata-card bg-white shadow-md border rounded-xl p-4 flex space-x-4 card-hover" data-category="budaya" data-location="sleman" data-title="Candi Prambanan">
                    <div class="relative">
                        <img src="../gambar/prambanan.jpg" class="w-32 h-24 rounded-lg object-cover shadow">
                        <span class="absolute top-2 left-2 bg-blue-600 text-white text-xs px-2 py-1 rounded-full">Budaya</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <h3 class="font-bold text-lg">Candi Prambanan</h3>
                            <span class="text-yellow-500 text-sm">
                                <i class="fas fa-star"></i> 4.8
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">
                            Candi Prambanan dibangun abad ke-9 dan menjadi ikon wisata budaya Jogja.
                        </p>
                        <div class="flex justify-between items-center mt-2">
                            <a href="#" class="text-blue-600 text-sm font-semibold hover:text-blue-800 transition-colors">Selengkapnya...</a>
                            <span class="text-xs text-gray-500 flex items-center">
                                <i class="fas fa-map-marker-alt mr-1"></i> Sleman
                            </span>
                        </div>
                    </div>
                </div>


                <div class="wisata-card bg-white shadow-md border rounded-xl p-4 flex space-x-4 card-hover" data-category="budaya" data-location="yogyakarta" data-title="Malioboro">
                    <div class="relative">
                        <img src="../gambar/malioboro.jpg" class="w-32 h-24 rounded-lg object-cover shadow">
                        <span class="absolute top-2 left-2 bg-blue-600 text-white text-xs px-2 py-1 rounded-full">Budaya</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <h3 class="font-bold text-lg">Malioboro</h3>
                            <span class="text-yellow-500 text-sm">
                                <i class="fas fa-star"></i> 4.7
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">
                            Malioboro adalah pusat belanja dan kuliner yang sangat populer di Jogja.
                        </p>
                        <div class="flex justify-between items-center mt-2">
                            <a href="#" class="text-blue-600 text-sm font-semibold hover:text-blue-800 transition-colors">Selengkapnya...</a>
                            <span class="text-xs text-gray-500 flex items-center">
                                <i class="fas fa-map-marker-alt mr-1"></i> Yogyakarta
                            </span>
                        </div>
                    </div>
                </div>


                <div class="wisata-card bg-white shadow-md border rounded-xl p-4 flex space-x-4 card-hover" data-category="sejarah" data-location="yogyakarta" data-title="Tugu Jogja">
                    <div class="relative">
                        <img src="../gambar/tugu.jpg" class="w-32 h-24 rounded-lg object-cover shadow">
                        <span class="absolute top-2 left-2 bg-amber-600 text-white text-xs px-2 py-1 rounded-full">Sejarah</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <h3 class="font-bold text-lg">Tugu Jogja</h3>
                            <span class="text-yellow-500 text-sm">
                                <i class="fas fa-star"></i> 4.6
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">
                            Ikon penting kota Jogja yang sarat makna sejarah dan filosofi budaya.
                        </p>
                        <div class="flex justify-between items-center mt-2">
                            <a href="#" class="text-blue-600 text-sm font-semibold hover:text-blue-800 transition-colors">Selengkapnya...</a>
                            <span class="text-xs text-gray-500 flex items-center">
                                <i class="fas fa-map-marker-alt mr-1"></i> Yogyakarta
                            </span>
                        </div>
                    </div>
                </div>


                <div class="wisata-card bg-white shadow-md border rounded-xl p-4 flex space-x-4 card-hover" data-category="keluarga" data-location="gunungkidul" data-title="HeHa Sky View">
                    <div class="relative">
                        <img src="../gambar/heha.jpg" class="w-32 h-24 rounded-lg object-cover shadow">
                        <span class="absolute top-2 left-2 bg-green-600 text-white text-xs px-2 py-1 rounded-full">Keluarga</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <h3 class="font-bold text-lg">HeHa Sky View</h3>
                            <span class="text-yellow-500 text-sm">
                                <i class="fas fa-star"></i> 4.5
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">
                            Spot populer dengan panorama kota Jogja dari ketinggian yang indah.
                        </p>
                        <div class="flex justify-between items-center mt-2">
                            <a href="#" class="text-blue-600 text-sm font-semibold hover:text-blue-800 transition-colors">Selengkapnya...</a>
                            <span class="text-xs text-gray-500 flex items-center">
                                <i class="fas fa-map-marker-alt mr-1"></i> Gunung Kidul
                            </span>
                        </div>
                    </div>
                </div>


                <div class="wisata-card bg-white shadow-md border rounded-xl p-4 flex space-x-4 card-hover" data-category="alam" data-location="bantul" data-title="Pantai Parangtritis">
                    <div class="relative">
                        <img src="../gambar/pantai.jpg" class="w-32 h-24 rounded-lg object-cover shadow">
                        <span class="absolute top-2 left-2 bg-emerald-600 text-white text-xs px-2 py-1 rounded-full">Alam</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <h3 class="font-bold text-lg">Pantai Parangtritis</h3>
                            <span class="text-yellow-500 text-sm">
                                <i class="fas fa-star"></i> 4.6
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">
                            Pantai legendaris dengan ombak besar dan pemandangan sunset yang menakjubkan.
                        </p>
                        <div class="flex justify-between items-center mt-2">
                            <a href="#" class="text-blue-600 text-sm font-semibold hover:text-blue-800 transition-colors">Selengkapnya...</a>
                            <span class="text-xs text-gray-500 flex items-center">
                                <i class="fas fa-map-marker-alt mr-1"></i> Bantul
                            </span>
                        </div>
                    </div>
                </div>


                <div class="wisata-card bg-white shadow-md border rounded-xl p-4 flex space-x-4 card-hover" data-category="alam" data-location="gunungkidul" data-title="Goa Pindul">
                    <div class="relative">
                        <img src="../gambar/goapindul.jpg" class="w-32 h-24 rounded-lg object-cover shadow">
                        <span class="absolute top-2 left-2 bg-emerald-600 text-white text-xs px-2 py-1 rounded-full">Alam</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <h3 class="font-bold text-lg">Goa Pindul</h3>
                            <span class="text-yellow-500 text-sm">
                                <i class="fas fa-star"></i> 4.7
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">
                            Petualangan cave tubing di sungai bawah tanah yang menantang dan menyenangkan.
                        </p>
                        <div class="flex justify-between items-center mt-2">
                            <a href="#" class="text-blue-600 text-sm font-semibold hover:text-blue-800 transition-colors">Selengkapnya...</a>
                            <span class="text-xs text-gray-500 flex items-center">
                                <i class="fas fa-map-marker-alt mr-1"></i> Gunung Kidul
                            </span>
                        </div>
                    </div>
                </div>

            </div>
            
            <div class="text-center mt-8">
                <button id="loadMore" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1">
                    Muat Lebih Banyak Wisata
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');
            const locationFilter = document.getElementById('locationFilter');
            const searchButton = document.getElementById('searchButton');
            const buttonText = document.getElementById('buttonText');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const filterTags = document.getElementById('filterTags');
            const wisataContainer = document.getElementById('wisataContainer');
            const quickFilters = document.querySelectorAll('.filter-item');
            const loadMoreButton = document.getElementById('loadMore');

            const moreWisata = [
                {
                    title: "Keraton Yogyakarta",
                    category: "budaya",
                    location: "yogyakarta",
                    rating: 4.8,
                    image: "../gambar/keraton.jpg",
                    description: "Istana resmi Kesultanan Yogyakarta yang menjadi pusat budaya Jawa."
                },
                {
                    title: "Taman Sari",
                    category: "sejarah",
                    location: "yogyakarta",
                    rating: 4.5,
                    image: "../gambar/tamansari.jpg",
                    description: "Kompleks taman kerajaan yang indah dengan arsitektur yang unik."
                },
                {
                    title: "Kaliurang",
                    category: "alam",
                    location: "sleman",
                    rating: 4.6,
                    image: "../gambar/kaliurang.jpg",
                    description: "Kawasan wisata pegunungan dengan udara sejuk dan pemandangan indah."
                }
            ];
            function getAllCards() {
                return Array.from(wisataContainer.querySelectorAll('.wisata-card'));
            }
            function showNoResults() {
                hideNoResults();
                const el = document.createElement('div');
                el.className = 'no-results col-span-2';
                el.id = 'noResultsBox';
                el.innerHTML = `
                    <i class="fas fa-search text-5xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mt-4">Tidak ada wisata yang ditemukan</h3>
                    <p class="text-gray-500 mt-2">Coba ubah kata kunci atau filter pencarian Anda</p>
                `;
                wisataContainer.appendChild(el);
            }

            function hideNoResults() {
                const prev = document.getElementById('noResultsBox');
                if (prev) prev.remove();
            }
            function attachCardListeners() {
                getAllCards().forEach(card => {
                    if (!card.dataset.listenerAttached) {
                        card.addEventListener('click', function() {
                            this.classList.toggle('ring-2');
                            this.classList.toggle('ring-blue-500');
                        });
                        card.dataset.listenerAttached = 'true';
                    }
                });
            }
            async function filterWisata() {
                const searchTerm = searchInput.value.trim().toLowerCase();
                const selectedCategory = categoryFilter.value;
                const selectedLocation = locationFilter.value;

                buttonText.textContent = "Mencari...";
                loadingSpinner.classList.remove('hidden');
                await new Promise(resolve => setTimeout(resolve, 300));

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
                        card.style.display = 'flex';
                        card.classList.add('fade-in');
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });
                updateFilterTags(searchTerm, selectedCategory, selectedLocation);
                buttonText.textContent = "Cari Wisata";
                loadingSpinner.classList.add('hidden');
                if (visibleCount === 0) {
                    showNoResults();
                } else {
                    hideNoResults();
                }
            }

            function updateFilterTags(searchTerm, category, location) {
                filterTags.innerHTML = '';

                const anyActive = searchTerm || category !== 'all' || location !== 'all';

                if (anyActive) {
                    filterTags.classList.remove('hidden');

                    if (searchTerm) {
                        const searchTag = document.createElement('div');
                        searchTag.className = 'bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm flex items-center';
                        const span = document.createElement('span');
                        span.textContent = `Pencarian: "${searchTerm}"`;
                        const btn = document.createElement('button');
                        btn.className = 'ml-2 text-blue-500 hover:text-blue-700';
                        btn.type = 'button';
                        btn.innerHTML = '<i class="fas fa-times"></i>';
                        btn.addEventListener('click', () => {
                            clearSearch();
                        });
                        searchTag.appendChild(span);
                        searchTag.appendChild(btn);
                        filterTags.appendChild(searchTag);
                    }

                    if (category !== 'all') {
                        const categoryTag = document.createElement('div');
                        categoryTag.className = 'bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm flex items-center';
                        const span = document.createElement('span');
                        span.textContent = `Kategori: ${categoryFilter.options[categoryFilter.selectedIndex].text}`;
                        const btn = document.createElement('button');
                        btn.className = 'ml-2 text-green-500 hover:text-green-700';
                        btn.type = 'button';
                        btn.innerHTML = '<i class="fas fa-times"></i>';
                        btn.addEventListener('click', () => {
                            clearCategory();
                        });
                        categoryTag.appendChild(span);
                        categoryTag.appendChild(btn);
                        filterTags.appendChild(categoryTag);
                    }

                    if (location !== 'all') {
                        const locationTag = document.createElement('div');
                        locationTag.className = 'bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm flex items-center';
                        const span = document.createElement('span');
                        span.textContent = `Lokasi: ${locationFilter.options[locationFilter.selectedIndex].text}`;
                        const btn = document.createElement('button');
                        btn.className = 'ml-2 text-purple-500 hover:text-purple-700';
                        btn.type = 'button';
                        btn.innerHTML = '<i class="fas fa-times"></i>';
                        btn.addEventListener('click', () => {
                            clearLocation();
                        });
                        locationTag.appendChild(span);
                        locationTag.appendChild(btn);
                        filterTags.appendChild(locationTag);
                    }

                    const clearAll = document.createElement('button');
                    clearAll.className = 'text-gray-500 text-sm hover:text-gray-700 ml-2';
                    clearAll.type = 'button';
                    clearAll.textContent = 'Hapus Semua Filter';
                    clearAll.addEventListener('click', clearAllFilters);
                    filterTags.appendChild(clearAll);
                } else {
                    filterTags.classList.add('hidden');
                }
            }
            function clearAllFilters() {
                searchInput.value = '';
                categoryFilter.value = 'all';
                locationFilter.value = 'all';
                filterWisata();
            }

            function clearSearch() {
                searchInput.value = '';
                filterWisata();
            }

            function clearCategory() {
                categoryFilter.value = 'all';
                filterWisata();
            }

            function clearLocation() {
                locationFilter.value = 'all';
                filterWisata();
            }
            function loadMoreWisata() {
                loadMoreButton.innerHTML = '<div class="loading"></div> Memuat...';
                loadMoreButton.disabled = true;
                setTimeout(() => {
                    moreWisata.forEach(wisata => {
                        const categoryColors = {
                            budaya: '#2563eb',  
                            sejarah: '#d97706',  
                            alam: '#10b981',     
                            keluarga: '#16a34a'  
                        };

                        const color = categoryColors[wisata.category] || '#2563eb';

                        const card = document.createElement('div');
                        card.className = 'wisata-card bg-white shadow-md border rounded-xl p-4 flex space-x-4 card-hover fade-in';
                        card.setAttribute('data-category', wisata.category);
                        card.setAttribute('data-location', wisata.location);
                        card.setAttribute('data-title', wisata.title);

                       
                        card.innerHTML = `
                            <div class="relative">
                                <img src="${wisata.image}" class="w-32 h-24 rounded-lg object-cover shadow">
                                <span class="absolute top-2 left-2 text-white text-xs px-2 py-1 rounded-full" style="background-color: ${color};">${wisata.category.charAt(0).toUpperCase() + wisata.category.slice(1)}</span>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <h3 class="font-bold text-lg">${wisata.title}</h3>
                                    <span class="text-yellow-500 text-sm">
                                        <i class="fas fa-star"></i> ${wisata.rating}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">
                                    ${wisata.description}
                                </p>
                                <div class="flex justify-between items-center mt-2">
                                    <a href="#" class="text-blue-600 text-sm font-semibold hover:text-blue-800 transition-colors">Selengkapnya...</a>
                                    <span class="text-xs text-gray-500 flex items-center">
                                        <i class="fas fa-map-marker-alt mr-1"></i> ${wisata.location.charAt(0).toUpperCase() + wisata.location.slice(1)}
                                    </span>
                                </div>
                            </div>
                        `;

                        wisataContainer.appendChild(card);
                    });

                    
                    attachCardListeners();
                    filterWisata();

                    
                    loadMoreButton.style.display = 'none';
                }, 800);
            }

          
            searchButton.addEventListener('click', filterWisata);
            searchInput.addEventListener('keyup', function(event) {
                if (event.key === 'Enter') {
                    filterWisata();
                }
            });
            categoryFilter.addEventListener('change', filterWisata);
            locationFilter.addEventListener('change', filterWisata);

            quickFilters.forEach(filter => {
                filter.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');

                    
                    quickFilters.forEach(f => {
                        f.classList.remove('bg-blue-100', 'text-blue-700');
                        f.classList.add('bg-gray-100', 'text-gray-700');
                    });


                    this.classList.remove('bg-gray-100', 'text-gray-700');
                    this.classList.add('bg-blue-100', 'text-blue-700');


                    categoryFilter.value = category === 'all' ? 'all' : category;
                    filterWisata();
                });
            });

            loadMoreButton.addEventListener('click', loadMoreWisata);


            attachCardListeners();
            filterWisata();
        });
    </script>

</body>

<?php include 'footer.php'; ?>
</html>