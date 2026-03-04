// Smooth scrolling for navigation links
document.querySelectorAll('nav a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const targetId = this.getAttribute('href').substring(1);
        const target = document.getElementById(targetId);

        if (target) {
            // Update active state immediately on click
            document.querySelectorAll('.nav-links a').forEach(link => link.classList.remove('active'));
            this.classList.add('active');

            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Lightbox functionality
let currentImageIndex = 0;
let images = [];
let titles = [];
let descriptions = [];

function openLightbox(element) {
    // Re-collect all portfolio items to build the gallery
    const allItems = document.querySelectorAll('.portfolio-card-vertical');
    images = [];
    titles = [];
    descriptions = [];

    // Find index of clicked element
    let startIndex = 0;

    allItems.forEach((item, index) => {
        const img = item.querySelector('img');
        const title = item.getAttribute('data-title');
        const desc = item.getAttribute('data-desc');

        // Prefer high-res if available via data-images (though here we just used the src)
        // Taking the logic from previous implementation:
        const imagesData = img.getAttribute('data-images');
        let imgSrc = img.src;
        if (imagesData) {
            const parsed = JSON.parse(imagesData);
            if (parsed.length > 0) imgSrc = parsed[0];
        }

        images.push(imgSrc);
        titles.push(title);
        descriptions.push(desc);

        if (item === element) {
            startIndex = index;
        }
    });

    currentImageIndex = startIndex;
    updateLightboxContent();
    document.getElementById('lightbox').style.display = 'block';
}

function updateLightboxContent() {
    document.getElementById('lightbox-img').src = images[currentImageIndex];
    document.getElementById('lightbox-title').textContent = titles[currentImageIndex];
    document.getElementById('lightbox-desc').textContent = descriptions[currentImageIndex];
}

function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
}

function changeImage(direction) {
    currentImageIndex += direction;
    if (currentImageIndex < 0) {
        currentImageIndex = images.length - 1;
    } else if (currentImageIndex >= images.length) {
        currentImageIndex = 0;
    }
    updateLightboxContent();
}

// Portfolio Slider Logic
document.addEventListener('DOMContentLoaded', function (e) {
    // Lightbox click outside
    const lightbox = document.getElementById('lightbox');
    if (lightbox) {
        lightbox.addEventListener('click', function (e) {
            if (e.target === this) {
                closeLightbox();
            }
        });
    }

    // Portfolio Slider
    const slider = document.getElementById('portfolio-slider');
    const prevBtn = document.getElementById('pf-prev');
    const nextBtn = document.getElementById('pf-next');

    if (slider && prevBtn && nextBtn) {
        nextBtn.addEventListener('click', () => {
            slider.scrollBy({ left: 320, behavior: 'smooth' });
        });

        prevBtn.addEventListener('click', () => {
            slider.scrollBy({ left: -320, behavior: 'smooth' });
        });
    }

    // Scroll Spy for Navigation
    // Mapping: section id → nav href yang harus aktif
    // clients-section dan quote-section keduanya menyalakan nav #portfolio
    const sectionNavMap = {
        'home': '#home',
        'about': '#about',
        'services': '#services',
        'clients-section': '#portfolio',  // Our Happy Clients → Portfolio aktif
        'quote-section': '#portfolio',  // Quote section    → Portfolio aktif
        'portfolio': '#portfolio',  // Our Portfolio    → Portfolio aktif
        'contact': '#contact'
    };

    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-links a');

    window.addEventListener('scroll', () => {
        let currentId = '';

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            if (pageYOffset >= sectionTop - 200) {
                currentId = section.getAttribute('id');
            }
        });

        const activeHref = sectionNavMap[currentId] || '';

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (activeHref && link.getAttribute('href') === activeHref) {
                link.classList.add('active');
            }
        });
    });


    // Contact Form Validation & Submission
    const contactForm = document.getElementById('contact-form');

    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const nameInput = document.getElementById('form-name');
            const emailInput = document.getElementById('form-email');
            const messageInput = document.getElementById('form-message');
            const submitBtn = contactForm.querySelector('button');

            const name = nameInput.value.trim();
            const email = emailInput.value.trim();
            const message = messageInput.value.trim();

            // Sederhana Validation (Sudah ada di backend, tapi untuk UX)
            if (!name || !email || !message) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Semua field wajib diisi!',
                    confirmButtonColor: '#ff0000'
                });
                return;
            }

            // Email format check
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Email Tidak Valid',
                    text: 'Silakan masukkan alamat email yang benar.',
                    confirmButtonColor: '#ff0000'
                });
                return;
            }

            // Jika valid, submit via fetch
            const originalBtnText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Mengirim...';

            const formData = new FormData();
            formData.append('name', name);
            formData.append('email', email);
            formData.append('message', message);

            fetch('send-email.php', {
                method: 'POST',
                body: formData
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: data.message,
                            confirmButtonColor: '#ff0000'
                        });
                        contactForm.reset();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Mengirim',
                            text: data.message,
                            confirmButtonColor: '#333'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Koneksi Bermasalah',
                        text: 'Terjadi kesalahan sistem. Silakan coba lagi nanti.',
                        confirmButtonColor: '#333'
                    });
                    console.error('Error:', error);
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalBtnText;
                });
        });
    }
});
