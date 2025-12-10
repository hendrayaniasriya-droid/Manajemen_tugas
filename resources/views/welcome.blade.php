<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>M-Tugas | Beranda</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="{{ asset('enno/assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('enno/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('enno/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('enno/assets/css/main.css') }}" rel="stylesheet">

  <style>
    .enno-table-wrapper {
      padding: 20px;
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
      overflow-x: auto;
      transition: all 0.3s ease;
    }

    .enno-table-wrapper:hover {
      box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
    }

    .enno-table {
      width: 100%;
      border-collapse: collapse;
      font-family: "poppins", sans-serif;
      font-size: 14px;
    }

    .enno-table thead {
      background: #10c98d;
      color: #fff;
    }

    .enno-table thead th {
      padding: 14px;
      font-weight: 600;
      text-align: left;
    }

    .enno-table tbody tr {
      border-bottom: 1px solid #f0f0f0;
      transition: 0.2s ease;
    }

    .enno-table tbody tr:hover {
      background: #f8fffb;
    }

    .enno-table td {
      padding: 12px 14px;
      color: #333;
    }

    .status {
      padding: 4px 12px;
      border-radius: 11px;
      font-size: 12px;
      font-weight: 500;
      color: #fff;
    }

    /* Search Box Styling */
    .search-wrapper {
      max-width: 600px;
      margin: 0 auto 30px;
    }

    .search-box {
      display: flex;
      align-items: center;
      background: #ffffff;
      border-radius: 50px;
      padding: 8px 20px;
      box-shadow: 0 4px 15px rgba(16, 201, 141, 0.15);
      transition: all 0.3s ease;
    }

    .search-box:hover {
      box-shadow: 0 6px 20px rgba(16, 201, 141, 0.25);
      transform: translateY(-2px);
    }

    .search-box i {
      color: #10c98d;
      font-size: 20px;
      margin-right: 10px;
    }

    .search-box input {
      border: none;
      outline: none;
      flex: 1;
      font-size: 15px;
      padding: 8px;
    }

    .search-box .btn {
      border-radius: 25px;
      padding: 8px 25px;
      margin-left: 10px;
      font-size: 14px;
      font-weight: 600;
    }

    .search-box .btn-primary {
      background: #10c98d;
      border: none;
    }

    .search-box .btn-primary:hover {
      background: #0ea876;
    }

    .search-box .btn-secondary {
      background: #6c757d;
      border: none;
    }

    /* Pagination Styling */
/* Pagination Styling - Enhanced Version */
.pagination-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-top: 30px;
  padding: 20px 0;
}

.pagination-wrapper nav {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 15px;
}

/* Info text styling */
.pagination-wrapper p {
  margin: 0;
  color: #666;
  font-size: 14px;
  font-weight: 500;
}

/* Pagination list */
.pagination {
  display: flex;
  gap: 8px;
  list-style: none;
  padding: 0;
  margin: 0;
  align-items: center;
  flex-wrap: wrap;
  justify-content: center;
}

.pagination .page-item {
  margin: 0;
}

.pagination .page-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 40px;
  height: 40px;
  padding: 8px 12px;
  border-radius: 8px;
  color: #666;
  background: #ffffff;
  border: 2px solid #e0e0e0;
  text-decoration: none;
  transition: all 0.3s ease;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
}

.pagination .page-link:hover {
  background: #f8fffb;
  border-color: #10c98d;
  color: #10c98d;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(16, 201, 141, 0.2);
}

.pagination .page-item.active .page-link {
  background: linear-gradient(135deg, #10c98d 0%, #0ea876 100%);
  color: white;
  border-color: #10c98d;
  box-shadow: 0 4px 15px rgba(16, 201, 141, 0.3);
}

.pagination .page-item.disabled .page-link {
  color: #ccc;
  cursor: not-allowed;
  background: #f5f5f5;
  border-color: #e0e0e0;
}

.pagination .page-item.disabled .page-link:hover {
  transform: none;
  box-shadow: none;
  background: #f5f5f5;
  border-color: #e0e0e0;
}

/* Previous & Next buttons special styling */
.pagination .page-item:first-child .page-link,
.pagination .page-item:last-child .page-link {
  font-weight: 700;
  padding: 8px 16px;
}

/* Responsive */
@media (max-width: 576px) {
  .pagination .page-link {
    min-width: 35px;
    height: 35px;
    padding: 6px 10px;
    font-size: 13px;
  }

  .pagination {
    gap: 5px;
  }
}
    /* Badge Enhanced */
    .badge {
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
    }

    .badge.bg-primary {
      background: linear-gradient(135deg, #10c98d 0%, #0ea876 100%);
      color: white;
    }

    .badge.bg-danger {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
      color: white;
    }

    .badge.bg-success {
      background: linear-gradient(135deg, #51cf66 0%, #37b24d 100%);
      color: white;
    }
  </style>
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="#" class="logo d-flex align-items-center me-auto">
        <h1 class="sitename">M-Tugas</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Beranda</a></li>
          <li><a href="#about">Tentang Kita</a></li>
          <li><a href="#activity">Aktivitas</a></li>
          <li><a href="#contact">Kontak</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      @auth
        <a class="btn-getstarted" href="{{ route ('dashboard') }}">Dashboard</a>
      @else
        <a class="btn-getstarted" href="{{ route ('login') }}">Login</a>
        <a class="btn-getstarted" href="{{ route ('register') }}">Register</a>
      @endauth

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="fade-up">
            <h1>M-Tugas</h1>
            <p>Aplikasi Manajemen Tugas</p>
            <div class="d-flex">
              @auth
                <a href="{{ route('dashboard') }}" class="btn-get-started">Dashboard</a>
              @else
                <a href="{{ route('login') }}" class="btn-get-started">Login</a>
              @endauth
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="100">
            <img src="{{ asset('enno/assets/img/hero-img.png') }}" class="img-fluid animated" alt="">
          </div>
        </div>
      </div>
    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">
      <div class="container section-title" data-aos="fade-up">
        <span>Tentang Kita<br></span>
        <h2>Tentang Kita</h2>
        <p>M-Tugas adalah platform manajemen tugas yang dibuat untuk membantu pengguna mengatur pekerjaan, proyek, dan aktivitas harian dengan lebih mudah dan terstruktur. Dengan tampilan yang sederhana namun modern, M-Tugas menghadirkan pengalaman yang cepat, efisien, dan nyaman untuk pelajar, pekerja, maupun tim.</p>
      </div>

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
          </div>
          <div class="col-lg-xl-12 content" data-aos="fade-up" data-aos-delay="200">
            <h3>VISI DAN MISI</h3>
            <p>VISI</p>
            <ul>
              <li><span>Menjadi platform manajemen tugas yang mudah digunakan dan membantu pengguna bekerja secara lebih teratur, efisien, dan produktif.</span></li>
            </ul>
            <p>MISI</p>
            <ul>
              <li><i class="bi bi-check2-all"></i> <span>Menyediakan antarmuka yang sederhana, ringan, dan mudah dipahami.</span></li>
              <li><i class="bi bi-check2-all"></i> <span>Membantu pengguna mengatur dan memprioritaskan tugas secara terstruktur.</span></li>
              <li><i class="bi bi-check2-all"></i> <span>Mempermudah pengguna dalam melihat, menambah, dan mengelola tugas harian maupun proyek.</span></li>
              <li><i class="bi bi-check2-all"></i> <span>Mendukung kolaborasi antar pengguna melalui pengelolaan tugas dan proyek yang jelas.</span></li>
              <li><i class="bi bi-check2-all"></i> <span>Mengembangkan fitur secara berkelanjutan agar tetap relevan dengan kebutuhan pengguna.</span></li>
            </ul>
          </div>
        </div>
      </div>
    </section><!-- /About Section -->

    <!-- Activity Section -->
    <section id="activity" class="activity section">
      <div class="container section-title" data-aos="fade-up">
        <span>Aktivitas<br></span>
        <h2>Aktivitas</h2>
        <p>Lihat aktivitas tugas karyawan yang sedang berjalan</p>
      </div>

      <div class="container" data-aos="fade-up">
        
        <!-- Search Box -->
        <div class="search-wrapper mb-4">
          <form action="{{ route('welcome') }}" method="GET">
            <div class="search-box">
              <i class="bi bi-search"></i>
              <input type="text" name="search" class="form-control" placeholder="Cari nama karyawan..." value="{{ request('search') }}">
              <button type="submit" class="btn btn-primary">Cari</button>
              @if(request('search'))
                <a href="{{ route('welcome') }}" class="btn btn-secondary">Reset</a>
              @endif
            </div>
          </form>
        </div>

        <!-- Table with Shadow -->
        <div class="enno-table-wrapper">
          <table class="enno-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Tugas</th>
                <th>Keterangan</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @php $no = ($users->currentPage() - 1) * $users->perPage() + 1; @endphp
              @forelse($users as $user)
                @if($user->tugas->count() > 0)
                  @foreach($user->tugas as $t)
                  <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{$user->nama}}</td>
                    <td>{{$t->tugas->tugas ?? '-'}}</td>
                    <td>{{$t->keterangan ?? '-'}}</td>
                    <td>{{$t->tanggal_mulai ?? '-'}}</td>
                    <td>{{$t->tanggal_selesai ?? '-'}}</td>
                    <td class="text-center">
                      <span class="badge bg-primary">Sedang Dikerjakan</span>
                    </td>
                  </tr>
                  @endforeach
                @else
                  <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{$user->nama}}</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td class="text-center">
                      <span class="badge bg-danger">Belum Ditugaskan</span>
                    </td>
                  </tr>
                @endif
              @empty
                <tr>
                  <td colspan="7" class="text-center py-4">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <p class="mt-2">Tidak ada data ditemukan</p>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
<!-- Pagination -->
<div class="pagination-wrapper mt-4">
  @if ($users->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation">
      {{-- Results Info --}}
      <p>
        Showing 
        <span style="font-weight: 700; color: #10c98d;">{{ $users->firstItem() ?? 0 }}</span> 
        to 
        <span style="font-weight: 700; color: #10c98d;">{{ $users->lastItem() ?? 0 }}</span> 
        of 
        <span style="font-weight: 700; color: #10c98d;">{{ $users->total() }}</span> 
        results
      </p>

      {{-- Pagination Links --}}
      <ul class="pagination">
        {{-- Previous Page Link --}}
        @if ($users->onFirstPage())
          <li class="page-item disabled" aria-disabled="true">
            <span class="page-link">« Previous</span>
          </li>
        @else
          <li class="page-item">
            <a class="page-link" href="{{ $users->previousPageUrl() }}" rel="prev">« Previous</a>
          </li>
        @endif

        {{-- Pagination Elements --}}
        @php
          $currentPage = $users->currentPage();
          $lastPage = $users->lastPage();
          $start = max(1, $currentPage - 2);
          $end   = min($lastPage, $currentPage + 2);
        @endphp

        {{-- First Page --}}
        @if ($start > 1)
          <li class="page-item">
            <a class="page-link" href="{{ $users->url(1) }}">1</a>
          </li>
          @if ($start > 2)
            <li class="page-item disabled">
              <span class="page-link">...</span>
            </li>
          @endif
        @endif

        {{-- Page Numbers --}}
        @for ($page = $start; $page <= $end; $page++)
          @if ($page == $currentPage)
            <li class="page-item active" aria-current="page">
              <span class="page-link">{{ $page }}</span>
            </li>
          @else
            <li class="page-item">
              <a class="page-link" href="{{ $users->url($page) }}">{{ $page }}</a>
            </li>
          @endif
        @endfor

        {{-- Last Page --}}
        @if ($end < $lastPage)
          @if ($end < $lastPage - 1)
            <li class="page-item disabled">
              <span class="page-link">...</span>
            </li>
          @endif
          <li class="page-item">
            <a class="page-link" href="{{ $users->url($lastPage) }}">{{ $lastPage }}</a>
          </li>
        @endif

        {{-- Next Page Link --}}
        @if ($users->hasMorePages())
          <li class="page-item">
            <a class="page-link" href="{{ $users->nextPageUrl() }}" rel="next">Next »</a>
          </li>
        @else
          <li class="page-item disabled" aria-disabled="true">
            <span class="page-link">Next »</span>
          </li>
        @endif
      </ul>
    </nav>
  @endif
</div>

      </div>
    </section><!-- /Activity Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">
      <div class="container section-title" data-aos="fade-up">
        <span>Kontak</span>
        <h2>Kontak</h2>
        <p>Tim kami siap membantu kebutuhan Anda terkait penggunaan aplikasi M-Tugas.</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-xl-12">
            <div class="info-wrap">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3>Address</h3>
                  <p>Jl. Talaga Bantarujeg, Mekarraharja, Kec. Talaga, Kabupaten Majalengka, Jawa Barat 45463</p>
                </div>
              </div>

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                  <h3>Call Us</h3>
                  <p>+1 5589 55488 55</p>
                </div>
              </div>

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3>Email Us</h3>
                  <p>mtugas@gmail.com</p>
                </div>
              </div>

              <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.270411671049!2d108.28919687356637!3d-6.977387368321346!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f3bd1661739f7%3A0x494597a8fa250a4d!2sSMK%20Negeri%201%20Talaga%20Campus%202!5e0!3m2!1sid!2sid!4v1764304824419!5m2!1sid!2sid"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
              </iframe>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer">
    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">eNno</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">ymaasr</a> Distributed by PPLG SMKN 1 TALAGA
      </div>
    </div>
  </footer>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <div id="preloader"></div>

  <script src="{{ asset('enno/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('enno/assets/js/main.js') }}"></script>

</body>
</html>