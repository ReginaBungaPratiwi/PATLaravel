@extends('layouts.app')

@section('content')
<h2 class="mb-4">📖 Bantuan & Panduan Penggunaan Sistem</h2>

<div class="accordion" id="faqAccordion">
    {{-- Umum --}}
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingUmum">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUmum" aria-expanded="true" aria-controls="collapseUmum">
                🔐 Umum: Login, Navigasi, dan Logout
            </button>
        </h2>
        <div id="collapseUmum" class="accordion-collapse collapse show" aria-labelledby="headingUmum" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
                <ul>
                    <li><strong>Login:</strong> Masukkan email dan password pada halaman login. Setiap pengguna (admin, guru, murid) memiliki kredensial masing-masing.</li>
                    <li><strong>Dashboard:</strong> Setelah login, pengguna akan diarahkan ke dashboard sesuai perannya.</li>
                    <li><strong>Logout:</strong> Klik tombol <b>Logout</b> di kanan atas dashboard untuk keluar dari sistem.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Admin --}}
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingAdmin">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdmin" aria-expanded="false" aria-controls="collapseAdmin">
                🧑‍💼 Panduan untuk Admin
            </button>
        </h2>
        <div id="collapseAdmin" class="accordion-collapse collapse" aria-labelledby="headingAdmin" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
                <ul>
                    <li><strong>Data User:</strong> Tambah, edit, atau hapus akun guru dan murid.</li>
                    <li><strong>Mata Pelajaran:</strong> Kelola daftar pelajaran yang tersedia.</li>
                    <li><strong>Data Guru:</strong> Tambahkan dan kelola informasi guru.</li>
                    <li><strong>Data Murid:</strong> Tambahkan dan kelola informasi siswa.</li>
                    <li><strong>Data Nilai:</strong> Lihat dan kelola nilai siswa dari semua guru.</li>
                    <li><strong>Akses Bantuan:</strong> Klik menu "Bantuan" di sidebar untuk melihat panduan.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Guru --}}
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingGuru">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGuru" aria-expanded="false" aria-controls="collapseGuru">
                👨‍🏫 Panduan untuk Guru
            </button>
        </h2>
        <div id="collapseGuru" class="accordion-collapse collapse" aria-labelledby="headingGuru" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
                <ul>
                    <li><strong>Dashboard:</strong> Melihat ringkasan kelas dan nilai yang diajar.</li>
                    <li><strong>Data Nilai:</strong> Input, edit, atau hapus nilai siswa yang menjadi tanggung jawabnya.</li>
                    <li><strong>Validasi:</strong> Pastikan semua nilai lengkap sebelum akhir semester.</li>
                    <li><strong>Akses Bantuan:</strong> Gunakan menu "Bantuan" untuk membaca panduan ini.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Murid --}}
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingMurid">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMurid" aria-expanded="false" aria-controls="collapseMurid">
                🎓 Panduan untuk Murid
            </button>
        </h2>
        <div id="collapseMurid" class="accordion-collapse collapse" aria-labelledby="headingMurid" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
                <ul>
                    <li><strong>Dashboard:</strong> Menampilkan informasi pribadi dan rekap nilai.</li>
                    <li><strong>Nilai:</strong> Melihat nilai yang diberikan oleh guru.</li>
                    <li><strong>Kelengkapan Data:</strong> Pastikan informasi pribadi lengkap untuk keperluan akademik.</li>
                    <li><strong>Logout:</strong> Klik tombol "Logout" di kanan atas untuk keluar dari sistem.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
