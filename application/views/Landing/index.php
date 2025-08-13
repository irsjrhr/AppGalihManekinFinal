    <!-- Hero Section -->
    <section class="hero mt-4 fade-in-up" id="home" style="height: 100vw;">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Revolusi Gaya Rambut Digital</h1>
                    <p>Rasakan pengalaman barber virtual yang revolusioner dengan teknologi 3D terdepan. Pilih bentuk wajah, coba berbagai model rambut, dan lihat hasilnya secara real-time sebelum memotong rambut Anda!</p>
                    <div class="hero-buttons">
                        <a href="#katalog" class="btn-primary">Coba Sekarang</a>
                        <a href="#step" class="btn-secondary">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
                <div class="hero-visual">
                    <!-- 3D visualization placeholder -->
                    <img src="https://via.placeholder.com/400x500/333/d4af37?text=3D+Model" alt="3D Hair Model" class="hero-image">
                </div>
            </div>
        </div>
    </section>

    <!-- About Us Section -->

    <!-- Features Section -->
    <section class="features" id="katalog">
        <div class="container">
            <h2 class="section-title">Katalog Layanan</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <span class="feature-icon classic-cut">✂️</span>
                    <h3>Classic Cut</h3>
                    <p>Potongan rambut klasik dengan teknik tradisional yang sudah terbukti. Cocok untuk gaya formal dan kasual dengan hasil yang timeless dan elegan.</p>
                    <div class="price">Rp 30.000</div>
                </div>
                <div class="feature-card">
                    <span class="feature-icon design-3d">🎯</span>
                    <h3>3D Hair model</h3>
                    <p>Pengalaman virtual hair styling dengan teknologi 3D terdepan. Coba berbagai model rambut secara real-time sebelum memutuskan potongan.</p>
                    <div class="price">coba sekarang</div>
                </div>
                <div class="feature-card">
                    <span class="feature-icon premium-styling">👑</span>
                    <h3>Premium Styling</h3>
                    <p>Layanan styling premium dengan treatment khusus, produk berkualitas tinggi, dan teknik styling terbaru untuk hasil yang maksimal.</p>
                    <div class="price">Rp 40.000</div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works" id="step">
        <div class="container">
            <h2 class="section-title">Cara Kerja</h2>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Pilih Bentuk Wajah</h3>
                    <p>Mulai dengan memilih bentuk wajah yang sesuai dengan wajah Anda dari berbagai pilihan yang tersedia.</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Pilih Model Rambut</h3>
                    <p>Jelajahi koleksi model rambut dan pilih yang paling cocok dengan gaya dan preferensi Anda.</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Sesuaikan Warna</h3>
                    <p>Eksperimen dengan berbagai warna rambut untuk menemukan yang paling cocok dengan kepribadian Anda.</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Preview Hasil</h3>
                    <p>Lihat hasil akhir dari berbagai sudut dan nikmati gaya rambut baru Anda secara virtual.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Siap Mencoba Gaya Rambut Baru?</h2>
            <p>Mulai petualangan styling rambut digital Anda sekarang dan temukan gaya yang sempurna!</p>
            <a href="#katalog" class="btn-primary">Mulai Styling Sekarang</a>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="container">
            <h2 class="section-title">Hubungi Kami</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div class="contact-details">
                            <h3>Alamat</h3>
                            <p>Jl. pendidikan Rt 05<br>
                                RW 03 nomer 10 <br>
                                Cinangka Sawangan Depok , Jawa Barat.<br>
                          </p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div class="contact-details">
                            <h3>Call</h3>
                            <p>+62 821-1115-9995</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📧</div>
                        <div class="contact-details">
                            <h3>Email</h3>
                            <p>cahbagus@gmail.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">🕒</div>
                        <div class="contact-details">
                            <h3>Waktu Kerja</h3>
                            <p>Senin - Jumat<br>
                            9:00AM - 05:00PM</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <form id="contactForm">
    <div class="form-row">
        <input type="text" id="nama" placeholder="Nama Anda" required>
        <input type="email" id="email" placeholder="Email Anda" required>
    </div>
    <input type="text" id="subjek" placeholder="Subjek" required>
    <textarea id="pesan" placeholder="Pesan Anda" rows="6" required></textarea>
    <button type="submit" class="btn-primary">Kirim Pesan</button>
</form>
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const nama = document.getElementById('nama').value;
    const email = document.getElementById('email').value;
    const subjek = document.getElementById('subjek').value;
    const pesan = document.getElementById('pesan').value;
    const mailto = `mailto:ksu.inkam@gmail.com?subject=${encodeURIComponent(subjek)}&body=${encodeURIComponent('Nama: ' + nama + '\nEmail: ' + email + '\n\n' + pesan)}`;
    window.location.href = mailto;
});
</script>
<div style="margin-top: 50px; text-align: center;">
    <p style="margin-bottom: 50px;">Anda mau booking?</p>
    <a href="https://wa.me/6282111159995?text=Halo%20saya%20ingin%20booking%20jadwal%20potong%20rambut%20di%20Cah%20Bagus." target="_blank" class="btn-primary" style="background:#25d366; border:none;">
        Booking via WhatsApp
    </a>
</div>
                </div>
            </div>
        </div>
    </section>