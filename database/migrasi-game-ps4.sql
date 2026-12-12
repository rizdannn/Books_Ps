-- database/migrasi-game-ps4.sql
-- Migrasi tambahan 10 game khusus PS 4 (TANPA menghapus data PS 5 yang sudah ada)

-- Bersihkan hanya data ps4 jika file ini dijalankan ulang agar tidak duplikat
DELETE FROM game WHERE konsol = 'ps4';

INSERT INTO game (judul, konsol, is_featured, info_pemain, deskripsi, gambar, gambar_banner, urutan) VALUES
    (
        'EA Sports FC 25',
        'ps4',
        TRUE,
        '2-4 Pemain | Kompetitif Lokal & Co-op',
        'Bermain bersama teman di mode favorit Anda dan kelola klub kesayangan menuju kemenangan.||Perombakan taktis menghadirkan kontrol strategis lebih baik dan pergerakan pemain yang semakin realistis layaknya pemain profesional sungguhan.||Nikmati mode 5v5 Rush, cara baru bermain bersama teman di Football Ultimate Team, Clubs, dan Kick-Off dengan pertandingan skala kecil yang cepat.||Data dari liga-liga top dunia menggerakkan lebih dari 19.000 pemain dari 700+ klub autentik dalam bergerak, bermain, dan memenangkan setiap laga.',
        'fc25.jpg',
        'fc25-hero.jpg',
        1
    ),
    (
        'Rocket League',
        'ps4',
        FALSE,
        '2-4 Pemain | Kompetitif Lokal & Co-op',
        'Perpaduan sepak bola gaya arkade dan kekacauan kendaraan dalam pertandingan layar terbagi lokal berkecepatan tinggi dengan mobil yang dapat dikustomisasi.',
        'rocket-league.jpg',
        NULL,
        2
    ),
    (
        'Tony Hawk’s Pro Skater 3 + 4',
        'ps4',
        FALSE,
        '2 Pemain | Kompetitif Lokal',
        'Kembali beraksi di taman skate ikonik dengan trik klasik, skater profesional, serta adu ketangkasan satu lawan satu dalam mode layar terbagi.',
        'thps-3-4.jpg',
        NULL,
        3
    ),
    (
        'Madden NFL 25',
        'ps4',
        FALSE,
        '2-4 Pemain | Kompetitif Lokal & Co-op',
        'Masuki lapangan american football dengan fisika realistis, daftar pemain NFL terbaru, dan pertandingan rivalitas multipemain lokal yang sengit.',
        'madden-nfl-25.jpg',
        NULL,
        4
    ),
    (
        'Gran Turismo 7',
        'ps4',
        FALSE,
        '2 Pemain | Kompetitif Lokal',
        'Nikmati simulator berkendara nyata yang lengkap dengan ratusan mobil ikonik dan balapan lintasan dua pemain dalam mode layar terbagi.',
        'gran-turismo-7.jpg',
        NULL,
        5
    ),
    (
        'Sackboy: A Big Adventure',
        'ps4',
        FALSE,
        '2-4 Pemain | Co-op Lokal',
        'Bergabunglah bersama Sackboy dan teman-teman dalam petualangan platforming 3D penuh warna yang dirancang khusus untuk keseruan main bareng di sofa.',
        'sackboy.jpg',
        NULL,
        6
    ),
    (
        'Minecraft Dungeons',
        'ps4',
        FALSE,
        '2-4 Pemain | Co-op Lokal',
        'Bertarunglah menembus ruang bawah tanah dalam game petualangan aksi klasik yang berlatar di semesta Minecraft.',
        'minecraft-dungeons.jpg',
        NULL,
        7
    ),
    (
        'Sonic Superstars',
        'ps4',
        FALSE,
        '2-4 Pemain | Kompetitif Lokal & Co-op',
        'Jelajahi Kepulauan Northstar yang misterius dalam petualangan platformer aksi 2D klasik Sonic berkecepatan tinggi dengan dukungan co-op lokal hingga 4 pemain.',
        'sonic-superstars.jpg',
        NULL,
        8
    ),
    (
        'Teenage Mutant Ninja Turtles: Shredder’s Revenge',
        'ps4',
        FALSE,
        '2-4 Pemain | Co-op Lokal',
        'Leonardo, Raphael, Donatello, dan Michelangelo beraksi dalam game beat ''em up arkade bergaya pixel-art memukau untuk hingga 4 pemain lokal.',
        'tmnt-shredders-revenge.jpg',
        NULL,
        9
    ),
    (
        'Streets of Rage 4',
        'ps4',
        FALSE,
        '2-4 Pemain | Kompetitif Lokal & Co-op',
        'Seri game aksi pertarungan jalanan klasik kembali dengan visual komik gambar tangan, kombo pukulan bertenaga, dan aksi co-op lokal hingga 4 pemain.',
        'streets-of-rage-4.jpg',
        NULL,
        10
    );
