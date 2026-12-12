-- database/update-deskripsi-id.sql
-- Memperbarui info_pemain dan deskripsi seluruh 20 game (PS 5 & PS 4) ke Bahasa Indonesia
-- TANPA mengubah judul, urutan, konsol, is_featured, gambar, maupun gambar_banner.

BEGIN;

-- ===== 10 GAME PS 5 =====
UPDATE game
SET info_pemain = '2-4 Pemain | Kompetitif Lokal & Co-op',
    deskripsi   = 'Evolusi terbaru waralaba sepak bola EA, rasakan pembaruan fitur favorit penggemar yang membawa Anda dan klub meraih kemenangan.'
WHERE judul = 'EA SPORTS FC 26' AND konsol = 'ps5';

UPDATE game
SET info_pemain = '2 Pemain | Kompetitif Lokal',
    deskripsi   = 'Rasakan babak baru kisah keluarga Mishima dengan mekanik Heat baru yang agresif dan visual memukau berbasis Unreal Engine 5.'
WHERE judul = 'Tekken 8' AND konsol = 'ps5';

UPDATE game
SET info_pemain = '2-4 Pemain | Kompetitif Lokal & Co-op',
    deskripsi   = 'Masuki ring gulat dengan jajaran Superstar dan Legenda WWE yang lebih lengkap serta berbagai tipe pertandingan multi-pemain yang seru.'
WHERE judul = 'WWE 2K25' AND konsol = 'ps5';

UPDATE game
SET info_pemain = '2-4 Pemain | Kompetitif Lokal',
    deskripsi   = 'Kendalikan kekuatan dahsyat para petarung terkuat di semesta Dragon Ball dalam pertarungan arena 3D berkecepatan tinggi.'
WHERE judul = 'Dragon Ball: Sparking! Zero' AND konsol = 'ps5';

UPDATE game
SET info_pemain = '2-4 Pemain | Kompetitif Lokal',
    deskripsi   = 'Balapan melintasi berbagai dimensi dinamis dan lintasan yang berubah-ubah bersama Sonic dan kawan-kawan dalam aksi balap arkade yang cepat.'
WHERE judul = 'Sonic Racing: CrossWorlds' AND konsol = 'ps5';

UPDATE game
SET info_pemain = '2 Pemain | Kompetitif Lokal',
    deskripsi   = 'Rasakan sensasi Formula 1 dengan pembaruan tim musim 2025, sirkuit autentik, dan balapan satu lawan satu dalam mode layar terbagi (split-screen).'
WHERE judul = 'F1 25' AND konsol = 'ps5';

UPDATE game
SET info_pemain = '2 Pemain | Kompetitif Lokal',
    deskripsi   = 'Pacu motor Anda hingga batas maksimal di sirkuit resmi MotoGP dengan fisika realistis dan duel layar terbagi lokal yang menegangkan.'
WHERE judul = 'MotoGP 25' AND konsol = 'ps5';

UPDATE game
SET info_pemain = '2 Pemain | Co-op Lokal',
    deskripsi   = 'Bekerja sama di Kota Gotham dengan mode co-op lokal yang praktis, penuh humor khas LEGO, gadget canggih, dan aksi seru.'
WHERE judul = 'LEGO® Batman™: Legacy of the Dark Knight' AND konsol = 'ps5';

UPDATE game
SET info_pemain = '2 Pemain | Co-op Lokal',
    deskripsi   = 'Dari kreator pemenang penghargaan It Takes Two, jalani petualangan co-op penuh kejutan melintasi dunia fiksi ilmiah dan fantasi.'
WHERE judul = 'Split Fiction' AND konsol = 'ps5';

UPDATE game
SET info_pemain = '2 Pemain | Kompetitif Lokal & Co-op',
    deskripsi   = 'Penerus spiritual seri Castlevania, game aksi RPG bernuansa gotik gelap ini menghadirkan sistem crafting mendalam dan mode multipemain lokal.'
WHERE judul = 'Bloodstained: Ritual of the Night' AND konsol = 'ps5';

-- ===== 10 GAME PS 4 =====
UPDATE game
SET info_pemain = '2-4 Pemain | Kompetitif Lokal & Co-op',
    deskripsi   = 'Bermain bersama teman di mode favorit Anda dan kelola klub kesayangan menuju kemenangan.||Perombakan taktis menghadirkan kontrol strategis lebih baik dan pergerakan pemain yang semakin realistis layaknya pemain profesional sungguhan.||Nikmati mode 5v5 Rush, cara baru bermain bersama teman di Football Ultimate Team, Clubs, dan Kick-Off dengan pertandingan skala kecil yang cepat.||Data dari liga-liga top dunia menggerakkan lebih dari 19.000 pemain dari 700+ klub autentik dalam bergerak, bermain, dan memenangkan setiap laga.'
WHERE judul = 'EA Sports FC 25' AND konsol = 'ps4';

UPDATE game
SET info_pemain = '2-4 Pemain | Kompetitif Lokal & Co-op',
    deskripsi   = 'Perpaduan sepak bola gaya arkade dan kekacauan kendaraan dalam pertandingan layar terbagi lokal berkecepatan tinggi dengan mobil yang dapat dikustomisasi.'
WHERE judul = 'Rocket League' AND konsol = 'ps4';

UPDATE game
SET info_pemain = '2 Pemain | Kompetitif Lokal',
    deskripsi   = 'Kembali beraksi di taman skate ikonik dengan trik klasik, skater profesional, serta adu ketangkasan satu lawan satu dalam mode layar terbagi.'
WHERE judul = 'Tony Hawk’s Pro Skater 3 + 4' AND konsol = 'ps4';

UPDATE game
SET info_pemain = '2-4 Pemain | Kompetitif Lokal & Co-op',
    deskripsi   = 'Masuki lapangan american football dengan fisika realistis, daftar pemain NFL terbaru, dan pertandingan rivalitas multipemain lokal yang sengit.'
WHERE judul = 'Madden NFL 25' AND konsol = 'ps4';

UPDATE game
SET info_pemain = '2 Pemain | Kompetitif Lokal',
    deskripsi   = 'Nikmati simulator berkendara nyata yang lengkap dengan ratusan mobil ikonik dan balapan lintasan dua pemain dalam mode layar terbagi.'
WHERE judul = 'Gran Turismo 7' AND konsol = 'ps4';

UPDATE game
SET info_pemain = '2-4 Pemain | Co-op Lokal',
    deskripsi   = 'Bergabunglah bersama Sackboy dan teman-teman dalam petualangan platforming 3D penuh warna yang dirancang khusus untuk keseruan main bareng di sofa.'
WHERE judul = 'Sackboy: A Big Adventure' AND konsol = 'ps4';

UPDATE game
SET info_pemain = '2-4 Pemain | Co-op Lokal',
    deskripsi   = 'Bertarunglah menembus ruang bawah tanah dalam game petualangan aksi klasik yang berlatar di semesta Minecraft.'
WHERE judul = 'Minecraft Dungeons' AND konsol = 'ps4';

UPDATE game
SET info_pemain = '2-4 Pemain | Kompetitif Lokal & Co-op',
    deskripsi   = 'Jelajahi Kepulauan Northstar yang misterius dalam petualangan platformer aksi 2D klasik Sonic berkecepatan tinggi dengan dukungan co-op lokal hingga 4 pemain.'
WHERE judul = 'Sonic Superstars' AND konsol = 'ps4';

UPDATE game
SET info_pemain = '2-4 Pemain | Co-op Lokal',
    deskripsi   = 'Leonardo, Raphael, Donatello, dan Michelangelo beraksi dalam game beat ''em up arkade bergaya pixel-art memukau untuk hingga 4 pemain lokal.'
WHERE judul = 'Teenage Mutant Ninja Turtles: Shredder’s Revenge' AND konsol = 'ps4';

UPDATE game
SET info_pemain = '2-4 Pemain | Kompetitif Lokal & Co-op',
    deskripsi   = 'Seri game aksi pertarungan jalanan klasik kembali dengan visual komik gambar tangan, kombo pukulan bertenaga, dan aksi co-op lokal hingga 4 pemain.'
WHERE judul = 'Streets of Rage 4' AND konsol = 'ps4';

COMMIT;
