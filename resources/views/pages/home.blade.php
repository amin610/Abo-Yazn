<x-layouts.storefront>
    {{-- Hero --}}
    <section id="hero" class="site-hero">
        <video
            class="site-hero__video"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            poster="{{ asset('images/menu/shawerma.jpg') }}"
            aria-hidden="true"
        >
            <source src="{{ asset('videos/hero-promo.mp4') }}" type="video/mp4">
        </video>

        <div class="site-hero__overlay" aria-hidden="true"></div>
        <div class="site-hero__glow" aria-hidden="true"></div>

        <div class="site-container site-hero__container">
            <div class="site-hero__content">
                <div data-gsap-hero class="site-eyebrow site-hero__eyebrow">
                    <span class="site-eyebrow__dot"></span>
                    <span>{{ config('restaurant.name') }}</span>
                    <span class="site-eyebrow__separator">•</span>
                    <span>{{ config('restaurant.slogan') }}</span>
                </div>

                <h1 data-gsap-hero class="site-hero__title">
                    <span>{{ config('restaurant.name') }}</span>
                    <strong>{{ config('restaurant.slogan') }}</strong>
                </h1>

                <p data-gsap-hero class="site-hero__description">
                    سندوتشات سورية وفرنساوي، شاورما، برجر ستريبس، ماريا، فطائر عسل، وإضافات ومشروبات طازجة — اطلب أونلاين بسهولة أو تواصل معنا مباشرة.
                </p>

                <div data-gsap-hero class="site-hero__actions">
                    <a href="#menu" class="site-button site-button--primary">
                        <span>اطلب الآن</span>
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M13 7l5 5m0 0-5 5m5-5H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>

                    @foreach (config('restaurant.phones', []) as $phone)
                        <a href="tel:{{ $phone }}" class="site-button site-button--outline">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M3 5a2 2 0 0 1 2-2h3.28a1 1 0 0 1 .948.684l1.498 4.493a1 1 0 0 1-.502 1.21l-2.257 1.13a11.042 11.042 0 0 0 5.516 5.516l1.13-2.257a1 1 0 0 1 1.21-.502l4.493 1.498a1 1 0 0 1 .684.949V19a2 2 0 0 1-2 2h-1C9.716 21 3 14.284 3 6V5Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>اتصل بنا: <bdi dir="ltr">{{ $phone }}</bdi></span>
                        </a>
                    @endforeach
                </div>

                <div data-gsap-hero class="site-hero__note">
                    <span class="site-hero__note-line"></span>
                    <span>طعم أصيل… وتجربة تستاهل</span>
                </div>
            </div>
        </div>

        <a href="#menu" class="site-hero__scroll" aria-label="انتقل إلى قائمة الطعام">
            <span></span>
        </a>
    </section>

    {{-- Menu --}}
    <section id="menu" class="site-section site-menu">
        <div class="site-container">
            <header data-gsap-reveal class="site-section-heading">
                <span class="site-section-heading__eyebrow">من مطبخنا إليك</span>
                <h2>اختار أصنافك المفضلة</h2>
                <p>تصفّح قائمتنا، اختار وجبتك والمقاس المناسب، واستمتع بطلب سهل وسريع.</p>
                <span class="site-section-heading__ornament" aria-hidden="true"></span>
            </header>

            @livewire('storefront.restaurant-menu')
        </div>
    </section>

    {{-- About --}}
    <section id="about" class="site-section site-about">
        <div class="site-container">
            <div data-gsap-reveal class="site-about__card">
                <div class="site-about__visual">
                    <div class="site-about__logo-frame">
                        <span class="site-about__logo-ring" aria-hidden="true"></span>
                        <img
                            src="{{ asset('images/abuyaznlogo.png') }}"
                            alt="{{ config('restaurant.name') }}"
                            loading="lazy"
                            onerror="this.style.display='none'"
                        >
                    </div>
                    <span class="site-about__visual-caption">أصالة الطعم… من أول لقمة</span>
                </div>

                <div class="site-about__content">
                    <span class="site-section-heading__eyebrow site-about__eyebrow">حكايتنا</span>
                    <h2>{{ config('restaurant.name') }} <span>— {{ config('restaurant.slogan') }}</span></h2>
                    <p>
                        نحرص في مطعم أبو يزن على تقديم وجبات وسندوتشات وفطائر ومشروبات بجودة ثابتة وأسعار واضحة تناسب الجميع، مع تجربة طلب سريعة ومريحة سواء عبر الموقع الإلكتروني أو بالتواصل المباشر معنا.
                    </p>

                    <a href="{{ route('orders.track') }}" class="site-button site-button--dark">
                        <span>تتبع حالة طلبك</span>
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M13 7l5 5m0 0-5 5m5-5H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.storefront>
