<?php 
  $currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="w-full bg-white shadow-lg py-3 animate-fade-in border-b border-gray-200">
  <div class="max-w-7xl mx-auto flex items-center justify-between px-6">

    <div class="flex items-center space-x-2">
      <img src="../gambar/logojogja.png"
           alt="logo"
           class="w-40 drop-shadow-lg hover:scale-105 hover:rotate-3 transform transition-all duration-500 ease-out">
    </div>
    <div class="flex items-center space-x-6 text-blue-800 font-semibold text-lg">

      <a href="index.php" class="
        relative rounded-full px-5 py-2 transition-all duration-300 ease-out
        <?php echo $currentPage=='index.php' ? 'active-menu' : 'menu-link'; ?>
      ">Beranda</a>

      <a href="wisata.php" class="
        relative rounded-full px-5 py-2 transition-all duration-300 ease-out
        <?php echo $currentPage=='wisata.php' ? 'active-menu' : 'menu-link'; ?>
      ">Wisata</a>


      <a href="kuliner.php" class="
        relative rounded-full px-5 py-2 transition-all duration-300 ease-out
        <?php echo $currentPage=='kuliner.php' ? 'active-menu' : 'menu-link'; ?>
      ">Kuliner</a>

      <a href="tentang.php" class="
        relative rounded-full px-5 py-2 transition-all duration-300 ease-out
        <?php echo $currentPage=='tentang.php' ? 'active-menu' : 'menu-link'; ?>
      ">Tentang</a>

      <a href="profil.php" class="
        relative rounded-full px-5 py-2 transition-all duration-300 ease-out
        <?php echo $currentPage=='login.php' ? 'active-menu' : 'menu-link'; ?>
      ">Profil</a>

    </div>
  </div>
</nav>

<style>
  @keyframes fade-in {
    from { opacity: 0; transform: translateY(-20px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .animate-fade-in {
    animation: fade-in 0.8s ease-out;
  }

  .menu-link {
    color: #1e3a8a;
    border: 1px solid white;
  }
  .menu-link:hover {
    background: #eff6ff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transform: scale(1.05) translateY(-4px);
  }

  .active-menu {
    background: #1e40af !important;
    color: white !important;
    border: 1px solid #1e40af !important;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  }
</style>
