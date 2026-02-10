// Efek scroll navbar
window.onscroll = function() {
    const nav = document.getElementById('navbar');
    if (!nav) return;
    
    if (window.scrollY > 50) {
        nav.classList.add('navbar-fixed', 'py-3', 'shadow-2xl');
        nav.classList.remove('py-4');
    } else {
        nav.classList.remove('navbar-fixed', 'py-3', 'shadow-2xl');
        nav.classList.add('py-4');
    }
};

// Smooth Scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            e.preventDefault();
            targetElement.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Alert Tambah ke Keranjang (Halaman Welcome)
document.addEventListener('click', function(e) {
    const cartBtn = e.target.closest('.product-card button');
    if (cartBtn) {
        Swal.fire({
            title: 'Ditambahkan ke Keranjang!',
            text: 'Alat telah ditambahkan ke keranjang penyewaan',
            icon: 'success',
            confirmButtonColor: '#56b949',
            confirmButtonText: 'OK'
        });
    }
});

// =========================================
// LOGIKA LOGOUT DENGAN SWEETALERT
// =========================================
document.addEventListener('click', function(e) {
    // Cek apakah yang diklik adalah tombol logout (atau anak elemennya)
    const logoutBtn = e.target.closest('#logoutButton');
    if (!logoutBtn) return;

    // Cegah submit form langsung
    e.preventDefault();

    // Tampilkan SweetAlert Konfirmasi
    Swal.fire({
        title: 'Yakin ingin keluar?',
        text: "Sesi Anda akan berakhir.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444', // Merah
        cancelButtonColor: '#64748B', // Abu-abu
        confirmButtonText: 'Ya, Logout!',
        cancelButtonText: 'Batal',
        background: '#18181b', // Warna background gelap (zinc-900) agar sesuai tema
        color: '#ffffff' // Warna teks putih
    }).then((result) => {
        if (result.isConfirmed) {
            // Cari form logout terdekat dan submit
            const form = logoutBtn.closest('form');
            if (form) {
                form.submit();
            } else {
                // Fallback jika tombol tidak di dalam form (tapi di kasus ini di dalam form)
                // Kita buat form dinamis
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                const dynamicForm = document.createElement('form');
                dynamicForm.method = 'POST';
                dynamicForm.action = '/logout';
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken;
                
                dynamicForm.appendChild(csrfInput);
                document.body.appendChild(dynamicForm);
                dynamicForm.submit();
            }
        }
    });
});

// Konfirmasi Hapus Data Global
window.konfirmasiHapus = function(id, url, namaItem) {
    Swal.fire({
        title: 'Hapus Data?',
        text: "Anda akan menghapus " + namaItem + ". Data tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#64748B',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        background: '#18181b',
        color: '#ffffff'
    }).then((result) => {
        if (result.isConfirmed) {
            let form = document.createElement('form');
            form.action = url;
            form.method = 'POST';

            let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.innerHTML = `
                <input type="hidden" name="_token" value="${csrfToken}">
                <input type="hidden" name="_method" value="DELETE">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    })
};

/* =========================================
   SISTEM POPUP (MODAL) DENGAN ANIMASI
   ========================================= */

function animateModal(modalId, show) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    
    const content = modal.querySelector('div'); 

    if (show) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modal.classList.add('opacity-100');
            if(content) {
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }
        }, 10);
    } else {
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        if(content) {
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
        }
        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }, 300); 
    }
}

// --- LOGIKA KATEGORI ---
window.toggleModalKategori = function() {
    const modal = document.getElementById('modalKategori');
    const shouldOpen = modal.classList.contains('hidden');
    animateModal('modalKategori', shouldOpen);
};

window.toggleModalEditKategori = function(id = null, nama = null) {
    const modal = document.getElementById('modalEditKategori');
    const shouldOpen = modal.classList.contains('hidden');

    if (id && nama) {
        const form = document.getElementById('formEditKategori');
        const input = document.getElementById('edit_nama_kategori');
        if(form) form.action = `/kategori/${id}`;
        if(input) input.value = nama;
    }
    
    animateModal('modalEditKategori', shouldOpen);
};

// --- LOGIKA ALAT ---
window.toggleModal = function() {
    const modal = document.getElementById('modalAlat');
    if (!modal) return;

    if (modal.classList.contains('transition-all')) {
        const shouldOpen = modal.classList.contains('hidden');
        animateModal('modalAlat', shouldOpen);
    } else {
        modal.classList.toggle('hidden');
        modal.classList.toggle('flex');
    }
};

window.toggleModalEdit = function(id = null, nama = null, kategori = null, deskripsi = null, harga = null, stok_total = null, stok_tersedia = null) {
    const modal = document.getElementById('modalEditAlat');
    if (!modal) return;
    
    if (id) {
        document.getElementById('edit_nama_alat').value = nama;
        document.getElementById('edit_kategori_id').value = kategori;
        document.getElementById('edit_deskripsi').value = deskripsi;
        document.getElementById('edit_harga_sewa').value = harga;
        document.getElementById('edit_stok_total').value = stok_total;
        document.getElementById('edit_stok_tersedia').value = stok_tersedia;
        const form = document.getElementById('formEditAlat');
        if(form) form.action = "alat/" + id;
    }

    if (modal.classList.contains('transition-all')) {
        const shouldOpen = modal.classList.contains('hidden');
        animateModal('modalEditAlat', shouldOpen);
    } else {
        modal.classList.toggle('hidden');
        modal.classList.toggle('flex');
    }
};

window.toggleModalDetailAlat = function(nama = null, kategori = null, deskripsi = null, harga = null, stok_total = null, stok_tersedia = null, foto = null) {
    const modal = document.getElementById('modalDetailAlat');
    if (!modal) return;

    if (nama) {
        // Isi data ke dalam modal detail
        document.getElementById('detail_nama_alat').innerText = nama;
        document.getElementById('detail_kategori').innerText = kategori;
        document.getElementById('detail_deskripsi').innerText = deskripsi || '-';
        
        // Format Harga
        const formattedHarga = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(harga);
        document.getElementById('detail_harga').innerText = formattedHarga + ' / Hari';
        
        // Stok
        document.getElementById('detail_stok').innerText = `${stok_tersedia} Tersedia / ${stok_total} Total`;

        // Handle Foto
        const imgElement = document.getElementById('detail_foto');
        const placeholderElement = document.getElementById('detail_foto_placeholder');
        
        if (foto) {
            imgElement.src = "/storage/" + foto;
            imgElement.classList.remove('hidden');
            placeholderElement.classList.add('hidden');
        } else {
            imgElement.src = "";
            imgElement.classList.add('hidden');
            placeholderElement.classList.remove('hidden');
        }
    }

    const shouldOpen = modal.classList.contains('hidden');
    animateModal('modalDetailAlat', shouldOpen);
}


// --- LOGIKA USER ---
window.toggleModalUser = function() {
    const modal = document.getElementById('modalUser');
    if (!modal) return;

    const shouldOpen = modal.classList.contains('hidden');
    if (modal.classList.contains('transition-all')) {
        animateModal('modalUser', shouldOpen);
    } else {
        modal.classList.toggle('hidden');
        modal.classList.toggle('flex');
    }
};

window.toggleModalEditUser = function(id = null, nama = null, username = null, role = null) {
    const modal = document.getElementById('modalEditUser');
    if (!modal) return;
    
    if (id) {
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_username').value = username;
        document.getElementById('edit_role').value = role;
        const form = document.getElementById('formEditUser');
        if(form) form.action = "/user/" + id;
    }

    if (modal.classList.contains('transition-all')) {
        animateModal('modalEditUser', modal.classList.contains('hidden'));
    } else {
        modal.classList.toggle('hidden');
        modal.classList.toggle('flex');
    }
};

// pimjamalat
