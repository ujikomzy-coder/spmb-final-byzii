# 🎬 Animasi Landing Page - Panduan Lengkap

## ✨ Animasi yang Ditambahkan

### 1. **Animasi Muncul (Page Load Animations)**

#### Navbar - Slide Down
- **Durasi:** 0.6s
- **Effect:** Navbar meluncur turun dari atas
- **Timing:** Langsung saat halaman dimuat

#### Hero Section - Staggered Content
- **H1 (Judul):** FadeInUp, 0.2s delay
- **Paragraf:** FadeInUp, 0.4s delay
- **CTA Buttons:** FadeInUp, 0.6s delay
- **Meta Info:** FadeInUp, 0.8s delay
- **Hero Image:** FadeInRight, 0.3s delay

#### Section Titles & Subtitles
- **Title:** FadeInDown, 0s delay
- **Subtitle:** FadeInUp, 0.2s delay

---

### 2. **Animasi Scroll (Intersection Observer)**

Setiap kali elemen masuk ke viewport (area yang terlihat):

#### Tahapan Cards (4 cards)
- **Animasi:** SlideInUp 0.6s
- **Stagger:** 0.1s interval antar card (0.1s, 0.2s, 0.3s, 0.4s)
- **Effect:** Cards muncul beruntun dari bawah

#### Program Cards (6 cards)
- **Animasi:** SlideInUp 0.6s
- **Stagger:** 0.1s interval (0.1s, 0.2s, 0.3s, 0.4s, 0.5s, 0.6s)
- **Effect:** Cards terlihat beruntun ke atas

#### Statistik Cards (4 cards)
- **Animasi:** ZoomIn 0.6s
- **Stagger:** 0.1s interval (0.1s, 0.2s, 0.3s, 0.4s)
- **Effect:** Zoom effect saat memasuki viewport

#### Informasi Cards (3 cards)
- **Animasi:** SlideInUp 0.6s
- **Stagger:** 0.1s interval (0.1s, 0.2s, 0.3s)
- **Effect:** Muncul beruntun dari bawah

---

### 3. **Keyframes Animations**

```css
fadeInUp      /* Muncul dari bawah dengan fade */
fadeInDown    /* Muncul dari atas dengan fade */
fadeInLeft    /* Muncul dari kiri dengan fade */
fadeInRight   /* Muncul dari kanan dengan fade */
slideInUp     /* Slide dari bawah */
zoomIn        /* Zoom in dengan fade */
float         /* Floating animation (3s loop) */
```

---

## 🎯 Bagaimana Cara Kerjanya

### Tahap 1: Page Load
1. Navbar slide down otomatis
2. Hero content muncul dengan stagger effect
3. Hero image slide in dari kanan

### Tahap 2: User Scroll
1. Browser mendeteksi elemen masuk ke viewport
2. Intersection Observer memicu animasi
3. Elemen muncul dengan efek yang sesuai
4. Animasi hanya terjadi sekali (tidak di-loop)

### Tahap 3: Interaksi User
- Hover pada cards masih berfungsi normal (translateY, shadow)
- Smooth scroll masih aktif saat click anchor links

---

## 📊 Animation Durations

| Animasi | Durasi | Delay |
|---------|--------|-------|
| Navbar | 0.6s | 0s |
| Hero Title | 0.8s | 0.2s |
| Hero Para | 0.8s | 0.4s |
| Hero CTA | 0.8s | 0.6s |
| Cards (Scroll) | 0.6s | 0.1s - 0.6s |
| Stats Cards | 0.6s | 0.1s - 0.4s |
| Float Animation | 3s | ∞ loop |

---

## 🔧 Kustomisasi Animasi

### Mengubah Durasi
Edit di CSS bagian `@keyframes`:
```css
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);  /* Ubah nilai untuk shadow effect berbeda */
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
```

### Mengubah Delay
Edit di class `.stagger-X`:
```css
.stagger-1 { animation-delay: 0.1s; }  /* Ubah 0.1s menjadi nilai lain */
.stagger-2 { animation-delay: 0.2s; }
```

### Menambah Elemen Animasi Baru
1. Berikan class yang sesuai (tahapan-card, program-card, dll)
2. JavaScript akan otomatis trigger animasi saat scroll
3. Tambahkan CSS animation di style block

---

## 🎨 Animation Classes

```html
<!-- Page Load (Auto) -->
<h1 class="animate-fade-in-up">Judul</h1>

<!-- Scroll-based (Auto via Intersection Observer) -->
<div class="tahapan-card">...</div>
<div class="program-card">...</div>
<div class="stat-card">...</div>
<div class="info-card">...</div>

<!-- Stagger Delay -->
<div class="tahapan-card stagger-1">...</div>
<div class="tahapan-card stagger-2">...</div>
```

---

## 🚀 Performance Optimization

✅ **Menggunakan CSS Animations** (bukan JavaScript)
- Lebih ringan dan smooth
- GPU accelerated

✅ **Intersection Observer API** (bukan scroll event listener)
- Lebih efisien CPU
- Tidak lag saat scroll

✅ **Single Animation Trigger**
- Animasi hanya terjadi sekali
- Tidak di-trigger berulang saat hover

---

## ✨ Browser Compatibility

| Browser | Support |
|---------|---------|
| Chrome 60+ | ✅ Full |
| Firefox 55+ | ✅ Full |
| Safari 12.1+ | ✅ Full |
| Edge 16+ | ✅ Full |
| IE 11 | ⚠️ Partial (no animations) |

---

## 📝 Animation Breakdown per Section

### Hero Section
```
Timeline:
0ms    → Navbar muncul (slide down 0.6s)
200ms  → H1 fade in up
400ms  → Paragraph fade in up
600ms  → Buttons fade in up
800ms  → Meta info fade in up
300ms  → Hero image fade in right (parallel dengan H1)
```

### Tahapan Section
```
Timeline:
0ms          → Section title fade in down
200ms        → Subtitle fade in up
(saat scroll ke section)
0ms          → Card 1 slide in up
100ms        → Card 2 slide in up
200ms        → Card 3 slide in up
300ms        → Card 4 slide in up
```

### Program Section
```
(saat scroll ke section)
0ms → Title fade in down
200ms → Subtitle fade in up
0ms - 600ms → Cards slide in up dengan stagger 0.1s

Card 1: 0ms
Card 2: 100ms
Card 3: 200ms
Card 4: 300ms
Card 5: 400ms
Card 6: 500ms
```

---

## 🎬 Advanced Features

### 1. **Stagger Effect**
Elemen yang sama muncul dengan delay bertahap:
```javascript
.stagger-1 { animation-delay: 0.1s; }  // Pertama
.stagger-2 { animation-delay: 0.2s; }  // Kedua
.stagger-3 { animation-delay: 0.3s; }  // Ketiga
.stagger-4 { animation-delay: 0.4s; }  // Keempat
```

### 2. **Intersection Observer**
JavaScript mengamati elemen yang masuk ke viewport:
```javascript
const observerOptions = {
    threshold: 0.1,           // Trigger saat 10% elemen terlihat
    rootMargin: '0px 0px -50px 0px'  // Mulai trigger 50px sebelum viewport
};
```

### 3. **Dynamic Stagger Calculation**
```javascript
element.classList.add('stagger-' + (index % 4 + 1));
// Membagi elemen menjadi kelompok untuk stagger effect
```

---

## 🔍 Debugging Animasi

### Jika animasi tidak muncul:
1. **Periksa Console** (F12) untuk errors
2. **Pastikan browser support** (Chrome/Firefox terbaru)
3. **Cek CSS** di bagian `@keyframes`
4. **Verifikasi element class** sudah benar
5. **Clear browser cache** (Ctrl+F5)

### Jika animasi terlalu cepat/lambat:
- Edit nilai di `animation: slideInUp 0.6s ease-out forwards;`
- Ubah `0.6s` menjadi durasi yang diinginkan

### Jika stagger tidak berfungsi:
- Pastikan JavaScript tidak error di Console
- Verifikasi element punya class yang sesuai
- Refresh page setelah edit

---

## 📱 Mobile Responsive

Semua animasi tetap berfungsi di mobile:
- ✅ Navbar slide down
- ✅ Hero animations
- ✅ Scroll animations
- ✅ Stagger effects
- ✅ Smooth scroll

Adjusted untuk layar kecil:
- Durasi animasi sama untuk konsistensi
- Stagger delay tetap efektif meski layar kecil

---

## 🎁 Bonus Features

### 1. Float Animation (Optional)
```css
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}
```
Dapat ditambahkan ke hero-image atau cards

### 2. Pulse Animation (Optional)
Bisa ditambahkan untuk CTA buttons:
```css
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}
```

---

## 📋 Checklist Animasi

✅ Navbar slide down
✅ Hero content stagger
✅ Section titles fade
✅ Tahapan cards slide in
✅ Program cards slide in
✅ Stats cards zoom in
✅ Info cards slide in
✅ Intersection Observer working
✅ Stagger delays correct
✅ No console errors
✅ Performance optimized
✅ Mobile responsive

---

**Timestamp:** 25 Nov 2025  
**Status:** Production Ready ✅  
**Version:** 1.0 - Full Animation Suite

