<script setup>
import { Link } from '@inertiajs/vue3'

// Daftar menu ini dirender menjadi kartu pada bagian favorit kedai.
const menu = [
    {
        number: '01',
        name: 'Kopi Susu Senja',
        description: 'Espresso, susu segar, dan gula aren dengan rasa yang seimbang.',
        price: 'Rp 24.000',
        icon: '☕',
        tone: 'latte',
    },
    {
        number: '02',
        name: 'Aren Macchiato',
        description: 'Lapisan espresso pekat bertemu manis lembut gula aren.',
        price: 'Rp 27.000',
        icon: '◉',
        tone: 'caramel',
    },
    {
        number: '03',
        name: 'Cold Brew Pagi',
        description: 'Seduhan dingin 18 jam, ringan, segar, dan rendah asam.',
        price: 'Rp 22.000',
        icon: '❄',
        tone: 'brew',
    },
]
</script>

<template>
    <!-- Halaman promosi kedai: cerita, menu, lokasi, dan tautan akun. -->
    <main class="coffee-site">
        <header class="site-header">
            <a class="wordmark" href="#beranda" aria-label="Senja Coffee, beranda">
                <span class="wordmark-icon" aria-hidden="true">S</span>
                <span>SENJA<span class="wordmark-light">.CO</span></span>
            </a>

            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="#cerita">Cerita kami</a>
                <a href="#menu">Menu</a>
                <a href="#kunjungi">Kunjungi</a>
                <Link href="/posts">Posts</Link>
            </nav>

            <Link class="header-login" href="/login">
                Masuk <span aria-hidden="true">↗</span>
            </Link>
        </header>

        <section id="beranda" class="hero">
            <div class="hero-copy">
                <p class="eyebrow"><span></span> KOPI BAIK, HARI YANG BAIK</p>
                <h1>Temukan jeda<br>di setiap <em>tegukan.</em></h1>
                <p class="hero-description">
                    Secangkir kopi pilihan untuk menemani cerita, ide, dan momen kecil yang berarti.
                </p>
                <div class="hero-actions">
                    <a class="button-primary" href="#menu">Jelajahi menu <span aria-hidden="true">↓</span></a>
                    <Link class="button-text" href="/login">Masuk ke akun <span aria-hidden="true">→</span></Link>
                </div>
                <div class="hero-note">
                    <span class="note-stars" aria-label="5 bintang">★★★★★</span>
                    <span>Diracik dengan sepenuh hati, setiap hari.</span>
                </div>
            </div>

            <div class="hero-art" role="img" aria-label="Ilustrasi secangkir kopi hangat">
                <div class="art-sun"></div>
                <div class="art-label">SLOW<br>DOWN<br>& SIP.</div>
                <div class="coffee-bean bean-one"></div>
                <div class="coffee-bean bean-two"></div>
                <div class="coffee-bean bean-three"></div>
                <div class="cup-shadow"></div>
                <div class="cup">
                    <div class="cup-coffee"></div>
                    <div class="cup-handle"></div>
                    <div class="cup-rim"></div>
                </div>
                <div class="art-caption"><span>100%</span> biji kopi pilihan</div>
                <div class="art-index">EST. 2024&nbsp; · &nbsp;BANDUNG</div>
            </div>
            <a class="scroll-hint" href="#cerita"><span></span> GULIR UNTUK MENJELAJAH</a>
        </section>

        <section id="cerita" class="story-section">
            <div class="section-kicker"><span>01</span> FILOSOFI KAMI</div>
            <div class="story-copy">
                <h2>Kopi yang baik<br>selalu punya <em>cerita.</em></h2>
                <p>
                    Kami percaya hal sederhana bisa terasa istimewa. Biji kopi dari petani lokal,
                    disangrai dengan teliti, lalu disajikan untuk menemani harimu.
                </p>
                <Link class="inline-link" href="/login">Kenali kami lebih dekat <span aria-hidden="true">→</span></Link>
            </div>
            <div class="story-stamp" aria-label="Dari kebun lokal dengan sepenuh hati">
                <span>DARI KEBUN LOKAL</span>
                <strong>♡</strong>
                <span>DENGAN SEPENUH HATI</span>
            </div>
        </section>

        <section id="menu" class="menu-section">
            <div class="menu-heading">
                <div>
                    <div class="section-kicker"><span>02</span> FAVORIT SENJA</div>
                    <h2>Teman untuk<br><em>setiap suasana.</em></h2>
                </div>
                <p>Dibuat segar setelah dipesan.<br>Selalu dengan biji kopi pilihan.</p>
            </div>

            <div class="menu-grid">
                <article v-for="item in menu" :key="item.number" class="menu-card">
                    <div class="menu-card-art" :class="item.tone">
                        <span class="menu-number">{{ item.number }}</span>
                        <span class="menu-icon" aria-hidden="true">{{ item.icon }}</span>
                        <span class="menu-art-caption">SENJA SIGNATURE</span>
                    </div>
                    <div class="menu-card-info">
                        <div>
                            <h3>{{ item.name }}</h3>
                            <p>{{ item.description }}</p>
                        </div>
                        <span class="menu-price">{{ item.price }}</span>
                    </div>
                </article>
            </div>
            <Link class="menu-cta" href="/login">Lihat selengkapnya <span aria-hidden="true">→</span></Link>
        </section>

        <section id="kunjungi" class="visit-section">
            <div>
                <div class="section-kicker"><span>03</span> SAMPAI JUMPA</div>
                <h2>Ruang kecil untuk<br><em>cerita besar.</em></h2>
                <p>Singgah sebentar, pesan kopi favoritmu, dan nikmati harimu.</p>
                <Link class="button-light" href="/login">Mulai di sini <span aria-hidden="true">↗</span></Link>
            </div>
            <div class="visit-details">
                <div>
                    <span>JAM BUKA</span>
                    <strong>Setiap hari · 08.00—22.00</strong>
                </div>
                <div>
                    <span>LOKASI</span>
                    <strong>Bandung, Jawa Barat</strong>
                </div>
            </div>
            <div class="visit-decoration" aria-hidden="true">S</div>
        </section>

        <footer class="site-footer">
            <a class="wordmark footer-wordmark" href="#beranda">
                <span class="wordmark-icon" aria-hidden="true">S</span>
                <span>SENJA<span class="wordmark-light">.CO</span></span>
            </a>
            <p>Jeda kecil, rasa yang berarti.</p>
            <span>© {{ new Date().getFullYear() }} Senja Coffee</span>
        </footer>
    </main>
</template>

<style>
/* Mengatur identitas visual khusus halaman kedai kopi. */
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap');

:root {
    scroll-behavior: smooth;
}

body:has(.coffee-site) {
    margin: 0;
    background: #fbf8f1;
}

.coffee-site {
    --coffee-ink: #29261f;
    --coffee-brown: #704b34;
    --coffee-muted: #83796b;
    --coffee-cream: #fbf8f1;
    --coffee-sage: #dce4d7;
    color: var(--coffee-ink);
    font-family: "DM Sans", sans-serif;
}

.site-header {
    height: 82px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 max(6.5vw, 24px);
    border-bottom: 1px solid rgba(67, 57, 44, 0.09);
}

.wordmark {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--coffee-ink);
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 0.15em;
    text-decoration: none;
}

.wordmark-icon {
    width: 32px;
    height: 32px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #704b34;
    color: #fff9ef;
    font-family: "Playfair Display", serif;
    font-size: 17px;
    font-style: italic;
    letter-spacing: 0;
}

.wordmark-light {
    color: #a39785;
    font-weight: 500;
}

.main-nav {
    display: flex;
    align-items: center;
    gap: clamp(22px, 4vw, 52px);
}

.main-nav a,
.header-login {
    color: #625a4f;
    font-size: 12px;
    font-weight: 500;
    text-decoration: none;
    transition: color 150ms ease;
}

.main-nav a:hover,
.header-login:hover {
    color: #a45e39;
}

.header-login {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    padding: 11px 16px;
    border: 1px solid #d9d0c1;
    border-radius: 4px;
    color: var(--coffee-ink);
}

.header-login span {
    color: #9c6846;
}

.hero {
    position: relative;
    min-height: 615px;
    display: grid;
    grid-template-columns: 1fr 0.94fr;
    align-items: center;
    gap: 2vw;
    padding: 55px max(9vw, 32px) 85px;
}

.hero-copy {
    position: relative;
    z-index: 1;
    padding-bottom: 20px;
}

.eyebrow,
.section-kicker {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #817565;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.17em;
}

.eyebrow span {
    width: 22px;
    height: 1px;
    background: #b4754c;
}

.hero h1,
.story-copy h2,
.menu-heading h2,
.visit-section h2 {
    margin: 23px 0 0;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(47px, 6vw, 76px);
    font-weight: 500;
    letter-spacing: -0.045em;
    line-height: 1.08;
}

.hero h1 em,
.story-copy h2 em,
.menu-heading h2 em,
.visit-section h2 em {
    color: #a66e49;
    font-weight: 500;
}

.hero-description {
    max-width: 390px;
    margin: 22px 0 0;
    color: #777064;
    font-size: 14px;
    line-height: 1.8;
}

.hero-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 25px;
    margin-top: 31px;
}

.button-primary,
.button-light {
    min-height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 24px;
    padding: 0 19px;
    background: #704b34;
    color: #fffaf1;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: background 150ms ease, transform 150ms ease;
}

.button-primary:hover,
.button-light:hover {
    transform: translateY(-2px);
    background: #533522;
    color: #fffaf1;
}

.button-text,
.inline-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: #5e5144;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
}

.button-text span,
.inline-link span {
    color: #a66e49;
}

.hero-note {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 45px;
    color: #938a7d;
    font-size: 10px;
}

.note-stars {
    color: #b57a4f;
    font-size: 12px;
    letter-spacing: 0.13em;
}

.hero-art {
    position: relative;
    width: min(100%, 465px);
    height: 455px;
    justify-self: end;
    overflow: hidden;
    background: #e7ddcc;
}

.art-sun {
    position: absolute;
    top: 55px;
    right: 62px;
    width: 250px;
    height: 250px;
    border-radius: 50%;
    background: #d5af87;
}

.cup-shadow {
    position: absolute;
    right: 66px;
    bottom: 79px;
    width: 280px;
    height: 46px;
    border-radius: 50%;
    background: rgba(77, 51, 33, 0.16);
    filter: blur(9px);
}

.cup {
    position: absolute;
    right: 102px;
    bottom: 105px;
    width: 200px;
    height: 175px;
    border: 1px solid #ddd1c0;
    border-radius: 8px 8px 76px 76px;
    background: linear-gradient(100deg, #fffdf7 0%, #f2ede3 48%, #ded3c1 100%);
    box-shadow: 17px 24px 30px rgba(76, 55, 36, 0.15);
    transform: rotate(-5deg);
}

.cup-coffee {
    position: absolute;
    top: 3px;
    left: 7px;
    right: 7px;
    height: 30px;
    border: 5px solid #f8f4ea;
    border-radius: 50%;
    background: radial-gradient(ellipse at center, #b17d53 0%, #805033 67%, #553520 100%);
}

.cup-handle {
    position: absolute;
    top: 44px;
    right: -59px;
    width: 69px;
    height: 78px;
    border: 14px solid #e4dac9;
    border-left: 0;
    border-radius: 0 48% 48% 0;
}

.cup-rim {
    position: absolute;
    top: 24px;
    left: 0;
    width: 100%;
    height: 13px;
    border-radius: 50%;
    background: #fffdf7;
}

.art-label {
    position: absolute;
    top: 48px;
    left: 35px;
    color: rgba(75, 52, 34, 0.62);
    font-family: "Playfair Display", serif;
    font-size: 12px;
    letter-spacing: 0.16em;
    line-height: 1.65;
}

.coffee-bean {
    position: absolute;
    width: 22px;
    height: 13px;
    border-radius: 50%;
    background: #765138;
    transform: rotate(-28deg);
}

.coffee-bean::after {
    position: absolute;
    top: 1px;
    left: 10px;
    width: 1px;
    height: 11px;
    background: #d5af87;
    content: "";
    transform: rotate(18deg);
}

.bean-one {
    top: 136px;
    left: 75px;
}

.bean-two {
    top: 171px;
    left: 113px;
    transform: rotate(34deg);
}

.bean-three {
    top: 102px;
    right: 66px;
    transform: rotate(52deg);
}

.art-caption {
    position: absolute;
    right: 27px;
    bottom: 28px;
    color: #89765f;
    font-size: 9px;
    letter-spacing: 0.12em;
}

.art-caption span {
    margin-right: 7px;
    color: #533b29;
    font-weight: 700;
}

.art-index {
    position: absolute;
    top: 27px;
    right: 26px;
    color: #89765f;
    font-size: 8px;
    letter-spacing: 0.12em;
}

.scroll-hint {
    position: absolute;
    bottom: 27px;
    left: max(9vw, 32px);
    display: flex;
    align-items: center;
    gap: 11px;
    color: #928879;
    font-size: 8px;
    letter-spacing: 0.15em;
    text-decoration: none;
}

.scroll-hint span {
    width: 27px;
    height: 1px;
    background: #ad7551;
}

.story-section {
    min-height: 350px;
    display: grid;
    grid-template-columns: 0.7fr 1.1fr 0.7fr;
    align-items: center;
    gap: 5vw;
    padding: 72px max(11vw, 32px);
    background: #f0eee5;
}

.section-kicker {
    align-self: start;
    white-space: nowrap;
}

.section-kicker span {
    color: #a66e49;
    font-family: "Playfair Display", serif;
    font-size: 12px;
    letter-spacing: 0;
}

.story-copy h2,
.menu-heading h2,
.visit-section h2 {
    margin-top: 0;
    font-size: clamp(34px, 4vw, 49px);
    line-height: 1.16;
}

.story-copy p,
.visit-section > div:first-child > p {
    max-width: 400px;
    margin: 17px 0 20px;
    color: #797265;
    font-size: 12px;
    line-height: 1.85;
}

.story-stamp {
    width: 136px;
    height: 136px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    justify-self: center;
    gap: 8px;
    border: 1px solid #bfae98;
    border-radius: 50%;
    color: #8b684c;
    font-size: 7px;
    letter-spacing: 0.15em;
    text-align: center;
    transform: rotate(9deg);
}

.story-stamp strong {
    color: #a66e49;
    font-size: 25px;
    font-weight: 400;
}

.menu-section {
    padding: 100px max(9vw, 28px) 90px;
}

.menu-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 30px;
    margin-bottom: 39px;
}

.menu-heading .section-kicker {
    margin-bottom: 20px;
}

.menu-heading > p {
    margin: 0 0 5px;
    color: #83796b;
    font-size: 11px;
    line-height: 1.8;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.menu-card {
    min-width: 0;
}

.menu-card-art {
    position: relative;
    height: 220px;
    display: grid;
    place-items: center;
    overflow: hidden;
}

.menu-card-art::before,
.menu-card-art::after {
    position: absolute;
    width: 165px;
    height: 165px;
    border: 1px solid rgba(81, 61, 42, 0.15);
    border-radius: 50%;
    content: "";
}

.menu-card-art::after {
    width: 125px;
    height: 125px;
}

.menu-card-art.latte {
    background: #ede3d4;
}

.menu-card-art.caramel {
    background: #e5d9c8;
}

.menu-card-art.brew {
    background: #dfe4dc;
}

.menu-number,
.menu-art-caption {
    position: absolute;
    z-index: 1;
    color: rgba(74, 57, 40, 0.65);
    font-size: 8px;
    letter-spacing: 0.15em;
}

.menu-number {
    top: 18px;
    left: 18px;
}

.menu-art-caption {
    right: 17px;
    bottom: 17px;
    font-size: 7px;
}

.menu-icon {
    position: relative;
    z-index: 1;
    color: #79583e;
    font-family: Georgia, serif;
    font-size: 56px;
    text-shadow: 0 7px 20px rgba(69, 46, 27, 0.15);
}

.menu-card-info {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding-top: 17px;
}

.menu-card-info h3 {
    margin: 0;
    color: #393329;
    font-family: "Playfair Display", Georgia, serif;
    font-size: 17px;
    font-weight: 600;
}

.menu-card-info p {
    max-width: 230px;
    margin: 7px 0 0;
    color: #898174;
    font-size: 10px;
    line-height: 1.65;
}

.menu-price {
    padding-top: 3px;
    color: #78583f;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.menu-cta {
    display: table;
    margin: 37px auto 0;
    padding-bottom: 6px;
    border-bottom: 1px solid #ad7551;
    color: #5e5144;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
}

.menu-cta span {
    margin-left: 12px;
    color: #a66e49;
}

.visit-section {
    position: relative;
    min-height: 330px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 35px;
    overflow: hidden;
    padding: 65px max(11vw, 32px);
    background: #354537;
    color: #f8f2e7;
}

.visit-section .section-kicker {
    margin-bottom: 19px;
    color: #c2c8b9;
}

.visit-section .section-kicker span {
    color: #d8ad83;
}

.visit-section h2 {
    position: relative;
    z-index: 1;
}

.visit-section h2 em {
    color: #d8ad83;
}

.visit-section > div:first-child > p {
    position: relative;
    z-index: 1;
    color: #c2c8b9;
}

.button-light {
    position: relative;
    z-index: 1;
    min-height: 43px;
    margin-top: 6px;
    background: #f3eadb;
    color: #3c4438;
}

.button-light:hover {
    background: #fff7e9;
    color: #3c4438;
}

.visit-details {
    position: relative;
    z-index: 1;
    display: grid;
    gap: 25px;
    min-width: 230px;
}

.visit-details div {
    display: grid;
    gap: 8px;
}

.visit-details span {
    color: #c5ad8e;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 0.17em;
}

.visit-details strong {
    color: #f5f0e6;
    font-size: 11px;
    font-weight: 500;
}

.visit-decoration {
    position: absolute;
    right: -40px;
    bottom: -220px;
    color: rgba(255, 255, 255, 0.035);
    font-family: "Playfair Display", serif;
    font-size: 600px;
    font-style: italic;
    line-height: 1;
}

.site-footer {
    min-height: 83px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 0 max(6.5vw, 24px);
    background: #292f27;
    color: #b8b6a9;
}

.footer-wordmark {
    color: #f4efe4;
    font-size: 12px;
}

.footer-wordmark .wordmark-icon {
    width: 27px;
    height: 27px;
    background: #a66e49;
    font-size: 14px;
}

.site-footer p,
.site-footer > span {
    margin: 0;
    color: #aaa99e;
    font-size: 9px;
}

@media (max-width: 760px) {
    .site-header {
        height: 70px;
        padding: 0 22px;
    }

    .main-nav {
        gap: 18px;
    }

    .main-nav a {
        font-size: 10px;
    }

    .hero {
        grid-template-columns: 1fr;
        gap: 38px;
        padding: 62px 28px 73px;
    }

    .hero h1 {
        font-size: clamp(48px, 11vw, 68px);
    }

    .hero-art {
        width: min(100%, 465px);
        justify-self: center;
    }

    .scroll-hint {
        left: 28px;
    }

    .story-section {
        grid-template-columns: 1fr auto;
        gap: 25px;
        padding: 58px 30px;
    }

    .story-section > .section-kicker {
        grid-column: 1 / -1;
    }

    .story-copy h2,
    .menu-heading h2,
    .visit-section h2 {
        font-size: 39px;
    }

    .story-stamp {
        width: 105px;
        height: 105px;
    }

    .menu-section {
        padding: 70px 28px;
    }

    .menu-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .menu-card-art {
        height: 245px;
    }

    .visit-section {
        align-items: flex-start;
        flex-direction: column;
        padding: 58px 30px;
    }

    .visit-details {
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-top: 20px;
    }
}

@media (max-width: 480px) {
    .site-header {
        padding: 0 16px;
    }

    .wordmark {
        gap: 7px;
        font-size: 12px;
    }

    .wordmark-icon {
        width: 28px;
        height: 28px;
    }

    .main-nav {
        display: none;
    }

    .header-login {
        padding: 9px 12px;
        font-size: 11px;
    }

    .hero {
        padding-right: 20px;
        padding-left: 20px;
    }

    .hero-art {
        height: 350px;
    }

    .art-sun {
        top: 38px;
        right: 42px;
        width: 205px;
        height: 205px;
    }

    .cup {
        right: calc(50% - 90px);
        bottom: 79px;
        width: 160px;
        height: 139px;
    }

    .cup-shadow {
        right: calc(50% - 120px);
        bottom: 59px;
        width: 230px;
    }

    .cup-handle {
        right: -48px;
        width: 57px;
        height: 63px;
        border-width: 11px;
        border-left: 0;
    }

    .art-label {
        top: 36px;
        left: 22px;
    }

    .story-section {
        grid-template-columns: 1fr;
        padding: 49px 23px;
    }

    .story-section > .section-kicker {
        grid-column: auto;
    }

    .story-stamp {
        justify-self: start;
        width: 94px;
        height: 94px;
    }

    .menu-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 17px;
    }

    .menu-heading h2,
    .story-copy h2,
    .visit-section h2 {
        font-size: 35px;
    }

    .visit-details {
        grid-template-columns: 1fr;
    }

    .site-footer {
        align-items: flex-start;
        flex-direction: column;
        gap: 10px;
        padding: 20px 23px;
    }
}
</style>
