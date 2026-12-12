-- database/migrasi-game.sql
-- Drop tabel game lama jika ada, lalu buat ulang dengan struktur Spotlight + PS5

DROP TABLE IF EXISTS game;

CREATE TABLE game (
    id            SERIAL PRIMARY KEY,
    judul         VARCHAR(120) NOT NULL,
    konsol        VARCHAR(10)  NOT NULL CHECK (konsol IN ('ps4', 'ps5')),
    is_featured   BOOLEAN      NOT NULL DEFAULT FALSE,
    info_pemain   VARCHAR(80)  NOT NULL,
    deskripsi     TEXT         NOT NULL,
    gambar        VARCHAR(255) NOT NULL DEFAULT '',
    gambar_banner VARCHAR(255) NULL,
    urutan        INT          NOT NULL DEFAULT 0
);

CREATE INDEX idx_game_konsol ON game (konsol);
CREATE INDEX idx_game_urutan ON game (is_featured DESC, urutan ASC, id ASC);

-- 10 data game khusus PS5 (Bahasa Indonesia)
INSERT INTO game (judul, konsol, is_featured, info_pemain, deskripsi, gambar, gambar_banner, urutan) VALUES
    (
        'EA SPORTS FC 26',
        'ps5',
        TRUE,
        '2-4 Pemain | Kompetitif Lokal & Co-op',
        'Evolusi terbaru waralaba sepak bola EA, rasakan pembaruan fitur favorit penggemar yang membawa Anda dan klub meraih kemenangan.',
        'fc26.jpg',
        'fc26-hero.jpg',
        1
    ),
    (
        'Tekken 8',
        'ps5',
        FALSE,
        '2 Pemain | Kompetitif Lokal',
        'Rasakan babak baru kisah keluarga Mishima dengan mekanik Heat baru yang agresif dan visual memukau berbasis Unreal Engine 5.',
        'tekken8.jpg',
        NULL,
        2
    ),
    (
        'WWE 2K25',
        'ps5',
        FALSE,
        '2-4 Pemain | Kompetitif Lokal & Co-op',
        'Masuki ring gulat dengan jajaran Superstar dan Legenda WWE yang lebih lengkap serta berbagai tipe pertandingan multi-pemain yang seru.',
        'wwe2k25.jpg',
        NULL,
        3
    ),
    (
        'Dragon Ball: Sparking! Zero',
        'ps5',
        FALSE,
        '2-4 Pemain | Kompetitif Lokal',
        'Kendalikan kekuatan dahsyat para petarung terkuat di semesta Dragon Ball dalam pertarungan arena 3D berkecepatan tinggi.',
        'db-sparking-zero.jpg',
        NULL,
        4
    ),
    (
        'Sonic Racing: CrossWorlds',
        'ps5',
        FALSE,
        '2-4 Pemain | Kompetitif Lokal',
        'Balapan melintasi berbagai dimensi dinamis dan lintasan yang berubah-ubah bersama Sonic dan kawan-kawan dalam aksi balap arkade yang cepat.',
        'sonic-racing.jpg',
        NULL,
        5
    ),
    (
        'F1 25',
        'ps5',
        FALSE,
        '2 Pemain | Kompetitif Lokal',
        'Rasakan sensasi Formula 1 dengan pembaruan tim musim 2025, sirkuit autentik, dan balapan satu lawan satu dalam mode layar terbagi (split-screen).',
        'f1-25.jpg',
        NULL,
        6
    ),
    (
        'MotoGP 25',
        'ps5',
        FALSE,
        '2 Pemain | Kompetitif Lokal',
        'Pacu motor Anda hingga batas maksimal di sirkuit resmi MotoGP dengan fisika realistis dan duel layar terbagi lokal yang menegangkan.',
        'motogp25.jpg',
        NULL,
        7
    ),
    (
        'LEGO® Batman™: Legacy of the Dark Knight',
        'ps5',
        FALSE,
        '2 Pemain | Co-op Lokal',
        'Bekerja sama di Kota Gotham dengan mode co-op lokal yang praktis, penuh humor khas LEGO, gadget canggih, dan aksi seru.',
        'lego-batman.jpg',
        NULL,
        8
    ),
    (
        'Split Fiction',
        'ps5',
        FALSE,
        '2 Pemain | Co-op Lokal',
        'Dari kreator pemenang penghargaan It Takes Two, jalani petualangan co-op penuh kejutan melintasi dunia fiksi ilmiah dan fantasi.',
        'split-fiction.jpg',
        NULL,
        9
    ),
    (
        'Bloodstained: Ritual of the Night',
        'ps5',
        FALSE,
        '2 Pemain | Kompetitif Lokal & Co-op',
        'Penerus spiritual seri Castlevania, game aksi RPG bernuansa gotik gelap ini menghadirkan sistem crafting mendalam dan mode multipemain lokal.',
        'bloodstained.jpg',
        NULL,
        10
    );
