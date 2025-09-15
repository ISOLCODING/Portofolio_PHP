<?php
// --- SETUP SIMULASI UNTUK CONTOH ---
$settings = [
    'contact_email' => 'faishol2561@gmail.com',
    'footer_text'   => 'Copyright © Faishol 2025'
];

$profile = [
    'linkedin' => 'https://www.linkedin.com/in/muhammad-faishol-wijanarko-730b5a255/',
    'github'   => 'https://github.com/ISOLCODING',
];
// --- AKHIR SETUP SIMULASI ---
?>

<footer id="contact" class="bg-[#0F0F0F]">
    
    <!-- BAGIAN 1: CTA MODERN & DINAMIS -->
    <div class="relative overflow-hidden bg-[#FFF106] py-24 md:py-32">
        <!-- Bentuk Dekoratif Kiri (Dibuat dengan Div) -->
        <div class="animate-swoop-in-left animation-delay-300 absolute -top-1/4 -left-1/4 w-1/2 h-[150%] bg-black/90 -rotate-12 rounded-full backdrop-blur-sm"></div>
        <!-- Bentuk Dekoratif Kanan (Dibuat dengan Div) -->
        <div class="animate-swoop-in-right animation-delay-300 absolute -bottom-1/4 -right-1/4 w-1/2 h-[150%] bg-black/90 rotate-12 rounded-full backdrop-blur-sm"></div>

        <!-- Efek Aurora Glow di Latar Belakang -->
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-2/3 h-2/3 bg-white/50 rounded-full filter blur-3xl opacity-50"></div>
        </div>
        
        <!-- Konten -->
        <div class="relative z-10 container mx-auto px-6 text-center">
            <h2 class="animate-fade-in-up text-5xl md:text-7xl font-black text-black leading-tight">
                Let's Whip Up<br>Something Fun!
            </h2>
            <p class="animate-fade-in-up animation-delay-200 mt-4 text-black/70 max-w-xl mx-auto">
                Got an idea? I've got the skills. Let's team up and create something that not only looks good but feels right.
            </p>
            <div class="animate-fade-in-up animation-delay-400 mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="mailto:<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>" class="bg-black text-white font-bold py-3 px-8 rounded-full transition-all duration-300 hover:scale-105 hover:bg-zinc-800 shadow-lg">
                    Get Started Now
                </a>
                <a href="#" class="border-2 border-black text-black font-bold py-3 px-8 rounded-full transition-all duration-300 hover:bg-black hover:text-white hover:scale-105">
                    Learn More
                </a>
            </div>
        </div>
    </div>

    <!-- BAGIAN 2: BENTO GRID UNTUK LINKS -->
    <div class="bg-[#0F0F0F] text-white py-16">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6">
                
                <!-- Sel Besar: Stay Connected -->
                <div class="md:col-span-2 md:row-span-2 p-6 bg-zinc-900/50 rounded-2xl border border-zinc-800 flex flex-col justify-between transition-all duration-300 hover:border-yellow-400/50">
                    <div>
                        <h3 class="font-bold text-lg mb-4 text-white">Let's Connect</h3>
                        <p class="text-zinc-400 text-sm mb-6">Find me on my socials or drop me a line. I'm always open for a chat about design and code.</p>
                    </div>
                   <div class="flex items-center space-x-4">
    <!-- Ikon LinkedIn -->
    <a href="<?php echo htmlspecialchars($profile['linkedin'] ?? '#'); ?>" target="_blank" class="w-12 h-12 flex items-center justify-center rounded-full bg-zinc-800 text-zinc-400 transition-all duration-300 hover:bg-[#FFF106] hover:text-black hover:scale-110" aria-label="LinkedIn">
       <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
           <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"></path>
       </svg>
    </a>
    
    <!-- Ikon GitHub -->
    <a href="<?php echo htmlspecialchars($profile['github'] ?? '#'); ?>" target="_blank" class="w-12 h-12 flex items-center justify-center rounded-full bg-zinc-800 text-zinc-400 transition-all duration-300 hover:bg-[#FFF106] hover:text-black hover:scale-110" aria-label="GitHub">
       <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
           <path d="M12 2C6.477 2 2 6.477 2 12c0 4.418 2.865 8.168 6.839 9.492.5.092.682-.217.682-.482 0-.237-.009-.868-.014-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.031-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.378.203 2.398.1 2.65.64.7 1.028 1.595 1.028 2.688 0 3.848-2.338 4.695-4.566 4.942.359.308.678.92.678 1.852 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.001 10.001 0 0022 12c0-5.523-4.477-10-10-10z"></path>
       </svg>
    </a>
    
    <!-- Ikon Email (Menggantikan Dribbble) -->
    <a href="mailto:<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>" class="w-12 h-12 flex items-center justify-center rounded-full bg-zinc-800 text-zinc-400 transition-all duration-300 hover:bg-[#FFF106] hover:text-black hover:scale-110" aria-label="Contact Email">
       <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"></path>
       </svg>
    </a>
</div>
                </div>

             

            </div>
            <!-- Copyright -->
            <div class="text-center text-zinc-500 mt-12 pt-8 border-t border-zinc-800 text-sm">
                <p class="font-bold text-lg text-white mb-2">Faishol</p>
                <p><?php echo htmlspecialchars($settings['footer_text'] ?? 'Copyright © Faishol 2025'); ?></p>
            </div>
        </div>
    </div>
    
</footer>
