    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../insure-1.0.0/lib/wow/wow.min.js"></script>
    <script src="../insure-1.0.0/lib/easing/easing.min.js"></script>
    <script src="../insure-1.0.0/lib/waypoints/waypoints.min.js"></script>
    <script src="../insure-1.0.0/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="../insure-1.0.0/lib/counterup/counterup.min.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap JS (Modal functionality) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        // Awal fungsi untuk kembali ke atas
        $(document).ready(function() {
            // Tampilkan tombol back-to-top saat scroll mencapai 300px
            $(window).scroll(function() {
                if ($(this).scrollTop() > 100) {
                    $('.back-to-top').fadeIn('speed');
                } else {
                    $('.back-to-top').fadeOut('speed');
                }
            });

            // Ketika tombol back-to-top diklik, gulirkan halaman ke atas
            $('.back-to-top').click(function() {
                $('html, body').animate({
                    scrollTop: 0
                }, 2000, 'easeInOutExpo'); // 1500ms adalah kecepatan animasi
                return false;
            });
        });
        // Akhir fungsi untuk kembali ke atas
    </script>

    <!-- Template Javascript -->
    <script src="../insure-1.0.0/js/main.js"></script>
    <script>
        function animateCounter(id, target, duration = 2000) {
            const element = document.getElementById(id);
            const start = 0;
            const increment = target / (duration / 50); // update every 50ms
            let current = start;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current);
            }, 50);
        }

        // Ganti angka berikut sesuai data dari backend / database
        const data = {
            totalGuru: 56,
            totalOrganisasi: 12,
            totalJurusan: 8
        };

        // Jalankan setelah halaman siap
        document.addEventListener("DOMContentLoaded", function() {
            animateCounter("totalGuru", data.totalGuru);
            animateCounter("totalOrganisasi", data.totalOrganisasi);
            animateCounter("totalJurusan", data.totalJurusan);
        });
    </script>

    </body>

    </html>