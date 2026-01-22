/krs-online
│
├── config/ # Konfigurasi global
│ ├── database.php # Koneksi DB (Orang 1)
│ └── session.php # Helper session & auth (Orang 1)
│
├── auth/ # Autentikasi
│ ├── login.php # Form login (Orang 1)
│ ├── login_process.php # Proses login (Orang 1)
│ └── logout.php # Logout (Orang 1)
│
├── admin/ # Modul Admin
│ ├── dashboard.php # Dashboard admin (Orang 2)
│ ├── mahasiswa/ # CRUD Mahasiswa
│ │ ├── index.php # List mahasiswa (Orang 2)
│ │ ├── create.php # Tambah mahasiswa (Orang 2)
│ │ ├── store.php # Simpan mahasiswa (Orang 2)
│ │ ├── edit.php # Edit mahasiswa (Orang 2)
│ │ └── delete.php # Hapus mahasiswa (Orang 2)
│ ├── matakuliah/ # CRUD Mata Kuliah
│ │ ├── index.php # List MK (Orang 4)
│ │ ├── create.php # Tambah MK (Orang 4)
│ │ ├── store.php # Simpan MK (Orang 4)
│ │ ├── edit.php # Edit MK (Orang 4)
│ │ └── delete.php # Hapus MK (Orang 4)
│ └── laporan.php # Laporan KRS (Orang 4)
│
├── mahasiswa/ # Modul Mahasiswa
│ ├── dashboard.php # Dashboard mahasiswa (Orang 3)
│ ├── krs.php # Form KRS (Orang 3)
│ ├── krs_store.php # Simpan KRS (Orang 3)
│ ├── krs_delete.php # Hapus MK dari KRS (Orang 3)
│ └── krs_submit.php # Submit KRS (lock) (Orang 3)
│
├── report/ # Report HTML Print
│ └── krs_print.php # Cetak KRS (Orang 1)
│
├── assets/
│ ├── css/style.css # Styling global
│ └── js/script.js # JS ringan (opsional)
│
├── index.php # Redirect ke login
└── README.md # Dokumen ini



colors: {
  primary: {
    dark: '#065F46',     // Emerald 800 – header, sidebar
    DEFAULT: '#047857',  // Emerald 700 – tombol utama
    light: '#10B981',    // Emerald 500 – hover / badge
  },

  secondary: {
    dark: '#1E293B',     // Slate 800 – teks judul
    DEFAULT: '#334155',  // Slate 700 – teks utama
    light: '#64748B',    // Slate 500 – teks sekunder
  },

  accent: {
    amber: '#D97706',    // Warning (SKS penuh, alert)
    red: '#DC2626',      // Error / delete
    blue: '#2563EB',     // Info / link
  },

  background: {
    body: '#F8FAFC',     // Background utama
    card: '#FFFFFF',    // Card / table
    muted: '#F1F5F9',   // Background table row
  },

  border: {
    DEFAULT: '#E2E8F0',  // Border umum
    focus: '#34D399',    // Focus input
  }
}
