// ===============================
// UPDATE BADGE WISHLIST
// ===============================
function updateBadgeWishlist() {
    let wishlist = JSON.parse(sessionStorage.getItem('wishlist')) || [];
    document.getElementById('wishlist-count').innerText = wishlist.length;
}


// ===============================
// AKTIFKAN TOMBOL WISHLIST
// ===============================
function aktifkanTombolWishlist() {

    const semuaTombolWishlist = document.querySelectorAll('.btn-wishlist');

    // Menghapus event lama dengan clone
    semuaTombolWishlist.forEach(function(button) {
        button.replaceWith(button.cloneNode(true));
    });

    const tombolBaru = document.querySelectorAll('.btn-wishlist');

    tombolBaru.forEach(function(button) {
        button.addEventListener('click', function(e) {

            const cardBody = e.target.closest('.card-body');
            const namaBarang = cardBody.querySelector('.card-title').innerText;

            let wishlist = JSON.parse(sessionStorage.getItem('wishlist')) || [];

            if (!wishlist.includes(namaBarang)) {

                wishlist.push(namaBarang);
                sessionStorage.setItem('wishlist', JSON.stringify(wishlist));

                alert(namaBarang + " berhasil ditambahkan ke Wishlist!");
                updateBadgeWishlist();

            } else {

                alert(namaBarang + " sudah ada di Wishlist kamu.");
            }

        });
    });
}


// ===============================
// TAMPILKAN WISHLIST DI MODAL
// ===============================
function tampilkanWishlist() {

    const daftarWishlist = document.getElementById('daftar-wishlist');
    let wishlist = JSON.parse(sessionStorage.getItem('wishlist')) || [];

    daftarWishlist.innerHTML = "";

    if (wishlist.length === 0) {

        let liKosong = document.createElement('li');
        liKosong.className = "list-group-item text-center text-muted";
        liKosong.innerText = "Belum ada barang di wishlist.";
        daftarWishlist.appendChild(liKosong);

    } else {

        wishlist.forEach(function(item) {

            let li = document.createElement('li');
            li.className = "list-group-item d-flex justify-content-between align-items-center";
            li.innerText = item;

            daftarWishlist.appendChild(li);
        });
    }
}


// ===============================
// HAPUS / KOSONGKAN WISHLIST
// ===============================
function hapusWishlist() {
    sessionStorage.removeItem('wishlist');
    updateBadgeWishlist();
    tampilkanWishlist();
}


// ===============================
// JALANKAN SAAT HALAMAN DIMUAT
// ===============================
updateBadgeWishlist();
aktifkanTombolWishlist();

// ===============================
// DARK / LIGHT THEME HANDLING
// ===============================
function applyTheme(theme) {
    document.body.classList.toggle('dark-mode', theme === 'dark');
    const btn = document.getElementById('btn-theme');
    if (btn) {
        btn.innerText = theme === 'dark' ? 'Light Mode' : 'Dark Mode';
    }
}

function toggleTheme() {
    let current = localStorage.getItem('theme') || 'light';
    current = current === 'light' ? 'dark' : 'light';
    localStorage.setItem('theme', current);
    applyTheme(current);
}

function initTheme() {
    const saved = localStorage.getItem('theme') || 'light';
    applyTheme(saved);
    const btn = document.getElementById('btn-theme');
    if (btn) {
        btn.addEventListener('click', toggleTheme);
    }
}

// initialize theme after other onload tasks
initTheme();