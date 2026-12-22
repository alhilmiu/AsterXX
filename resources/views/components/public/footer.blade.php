@php
    $companyName = \App\Models\SiteSetting::get('company_name', 'AsterX Solution');
    $companyDescription = \App\Models\SiteSetting::get(
        'company_description',
        'Kami merancang website dan sistem digital yang memudahkan Anda menjalankan bisnis sehari-hari.'
    );
    $logo = \App\Models\SiteSetting::get('logo_light');

    $email = \App\Models\SiteSetting::get('company_email');
    $phone = \App\Models\SiteSetting::get('company_phone');
    $wa = \App\Models\SiteSetting::get('whatsapp_number');
    $address = \App\Models\SiteSetting::get('company_address');
    $city = \App\Models\SiteSetting::get('company_city');

    $socials = array_filter([
        'Instagram' => [
            'url' => \App\Models\SiteSetting::get('social_instagram'),
            'path' => 'M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z',
        ],
        'LinkedIn' => [
            'url' => \App\Models\SiteSetting::get('social_linkedin'),
            'path' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
        ],
        'Facebook' => [
            'url' => \App\Models\SiteSetting::get('social_facebook'),
            'path' => 'M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z',
        ],
        'X / Twitter' => [
            'url' => \App\Models\SiteSetting::get('social_twitter'),
            'path' => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
        ],
        'YouTube' => [
            'url' => \App\Models\SiteSetting::get('social_youtube'),
            'path' => 'M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z',
        ],
        'TikTok' => [
            'url' => \App\Models\SiteSetting::get('social_tiktok'),
            'path' => 'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z',
        ],
    ], fn ($item) => filter_var($item['url'] ?? '', FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $item['url']));

    $digits = preg_replace('/[^0-9]/', '', (string) $wa);
    if (str_starts_with($digits, '0')) {
        $digits = '62' . substr($digits, 1);
    }
    $location = trim((string) $address);
    if ($city && !str_contains(strtolower($location), strtolower($city))) {
        $location = trim($location . ', ' . $city, ', ');
    }
@endphp
<style>
.ax-end{margin:0;background:#0e203e;color:#d0dcf0;font:16px/1.6 dm}

.ax-end{position:relative;overflow:hidden;isolation:isolate;padding:0 7%;background:linear-gradient(110deg,#0d1e39,#122b51)}

.ax-end:before{content:'';position:absolute;width:296px;height:296px;top:-28px;right:-61px;background:url("{{ asset('soft09/favicon.png') }}") center/contain no-repeat;opacity:.105;z-index:-1}

.ax-end section{display:grid;grid-template-columns:38% 31% 31%;padding:30px 0 25px}

.ax-end img{width:155px;display:block}
.ax-end p{max-width:340px;color:#bacbe4;margin:12px 0 14px}
.ax-end aside{display:flex;gap:21px;color:white}
.ax-end svg{width:20px;height:20px}

.ax-end h3{margin:0 0 12px;font-size:18px;font-weight:700;color:white}

.ax-end nav{display:grid;grid-template-columns:40% 50%;row-gap:8px}

.ax-end address{display:grid;gap:8px;font-style:normal}

.ax-end .line{display:flex;gap:8px;align-items:center}

.ax-end small{border-top:1px solid #ffffff29;display:flex;align-items:center;gap:30px;padding:14px 0 16px;font-size:14px;color:#b9cbe4}

.ax-end small span{margin-right:auto}

@media(max-width:850px){.ax-end section{display:block;padding:26px 0 20px}
.ax-end{font-size:15px}
.ax-end img{width:133px}
.ax-end p{margin:12px 0 14px}
.ax-end h3{font-size:17px;margin:19px 0 8px}
.ax-end nav{grid-template-columns:1fr 1fr;row-gap:3px}
.ax-end address{gap:11px}
.ax-end small{flex-wrap:wrap;gap:9px 20px;font-size:13px;padding:20px 0 29px}
.ax-end small span{width:100%}
.ax-end:before{width:242px;height:242px;top:auto;bottom:67px;right:-94px}
}


.ax-end article {min-width:0;padding-right:18px}
.ax-end img {object-fit:contain}
.ax-end aside {flex-wrap:wrap}
.ax-end svg {flex:none}
.ax-end .line {min-width:0}
.ax-end .line span {min-width:0}
.ax-end a:hover {color:#8ccaff}
.ax-end a:focus-visible {outline:2px solid #8ccaff;outline-offset:4px}
.ax-end small {padding-right:58px}
@media(max-width:850px){
 .ax-end article {padding-right:0}
 .ax-end small {padding:14px 64px 16px 0;gap:6px 14px}
 .ax-end nav a {padding-block:5px}
}

.ax-end p:last-child {margin-bottom:0}
</style>
<footer class="ax-end">
    <section>
        <article>
            <a href="{{ route('home') }}">
                <img src="{{ $logo ? asset('storage/' . $logo) : asset('soft09/logo.png') }}" alt="{{ $companyName }}" width="155" height="43" loading="lazy">
            </a>
            <p>{{ $companyDescription }}</p>
            @if(count($socials))
                <aside aria-label="Media sosial">
                    @foreach($socials as $label => $social)
                        <a href="{{ $social['url'] }}" aria-label="{{ $label }}" target="_blank" rel="noopener noreferrer">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="{{ $social['path'] }}"/></svg>
                        </a>
                    @endforeach
                </aside>
            @endif
        </article>
        <article>
            <h3>Navigasi</h3>
            <nav aria-label="Navigasi footer">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('portfolio.index') }}">Portofolio</a>
                <a href="{{ route('services.index') }}">Layanan</a>
                <a href="{{ route('blog.index') }}">Blog</a>
                <a href="{{ route('pricing') }}">Harga</a>
                <a href="{{ route('about') }}">Tentang</a>
            </nav>
        </article>
        <article>
            <h3><a href="{{ route('contact') }}">Hubungi kami</a></h3>
            <address>
                @if($email)
                    <a class="line" href="mailto:{{ $email }}"><svg aria-hidden="true" viewBox="0 0 24 24" stroke="#8ccaff" fill="none" stroke-width="1.65" stroke-linejoin="round" stroke-linecap="round"><path d="M3 5h18v14H3z M3 6l9 7 9-7"/></svg><span>{{ $email }}</span></a>
                @endif
                @if($digits)
                    <a class="line" href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener noreferrer"><svg aria-hidden="true" viewBox="0 0 24 24" stroke="#8ccaff" fill="none" stroke-width="1.65" stroke-linejoin="round" stroke-linecap="round"><path d="M4 20l1-4a9 9 0 1 1 3 3z M9 8c-1 2 3 7 6 7l1-2-2-1-1 1-3-3 1-1-1-2z"/></svg><span>{{ $wa }}</span></a>
                @elseif($phone)
                    <a class="line" href="tel:{{ $phone }}"><svg aria-hidden="true" viewBox="0 0 24 24" stroke="#8ccaff" fill="none" stroke-width="1.65" stroke-linejoin="round" stroke-linecap="round"><path d="M5 3h4l2 5-3 2q2 4 6 6l2-3 5 2v4q0 2-2 2A17 17 0 0 1 3 5q0-2 2-2z"/></svg><span>{{ $phone }}</span></a>
                @endif
                @if($location)
                    <div class="line"><svg aria-hidden="true" viewBox="0 0 24 24" stroke="#8ccaff" fill="none" stroke-width="1.65" stroke-linejoin="round" stroke-linecap="round"><path d="M12 22S4 14 4 10a8 8 0 1 1 16 0c0 4-8 12-8 12z M15 10a3 3 0 1 1-6 0 3 3 0 1 1 6 0"/></svg><span>{{ $location }}</span></div>
                @endif
                @if(!$email && !$digits && !$phone)
                    <a href="{{ route('contact') }}">Kirim pesan ↗</a>
                @endif
            </address>
        </article>
    </section>
    <small>
        <span>© {{ date('Y') }} {{ $companyName }}</span>
        <a href="{{ route('privacy-policy') }}">Kebijakan Privasi</a>
        <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>
    </small>
</footer>
