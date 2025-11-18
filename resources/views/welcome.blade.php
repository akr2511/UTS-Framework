<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile - Toko ABC</title>
    @vite('resources/css/app.css')
    <style>
        body {
            background: url("{{ asset('bg.jpg') }}") no-repeat center center fixed;
            background-size: cover;
        }
        .overlay {
            background-color: rgba(0, 0, 0, 0.7);
        }
        button, a.btn-custom {
            transition: all 0.3s ease;
        }
        button:hover, a.btn-custom:hover {
            transform: scale(1.05);
        }
        /* Efek glowing untuk logo sesuai warna logo */
        .logo-focus {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            box-shadow: 0 0 20px rgba(204, 255, 0, 0.8), 0 0 40px rgba(12, 27, 42, 0.6);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { 
                box-shadow: 0 0 20px rgba(204, 255, 0, 0.8), 0 0 40px rgba(12, 27, 42, 0.6);
            }
            50% { 
                box-shadow: 0 0 40px rgba(204, 255, 0, 1), 0 0 60px rgba(12, 27, 42, 0.8);
            }
        }
    </style>
</head>
<body class="antialiased">
    <div class="overlay min-h-screen px-4 flex justify-center items-center">
        <div class="bg-black/70 shadow-lg rounded-2xl overflow-hidden w-full max-w-6xl grid grid-cols-10">
            
            <!-- Kiri: Login (30%) -->
            <div class="col-span-3 p-8 flex flex-col justify-center text-white">
                <h2 class="text-2xl font-bold mb-6 text-center text-[#CCFF00]">
                    Login
                </h2>

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm mb-1">Email</label>
                        <input type="email" name="email" 
                               class="w-full border border-gray-600 bg-gray-900 text-white rounded-lg px-3 py-2 focus:ring-[#CCFF00] focus:border-[#CCFF00]">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm mb-1">Password</label>
                        <input type="password" name="password" 
                               class="w-full border border-gray-600 bg-gray-900 text-white rounded-lg px-3 py-2 focus:ring-[#CCFF00] focus:border-[#CCFF00]">
                    </div>
                    <button type="submit" class="w-full bg-[#CCFF00] text-black font-bold py-2 rounded-lg hover:bg-lime-400 mb-4">
                        Login
                    </button>
                </form>

                <!-- Tombol ke halaman register -->
                <div class="text-center">
                    <p class="text-sm">Belum punya akun?</p>
                    <a href="{{ route('register') }}" 
                       class="btn-custom inline-block mt-2 bg-[#0C1B2A] text-[#CCFF00] px-4 py-2 rounded-lg hover:bg-[#1A2E44]">
                        Buat Akun
                    </a>
                </div>
            </div>

            <!-- Kanan: Company Profile (70%) -->
            <div class="col-span-7 p-10 flex flex-col items-center justify-center text-white bg-[#0C1B2A]/90 text-sm leading-relaxed">
                <!-- Logo fokus utama -->
                <img src="{{ asset('logo.png') }}" alt="Logo Toko ABC" class="logo-focus mb-6">

                <h2 class="text-3xl font-extrabold mb-6 uppercase tracking-wide text-[#CCFF00] text-center">
                    Tentang Toko ABC
                </h2>

                <div class="max-w-2xl text-center space-y-4">
                    <p>
                        <span class="font-semibold text-[#CCFF00]">Toko ABC</span> adalah perusahaan ritel modern yang berdiri sejak tahun 2005. 
                        Kami berfokus pada penyediaan kebutuhan sehari-hari dengan mengutamakan kualitas produk, harga terjangkau, dan layanan pelanggan yang ramah.
                    </p>

                    <p>
                        Dengan pengalaman lebih dari <span class="font-semibold text-[#CCFF00]">15 tahun</span>, Toko ABC telah berkembang menjadi salah satu pilihan utama masyarakat. 
                        Kami terus menghadirkan inovasi digital untuk mempermudah belanja serta mendukung produk lokal dengan bekerja sama dengan UMKM.
                    </p>

                    <p>
                        Toko ABC berkomitmen untuk menjadi mitra terpercaya pelanggan dengan menyediakan pengalaman belanja yang nyaman, praktis, dan menyenangkan.
                    </p>
                </div>
            </div>

        </div>
    </div>
</body>
</html>
