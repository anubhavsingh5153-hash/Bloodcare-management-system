<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-screen flex items-center justify-center pt-24 pb-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full animate-entrance">
        
        <!-- Logo / Brand -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-[2rem] shadow-premium mb-6 border border-white">
                <i class="fas fa-hand-holding-medical text-4xl text-red-600"></i>
            </div>
            <h2 class="text-4xl font-black text-gray-900 tracking-tight">Join the <span class="text-red-600">Mission</span></h2>
            <p class="mt-3 text-gray-500 font-medium">Be a hero. Start saving lives today.</p>
        </div>

        <div class="bg-white/80 backdrop-blur-xl p-10 rounded-[3rem] shadow-premium border border-white relative overflow-hidden">
            <!-- Deco -->
            <div class="absolute -top-10 -left-10 w-32 h-32 bg-red-600/5 rounded-full blur-3xl"></div>
            
            <?php if(!empty($error)): ?>
                <div class="bg-red-50 border border-red-100 text-red-600 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3 animate-shake">
                    <i class="fas fa-circle-exclamation text-sm"></i>
                    <span class="text-xs font-black uppercase tracking-widest"><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <form class="space-y-6 relative z-10" action="?action=register" method="POST">
                
                <div class="space-y-5">
                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Legal Identity</label>
                        <div class="relative group">
                            <input id="name" name="name" type="text" required 
                                placeholder="e.g., Alexander Thorne"
                                class="form-input-premium w-full p-4 pl-12 font-bold text-gray-700">
                            <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-red-500 transition"></i>
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Digital Anchor</label>
                        <div class="relative group">
                            <input id="email" name="email" type="email" required 
                                placeholder="name@organization.com"
                                class="form-input-premium w-full p-4 pl-12 font-bold text-gray-700">
                            <i class="fas fa-at absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-red-500 transition"></i>
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Cipher Key</label>
                        <div class="relative group">
                            <input id="password" name="password" type="password" required 
                                placeholder="Set secure password"
                                class="form-input-premium w-full p-4 pl-12 font-bold text-gray-700">
                            <i class="fas fa-shield absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-red-500 transition"></i>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 px-2">
                    <input type="checkbox" required class="w-4 h-4 rounded text-red-600 focus:ring-red-500">
                    <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">I agree to the savior protocol.</span>
                </div>

                <button type="submit" class="w-full bg-gray-900 text-white font-black py-4 px-4 rounded-2xl shadow-xl hover:bg-black transition transform hover:-translate-y-1 flex justify-center items-center gap-3 btn-glow">
                    Initiate Registry
                </button>
            </form>

            <div class="mt-8 pt-8 border-t border-gray-50 text-center">
                <p class="text-sm font-medium text-gray-500">
                    Already part of the network? <a href="?action=login" class="font-black text-red-600 hover:text-red-700 transition">Authenticate</a>
                </p>
            </div>
        </div>
        
        <!-- Trust Footer -->
        <div class="mt-12 flex items-center justify-center gap-8 opacity-40 grayscale hover:grayscale-0 transition duration-500">
            <i class="fas fa-lock text-xl"></i>
            <i class="fas fa-shield-heart text-xl"></i>
            <i class="fas fa-user-shield text-xl"></i>
        </div>
    </div>
</div>


<?php require_once 'views/layout/footer.php'; ?>
