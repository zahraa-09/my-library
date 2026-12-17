
# ERD Database My Library

erDiagram
    USERS ||--o| ANGGOTAS : memiliki
    KATEGORIS ||--o{ BUKUS : memiliki
    PENERBITS ||--o{ BUKUS : menerbitkan
    ANGGOTAS ||--o{ PEMINJAMANS : melakukan
    PEMINJAMANS ||--o{ DETAIL_PEMINJAMANS : memiliki
    BUKUS ||--o{ DETAIL_PEMINJAMANS : dipinjam

    USERS {
        bigint id PK
        string name
        string email
        string password
        string role
    }

    ANGGOTAS {
        bigint id_anggota PK
        bigint user_id FK
        string nama_anggota
        string no_telp
        string alamat
    }

    KATEGORIS {
        bigint id_kategori PK
        string nama_kategori
        text deskripsi
    }

    PENERBITS {
        bigint id_penerbit PK
        string nama_penerbit
        text alamat
    }

    BUKUS {
        bigint id_buku PK
        bigint id_kategori FK
        bigint id_penerbit FK
        string judul_buku
        string penulis
        integer tahun_terbit
        integer stok
        string cover
    }

    PEMINJAMANS {
        bigint id_peminjaman PK
        bigint id_anggota FK
        date tanggal_pinjam
        date tanggal_jatuh_tempo
        date tanggal_kembali
        string status
    }

    DETAIL_PEMINJAMANS {
        bigint id_detail PK
        bigint id_peminjaman FK
        bigint id_buku FK
        integer jumlah
        decimal denda
    }
