/**
 * Main JavaScript - Warung Senja Sore
 */

document.addEventListener('DOMContentLoaded', function() {
    // 1. Inisialisasi Lucide Icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // 2. Mobile Menu Toggle (Customer)
    const mobileToggle = document.querySelector('.mobile-toggle');
    const navbarMenu = document.querySelector('.navbar-menu');
    
    if (mobileToggle && navbarMenu) {
        mobileToggle.addEventListener('click', function() {
            navbarMenu.classList.toggle('show');
            // Toggle icon menu/x
            const icon = this.querySelector('.lucide');
            if (navbarMenu.classList.contains('show')) {
                icon.setAttribute('data-lucide', 'x');
            } else {
                icon.setAttribute('data-lucide', 'menu');
            }
            lucide.createIcons({ icons: { x: lucide.icons.x, menu: lucide.icons.menu }});
        });
    }

    // 3. Admin Mobile Sidebar Toggle
    const adminToggle = document.querySelector('.admin-mobile-toggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    
    if (adminToggle && adminSidebar) {
        adminToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768 && 
                adminSidebar.classList.contains('show') && 
                !adminSidebar.contains(e.target) && 
                !adminToggle.contains(e.target)) {
                adminSidebar.classList.remove('show');
            }
        });
    }

    // 4. Auto-dismiss Toast Notifications
    const toasts = document.querySelectorAll('.toast');
    toasts.forEach(toast => {
        // Hapus elemen dari DOM setelah animasi fadeOut selesai (sekitar 4 detik)
        setTimeout(() => {
            if(toast && toast.parentNode) {
                toast.remove();
            }
        }, 4000);
    });

    // 5. Konfirmasi Hapus
    const deleteForms = document.querySelectorAll('.form-delete');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini? Aksi ini tidak dapat dibatalkan.')) {
                e.preventDefault();
            }
        });
    });

    // 6. Scroll Animations (Intersection Observer)
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };
    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                // Optional: stop observing if you want it to animate only once
                observer.unobserve(entry.target); 
            }
        });
    }, observerOptions);

    const animatedElements = document.querySelectorAll('.fade-up, .zoom-in');
    animatedElements.forEach(el => observer.observe(el));
});

/**
 * Update Cart Item via AJAX
 */
function updateCart(productId, action, currentQty) {
    let newQty = currentQty;
    if (action === 'increase') newQty++;
    if (action === 'decrease') newQty--;

    fetch(window.location.origin + '/warung-senja/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=update&product_id=${productId}&quantity=${newQty}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload(); // Reload halaman untuk update tampilan keranjang
        } else {
            alert(data.message || 'Gagal mengupdate keranjang');
        }
    })
    .catch(error => console.error('Error:', error));
}

/**
 * Toggle Wishlist via AJAX
 */
function toggleWishlist(productId, element) {
    fetch(window.location.origin + '/warung-senja/api/wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Toggle the heart icon visually based on response
            let icon = element.querySelector('svg') || element.querySelector('i');
            if (data.action === 'added') {
                icon.style.fill = 'var(--color-danger)';
                icon.style.color = 'var(--color-danger)';
            } else {
                icon.style.fill = 'none';
                icon.style.color = 'var(--color-text-primary)';
            }
            
            // Optionally, we could update the badge count if we can query it easily, but a reload might be cleaner for the badge.
            // For now, visual feedback on the heart is sufficient.
            if (data.message) {
                // If on wishlist page and removed, maybe remove the card or reload
                if (window.location.href.includes('wishlist.php') && data.action === 'removed') {
                    window.location.reload();
                }
            }
        } else {
            if (data.message === 'unauthorized') {
                alert('Silakan login terlebih dahulu untuk menambahkan ke wishlist.');
                window.location.href = window.location.origin + '/warung-senja/pages/auth/login.php';
            } else {
                alert(data.message || 'Terjadi kesalahan.');
            }
        }
    })
    .catch(error => console.error('Error:', error));
}
