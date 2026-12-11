<?php
/**
 * Front Page Template — Tema 03 Cupertino Apple Blue (Figma 4174:318)
 *
 * @package SMAN_1_Namakota
 */

get_header();
?>

<!-- SECTION 1: CENTERED APPLE KEYNOTE HERO -->
<section class="ap-hero-sec">
	<div class="ws-container">
		<div class="ap-hero-head">
			<h1 class="ap-hero-title">SMA Negeri 1 Namakota.</h1>
			<p class="ap-hero-sub">Pendidikan unggul untuk generasi berpikir kritis dan berkarakter.</p>
			<div class="ap-hero-ctas">
				<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ws-btn ws-btn-primary">Daftar PPDB 2026/2027</a>
				<a href="<?php echo sman1_url( '/kelulusan' ); ?>" class="ap-link-cta">Cek Kelulusan NISN &rsaquo;</a>
			</div>
		</div>

		<div class="ap-hero-media">
			<img src="<?php echo sman1_asset( 'img/hero-campus.png' ); ?>" alt="Kampus SMA Negeri 1 Namakota" loading="eager">
		</div>
	</div>
</section>

<!-- SECTION 2: 2-CARD CUPERTINO BENTO (LIGHT SAMBUTAN + PITCH-BLACK AKREDITASI) -->
<section class="ap-bento-sec">
	<div class="ws-container">
		<div class="ap-bento-2 reveal-up">
			<div class="ap-card-light">
				<div class="ap-kepsek-row">
					<img src="<?php echo sman1_asset( 'img/kepala-sekolah.png' ); ?>" alt="Ahmad Hidayat Ali, M.Pd" class="ap-kepsek-avatar">
					<div>
						<h2>Sambutan &amp; Profil Sekolah.</h2>
						<span>Ahmad Hidayat Ali, M.Pd &middot; Berdiri 1985 &middot; Visi Misi &amp; Struktur</span>
					</div>
				</div>
				<p class="ap-quote">&ldquo;Kami membangun ekosistem belajar yang jernih, kolaboratif, dan berorientasi masa depan. Seluruh agenda, identitas sekolah, dan layanan hadir dalam satu portal terpadu.&rdquo;</p>
				<a href="<?php echo sman1_url( '/profil' ); ?>" class="ap-link-cta">Identitas, Visi Misi, Sejarah &amp; Struktur &rsaquo;</a>
			</div>

			<div class="ap-card-pro">
				<div>
					<h2>Sekolah Terakreditasi A.</h2>
					<p class="ap-pro-sub">Nilai BAN-SM 96 &middot; NPSN 20219304 &middot; MIPA, IPS &amp; Bahasa.</p>
				</div>
				<div class="ap-pro-metrics">
					<div><strong>1.250</strong><span>Siswa Aktif</span></div>
					<div><strong>75</strong><span>Guru &amp; Tendik</span></div>
					<div><strong>45</strong><span>Rombel</span></div>
				</div>
				<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ap-link-dark">Buka PPDB, Kelulusan, Alumni &amp; Dokumen &rsaquo;</a>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 3: PITCH-BLACK CINEMA SHOWCASE + 3 PRESTASI CARDS -->
<section class="ap-cinema-sec">
	<div class="ws-container">
		<h2 class="ap-cinema-title reveal-up">Lebih dekat dengan kampus kami.</h2>

		<button type="button" class="ws-video-card ap-cinema-stage reveal-up" data-open-video aria-label="Putar Film Profil Sekolah">
			<img src="<?php echo sman1_asset( 'img/video-profil.png' ); ?>" alt="Film Profil SMA Negeri 1 Namakota" class="ws-video-poster">
			<span class="ws-video-scrim" aria-hidden="true"></span>
			<span class="ap-cinema-play"><i class="fa-solid fa-play" aria-hidden="true"></i> Putar Film Profil (04:18)</span>
		</button>

		<div class="ap-prestasi-3 reveal-up">
			<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ap-prestasi-tile">
				<i class="fa-solid fa-trophy" aria-hidden="true"></i>
				<small>Juara 1 Nasional</small>
				<strong>OSN Bidang Matematika</strong>
				<span>Ahmad Fauzi &middot; 2026</span>
			</a>
			<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ap-prestasi-tile">
				<i class="fa-solid fa-trophy" aria-hidden="true"></i>
				<small>Juara 2 Provinsi</small>
				<strong>Lomba Cerdas Cermat</strong>
				<span>Tim LCC SMAN 1 &middot; 2025</span>
			</a>
			<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ap-prestasi-tile">
				<i class="fa-solid fa-trophy" aria-hidden="true"></i>
				<small>Juara 1 Kota</small>
				<strong>Kejuaraan Futsal SMA</strong>
				<span>Tim Futsal Putra &middot; 2025</span>
			</a>
		</div>
	</div>
</section>

<!-- SECTION 4: AGENDA & KALENDER (#F5F5F7) -->
<section class="ws-section ws-section-surface">
	<div class="ws-container">
		<div class="ws-section-head reveal-up">
			<h2 class="ws-section-title">Agenda &amp; Kalender.</h2>
			<div class="ws-filter-pills ap-segmented" data-filter-group="home-agenda-list">
				<button type="button" class="ws-pill-btn is-active" data-filter="all">Semua</button>
				<button type="button" class="ws-pill-btn" data-filter="kegiatan">Kegiatan</button>
				<button type="button" class="ws-pill-btn" data-filter="ujian">Ujian</button>
				<button type="button" class="ws-pill-btn" data-filter="libur">Libur</button>
			</div>
		</div>

		<div class="ws-agenda-layout">
			<div class="ws-agenda-list reveal-up" id="home-agenda-list">
				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-agenda-row ap-white-row" data-cat="kegiatan">
					<div class="ws-agenda-date"><span class="ws-agenda-day">13</span><span class="ws-agenda-mon">JUL</span></div>
					<div class="ws-agenda-info"><h3>Hari Pertama Masuk Sekolah TP 2026/2027</h3><p>Kelas X, XI, XII</p></div>
					<span class="ws-chip">Kegiatan</span>
				</a>
				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-agenda-row ap-white-row" data-cat="kegiatan">
					<div class="ws-agenda-date"><span class="ws-agenda-day">13&ndash;15</span><span class="ws-agenda-mon">JUL</span></div>
					<div class="ws-agenda-info"><h3>MPLS Peserta Didik Baru 2026</h3><p>Kelas X</p></div>
					<span class="ws-chip">Kegiatan</span>
				</a>
				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-agenda-row ap-white-row" data-cat="libur">
					<div class="ws-agenda-date is-holiday"><span class="ws-agenda-day">27</span><span class="ws-agenda-mon">JUL</span></div>
					<div class="ws-agenda-info"><h3>Libur Tahun Baru Islam 1448 H</h3><p>Hari libur nasional</p></div>
					<span class="ws-chip ws-chip-holiday">Libur</span>
				</a>
				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-agenda-row ap-white-row" data-cat="ujian">
					<div class="ws-agenda-date"><span class="ws-agenda-day">21&ndash;26</span><span class="ws-agenda-mon">SEP</span></div>
					<div class="ws-agenda-info"><h3>Penilaian Tengah Semester Ganjil</h3><p>Ujian serentak</p></div>
					<span class="ws-chip">Ujian</span>
				</a>
			</div>

			<div class="ws-calendar-card ap-white-cal reveal-up" id="ws-home-calendar">
				<div class="ws-calendar-title">Juli 2026 &middot; TP 2026/2027</div>
				<div class="ws-cal-weekdays">
					<span class="ws-cal-weekday">Sn</span><span class="ws-cal-weekday">Sl</span><span class="ws-cal-weekday">Rb</span><span class="ws-cal-weekday">Km</span><span class="ws-cal-weekday">Jm</span><span class="ws-cal-weekday">Sb</span><span class="ws-cal-weekday">Mg</span>
				</div>
				<div class="ws-cal-grid">
					<span class="ws-cal-cell is-muted">29</span><span class="ws-cal-cell is-muted">30</span>
					<?php
					$cal_notes = array(
						13 => '13 Jul 2026: Hari Pertama Masuk Sekolah & Pembukaan MPLS Kelas X.',
						14 => '14 Jul 2026: MPLS Hari ke-2 — Pengenalan Kurikulum Merdeka & Ekskul.',
						15 => '15 Jul 2026: MPLS Hari ke-3 — Pengukuhan Peserta Didik Baru.',
						20 => '20 Jul 2026: Rapat Pleno Awal Tahun Pelajaran (Guru & Staf).',
						27 => '27 Jul 2026: Libur Nasional Tahun Baru Islam 1448 H.',
					);
					for ( $d = 1; $d <= 31; $d++ ) :
						$cls = 'ws-cal-cell';
						if ( in_array( $d, array( 13, 14, 15, 20 ), true ) ) {
							$cls .= ' is-event';
						} elseif ( $d === 27 ) {
							$cls .= ' is-holiday';
						}
						$note_attr = isset( $cal_notes[ $d ] ) ? ' data-cal-note="' . esc_attr( $cal_notes[ $d ] ) . '" title="' . esc_attr( $cal_notes[ $d ] ) . '"' : '';
						?>
						<span class="<?php echo esc_attr( $cls ); ?>"<?php echo $note_attr; ?>><?php echo esc_html( $d ); ?></span>
					<?php endfor; ?>
					<span class="ws-cal-cell is-muted">1</span><span class="ws-cal-cell is-muted">2</span>
				</div>
				<div class="ws-cal-note" id="ws-cal-note-text">Pilih tanggal bertanda biru atau merah untuk melihat ringkasan agenda.</div>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 5: APPLE NEWSROOM, 4 FASILITAS, UNIT KERJA & STAF -->
<section class="ws-section ws-section-ground">
	<div class="ws-container">
		<h2 class="ws-section-title reveal-up" style="margin-bottom:26px;">Berita, Fasilitas, Ekskul, Unit Kerja &amp; Staf.</h2>

		<a href="<?php echo sman1_url( '/berita-detail/?b=program-pertukaran-pelajar' ); ?>" class="ap-newsroom-lead reveal-up">
			<img src="<?php echo sman1_asset( 'img/berita-utama.png' ); ?>" alt="Program Pertukaran Pelajar">
			<div class="ap-newsroom-body">
				<span class="ap-eyebrow">ARTIKEL UTAMA &middot; 1 SEPTEMBER 2026</span>
				<h3>Program Pertukaran Pelajar Membuka Wawasan Global Siswa</h3>
				<p>Dua belas siswa kelas XI berkolaborasi dalam proyek riset bersama sekolah mitra internasional untuk memperluas perspektif sains dan budaya.</p>
				<span class="ap-link-cta">Baca selengkapnya &rsaquo;</span>
			</div>
		</a>

		<div class="ap-fas-4 reveal-up">
			<a href="<?php echo sman1_url( '/fasilitas-detail/?f=perpustakaan' ); ?>" class="ap-fas-card">
				<img src="<?php echo sman1_asset( 'img/perpustakaan.png' ); ?>" alt="Perpustakaan Pusat">
				<div><strong>Perpustakaan Pusat</strong><span>18.500+ buku &middot; AC</span></div>
			</a>
			<a href="<?php echo sman1_url( '/fasilitas-detail/?f=lab-ipa' ); ?>" class="ap-fas-card">
				<img src="<?php echo sman1_asset( 'img/lab-ipa.png' ); ?>" alt="Lab IPA">
				<div><strong>Lab IPA</strong><span>Fisika, Kimia, Biologi</span></div>
			</a>
			<a href="<?php echo sman1_url( '/fasilitas-detail/?f=lab-komputer' ); ?>" class="ap-fas-card">
				<img src="<?php echo sman1_asset( 'img/lab-komputer.png' ); ?>" alt="Lab Komputer">
				<div><strong>Lab Komputer</strong><span>120 unit PC Core i7</span></div>
			</a>
			<a href="<?php echo sman1_url( '/ekskul' ); ?>" class="ap-fas-card">
				<img src="<?php echo sman1_asset( 'img/olahraga-gor.png' ); ?>" alt="Sarana Olahraga & 7 Ekskul">
				<div><strong>Sarana Olahraga &amp; 7 Ekskul</strong><span>Basket, Futsal, Voli, BKC, CFC</span></div>
			</a>
		</div>

		<div class="ws-unit-pills reveal-up" style="margin-top:26px;">
			<a href="<?php echo sman1_url( '/kurikulum' ); ?>" class="ws-unit-pill">Wakasek Kurikulum</a>
			<a href="<?php echo sman1_url( '/kesiswaan' ); ?>" class="ws-unit-pill">Wakasek Kesiswaan</a>
			<a href="<?php echo sman1_url( '/humas' ); ?>" class="ws-unit-pill">Wakasek Humas</a>
			<a href="<?php echo sman1_url( '/sarpras' ); ?>" class="ws-unit-pill">Wakasek Sarpras</a>
			<a href="<?php echo sman1_url( '/walikelas' ); ?>" class="ws-unit-pill">Wali Kelas X&ndash;XII</a>
			<a href="<?php echo sman1_url( '/bk' ); ?>" class="ws-unit-pill">Bimbingan Konseling</a>
		</div>

		<div class="ws-staff-row-4 reveal-up">
			<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-staff-mini">
				<img src="<?php echo sman1_asset( 'img/guru-dian.png' ); ?>" alt="Dian Sulastri, M.Pd" class="ws-staff-avatar">
				<div><h3>Dian Sulastri, M.Pd</h3><span class="ws-staff-role">Seni Budaya &middot; Gol. III/D</span><span class="ws-staff-nip">NIP 198203042009042001</span></div>
			</a>
			<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-staff-mini">
				<img src="<?php echo sman1_asset( 'img/guru-dinda.png' ); ?>" alt="Dinda Oktaviani, M.Pd" class="ws-staff-avatar">
				<div><h3>Dinda Oktaviani, M.Pd</h3><span class="ws-staff-role">Matematika &middot; Gol. III/B</span><span class="ws-staff-nip">NIP 198305122010012003</span></div>
			</a>
			<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-staff-mini">
				<img src="<?php echo sman1_asset( 'img/kepala-sekolah.png' ); ?>" alt="Fadli Ramadhan, S.Pd" class="ws-staff-avatar">
				<div><h3>Fadli Ramadhan, S.Pd</h3><span class="ws-staff-role">Bahasa Inggris &middot; Gol. IV/A</span><span class="ws-staff-nip">NIP 197808172005011002</span></div>
			</a>
			<a href="<?php echo sman1_url( '/staf-tendik' ); ?>" class="ws-staff-mini">
				<img src="<?php echo sman1_asset( 'img/staf-rizky.png' ); ?>" alt="Rizky Hermawan" class="ws-staff-avatar">
				<div><h3>Rizky Hermawan</h3><span class="ws-staff-role">Operator (Tendik) &middot; Gol. II/D</span><span class="ws-staff-nip">NIP 199509202020111004</span></div>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
