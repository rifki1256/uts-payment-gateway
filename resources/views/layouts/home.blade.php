@extends('layouts.app')

@section('content')
<section class="relative h-[500px] flex items-center justify-center overflow-hidden">
    <img src="melon-bg.jpg" class="absolute w-full h-full object-cover opacity-80" alt="Melon Background">
    <div class="relative z-10 bg-yellow-400/70 p-10 rounded-2xl text-center backdrop-blur-sm max-w-2xl">
        <h1 class="text-3xl font-bold text-green-900 mb-4">Sistem Informasi Penjualan<br>Melon Golden Aroma</h1>
        <button class="bg-green-500 hover:bg-green-600 text-white px-8 py-2 rounded-lg transition">Lihat produk sekarang</button>
    </div>
</section>

<section class="py-16 px-10 bg-green-50">
    <div class="max-w-4xl mx-auto bg-green-100/50 p-8 rounded-3xl border border-green-200 shadow-sm text-center">
        <h2 class="text-2xl font-bold text-green-800 mb-2">Melon Golden Aroma</h2>
        <p class="text-gray-600 mb-8">Pesan sekarang untuk Anda atau orang yang Anda cintai</p>
        
        <div class="bg-orange-200 rounded-2xl p-6 inline-block w-72">
            <p class="font-bold mb-4">Tersedia saat ini</p>
            <img src="melon-product.png" alt="Melon" class="w-40 mx-auto mb-4">
            <div class="flex justify-between items-center mt-4">
                <span class="font-bold text-sm">Rp. 35.000 /kg</span>
                <div class="flex gap-2">
                    <button class="bg-orange-500 p-2 rounded-lg text-white"><i class="fa-solid fa-cart-plus"></i></button>
                    <button class="bg-green-500 text-white px-3 py-1 rounded-lg text-xs">Pesan sekarang</button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 px-20 flex items-center gap-12">
    <div class="flex-1">
        <h2 class="text-2xl font-bold text-green-700 mb-4">Melon Golden Aroma</h2>
        <p class="text-gray-700 leading-relaxed mb-6">
            Melon Golden Aroma merupakan jenis melon premium dengan kulit kuning keemasan dan aroma manis yang khas. Teksturnya lembut, rasanya segar, dan cocok dinikmati langsung atau dijadikan campuran pada hidangan.
        </p>
        <button class="bg-green-400 text-white px-6 py-2 rounded-lg font-medium">Pelajari lebih lanjut</button>
    </div>
    <div class="flex-1">
        <img src="melon-detail.jpg" alt="Detail Melon" class="rounded-[2rem] shadow-xl">
    </div>
</section>

<section class="py-16 bg-green-200/50 px-10 text-center">
    <h2 class="text-2xl font-bold text-green-800 mb-8">Testimoni</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
        @php
            $testimonis = [
                ['name' => 'Mighty Morphin', 'text' => 'Rasanya pancen jus', 'stars' => 4],
                ['name' => 'Power Ranger Zeo', 'text' => 'Buset enak ini mah undul', 'stars' => 5],
                ['name' => 'Power Ranger Dino', 'text' => 'Enak kis, ora ngapusio', 'stars' => 5],
            ];
        @endphp

        @foreach($testimonis as $t)
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <div class="w-12 h-12 bg-gray-300 rounded-full mx-auto mb-3"></div>
            <div class="text-yellow-400 mb-2">
                @for($i=0; $i<$t['stars']; $i++) ★ @endfor
            </div>
            <p class="italic mb-2">"{{ $t['text'] }}"</p>
            <p class="text-xs font-bold">{{ $t['name'] }}</p>
        </div>
        @endforeach
    </div>
</section>
@endsection