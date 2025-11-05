@extends('template')

@section('content')
    <section id="about" class="bg-pink-100 py-20">
        <div class="container mx-auto px-6">
            <h2 class="font-serif text-4xl font-bold text-center text-pink-800 mb-12">Tentang Kami</h2>
            <div class="flex flex-wrap items-center">
                <div class="w-full px-4 mb-8 flex space-x-4">

                    <div class="w-1/3">
                        <img src="/images/m1.jpeg"
                            alt="Tim di kantor"
                            class="w-full h-full object-cover rounded-lg shadow-xl">
                    </div>


                    <div class="w-1/3">
                        <img src="/images/m2.jpeg"
                            alt="Diskusi tim"
                            class="w-full h-full object-cover rounded-lg shadow-xl">
                    </div>

                    <div class="w-1/3">
                        <img src="/images/m3.jpeg"
                            alt="Bekerja bersama"
                            class="w-full h-full object-cover rounded-lg shadow-xl">
                    </div>
                </div>
                <div class="w-1/3 px-4">
                    <h3 class="text-2xl font-semibold text-gray-800 mb-4">Anjani Paramita</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Misi kami adalah memberikan solusi teknologi terbaik yang membantu bisnis klien kami bertumbuh dan beradaptasi di era digital. Kami percaya pada kekuatan kolaborasi dan inovasi untuk menciptakan produk yang tidak hanya fungsional tetapi juga memberikan pengalaman pengguna yang tak terlupakan.
                    </p>
                </div>
                <div class="w-1/3 px-4">
                    <h3 class="text-2xl font-semibold text-gray-800 mb-4">Jodi Therson</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Misi kami adalah memberikan solusi teknologi terbaik yang membantu bisnis klien kami bertumbuh dan beradaptasi di era digital. Kami percaya pada kekuatan kolaborasi dan inovasi untuk menciptakan produk yang tidak hanya fungsional tetapi juga memberikan pengalaman pengguna yang tak terlupakan.
                    </p>
                </div>
                <div class="w-1/3 px-4">
                    <h3 class="text-2xl font-semibold text-gray-800 mb-4">Sinta Dewi</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Misi kami adalah memberikan solusi teknologi terbaik yang membantu bisnis klien kami bertumbuh dan beradaptasi di era digital. Kami percaya pada kekuatan kolaborasi dan inovasi untuk menciptakan produk yang tidak hanya fungsional tetapi juga memberikan pengalaman pengguna yang tak terlupakan.
                    </p>
                </div>
            </div>


        </div>
    </section>
@endsection