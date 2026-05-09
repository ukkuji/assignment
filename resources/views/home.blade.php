<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Document</title>
</head>
<body>
    <!-- hero section start -->
     <section id="home" class="pt-36">
        <div class="container">
            <div class="flex flex-wrap">
                <div class="w-full self-center px-4 lg:w-1/2">
                    <h1 class="md:text-xl lg:text-2xl text-base font-semibold text-teal-500">hallo semua👋, saya <span class="block font-bold text-4xl text-slate-900">Syukur</span> </h1>
                    <h2 class="font-medium text-slate-500 text-lg mb-5">teacher & <span class="text-slate-950">content creator</span></h2>
                    <p class="font-medium text-slate-400 mb-10">belajar programming itu mudah, <span class="text-slate-950 font-bold">gak lah</span></p>
                    <a href="#" class="text-base font-semibold text-white bg-blue-600 py-3 rounded-full hover:shadow-lg hover:opacity-70 px-8 ease-in-out transition duration-300">hubungi</a>
                </div>
                <div class="w-full self-end px-4 lg:w-1/2">
                    <div class="relative mt-10 lg:mt-9 lg:right-0">
                        <img  src="/sandhika.png" alt="" class="max-w-full mx-auto">
                        <span class=" md:scale-125 absolute -bottom-20 -z-10 left-0.5 -translate-x-0.5">
                            <svg width="400" height="400" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                            <path fill="#14B8A6" d="M39.8,-40.3C52.7,-26.9,65.1,-13.5,64.9,-0.1C64.8,13.2,52.2,26.4,39.3,37.7C26.4,48.9,13.2,58.1,-2.8,60.9C-18.8,63.7,-37.7,60.1,-48.4,48.9C-59.2,37.7,-61.9,18.8,-61.7,0.2C-61.5,-18.5,-58.5,-37,-47.7,-50.4C-37,-63.8,-18.5,-72.1,-2.5,-69.6C13.5,-67.1,26.9,-53.7,39.8,-40.3Z" transform="translate(100 100) scale(1.1)"/>
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
        </div>
     </section>
    <!-- hero section end -->
    
    <!--About section start  -->
     <section id="about" class="pt-36 pb-32">
        <div class="container">
            <div class="flex flex-wrap">
                <div class="w-full px-4 mb-10">
                    <h4 class="font-bold uppercase text-teal-500 mb-3">tentang saya</h4>
                    <h2 class="font-bold text-shadow-black text-3xl mb-5 max-w-xl">yuk belajar dibimbing</h2>
                    <p class="font-medium text-base text-slate-500">Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero autem labore minima dolorum sint, cupiditate excepturi.</p>
                </div>
                <div class="w-full px-4">
                    <h3 class="font-semibold text-black text-2xl mb-4">mari berteman</h3>
                    <p class="font-medium text-base text-gray-400 mb-6">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sed nisi, inventore harum dolore veniam exercitationem nemo! Maxime, ipsum?</p>
                    <div class="flex items-center">
                        <!-- youtube -->
                         <a href="#" target="_blank" class="w-9 h-9 mr-3 rounded-full flex justify-center items-center border border-b-blue-600">
                            <svg role="img" width="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>YouTube</title><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                         </a>
                    </div>
                </div>
            </div>
        </div>
     </section>
    <!--About section end  -->
</body>
</html>