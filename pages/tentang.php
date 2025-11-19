<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang – MyJogja</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
    
    .gradient-bg {
      background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    }
    
    .text-gradient {
      background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .card-hover {
      transition: all 0.3s ease;
    }
    
    .card-hover:hover {
      transform: translateY(-5px);
    }
    
    .fade-in {
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }
    
    .fade-in.visible {
      opacity: 1;
      transform: translateY(0);
    }
    
    .blue-accent {
      border-left: 4px solid #3b82f6;
    }
    
    .blue-shadow {
      box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.1), 0 4px 6px -2px rgba(59, 130, 246, 0.05);
    }
  </style>
</head>
<body class="bg-blue-50 text-blue-900">
<?php include 'header.php'; ?>
<div class="h-1 bg-gradient-to-r from-blue-600 to-indigo-700"></div>


  <!-- SECTION: Apa itu MyJogja -->
  <section class="max-w-5xl mx-auto mt-10 bg-white rounded-2xl p-8 blue-shadow fade-in">
    <div class="text-center mb-8">
      <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
        <i class="fas fa-info-circle text-blue-600 text-2xl"></i>
      </div>
      <h2 class="text-3xl font-bold mb-4 text-gradient">Apa itu MyJogja?</h2>
    </div>

    <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-xl blue-accent">
      <p class="text-gray-700 leading-relaxed text-lg">
        MyJogja adalah platform wisata terdepan yang menghadirkan informasi lengkap tentang Yogyakarta. Kami menyediakan panduan lengkap untuk menjelajahi keindahan budaya, kuliner, dan destinasi wisata yang ada di kota istimewa ini. Dengan MyJogja, pengalaman menjelajahi Yogyakarta menjadi lebih mudah, menyenangkan, dan tak terlupakan.
      </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
      <div class="bg-blue-50 p-5 rounded-lg text-center card-hover border border-blue-100">
        <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full mb-3">
          <i class="fas fa-map-marked-alt text-blue-600"></i>
        </div>
        <h3 class="font-bold text-blue-800 text-lg">Destinasi Wisata</h3>
        <p class="text-sm text-gray-600 mt-2">Temukan tempat wisata terbaik di Yogyakarta</p>
      </div>
      <div class="bg-blue-50 p-5 rounded-lg text-center card-hover border border-blue-100">
        <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full mb-3">
          <i class="fas fa-utensils text-blue-600"></i>
        </div>
        <h3 class="font-bold text-blue-800 text-lg">Kuliner Khas</h3>
        <p class="text-sm text-gray-600 mt-2">Jelajahi kekayaan kuliner Jogja yang legendaris</p>
      </div>
      <div class="bg-blue-50 p-5 rounded-lg text-center card-hover border border-blue-100">
        <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full mb-3">
          <i class="fas fa-hotel text-blue-600"></i>
        </div>
        <h3 class="font-bold text-blue-800 text-lg">Akomodasi</h3>
        <p class="text-sm text-gray-600 mt-2">Rekomendasi tempat menginap terbaik</p>
      </div>
    </div>
  </section>

  <!-- SECTION: Ayo lebih dekat -->
  <section class="max-w-6xl mx-auto mt-14 px-4 fade-in">
    <div class="text-center mb-10">
      <h2 class="text-3xl font-bold text-gradient">Ayo lebih dekat dengan Yogyakarta!</h2>
      <p class="text-gray-600 mt-2 text-lg max-w-2xl mx-auto">
        Yuk mengenal Yogyakarta, kota penuh kenangan melalui artikel di bawah ini.
      </p>
    </div>

    <!-- Grid Artikel -->
    <div class="grid md:grid-cols-2 gap-6 mt-10">

      <!-- Card 1 -->
      <div class="bg-white rounded-xl p-5 flex gap-5 card-hover blue-shadow overflow-hidden relative border border-blue-100">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-600"></div>
        <div class="w-40 h-28 overflow-hidden rounded-lg flex-shrink-0">
          <img src="https://images.unsplash.com/photo-1548586196-aa5803b29de8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
        </div>
        <div class="flex-1">
          <h3 class="font-bold text-lg text-blue-800">Yogyakarta: Dari A ke Z</h3>
          <p class="text-sm text-gray-700 mt-2">
            Yogyakarta, atau yang sering disebut Jogja, adalah salah satu daerah di Indonesia yang memiliki keistimewaan tersendiri.
          </p>
          <a href="#" class="inline-flex items-center mt-3 text-blue-600 text-sm font-semibold hover:text-blue-800 transition-colors group">
            Selengkapnya <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
          </a>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="bg-white rounded-xl p-5 flex gap-5 card-hover blue-shadow overflow-hidden relative border border-blue-100">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-600"></div>
        <div class="w-40 h-28 overflow-hidden rounded-lg flex-shrink-0">
          <img src="https://images.unsplash.com/photo-1598979340357-3811c01ada5c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
        </div>
        <div class="flex-1">
          <h3 class="font-bold text-lg text-blue-800">Sejarah Keraton Yogyakarta</h3>
          <p class="text-sm text-gray-700 mt-2">
            Menelusuri sejarah panjang Keraton Yogyakarta sebagai pusat budaya dan tradisi Jawa.
          </p>
          <a href="#" class="inline-flex items-center mt-3 text-blue-600 text-sm font-semibold hover:text-blue-800 transition-colors group">
            Selengkapnya <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
          </a>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="bg-white rounded-xl p-5 flex gap-5 card-hover blue-shadow overflow-hidden relative border border-blue-100">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-600"></div>
        <div class="w-40 h-28 overflow-hidden rounded-lg flex-shrink-0">
          <img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
        </div>
        <div class="flex-1">
          <h3 class="font-bold text-lg text-blue-800">Kuliner Legendaris Jogja</h3>
          <p class="text-sm text-gray-700 mt-2">
            Jelajahi kuliner legendaris Yogyakarta yang telah melegenda dari generasi ke generasi.
          </p>
          <a href="#" class="inline-flex items-center mt-3 text-blue-600 text-sm font-semibold hover:text-blue-800 transition-colors group">
            Selengkapnya <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
          </a>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="bg-white rounded-xl p-5 flex gap-5 card-hover blue-shadow overflow-hidden relative border border-blue-100">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-600"></div>
        <div class="w-40 h-28 overflow-hidden rounded-lg flex-shrink-0">
          <img src="https://images.unsplash.com/photo-1588666309999-67d85a0d0b46?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
        </div>
        <div class="flex-1">
          <h3 class="font-bold text-lg text-blue-800">Wisata Alam Yogyakarta</h3>
          <p class="text-sm text-gray-700 mt-2">
            Temukan keindahan alam Yogyakarta yang memukau dari pantai hingga pegunungan.
          </p>
          <a href="#" class="inline-flex items-center mt-3 text-blue-600 text-sm font-semibold hover:text-blue-800 transition-colors group">
            Selengkapnya <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>

  <!-- JS: ACTIVE NAV & Animations -->
  <script>
    // Fade in animation on scroll
    const fadeElements = document.querySelectorAll('.fade-in');
    
    const fadeInOnScroll = () => {
      fadeElements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;
        
        if (elementTop < window.innerHeight - elementVisible) {
          element.classList.add('visible');
        }
      });
    };
    
    window.addEventListener('scroll', fadeInOnScroll);
    // Initial check
    fadeInOnScroll();

    // Back to top button
    const backToTopButton = document.getElementById('backToTop');
    
    window.addEventListener('scroll', () => {
      if (window.pageYOffset > 300) {
        backToTopButton.classList.remove('opacity-0', 'translate-y-10');
        backToTopButton.classList.add('opacity-100', 'translate-y-0');
      } else {
        backToTopButton.classList.remove('opacity-100', 'translate-y-0');
        backToTopButton.classList.add('opacity-0', 'translate-y-10');
      }
    });
    
    backToTopButton.addEventListener('click', () => {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });

    // Card hover effects
    const cards = document.querySelectorAll('.card-hover');
    
    cards.forEach(card => {
      card.addEventListener('mouseenter', () => {
        card.style.boxShadow = '0 20px 25px -5px rgba(59, 130, 246, 0.15), 0 10px 10px -5px rgba(59, 130, 246, 0.1)';
      });
      
      card.addEventListener('mouseleave', () => {
        card.style.boxShadow = '';
      });
    });
  </script>

</body>
</html>