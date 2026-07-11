<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $settings['hero_title_line1'] ?? 'Les Privat' }} {{ $settings['hero_title_line2'] ?? 'Mengaji' }} — {{ $settings['footer_org_name'] ?? "Rumah Pendidikan Qur'an Imarah" }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/landing.css') }}">
<style>
  .why-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  margin-top: -50px;
  margin-bottom: -50px;
}

/* Mengubah setiap item menjadi bentuk CARD */
.why-item {
  background: #ffffff;      /* Warna card putih */
  padding: 24px;            /* Jarak dalam card */
  border-radius: 12px;      /* Sudut melengkung */
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Bayangan halus */
}

.visit-us{
    display: flex;
    align-items: flex-end;      /* sejajar di bagian bawah */
    justify-content: flex-start;
    gap: 30px;                  /* jarak rumah dan maps */
    width: 100%;
    margin-top: 50px;
}
</style>

</head>
<body>

@php
    $waLink = 'https://wa.me/' . ($settings['whatsapp_link'] ?? '6282160062');
    $waIcon = '<svg viewBox="0 0 24 24" width="{SIZE}" height="{SIZE}" fill="currentColor" aria-hidden="true"><path d="M12.04 2c-5.5 0-9.96 4.46-9.96 9.96 0 1.76.46 3.44 1.32 4.94L2 22l5.24-1.37a9.9 9.9 0 0 0 4.8 1.22h.01c5.5 0 9.96-4.46 9.96-9.95C22 6.46 17.54 2 12.04 2Zm5.83 14.05c-.25.68-1.45 1.3-2 1.39-.53.09-1.13.13-1.82-.11a16.6 16.6 0 0 1-1.63-.6c-2.87-1.24-4.74-4.13-4.88-4.32-.14-.19-1.17-1.55-1.17-2.96 0-1.4.74-2.09 1-2.38.25-.28.55-.35.74-.35h.53c.17 0 .4-.03.62.47.25.6.85 2.06.92 2.21.07.15.12.32.02.52-.1.19-.15.31-.3.48-.15.17-.31.38-.44.5-.15.15-.3.31-.13.6.17.29.75 1.24 1.62 2.01 1.11.99 2.05 1.3 2.34 1.45.29.15.46.12.63-.07.17-.19.72-.83.91-1.12.19-.28.38-.23.63-.14.26.1 1.63.77 1.9.91.28.15.46.22.53.34.07.13.07.72-.18 1.4Z"/></svg>';
@endphp

<!-- ============ NAV ============ -->
<header class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <span class="brand-mark" style="background-color: #0a3b6e;">
      <img src="{{ asset('images/logo1.png') }}" alt="">
      </span>
      <span class="brand-name">{{ $settings['brand_name'] ?? 'Rumah Imarah' }}</span>
    </div>
    <a class="topbar-cta" href="{{ $waLink }}" target="_blank" rel="noopener">
      {!! str_replace('{SIZE}', '16', $waIcon) !!}
      {{ $settings['whatsapp_number'] ?? '0821-600-6002' }}
    </a>
  </div>
</header>

<!-- ============ HERO ============ -->
<section class="hero">
  <div class="hero-grid-bg" aria-hidden="true"></div>
  <svg class="deco star1" viewBox="0 0 40 40" aria-hidden="true"><path d="M20 0 L23 15 L40 20 L23 25 L20 40 L17 25 L0 20 L17 15 Z"/></svg>
  <svg class="deco bolt1" viewBox="0 0 30 46" aria-hidden="true"><path d="M22 0 4 26h10L6 46l22-27H18Z"/></svg>
  <svg class="deco star2" viewBox="0 0 40 40" aria-hidden="true"><path d="M20 0 L23 15 L40 20 L23 25 L20 40 L17 25 L0 20 L17 15 Z"/></svg>

  <div class="hero-inner">
    <p class="eyebrow">{{ $settings['hero_eyebrow'] ?? "Rumah Pendidikan Qur'an Imarah" }}</p>
    <h1 class="bubble-title">
      <span class="line">{{ $settings['hero_title_line1'] ?? 'Les Privat' }}</span>
      <span class="line line-accent">{{ $settings['hero_title_line2'] ?? 'Mengaji' }}</span>
    </h1>
    <p class="ribbon">{{ $settings['hero_ribbon'] ?? 'Dewasa & Orang Tua' }}</p>
    <p class="tagline">{{ $settings['hero_tagline'] ?? 'Tidak ada kata terlambat untuk belajar ngaji.' }}</p>
    <div class="hero-actions">
      <a class="btn btn-wa" href="{{ route('guru.register.form') }}">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12Zm0 2.5c-3.3 0-9.8 1.6-9.8 4.9v2.4h19.6v-2.4c0-3.3-6.5-4.9-9.8-4.9Z"/></svg>
        Daftar Sekarang
      </a>
      <a class="btn btn-ghost" href="#program">Lihat Program</a>
    </div>
  </div>
</section>

<!-- ============ PROGRAM ============ -->
<section class="program" id="program">
  <div class="section-inner">
    <div class="torn-label">
      <span class="torn-label-text">{{ $settings['program_label'] ?? "Kelas Belajar Baca Al-Qur'an" }}</span>
    </div>
    <p class="section-sub">{{ $settings['program_sub'] ?? "(Belajar Iqro → Lancar Al-Qur'an)" }}</p>

    <div class="program-grid">
      @foreach ($programs as $program)
        <div class="program-card">
          <div class="program-icon">{{ $program->icon }}</div>
          <h3>{{ $program->title }}</h3>
          <p>{{ $program->description }}</p>
        </div>
      @endforeach
    </div>

    <div class="flex-stamp" aria-hidden="false">
      <span>{!! nl2br(e(str_replace(' ', "\n", $settings['flex_stamp_text'] ?? 'Waktu Flexible'))) !!}</span>
    </div>
  </div>
</section>

<!-- ============ MOMENTS / GALLERY ============ -->
<section class="moments">
  <div class="section-inner">
    <h2 class="section-title">{{ $settings['moments_title'] ?? 'Belajar Santai, Langsung di Rumah' }}</h2>
    <p class="section-desc">{{ $settings['moments_desc'] ?? '' }}</p>

    <!-- Foto asli suasana belajar (diedit lewat admin: Galeri Foto) -->
    <div class="photo-showcase" style="margin-top: 30px;">
      @foreach ($galleryPhotos as $index => $photo)
      <figure class="photo-card {{ $index % 2 === 0 ? 'tape-a' : 'tape-b' }}">
        <div class="photo-frame">
          <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->caption ?? 'Suasana belajar mengaji' }}" loading="lazy">
        </div>
        @if($photo->caption)
          <figcaption>{{ $photo->caption }}</figcaption>
        @endif
      </figure>
      @endforeach
    </div>

    <div class="moments-grid">
      @foreach ($moments as $index => $moment)
        <div class="moment-card {{ $index % 2 === 0 ? 'tape-a' : 'tape-b' }}">
          <div class="moment-art moment-art-{{ $moment->art_type }}" aria-hidden="true">
            @if ($moment->art_type == 1)
              <svg viewBox="0 0 120 120"><circle cx="60" cy="42" r="20"/><path d="M20 108c4-28 24-40 40-40s36 12 40 40Z"/></svg>
            @elseif ($moment->art_type == 2)
              <svg viewBox="0 0 120 120"><rect x="30" y="34" width="60" height="46" rx="4"/><line x1="60" y1="34" x2="60" y2="80"/></svg>
            @else
              <svg viewBox="0 0 120 120"><circle cx="40" cy="46" r="14"/><circle cx="80" cy="46" r="14"/><path d="M14 100c3-20 16-30 26-30s16 5 20 5 10-5 20-5 23 10 26 30Z"/></svg>
            @endif
          </div>
          <p>{{ $moment->caption }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ============ WHY US ============ -->
<section class="why">
  <div class="section-inner why-grid">
    @foreach ($whyPoints as $point)
      <div class="why-item">
        <span class="why-num">{{ $point->number }}</span>
        <h4>{{ $point->title }}</h4>
        <p>{{ $point->description }}</p>
      </div>
    @endforeach
  </div>
</section>

<!-- ============ CTA / FOOTER ============ -->
<footer class="cta-footer">
  <div class="hero-grid-bg" aria-hidden="true"></div>
  <div class="section-inner cta-inner">
    <h2 class="cta-title">{{ $settings['cta_title'] ?? 'Yuk, mulai belajar mengaji hari ini' }}</h2>
    <p class="cta-desc">{{ $settings['cta_desc'] ?? '' }}</p>
    <a class="btn btn-wa btn-lg" href="{{ $waLink }}" target="_blank" rel="noopener">
      {!! str_replace('{SIZE}', '22', $waIcon) !!}
      {{ $settings['whatsapp_number'] ?? '0821-600-6002' }}
    </a>

    <!-- Foto kantor + lokasi (diedit lewat admin: Teks Hero & Umum) -->
    <div class="visit-us">
      <div class="visit-photo">
        <img src="{{ asset('storage/' . ($settings['footer_photo'] ?? 'site/kantor-imarah.jpg')) }}" alt="Kantor {{ $settings['footer_org_name'] ?? 'Rumah Imarah' }}" loading="lazy">
      </div>
      <div class="visit-map">
        <iframe
          src="https://www.google.com/maps?q={{ urlencode($settings['maps_address'] ?? 'Rumah Pendidikan Quran Imarah Palembang') }}&output=embed"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen></iframe>
      </div>
    </div>

    <div class="cta-meta">
      <span>{{ $settings['footer_org_name'] ?? "Rumah Pendidikan Qur'an Imarah" }}</span>
      <span class="dot">&bull;</span>
      <span>{{ $settings['footer_tagline'] ?? "Kelas Belajar Baca Al-Qur'an" }}</span>
    </div>
  </div>
</footer>

</body>
</html>
