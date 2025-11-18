<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MyJogja - Tailwind</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* CSS tambahan untuk transisi rotasi panah */
    .rotate-180 {
      transform: rotate(180deg);
    }
    .transition-transform {
      transition: transform 0.3s ease-in-out;
    }
  </style>
</head>
<body class="bg-gray-100 font-sans">

 <?php include 'header.php'; ?>

    <section class="text-center py-10 px-4">
    <h1 class="text-3xl font-bold">Selamat datang di MyJogja!</h1>
    <p class="text-gray-700 mt-3">Temukan pesona Jogja dari wisata, budaya, hingga kuliner khasnya.<br>Mulai petualanganmu sekarang dan eksplorasi setiap sudut kota yang penuh cerita.</p>
  </section>

    <section class="bg-blue-600 w-11/12 mx-auto rounded-2xl p-6 mb-10">
    <h2 class="text-center text-3xl font-bold text-white mb-8">Jelajahi Destinasi Wisata Populer!</h2>
    
    <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">

            
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <img src="img/prambanan.jpg" class="w-full h-40 object-cover">
        <div class="p-4">
          <h3 class="font-bold text-lg">Candi Prambanan</h3>
          <p class="text-gray-600 text-sm mt-1">Candi Prambanan dibangun pada abad ke-9. Candi Prambanan terletak 17 km ke arah timur dari pusat Kota Jogja dan bisa dijangkau dengan bus Trans Jogja. </p>
          <a href="#" class="text-blue-600 font-semibold text-sm">Selengkapnya...</a>
        </div>
      </div>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <img src="img/malioboro.jpg" class="w-full h-40 object-cover">
        <div class="p-4">
          <h3 class="font-bold text-lg">Malioboro</h3>
          <p class="text-gray-600 text-sm mt-1">Malioboro adalah jantung Kota Jogja. Tak heran bila banyak penginapan murah dekat Malioboro, meskipun sekarang banyak hotel berbintang.</p>
          <a href="#" class="text-blue-600 font-semibold text-sm">Selengkapnya...</a>
        </div>
      </div>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <img src="img/tugu.jpg" class="w-full h-40 object-cover">
        <div class="p-4">
          <h3 class="font-bold text-lg">Tugu Jogja</h3>
          <p class="text-gray-600 text-sm mt-1">Tugu Jogja memendam makna filosofis tentang semangat perlawanan atas penjajahan dan kini menjadi landmark yang sangat lekat dengan Kota Jogja.</p>
          <a href="#" class="text-blue-600 font-semibold text-sm">Selengkapnya...</a>
        </div>
      </div>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <img src="img/heha.jpg" class="w-full h-40 object-cover">
        <div class="p-4">
          <h3 class="font-bold text-lg">Heha Sky View</h3>
          <p class="text-gray-600 text-sm mt-1">HeHa Sky View sangat populer dan bisa dijangkau dalam 30 menit saja dari Kota Jogja. HeHa Sky View berisi tempat selfie, food stall, dan resto.</p>
          <a href="#" class="text-blue-600 font-semibold text-sm">Selengkapnya...</a>
        </div>
      </div>

      
            <div id="more-wisata" class="contents hidden"> 
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
          <img src="img/goapindul.jpg" class="w-full h-40 object-cover">
          <div class="p-4">
            <h3 class="font-bold text-lg">Goa Pindul</h3>
            <p class="text-gray-600 text-sm mt-1">Cave tubing di sungai bawah tanah yang menantang di Gunung Kidul.</p>
            <a href="#" class="text-blue-600 font-semibold text-sm">Selengkapnya...</a>
          </div>
        </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
          <img src="img/pantai.jpg" class="w-full h-40 object-cover">
          <div class="p-4">
            <h3 class="font-bold text-lg">Pantai Parangtritis</h3>
            <p class="text-gray-600 text-sm mt-1">Pemandangan sunset yang indah di pantai legendaris selatan Jogja.</p>
            <a href="#" class="text-blue-600 font-semibold text-sm">Selengkapnya...</a>
          </div>
        </div>
      </div>
      
    </div>

        <div class="text-center mt-6">
      <button id="toggle-wisata" class="text-white hover:text-blue-200 transition duration-150 p-2 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path id="wisata-arrow" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
      </button>
    </div>
  </section>

    <section class="bg-blue-100 w-11/12 mx-auto rounded-2xl p-6 mb-10">
    <h2 class="text-center text-2xl font-bold text-blue-900 mb-6">Eksplorasi Kuliner Khas!</h2>
    <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">

            <div class="bg-white rounded-xl shadow overflow-hidden">
        <img src="img/gudeg.jpg" class="w-full h-40 object-cover">
        <div class="p-4">
          <h3 class="font-bold text-lg">Gudeg Yu Djum</h3>
          <p class="text-gray-600 text-sm mt-1">Gudeg manis khas Jogja yang legendaris...</p>
          <a href="#" class="text-blue-600 font-semibold text-sm">Selengkapnya...</a>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow overflow-hidden">
        <img src="img/kopi.jpg" class="w-full h-40 object-cover">
        <div class="p-4">
          <h3 class="font-bold text-lg">Kopi Klotok</h3>
          <p class="text-gray-600 text-sm mt-1">Kopi khas dengan suasana pedesaan...</p>
          <a href="#" class="text-blue-600 font-semibold text-sm">Selengkapnya...</a>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow overflow-hidden">
        <img src="img/bakmi.jpg" class="w-full h-40 object-cover">
        <div class="p-4">
          <h3 class="font-bold text-lg">Bakmi Jawa Mbah Gito</h3>
          <p class="text-gray-600 text-sm mt-1">Bakmi khas dengan cita rasa autentik...</p>
          <a href="#" class="text-blue-600 font-semibold text-sm">Selengkapnya...</a>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow overflow-hidden">
        <img src="img/soto.jpg" class="w-full h-40 object-cover">
        <div class="p-4">
          <h3 class="font-bold text-lg">Soto Kadipiro</h3>
          <p class="text-gray-600 text-sm mt-1">Soto legendaris khas Yogyakarta...</p>
          <a href="#" class="text-blue-600 font-semibold text-sm">Selengkapnya...</a>
        </div>
      </div>
      
            <div id="more-kuliner" class="contents hidden">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
          <img src="img/angkringan.jpg" class="w-full h-40 object-cover">
          <div class="p-4">
            <h3 class="font-bold text-lg">Angkringan Lik Man</h3>
            <p class="text-gray-600 text-sm mt-1">Angkringan ikonik dengan kopi joss.</p>
            <a href="#" class="text-blue-600 font-semibold text-sm">Selengkapnya...</a>
          </div>
        </div>
      </div>

    </div>

        <div class="text-center mt-6">
      <button id="toggle-kuliner" class="text-blue-900 hover:text-blue-700 transition duration-150 p-2 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path id="kuliner-arrow" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
      </button>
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
          // Toggle class 'hidden' pada konten
          content.classList.toggle('hidden');
          
          // Putar panah
          arrow.classList.toggle('rotate-180');
        });
      }
    }

    // Inisialisasi untuk bagian Wisata
    setupToggle('toggle-wisata', 'more-wisata', 'wisata-arrow');

    // Inisialisasi untuk bagian Kuliner
    setupToggle('toggle-kuliner', 'more-kuliner', 'kuliner-arrow');
  </script>

</body>
</html>