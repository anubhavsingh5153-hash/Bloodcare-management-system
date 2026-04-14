<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-screen flex items-center justify-center pt-20 pb-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full animate-entrance">
        
        <!-- Logo / Brand -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-[2rem] shadow-premium mb-6 border border-white">
                <i class="fas fa-droplet text-4xl text-red-600"></i>
            </div>
            <h2 class="text-4xl font-black text-gray-900 tracking-tight">Welcome <span class="text-red-600">Back</span></h2>
            <p class="mt-3 text-gray-500 font-medium">Empowering lives through secure blood logistics.</p>
        </div>

        <div class="bg-white/80 backdrop-blur-xl p-10 rounded-[3rem] shadow-premium border border-white relative overflow-hidden">
            <!-- Deco -->
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-red-600/5 rounded-full blur-3xl"></div>
            
            <?php if(!empty($error)): ?>
                <div class="bg-red-50 border border-red-100 text-red-600 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3 animate-shake">
                    <i class="fas fa-circle-exclamation text-sm"></i>
                    <span class="text-xs font-black uppercase tracking-widest"><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['success']) && $_GET['success'] == 'registered'): ?>
                <div class="bg-green-50 border border-green-100 text-green-600 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3">
                    <i class="fas fa-circle-check text-sm"></i>
                    <span class="text-xs font-black uppercase tracking-widest">Registry success! Authenticate below.</span>
                </div>
            <?php endif; ?>

            <form class="space-y-8 relative z-10" action="?action=login" method="POST">
                <div class="space-y-6">
                    <div>
                        <label for="email" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Email Authority</label>
                        <div class="relative group">
                            <input id="email" name="email" type="email" required 
                                placeholder="name@domain.com"
                                class="form-input-premium w-full p-4 pl-12 font-bold text-gray-700">
                            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-red-500 transition"></i>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <label for="password" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Secure Key</label>
                            <a href="#" class="text-[10px] font-black text-red-600 uppercase tracking-widest hover:underline">Lost access?</a>
                        </div>
                        <div class="relative group">
                            <input id="password" name="password" type="password" required 
                                placeholder="••••••••"
                                class="form-input-premium w-full p-4 pl-12 font-bold text-gray-700">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-red-500 transition"></i>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gray-900 text-white font-black py-4 px-4 rounded-2xl shadow-xl hover:bg-black transition transform hover:-translate-y-1 flex justify-center items-center gap-3 btn-glow">
                    Verify Identity <i class="fas fa-arrow-right text-xs text-red-500"></i>
                </button>
            </form>

            <div class="mt-10 pt-10 border-t border-gray-50 text-center">
                <p class="text-sm font-medium text-gray-500">
                    New to the mission? <a href="?action=register" class="font-black text-red-600 hover:text-red-700 transition">Join Community</a>
                </p>
            </div>
        </div>
        
        <!-- Safety Footer -->
        <div class="mt-12 text-center text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">
            <i class="fas fa-shield-halved mr-2"></i> Encrypted Session
        </div>
    </div>
</div>


<?php require_once 'views/layout/footer.php'; ?>
