@extends('layouts.public')
@section('title', 'Tentang Kami — AsterX Solution')
@section('meta_description', 'Kenali AsterX Solution, cara kami merancang website dan sistem bisnis, serta dukungan yang kami berikan setelah peluncuran.')

@push('head')
<style>
.ax-about {background:white;color:#102241;overflow-wrap:anywhere;--pad:clamp(42px,5vw,72px)}
.ax-about .aw {width:86%;max-width:1180px;margin:auto}
.ax-about .opening {background:linear-gradient(white,#eaf3ff);padding:calc(clamp(66px,10.5vh,88px) + 30px) 0 38px}
.ax-about .pair {display:grid;grid-template-columns:1.25fr 1fr;align-items:center;gap:6%}
.ax-about h1,.ax-about h2,.ax-about h3 {font-family:Manrope,sans-serif;line-height:1.13;letter-spacing:-.045em;text-wrap:balance}
.ax-about h1 {font-size:clamp(42px,4.45vw,66px);margin:16px 0 20px}
.ax-about h2 {font-size:clamp(30px,3.1vw,46px);margin:12px 0 20px}
.ax-about h3 {font-size:23px;margin-bottom:10px}
.ax-about p {font-size:16px;line-height:1.65;color:#495c72}
.ax-about .opening p {font-size:clamp(17px,1.35vw,20px);max-width:560px}
.ax-about .label,.ax-about .case-link {color:#214dc4;font-size:15px;font-weight:700}
.ax-about .case-link {display:inline-flex;align-items:center;gap:12px;margin-top:22px}
.ax-about a:hover {text-decoration:underline;text-underline-offset:4px}
.ax-about .emblem {display:grid;place-items:center;isolation:isolate;position:relative;height:clamp(300px,26vw,398px)}
.ax-about .emblem img,.ax-about .emblem:before,.ax-about .emblem:after {position:absolute;height:72%;width:auto;aspect-ratio:1;object-fit:contain;transform:rotate(-9deg) skewY(0deg)}
.ax-about .emblem img {filter:drop-shadow(12px 20px 17px #183ec545);translate:-9% -5%}
.ax-about .emblem:before,.ax-about .emblem:after {content:'';mask:url("{{ asset('soft09/favicon.png') }}") center/contain no-repeat;background:linear-gradient(125deg,#67e3ff,#6a65ef);opacity:.36;z-index:-1;translate:5% 1%}
.ax-about .emblem:after {translate:19% 7%;opacity:.16}
.ax-about .story {padding-block:var(--pad);display:grid;grid-template-columns:40% 1fr;gap:7%}
.ax-about .story p+p {margin-top:14px}
.ax-about .values {display:grid;grid-template-columns:1fr 1fr;gap:0 6%;padding-bottom:var(--pad)}
.ax-about .values article {display:grid;grid-template-columns:34px minmax(0,1fr);gap:12px;border-top:1px solid #d5e1f2;padding:26px 0}
.ax-about .tools {padding:36px 7%;background:#102241;color:white;text-align:center}
.ax-about .tools h2 {font:400 15px DM,sans-serif;letter-spacing:0;margin:0 0 20px;color:#b6cce7}
.ax-about .tools ul {display:flex;flex-wrap:wrap;gap:18px 4vw;justify-content:center;list-style:none;font:700 clamp(18px,1.5vw,23px) Manrope,sans-serif;letter-spacing:-.03em}
.ax-about .finish {text-align:center;padding:var(--pad) 6%;background:linear-gradient(white,#deebff)}
.ax-about .finish p {max-width:620px;margin:auto}
.ax-about .finish a {display:inline-flex;align-items:center;gap:14px;border-radius:40px;background:#214dc4;color:white;padding:14px 23px;font-weight:700;margin-top:24px}
.ax-about .finish a:hover {background:#102241;text-decoration:none}
@media(max-width:1023px){.ax-about .opening{padding-top:103px}}
@media(max-width:800px){
.ax-about .pair,.ax-about .story,.ax-about .values {display:block}
.ax-about .opening {text-align:center;padding-bottom:6px}
.ax-about .opening p {margin:auto}
.ax-about h1 {font-size:clamp(34px,8.9vw,46px)}
.ax-about .emblem {height:clamp(196px,54vw,260px)}
.ax-about .values article {padding:20px 0;grid-template-columns:23px minmax(0,1fr)}
.ax-about h3 {font-size:21px}
.ax-about .tools ul {display:grid;grid-template-columns:1fr 1fr;gap:16px 8px;font-size:16px}
}
</style>
@endpush

@section('content')
<div class="ax-about">
    <div class="opening">
        <div class="aw pair">
            <div>
                <span class="label">Tentang AsterX Solution</span>
                <h1>Berawal dari cara Anda bekerja.</h1>
                <p>Kami merancang website dan sistem digital yang membantu pelanggan menemukan layanan Anda dan memudahkan tim mengelola pekerjaan sehari-hari.</p>
                <a class="case-link" href="{{ route('portfolio.index') }}">Lihat karya kami
                    <svg width="17" height="17" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 17 17 3M3 3h14v14"/></svg>
                </a>
            </div>
            <div class="emblem" aria-hidden="true"><img src="{{ asset('soft09/favicon.png') }}" width="740" height="739" alt=""></div>
        </div>
    </div>
    <div class="aw">
        <section class="story">
            <div>
                <span class="label">Truly Made for You.</span>
                <h2>Satu pertanyaan sebelum kami mulai.</h2>
            </div>
            <div>
                <h3>Pekerjaan apa yang paling menyita waktu Anda?</h3>
                <p>Mungkin tim Anda sering menjawab pertanyaan yang sama tentang status pesanan. Atau pelanggan harus bertukar banyak pesan hanya untuk mencari tanggal yang tersedia.</p>
                <p>Dari situ, kita bisa menentukan apakah Anda perlu halaman pelacakan, kalender reservasi, atau cukup informasi yang lebih mudah ditemukan di website.</p>
            </div>
        </section>
        <section class="values" aria-label="Prinsip kerja AsterX">
            <article><span class="label">01</span><div><h3>Mudah dikembangkan</h3><p>Kami menyusun kode dalam modul dan mendokumentasikannya agar tim Anda bisa melanjutkan pengembangan.</p></div></article>
            <article><span class="label">02</span><div><h3>Akses sesuai peran</h3><p>Kami memetakan siapa yang boleh melihat, mengubah, dan mengelola data di dalam sistem.</p></div></article>
            <article><span class="label">03</span><div><h3>Ringan saat diakses</h3><p>Kami mengoptimalkan gambar dan cara sistem mengambil data agar halaman cepat dibuka, termasuk dari ponsel.</p></div></article>
            <article><span class="label">04</span><div><h3>Progres yang jelas</h3><p>Kita menyepakati ruang lingkup, biaya, dan jadwal sejak awal. Jika kebutuhan berubah, kami jelaskan dampaknya sebelum pekerjaan dilanjutkan.</p></div></article>
        </section>
    </div>
    <section class="tools">
        <h2>Teknologi yang kami gunakan</h2>
        <ul><li>Laravel</li><li>Node.js</li><li>Tailwind CSS</li><li>MySQL / PostgreSQL</li><li>Alpine.js</li><li>Redis</li></ul>
    </section>
    <section class="finish">
        <h2>Setelah website tayang.</h2>
        <p>Setelah pelunasan, Anda memiliki kode sumber proyek sepenuhnya. Kami juga mendampingi tim Anda selama masa garansi sesuai kesepakatan.</p>
        <a href="{{ route('contact') }}">Diskusikan proyek
            <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 17 17 3M3 3h14v14"/></svg>
        </a>
    </section>
</div>
@endsection
