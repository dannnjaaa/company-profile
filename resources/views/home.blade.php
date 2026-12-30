<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PT Solusi Koneksi Anda</title>
 <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans text-gray-800">

<!-- Navbar -->
<nav class="bg-white fixed w-full z-50 border-b">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
    
    <!-- Logo -->
    <div class="flex items-center space-x-2">
      <div class="w-10 h-10 bg-green-600 text-white flex items-center justify-center rounded-lg font-bold">
        PT
      </div>
      <div>
        <h1 class="fo nt-semibold text-gray-800">PT Solusi Koneksi Anda</h1>
        <p class="text-xs text-gray-500">Anti Ngelag Bos</p>
      </div>
    </div>

    <!-- Menu -->
    <ul class="flex space-x-8 text-gray-700 font-medium">
      <li><a href="#home" class="px-4 py-2 rounded-full bg-green-600 text-white">Home</a></li>
      <li><a href="#profil" class="hover:text-green-600">Profil Perusahaan</a></li>
      <li><a href="#produk" class="hover:text-green-600">Layanan</a></li>
      <li><a href="#artikel" class="hover:text-green-600">Artikel</a></li>
      <li><a href="#galeri" class="hover:text-green-600">Galeri Kegiatan</a></li>
      <li><a href="#kontak" class="hover:text-green-600">Kontak Kami</a></li>
    </ul>

  </div>
</nav>
<!-- Hero / Home -->
<section id="home" class="pt-32 pb-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

    <!-- Left Content -->
    <div>
      <span class="inline-block mb-4 px-4 py-1 text-sm bg-green-100 text-green-700 rounded-full">
        Perusahaan Nomor 1 Di Indonesia
      </span>

      <h2 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
        Membangun Masa Depan yang
        <span class="text-green-600">Berkelanjutan</span>
      </h2>

      <p class="text-gray-600 mb-8">
        Kami adalah perusahaan terkemuka yang berkomitmen memberikan solusi terbaik
        untuk kebutuhan bisnis Anda dengan pendekatan inovatif dan berkelanjutan.
      </p>

      <!-- Buttons -->
      <div class="flex items-center space-x-4">
        <a href="#produk" class="bg-green-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-green-700 transition">
          Mulai Sekarang →
        </a>
        <a href="#galeri" class="flex items-center space-x-2 px-6 py-3 border rounded-lg text-gray-700 hover:border-green-600">
          <span class="w-8 h-8 flex items-center justify-center bg-green-100 rounded-full text-green-600">▶</span>
          <span>Lihat Foto</span>
        </a>
      </div>

      <!-- Stats -->
      <div class="flex space-x-12 mt-12">
        <div>
          <h3 class="text-2xl font-bold text-green-600">15+</h3>
          <p class="text-sm text-gray-500">Tahun Pengalaman</p>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-green-600">500+</h3>
          <p class="text-sm text-gray-500">Klien Puas</p>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-green-600">98%</h3>
          <p class="text-sm text-gray-500">Kepuasan</p>
        </div>
      </div>
    </div>

    <!-- Right Image -->
    <div class="relative">
      <img 
         src="{{ asset('images/gedung.jpg') }}" 
         alt="Gedung Perusahaan" 
         class="rounded-2xl shadow-lg w-full h-[420px] object-cover" 
      />
  </div>
</section>


<!-- Profil Perusahaan -->
<section id="profil" class="bg-white py-20">
  <div class="max-w-7xl mx-auto px-6">

    <!-- Header -->
    <div class="text-center mb-16">
      <p class="text-green-600 font-semibold mb-2">TENTANG KAMI</p>
      <h2 class="text-4xl font-bold mb-4">Profil Perusahaan</h2>
      <p class="text-gray-600 max-w-2xl mx-auto">
        Kami adalah perusahaan yang berdedikasi untuk memberikan solusi terbaik
        dengan komitmen penuh terhadap kualitas dan inovasi.
      </p>
    </div>

    @if($profil)
      <!-- Content -->
      <div class="grid md:grid-cols-2 gap-12 items-center mb-16">

        <!-- Image -->
        <div class="relative">
          <img
            src="{{ asset('storage/' . $profil->path_img) }}"
            alt="Tim Perusahaan"
            class="rounded-2xl shadow-lg w-full h-[420px] object-cover"
          />

          <!-- Badge Tahun -->
          <div class="absolute bottom-6 right-6 bg-green-600 text-white px-6 py-4 rounded-xl text-center">
            <p class="text-2xl font-bold">2022</p>
            <p class="text-sm">Didirikan</p>
          </div>
        </div>

        <!-- Text -->
        <div>
          <div class="text-gray-600 mb-6 leading-relaxed">
            {!! nl2br(e($profil->deskripsi)) !!}
          </div>

          <!-- Stats -->
          <div class="grid grid-cols-2 gap-6">
            <div class="bg-green-50 p-6 rounded-xl text-center">
              <p class="text-3xl font-bold text-green-600">150+</p>
              <p class="text-sm text-gray-600 mt-1">Tim Profesional</p>
            </div>
            <div class="bg-green-50 p-6 rounded-xl text-center">
              <p class="text-3xl font-bold text-green-600">25+</p>
              <p class="text-sm text-gray-600 mt-1">Penghargaan</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Visi & Misi -->
      <div class="grid md:grid-cols-2 gap-8">

        <!-- Visi -->
        <div class="bg-green-600 text-white p-8 rounded-2xl">
          <h3 class="text-2xl font-bold mb-4">Visi Kami</h3>
          <p class="leading-relaxed">
            {{ $profil->visi }}
          </p>
        </div>

        <!-- Misi -->
        <div class="bg-gray-900 text-white p-8 rounded-2xl">
          <h3 class="text-2xl font-bold mb-4">Misi Kami</h3>
          <div class="space-y-3 text-sm leading-relaxed">
            {!! nl2br(e($profil->misi)) !!}
          </div>
        </div>

      </div>
    @else
      <div class="text-center py-12">
        <p class="text-gray-500">Profil perusahaan belum tersedia.</p>
      </div>
    @endif

  </div>
</section>

 <section id="produk" class="bg-gray-100 py-20">
  <div class="max-w-6xl mx-auto px-6">

    <!-- Heading -->
    <div class="text-center mb-16">
      <p class="text-green-600 font-semibold tracking-wide mb-2">
        APA YANG KAMI TAWARKAN
      </p>
      <h2 class="text-4xl font-bold text-gray-900 mb-4">
        Layanan Kami
      </h2>
      <p class="text-gray-500 max-w-2xl mx-auto">
        Solusi komprehensif yang dirancang khusus untuk memenuhi kebutuhan bisnis Anda
      </p>
    </div>

<!-- Produk / Layanan (Dinamis) -->
   @if($services->count())
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @foreach($services as $service)
      <div class="bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition">
        <h3 class="font-semibold text-xl mb-3 text-gray-900">
          {{ $service->nama_layanan }}
        </h3>
        <p class="text-gray-600 text-sm leading-relaxed">
          {{ $service->deskripsi }}
        </p>
      </div>
    @endforeach
      </div>
    @else
      <p class="text-center text-gray-500">
        Belum ada layanan yang tersedia.
      </p>
    @endif

  </div>
</section>

<!-- Artikel Terbaru -->
<section id="artikel" class="bg-white py-24">
  <div class="max-w-7xl mx-auto px-6">

    <!-- Heading -->
    <div class="text-center mb-16">
      <p class="text-green-600 font-semibold tracking-wide mb-2">BERITA & ARTIKEL</p>
      <h2 class="text-4xl font-bold text-gray-900 mb-4">Artikel Terbaru</h2>
      <p class="text-gray-500 max-w-2xl mx-auto">
        Baca artikel terbaru kami tentang industri, teknologi, dan tips bisnis
      </p>
    </div>
    <!-- Artikel Lainnya -->
    <div class="grid md:grid-cols-3 gap-8">
      @foreach($artikels as $artikel)
        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
          <img
            src="{{ asset('storage/' . $artikel->path_img) }}"
            alt="{{ $artikel->judul }}"
            class="w-full h-48 object-cover"
          />
          <div class="p-6">
            <span class="inline-block mb-2 px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full">
              Bisnis
            </span>
            <h4 class="font-bold text-lg mb-2">
              {{ $artikel->judul }}
            </h4>
            <p class="text-sm text-gray-600 mb-4">
              {{ Str::limit($artikel->deskripsi, 80) }}
            </p>
            <div class="flex items-center justify-between text-xs text-gray-500">
              <span>{{ $artikel->created_at->format('d M Y') }}</span>
              <button 
                onclick="openModal({{ $artikel->id }}, '{{ addslashes($artikel->judul) }}', '{{ addslashes($artikel->deskripsi) }}', '{{ asset('storage/' . $artikel->path_img) }}', '{{ $artikel->created_at->format('d M Y') }}')" 
                class="text-green-600 font-semibold hover:underline cursor-pointer"
              >
                Baca Artikel →
              </button>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- Modal Detail Artikel -->
<div id="artikelModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
    <!-- Modal Header -->
    <div class="sticky top-0 bg-white border-b px-6 py-4 flex justify-between items-center">
      <h3 class="text-xl font-bold text-gray-900">Detail Artikel</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">
        ×
      </button>
    </div>

    <!-- Modal Content -->
    <div class="p-6">
      <!-- Artikel Image -->
      <img 
        id="modalImage" 
        src="" 
        alt="" 
        class="w-full h-64 object-cover rounded-xl mb-6"
      />

      <!-- Artikel Meta -->
      <div class="flex items-center gap-4 mb-4">
        <span class="inline-block px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full">
          Bisnis
        </span>
        <span id="modalDate" class="text-sm text-gray-500"></span>
      </div>

      <!-- Artikel Title -->
      <h2 id="modalTitle" class="text-3xl font-bold text-gray-900 mb-4"></h2>

      <!-- Artikel Content -->
      <div id="modalContent" class="text-gray-600 leading-relaxed space-y-4"></div>
    </div>

    <!-- Modal Footer -->
    <div class="border-t px-6 py-4 bg-gray-50 rounded-b-2xl">
      <button 
        onclick="closeModal()" 
        class="w-full bg-green-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-green-700 transition"
      >
        Tutup
      </button>
    </div>
  </div>
</div>


<!-- Galeri Kegiatan -->
<section id="galeri" class="bg-[#f7f9fc] py-24">
  <div class="max-w-7xl mx-auto px-6">

    <!-- Heading -->
    <div class="text-center mb-16">
      <p class="text-green-600 font-semibold tracking-wide mb-2">
        DOKUMENTASI
      </p>
      <h2 class="text-4xl font-bold text-gray-900 mb-4">
        Galeri Kegiatan
      </h2>
      <p class="text-gray-500 max-w-2xl mx-auto">
        Lihat berbagai kegiatan dan pencapaian kami dalam membangun bisnis
        yang berkelanjutan
      </p>
    </div>

    <!-- Grid Galeri -->
    @if($galeris->count())
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($galeris as $galeri)
          <div class="group relative overflow-hidden rounded-2xl shadow-lg bg-white">
            
            <!-- Image -->
            <img
              src="{{ asset('storage/' . $galeri->path_img) }}"
              alt="{{ $galeri->judul }}"
              class="w-full h-[260px] object-cover transition-transform duration-500 group-hover:scale-110"
            />

            <!-- Overlay -->
            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition duration-300"></div>

          </div>
        @endforeach
      </div>
    @else
      <p class="text-center text-gray-500">Belum ada galeri kegiatan.</p>
    @endif

  </div>
</section>

    <!-- Heading -->
    <div class="text-center mb-16">
      <p class="text-green-600 font-semibold tracking-wide mb-2">HUBUNGI KAMI</p>
      <h2 class="text-4xl font-bold text-gray-900 mb-4">Kontak Kami</h2>
      <p class="text-gray-500 max-w-2xl mx-auto">
        Kami siap membantu Anda. Jangan ragu untuk menghubungi kami kapan saja
      </p>
    </div>
  <!-- Kontak -->
<section id="kontak" class="max-w-7xl mx-auto px-6 py-16">
  <div class="grid md:grid-cols-2 gap-12 items-center">

    <!-- Informasi Kontak (Kiri) -->
    <div>
      <h3 class="text-2xl font-bold text-gray-900 mb-6">
        Informasi Kontak
      </h3>

      <div class="space-y-4 text-gray-600">
        <p>
          <span class="font-semibold text-gray-900">Alamat:</span><br>
          Jl. Raya Padjajaran No. 88 F, Bogor, Indonesia 16153
        </p>
        <p>
          <span class="font-semibold text-gray-900">Email:</span><br>
          info@solusikoneksianda.co.id
        </p>
        <p>
          <span class="font-semibold text-gray-900">Telepon:</span><br>
          (0251) 123456
        </p>
      </div>
    </div>

    <!-- Google Maps (Kanan) -->
    <div class="w-full h-[350px] rounded-2xl overflow-hidden shadow-lg">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.5243730703046!2d106.80440497404746!3d-6.581543593411956!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c42e085514db%3A0xc0e7670544320099!2sJl.%20Raya%20Pajajaran%20No.88f%2C%20RT.01%2FRW.07%2C%20Bantarjati%2C%20Kec.%20Bogor%20Utara%2C%20Kota%20Bogor%2C%20Jawa%20Barat%2016153!5e0!3m2!1sid!2sid!4v1765855055863!5m2!1sid!2sid"
        class="w-full h-full border-0"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

  </div>
</section>


  <!-- Footer -->
  <footer class="bg-green-900 text-white text-center py-4">
    <p>&copy; 2025 PT Solusi Koneksi Anda</p>
  </footer>

  <!-- JavaScript untuk Modal -->
  <script>
    function openModal(id, judul, deskripsi, image, tanggal) {
      const modal = document.getElementById('artikelModal');
      const modalTitle = document.getElementById('modalTitle');
      const modalContent = document.getElementById('modalContent');
      const modalImage = document.getElementById('modalImage');
      const modalDate = document.getElementById('modalDate');

      modalTitle.textContent = judul;
      modalContent.innerHTML = '<p>' + deskripsi + '</p>';
      modalImage.src = image;
      modalImage.alt = judul;
      modalDate.textContent = tanggal;

      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }

    function closeModal() {
      const modal = document.getElementById('artikelModal');
      modal.classList.add('hidden');
      document.body.style.overflow = 'auto';
    }

    // Close modal when clicking outside
    document.getElementById('artikelModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeModal();
      }
    });

    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeModal();
      }
    });
  </script>

</body>
</html>