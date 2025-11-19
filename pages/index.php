<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MyJogja - Jelajahi Keindahan Yogyakarta</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .rotate-180 {
      transform: rotate(180deg);
    }
    .transition-transform {
      transition: transform 0.3s ease-in-out;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .fade-in {
      animation: fadeIn 0.8s ease-out forwards;
    }
    
    .hero-gradient {
      background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    }
    
    .card-hover {
      transition: all 0.3s ease;
    }
    
    .card-hover:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    ::-webkit-scrollbar {
      width: 8px;
    }
    
    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }
    
    ::-webkit-scrollbar-thumb {
      background: #3b82f6;
      border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: #2563eb;
    }
  </style>
</head>
<body class="bg-gray-50 font-sans">

 <?php include 'header.php'; ?>
 <div class="h-1 bg-gradient-to-r from-blue-600 to-indigo-700"></div>

<section class="relative py-14 px-4 bg-cover bg-center" 
         style="background-image: url('../gambar/bg_index.jpg');">
  <div class="absolute inset-0 bg-black/50"></div>

  <div class="max-w-6xl mx-auto relative z-10 fade-in">

    <h1 class="text-3xl md:text-4xl font-bold text-center mb-3 text-white">
      Selamat Datang di MyJogja!
    </h1>

    <p class="text-base md:text-lg text-center max-w-3xl mx-auto text-gray-200">
      Temukan pesona Jogja dari wisata, budaya, hingga kuliner khasnya. 
      Mulai petualanganmu sekarang dan eksplorasi setiap sudut kota yang penuh cerita.
    </p>

    <div class="flex flex-wrap justify-center gap-4 mt-6">
      <a href="#wisata" 
         class="bg-blue-600 text-white hover:bg-blue-700 font-semibold py-2.5 px-6 rounded-full transition duration-300 shadow-md">
        <i class="fas fa-map-marked-alt mr-2"></i> Jelajahi Wisata
      </a>

      <a href="#kuliner" 
         class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-blue-700 font-semibold py-2.5 px-6 rounded-full transition duration-300 shadow-md">
        <i class="fas fa-utensils mr-2"></i> Temukan Kuliner
      </a>
    </div>

  </div>
</section>



  <section id="wisata" class="py-12 px-4 bg-blue-50">
    <div class= "max-w-6xl mx-auto">
    <div class="text-center mb-12">
      <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">Jelajahi Destinasi Wisata Populer!</h3>
      <p class="text-gray-600 max-w-2xl mx-auto">Temukan keindahan dan kekayaan budaya Yogyakarta melalui destinasi wisata yang memukau</p>
    </div>
    
    <div class="grid gap-8 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
      <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
        <div class="relative overflow-hidden">
          <img src="../gambar/prambanan.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105">
          <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded-full">
            <i class="fas fa-star mr-1"></i> 4.8
          </div>
        </div>
        <div class="p-4">
          <h3 class="font-bold text-lg mb-2">Candi Prambanan</h3>
          <p class="text-gray-600 text-sm mb-3">Candi Hindu terbesar di Indonesia yang dibangun pada abad ke-9, terletak 17 km dari pusat Kota Jogja.</p>
          <div class="flex justify-between items-center">
            <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">
              Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i>
            </a>
            <span class="text-xs text-gray-500"><i class="fas fa-map-marker-alt mr-1"></i> Sleman</span>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
        <div class="relative overflow-hidden">
          <img src="../gambar/malioboro.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105">
          <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded-full">
            <i class="fas fa-star mr-1"></i> 4.7
          </div>
        </div>
        <div class="p-4">
          <h3 class="font-bold text-lg mb-2">Malioboro</h3>
          <p class="text-gray-600 text-sm mb-3">Jantung Kota Jogja yang tak pernah tidur, pusat belanja dan kuliner dengan suasana khas.</p>
          <div class="flex justify-between items-center">
            <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">
              Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i>
            </a>
            <span class="text-xs text-gray-500"><i class="fas fa-map-marker-alt mr-1"></i> Yogyakarta</span>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
        <div class="relative overflow-hidden">
          <img src="../gambar/tugu.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105">
          <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded-full">
            <i class="fas fa-star mr-1"></i> 4.6
          </div>
        </div>
        <div class="p-4">
          <h3 class="font-bold text-lg mb-2">Tugu Jogja</h3>
          <p class="text-gray-600 text-sm mb-3">Landmark ikonik Jogja yang memendam makna filosofis tentang semangat perlawanan penjajahan.</p>
          <div class="flex justify-between items-center">
            <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">
              Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i>
            </a>
            <span class="text-xs text-gray-500"><i class="fas fa-map-marker-alt mr-1"></i> Yogyakarta</span>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
        <div class="relative overflow-hidden">
          <img src="../gambar/heha.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105">
          <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded-full">
            <i class="fas fa-star mr-1"></i> 4.5
          </div>
        </div>
        <div class="p-4">
          <h3 class="font-bold text-lg mb-2">HeHa Sky View</h3>
          <p class="text-gray-600 text-sm mb-3">Destinasi wisata modern dengan pemandangan kota yang menakjubkan, hanya 30 menit dari pusat kota.</p>
          <div class="flex justify-between items-center">
            <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">
              Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i>
            </a>
            <span class="text-xs text-gray-500"><i class="fas fa-map-marker-alt mr-1"></i> Gunung Kidul</span>
          </div>
        </div>
      </div>
      
      <div id="more-wisata" class="contents hidden">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
          <div class="relative overflow-hidden">
            <img src="../gambar/goapindul.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105">
            <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded-full">
              <i class="fas fa-star mr-1"></i> 4.7
            </div>
          </div>
          <div class="p-4">
            <h3 class="font-bold text-lg mb-2">Goa Pindul</h3>
            <p class="text-gray-600 text-sm mb-3">Petualangan cave tubing di sungai bawah tanah yang menantang di Gunung Kidul.</p>
            <div class="flex justify-between items-center">
              <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">
                Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i>
              </a>
              <span class="text-xs text-gray-500"><i class="fas fa-map-marker-alt mr-1"></i> Gunung Kidul</span>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
          <div class="relative overflow-hidden">
            <img src="../gambar/pantai.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105">
            <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded-full">
              <i class="fas fa-star mr-1"></i> 4.6
            </div>
          </div>
          <div class="p-4">
            <h3 class="font-bold text-lg mb-2">Pantai Parangtritis</h3>
            <p class="text-gray-600 text-sm mb-3">Pemandangan sunset yang indah di pantai legendaris selatan Jogja dengan mitos Ratu Kidul.</p>
            <div class="flex justify-between items-center">
              <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">
                Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i>
              </a>
              <span class="text-xs text-gray-500"><i class="fas fa-map-marker-alt mr-1"></i> Bantul</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-10">
      <button id="toggle-wisata" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-full transition duration-300 shadow-lg flex items-center mx-auto">
        Lihat Lebih Banyak
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path id="wisata-arrow" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
      </button>
    </div>
    </div>
  </section>

  <section id="kuliner" class="py-12 px-4">
    <div class="max-w-6xl mx-auto">
      <div class="text-center mb-12">
        <h2 class="text-2xl md:text-3xl font-bold text-blue-900 mb-4">Eksplorasi Kuliner Khas Jogja!</h2>
        <p class="text-gray-700 max-w-2xl mx-auto">Nikmati cita rasa autentik kuliner tradisional yang menggugah selera</p>
      </div>
      
      <div class="grid gap-8 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
        <div class="bg-white rounded-xl shadow overflow-hidden card-hover">
          <div class="relative overflow-hidden">
            <img src="../gambar/gudeg.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105">
            <div class="absolute top-4 right-4 bg-amber-600 text-white text-xs font-bold px-2 py-1 rounded-full">
              <i class="fas fa-utensils mr-1"></i> Tradisional
            </div>
          </div>
          <div class="p-4">
            <h3 class="font-bold text-lg mb-2">Gudeg Yu Djum</h3>
            <p class="text-gray-600 text-sm mb-3">Gudeg manis khas Jogja yang legendaris dengan nangka muda dimasak dengan santan.</p>
            <div class="flex justify-between items-center">
              <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">
                Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i>
              </a>
              <span class="text-xs text-gray-500"><i class="fas fa-clock mr-1"></i> 10.00-20.00</span>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden card-hover">
          <div class="relative overflow-hidden">
            <img src="../gambar/kopi.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105">
            <div class="absolute top-4 right-4 bg-amber-600 text-white text-xs font-bold px-2 py-1 rounded-full">
              <i class="fas fa-coffee mr-1"></i> Minuman
            </div>
          </div>
          <div class="p-4">
            <h3 class="font-bold text-lg mb-2">Kopi Klotok</h3>
            <p class="text-gray-600 text-sm mb-3">Kopi khas dengan suasana pedesaan yang menenangkan dan cita rasa autentik.</p>
            <div class="flex justify-between items-center">
              <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">
                Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i>
              </a>
              <span class="text-xs text-gray-500"><i class="fas fa-clock mr-1"></i> 07.00-22.00</span>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden card-hover">
          <div class="relative overflow-hidden">
            <img src="../gambar/bakmi.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105">
            <div class="absolute top-4 right-4 bg-amber-600 text-white text-xs font-bold px-2 py-1 rounded-full">
              <i class="fas fa-utensils mr-1"></i> Mie
            </div>
          </div>
          <div class="p-4">
            <h3 class="font-bold text-lg mb-2">Bakmi Jawa Mbah Gito</h3>
            <p class="text-gray-600 text-sm mb-3">Bakmi khas Jawa dengan cita rasa autentik dan bumbu rahasia turun temurun.</p>
            <div class="flex justify-between items-center">
              <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">
                Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i>
              </a>
              <span class="text-xs text-gray-500"><i class="fas fa-clock mr-1"></i> 08.00-21.00</span>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden card-hover">
          <div class="relative overflow-hidden">
            <img src="../gambar/soto.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105">
            <div class="absolute top-4 right-4 bg-amber-600 text-white text-xs font-bold px-2 py-1 rounded-full">
              <i class="fas fa-utensils mr-1"></i> Soto
            </div>
          </div>
          <div class="p-4">
            <h3 class="font-bold text-lg mb-2">Soto Kadipiro</h3>
            <p class="text-gray-600 text-sm mb-3">Soto legendaris khas Yogyakarta dengan kuah bening dan cita rasa yang khas.</p>
            <div class="flex justify-between items-center">
              <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">
                Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i>
              </a>
              <span class="text-xs text-gray-500"><i class="fas fa-clock mr-1"></i> 06.00-14.00</span>
            </div>
          </div>
        </div>
        
        <div id="more-kuliner" class="contents hidden">
          <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
            <div class="relative overflow-hidden">
              <img src="../gambar/angkringan.jpg" class="w-full h-48 object-cover transition-transform duration-500 hover:scale-105">
              <div class="absolute top-4 right-4 bg-amber-600 text-white text-xs font-bold px-2 py-1 rounded-full">
                <i class="fas fa-utensils mr-1"></i> Angkringan
              </div>
            </div>
            <div class="p-4">
              <h3 class="font-bold text-lg mb-2">Angkringan Lik Man</h3>
              <p class="text-gray-600 text-sm mb-3">Angkringan ikonik dengan kopi joss yang terkenal dan berbagai jajanan murah.</p>
              <div class="flex justify-between items-center">
                <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-800 transition-colors">
                  Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i>
                </a>
                <span class="text-xs text-gray-500"><i class="fas fa-clock mr-1"></i> 18.00-24.00</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="text-center mt-10">
        <button id="toggle-kuliner" class="bg-blue-900 hover:bg-blue-800 text-white font-medium py-3 px-6 rounded-full transition duration-300 shadow-lg flex items-center mx-auto">
          Lihat Lebih Banyak
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path id="kuliner-arrow" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
      </div>
    </div>
  </section>


  <?php include 'footer.php'; ?>

  <script>
    function setupToggle(buttonId, contentId, arrowId) {
      const button = document.getElementById(buttonId);
      const content = document.getElementById(contentId);
      const arrow = document.getElementById(arrowId);

      if (button && content && arrow) {
        button.addEventListener('click', () => {
          content.classList.toggle('hidden');
          arrow.classList.toggle('rotate-180');
          if (content.classList.contains('hidden')) {
            button.innerHTML = 'Lihat Lebih Banyak <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path id="' + arrowId + '" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>';
          } else {
            button.innerHTML = 'Lihat Lebih Sedikit <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 transition-transform rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path id="' + arrowId + '" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>';
          }
        });
      }
    }


    setupToggle('toggle-wisata', 'more-wisata', 'wisata-arrow');
    setupToggle('toggle-kuliner', 'more-kuliner', 'kuliner-arrow');

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  </script>

</body>
</html>