<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Yuki Ito — Portfolio</title>
    <meta name="description" content="伊藤ゆうきのポートフォリオ。旅と自然を愛する、Webエンジニアを目指すクリエイターの作品集。">

    <meta property="og:title" content="Yuki Ito — Portfolio">
    <meta property="og:description" content="旅と自然を愛する、Webエンジニアを目指すクリエイターのポートフォリオ。">
    <meta property="og:type" content="website">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Zen+Kaku+Gothic+New:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
    <div class="page-progress" id="progress"></div>

    <header class="site-header" id="header">
        <a href="#top" class="brand">Yuki&nbsp;Ito<span class="brand-dot">.</span></a>
        <nav class="nav">
            <a href="#about"><span class="nav-num">01</span> Profile</a>
            <a href="#skills"><span class="nav-num">02</span> Skills</a>
            <a href="#works"><span class="nav-num">03</span> Works</a>
            <a href="#contact" class="nav-cta">Contact</a>
        </nav>
    </header>

    <main id="top">
        <!-- ============ HERO ============ -->
        <section class="hero">
            <div class="hero-inner">
                <p class="hero-eyebrow" data-reveal>Portfolio — 2026</p>
                <h1 class="hero-title">
                    <span class="line" data-reveal>Creative</span>
                    <span class="line" data-reveal>Web <em>Developer</em></span>
                </h1>
                <div class="hero-meta" data-reveal>
                    <p class="hero-lead">
                        旅と自然を愛し、Webエンジニアを目指す 伊藤ゆうき のポートフォリオ。<br>
                        つくることで、体験を分かち合いたい。
                    </p>
                    <a href="#works" class="hero-scroll">
                        <span>Scroll to explore</span>
                        <span class="arrow">↓</span>
                    </a>
                </div>
            </div>
            <div class="marquee" aria-hidden="true">
                <div class="marquee-track">
                    <span>Travel</span><span>✦</span><span>Plants</span><span>✦</span><span>Running</span><span>✦</span><span>Basketball</span><span>✦</span><span>Code</span><span>✦</span>
                    <span>Travel</span><span>✦</span><span>Plants</span><span>✦</span><span>Running</span><span>✦</span><span>Basketball</span><span>✦</span><span>Code</span><span>✦</span>
                </div>
            </div>
        </section>

        <!-- ============ ABOUT ============ -->
        <section class="section" id="about">
            <div class="section-head" data-reveal>
                <span class="section-num">01</span>
                <h2 class="section-title">Profile</h2>
            </div>
            <div class="about-grid">
                <div class="about-lead" data-reveal>
                    <p>はじめまして。<br>平成5年生まれ、<strong>伊藤ゆうき</strong>と申します。</p>
                    <p class="about-sub">植物と旅を入り口に、Web の世界へ。<br>「リアルな体験」を届けるものづくりを目指しています。</p>
                </div>
                <div class="about-body" data-reveal>
                    <p>大学では植物に関する研究をしていました。卒業後はホテル業界でフロントを 1 年 2 か月、その後 Web メディアのスタートアップ企業で営業事務や編集部を 1 年 6 か月経験しました。</p>
                    <p>退職後はプログラミングスクールに通い、現在はエンジニアを目指して自分でサイトを制作しています。</p>

                    <dl class="about-facts">
                        <div>
                            <dt>趣味</dt>
                            <dd>旅行 / バスケ観戦 / 植物育成 / ランニング</dd>
                        </div>
                        <div>
                            <dt>ボランティア</dt>
                            <dd>カンボジアで約1年間の日本語教育 / 佐渡島のトキ保全活動 / 地元の森林保護活動</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <!-- ============ SKILLS ============ -->
        <section class="section" id="skills">
            <div class="section-head" data-reveal>
                <span class="section-num">02</span>
                <h2 class="section-title">Skills</h2>
            </div>
            <div class="skills-grid">
                <article class="skill-card" data-reveal>
                    <span class="skill-index">01</span>
                    <h3>Languages</h3>
                    <ul>
                        <li>HTML</li>
                        <li>CSS</li>
                        <li>PHP</li>
                        <li>JavaScript</li>
                    </ul>
                </article>
                <article class="skill-card" data-reveal>
                    <span class="skill-index">02</span>
                    <h3>Framework / Library</h3>
                    <ul>
                        <li>Laravel</li>
                        <li>Vue.js</li>
                    </ul>
                </article>
                <article class="skill-card" data-reveal>
                    <span class="skill-index">03</span>
                    <h3>Tools</h3>
                    <ul>
                        <li>Git</li>
                    </ul>
                </article>
                <article class="skill-card" data-reveal>
                    <span class="skill-index">04</span>
                    <h3>Environment</h3>
                    <ul>
                        <li>Windows</li>
                    </ul>
                </article>
            </div>
        </section>

        <!-- ============ WORKS ============ -->
        <section class="section" id="works">
            <div class="section-head" data-reveal>
                <span class="section-num">03</span>
                <h2 class="section-title">Works</h2>
            </div>

            <div class="works">
                <!-- Travenirs -->
                <article class="work" data-reveal>
                    <a class="work-visual" href="https://travenirs.herokuapp.com/" target="_blank" rel="noopener noreferrer">
                        <img src="/travenirs.png" alt="Travenirs のスクリーンショット" loading="lazy">
                    </a>
                    <div class="work-info">
                        <div class="work-top">
                            <span class="work-index">01 / Web App</span>
                            <h3 class="work-name">Travenirs</h3>
                            <p class="work-concept">『リアルな』旅を共有しよう！</p>
                        </div>
                        <p class="work-desc">
                            あふれた情報の中からピンポイントで見つけられるように作った、旅行に特化した SNS。ガイドブックには載っていない場所やレストランなど、リアルな体験を共有・発見できます。実際に行った人へ質問することで、初めての旅や不安な地域についても、より充実した旅に。
                        </p>
                        <p class="work-note">サイト名は Travel（旅行）× Souvenir（お土産）の造語です。</p>
                        <div class="work-tags">
                            <span>Laravel</span><span>SNS</span><span>Travel</span>
                        </div>
                        <div class="work-links">
                            <a href="https://travenirs.herokuapp.com/" target="_blank" rel="noopener noreferrer">Live <span>↗</span></a>
                            <a href="https://github.com/itonick/travenirs" target="_blank" rel="noopener noreferrer">GitHub <span>↗</span></a>
                        </div>
                    </div>
                </article>

                <!-- Organic Cosme -->
                <article class="work" data-reveal>
                    <a class="work-visual" href="https://hopeful-tereshkova-4a53a3.netlify.app/" target="_blank" rel="noopener noreferrer">
                        <img src="/organiccosme.png" alt="Organic Cosme のスクリーンショット" loading="lazy">
                    </a>
                    <div class="work-info">
                        <div class="work-top">
                            <span class="work-index">02 / Landing Page</span>
                            <h3 class="work-name">Organic Cosme</h3>
                            <p class="work-concept">オーガニックコスメの紹介サイト</p>
                        </div>
                        <p class="work-desc">
                            サンプルとして制作したオーガニックコスメの紹介サイト。レイアウトやマークアップの練習として、シンプルで見やすい構成を意識しました。
                        </p>
                        <p class="work-note">HTML / CSS を中心としたコーディング作品です。</p>
                        <div class="work-tags">
                            <span>HTML</span><span>CSS</span><span>Landing</span>
                        </div>
                        <div class="work-links">
                            <a href="https://hopeful-tereshkova-4a53a3.netlify.app/" target="_blank" rel="noopener noreferrer">Live <span>↗</span></a>
                            <a href="https://github.com/itonick/OrganicCosme" target="_blank" rel="noopener noreferrer">GitHub <span>↗</span></a>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <!-- ============ CONTACT ============ -->
        <section class="section contact" id="contact">
            <div class="contact-inner" data-reveal>
                <p class="contact-eyebrow">Let's work together</p>
                <h2 class="contact-title">
                    お気軽に<br>ご連絡ください。
                </h2>
                <div class="contact-links">
                    <a href="https://github.com/itonick" target="_blank" rel="noopener noreferrer">GitHub <span>↗</span></a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <span>&copy; <span id="year">2026</span> Yuki Ito</span>
        <a href="#top" class="to-top">Back to top ↑</a>
    </footer>

    <script>
        // Scroll reveal
        (function () {
            var els = document.querySelectorAll('[data-reveal]');
            if (!('IntersectionObserver' in window)) {
                els.forEach(function (el) { el.classList.add('is-visible'); });
                return;
            }
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15, rootMargin: '0px 0px -8% 0px' });
            els.forEach(function (el, i) {
                el.style.setProperty('--reveal-delay', (i % 4) * 70 + 'ms');
                io.observe(el);
            });
        })();

        // Header state + scroll progress
        (function () {
            var header = document.getElementById('header');
            var progress = document.getElementById('progress');
            function onScroll() {
                var y = window.scrollY || window.pageYOffset;
                header.classList.toggle('scrolled', y > 40);
                var h = document.documentElement.scrollHeight - window.innerHeight;
                progress.style.transform = 'scaleX(' + (h > 0 ? y / h : 0) + ')';
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();

        // Current year
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>
</html>
