<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semantic Layout</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <div class="web">
        <header>
            @include('navbar')

            <img src="{{ asset('images/KTR LOGO BLACK.png') }}" align="left" width="200px">
            <div class="p">
            <h1>Kandang Tirex-Music House Production</h1>
            <p align="justify">Kami adalah Music House Production yang berdedikasi untuk menciptakan karya musik berkualitas, mendukung musisi berbakat, dan menghadirkan inovasi dalam dunia produksi musik. Kandang Tirex bukan hanya sekadar studio, tapi juga komunitas kreatif yang menyatukan para musisi, produser, sound engineer, dan pencinta musik dari berbagai genre.</p>
            </div>
        </header>
        @yield('about')
        @yield('content')

        <hr>
        <footer>
            <h2>Bergabung dengan Komunitas Kami! 🌍</h2>
            <p>Di Kandang Tirex, kami percaya bahwa musik adalah bahasa universal yang bisa menyatukan semua orang. Kami mengundangmu untuk menjadi bagian dari komunitas kreatif ini!</p>
            <p>Kontak Kami 📩<br>
            Email: <a href="kandangtirex@gmail.com">kandangtirex@gmail.com</a> <br>
            Lokasi: Piyungan, Bantul, Yogyakarta <br> Follow us on 
                <a href="#">Instagram</a> | 
                <a href="#">Youtube</a> | 
                <a href="#">Spotify</a>
            </p>
        </footer>
    </div>
</body>
</html>
