@extends('layouts.main')

@section('content')
    <!-- HERO -->
    <section class="bg-slate-950 text-white py-32 relative overflow-hidden">

        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

            <div data-aos="fade-up">

                <h1 class="text-5xl font-bold leading-tight mb-6">
                    The Story Behind <span class="text-indigo-500">CosRent</span>
                </h1>

                <p class="text-slate-300 text-lg mb-8">
                    CosRent adalah platform rental kostum cosplay modern
                    yang membantu kamu menemukan karakter favorit tanpa
                    harus membeli kostum mahal.
                </p>

                <a href="/catalog" class="bg-indigo-600 hover:bg-indigo-700 transition px-8 py-4 rounded-lg font-semibold">
                    Explore Costumes
                </a>

            </div>

            <div data-aos="fade-left">

                <img src="https://i.pinimg.com/736x/4b/b6/a3/4bb6a3f069faf3367c28fb3c96ea32d5.jpg" class="rounded-2xl shadow-2xl">

            </div>

        </div>

    </section>



    <!-- STORY -->
    <section class="py-28 bg-white">

        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

            <div data-aos="fade-right">

                <img src="https://i.pinimg.com/1200x/9c/df/0f/9cdf0f253c288509b06de74f6114f591.jpg" class="rounded-xl shadow-lg">

            </div>

            <div data-aos="fade-left">

                <h2 class="text-4xl font-bold mb-6 text-slate-900">
                    Our Story
                </h2>

                <p class="text-slate-600 mb-4">
                    CosRent lahir dari kecintaan terhadap dunia cosplay.
                    Banyak cosplayer ingin tampil sebagai karakter favorit
                    tetapi terkendala harga kostum yang mahal.
                </p>

                <p class="text-slate-600">
                    Kami ingin membuat cosplay lebih mudah diakses
                    dengan menyediakan rental kostum berkualitas
                    yang dapat dipesan secara online dengan mudah.
                </p>

            </div>

        </div>

    </section>



    <!-- STATS -->
    <section class="bg-slate-50 py-24">

        <div class="max-w-6xl mx-auto px-6">

            <div class="grid md:grid-cols-4 gap-10 text-center">

                <div data-aos="fade-up">
                    <h3 class="text-4xl font-bold text-indigo-600">120+</h3>
                    <p class="text-slate-600">Costumes</p>
                </div>

                <div data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-4xl font-bold text-indigo-600">80+</h3>
                    <p class="text-slate-600">Customers</p>
                </div>

                <div data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-4xl font-bold text-indigo-600">50+</h3>
                    <p class="text-slate-600">Characters</p>
                </div>

                <div data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-4xl font-bold text-indigo-600">15+</h3>
                    <p class="text-slate-600">Events</p>
                </div>

            </div>

        </div>

    </section>



    <!-- FEATURES -->
    <section class="py-28 bg-white">

        <div class="max-w-6xl mx-auto px-6">

            <h2 class="text-4xl font-bold text-center mb-16 text-slate-900">
                Why Choose CosRent
            </h2>

            <div class="grid md:grid-cols-3 gap-12">

                <div class="p-8 border rounded-xl hover:shadow-xl transition" data-aos="fade-up">

                    <h3 class="text-xl font-semibold mb-3">
                        High Quality Costumes
                    </h3>

                    <p class="text-slate-600">
                        Kostum cosplay dengan detail karakter yang akurat
                        dan nyaman digunakan.
                    </p>

                </div>

                <div class="p-8 border rounded-xl hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">

                    <h3 class="text-xl font-semibold mb-3">
                        Affordable Rental
                    </h3>

                    <p class="text-slate-600">
                        Tidak perlu membeli kostum mahal untuk satu event saja.
                        Sewa jauh lebih hemat.
                    </p>

                </div>

                <div class="p-8 border rounded-xl hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">

                    <h3 class="text-xl font-semibold mb-3">
                        Easy Online Booking
                    </h3>

                    <p class="text-slate-600">
                        Pesan kostum favoritmu dengan mudah melalui
                        website CosRent.
                    </p>

                </div>

            </div>

        </div>

    </section>



    <!-- CTA -->
    <section class="bg-slate-950 text-white py-28 text-center">

        <div class="max-w-3xl mx-auto px-6" data-aos="zoom-in">

            <h2 class="text-4xl font-bold mb-6">
                Ready to Become Your Favorite Character?
            </h2>

            <p class="text-slate-300 mb-8">
                Temukan kostum cosplay terbaik dan mulai
                petualangan cosplaymu bersama CosRent.
            </p>

            <a href="/catalog" class="bg-indigo-600 hover:bg-indigo-700 transition px-10 py-4 rounded-lg font-semibold">
                Browse Costumes
            </a>

        </div>

    </section>
@endsection
