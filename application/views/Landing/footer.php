<?php 
$data_nav = [
    ["menu" => "Beranda", "link" => base_url() . "#home"], // Mengarahkan ke #home
    ["menu" => "Tentang Kami", "link" => base_url() . "#about"], // Tautan baru
    ["menu" => "Katalog", "link" => base_url() . "#katalog"],
    ["menu" => "Step", "link" => base_url() . "#step"],
    ["menu" => "Tim", "link" => base_url() . "#team"], // Tautan baru
    ["menu" => "Kontak Kami", "link" => base_url() . "#contact"],
];
?>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('a[href^="#"], a[href*="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                // Pastikan hanya link internal yang di-scroll
                const href = this.getAttribute('href');
                if (href && href.startsWith('#')) {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                } else if (href && href.includes('#')) {
                    // Untuk link seperti base_url() + "#section"
                    const id = href.split('#')[1];
                    const target = document.getElementById(id);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
    });
</script>
<!-- ...existing code... -->