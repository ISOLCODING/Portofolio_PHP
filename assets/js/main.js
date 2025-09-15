// =======================================================
//                Fungsionalitas FAQ Accordion
// =======================================================
document.addEventListener('DOMContentLoaded', function () {
    // Cari container accordion hanya di halaman yang memilikinya
    const accordion = document.getElementById('faq-accordion');
    
    // Jika tidak ada accordion di halaman ini, hentikan eksekusi kode
    if (!accordion) {
        return; 
    }

    const faqItems = accordion.querySelectorAll('.faq-item');

    // Buka item pertama secara default, sesuai dengan desain
    if (faqItems.length > 0) {
        faqItems[0].classList.add('active');
    }

    // Tambahkan event listener untuk setiap tombol pertanyaan
    faqItems.forEach(item => {
        const button = item.querySelector('.faq-toggle');
        button.addEventListener('click', () => {
            const isActive = item.classList.contains('active');

            // Pertama, tutup semua item lain yang mungkin terbuka
            faqItems.forEach(otherItem => {
                otherItem.classList.remove('active');
            });

            // Jika item yang diklik sebelumnya TIDAK aktif, maka buka sekarang.
            // Jika SUDAH aktif, langkah di atas sudah menutupnya, jadi akan tetap tertutup.
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });
});