<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Sepatu</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
    <body>     
        <?php session_start(); ?>
        <!-- Navbar -->
      
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <?php if(!isset($_SESSION['status']) || $_SESSION['status'] !== 'login'): ?>
                <a href="login.php" class="btn btn-warning btn-sm">Login</a>
            <?php endif; ?>
            <div class="container">
                <a class="navbar-brand" href="#">CIBADUYUT SHOES</a>
                <button class="navbar-toggler" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#navbarNav">

                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <button class="btn btn-outline-warning btn-sm me-2"
                    data-bs-toggle="modal"
                    data-bs-target="#wishlistModal"
                    onclick="tampilkanWishlist()"
                    >
                        Wishlist (<span id="wishlist-count">0</span>)
                </button>
                    <button id="btn-theme" class="btn btn-outline-light btn-sm">
                        Dark Mode
                    </button>
                    <?php if(isset($_SESSION['status']) && $_SESSION['status'] === 'login'): ?>
                        <a href="contoller/logout.php" class="btn btn-warning btn-sm">Logout</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>

        <!-- Alert Messages -->
        <div class="container mt-3">
            <?php if(isset($_GET['pesan'])): ?>
                <?php if($_GET['pesan'] === 'gagal'): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Login Gagal!</strong> Username atau password salah.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif($_GET['pesan'] === 'logout'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Logout Berhasil!</strong> Anda telah keluar dari sistem.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <?php if(isset($_SESSION['status']) && $_SESSION['status'] === 'login'): ?>
            <!-- Hero Section -->
            <div class="hero text-center text-white d-flex align-items-center">
                <div class="container">
                <h1>Selamat datang di Sistem Manajemen Sepatu</h1>
                <p>Kelola data sepatu dengan mudah.</p>
                </div>
            </div>

            <!-- Dashboard -->
            <div class="container my-5">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="card dashboard-card">
                            <div class="card-body">
                                <h5>Total Produk</h5>
                                <h12>12</h12>
                            </div>
                        </div>  
                    </div>
                    <div class="col-md-4">
                        <div class="card dashboard-card">
                            <div class="card-body">
                                <h5>Stok Tersedia</h5>
                                <h12>85</h12>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card dashboard-card">
                            <div class="card-body">
                                <h5>Kategori</h5>
                                <h12>3</h12>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Sepatu -->
            <div class="container mt-5">
                <h3 class="mb-4">Daftar Sepatu</h3>
                <div class="row" id="container-barang">
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="assets\NIKE_P_6000.jpg" class="card-img-top"/>
                            <div class="card-body">
                                <h5 class="card-title">Nike P 6000</h5>
                                <p class="card-text">Harga: Rp 1.420.000</p>
                                <p class="card-text">Stok: 10</p>
                                <div class="d-flex justify-content-between">
                                    <button class="btn btn-primary btn-detail w-50 me-2">Beli</button>
                                    <button class="btn btn-outline-danger btn-wishlist w-50">Wishlist</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                    <div class="card mb-4">
                        <img src="assets\AIR_FORCE_1.jpg" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Nike Air Force 1</h5>
                            <p class="card-text">Harga: Rp 1.529.000</p>
                            <p class="card-text">Stok: 7</p>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-primary btn-detail w-50 me-2">Beli</button>
                                <button class="btn btn-outline-danger btn-wishlist w-50">Wishlist</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card mb-4">
                        <img src="assets\AIR_JORDAN_1_LOW.jpg" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Nike Air Jordan 1 Low</h5>
                            <p class="card-text">Harga: Rp 1.729.000</p>
                            <p class="card-text">Stok: 10</p>   
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-primary btn-detail w-50 me-2">Beli</button>
                                <button class="btn btn-outline-danger btn-wishlist w-50">Wishlist</button>
                            </div>
                        </div>
                    </div>
                </div>               
            </div>
            <div class="modal fade" id="wishlistModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Daftar Wishlist Saya</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                                </div>
                                <div class="modal-body">
                                    <ul id="daftar-wishlist" class="list-group"></ul>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    <button type="button" class="btn btn-danger" onclick="hapusWishlist()">Hapus Wishlist</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- Form Tambah Sepatu -->
            <div class="container mt-5 mb-5">
                <h3 class="mb-4">Tambah Sepatu</h3>
                
                <div class="card p-4">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Nama Sepatu</label>
                            <input type="text" class="form-control" placeholder="Masukkan nama sepatu"/>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" class="form-control" placeholder="Masukkan harga sepatu"/>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" placeholder="Masukkan jumlah stok"/>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select">
                            <option>Running</option>
                            <option>Basketball</option>
                            <option>Casual</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Simpan</button>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-dark text-white text-center py-3"> 2026 Sistem Manajemen Sepatu Cibaduyut</footer>

        <?php else: ?>
            <!-- Login Form Section -->
            <div class="container mt-5 mb-5">
                <div class="row justify-content-center">
                    <div class="col-md-5">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title text-center mb-4">Login</h4>
                                <form method="POST" action="contoller/proses_login.php">
                                    <div class="mb-3">
                                        <label class="form-label">Username:</label>
                                        <input type="text" name="username" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password:</label>
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input type="checkbox" name="Remember" class="form-check-input">
                                        <label class="form-check-label">Remember Me</label>
                                    </div>
                                    <button type="submit" class="btn btn-warning w-100">
                                        Login
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Footer -->
        <footer class="bg-dark text-white text-center py-3"> 2026 Sistem Manajemen Sepatu Cibaduyut</footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Custom JS -->
        <script src="script.js"></script>
    </body>
</html>