<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-[35vh] flex items-center pt-24 pb-12 relative overflow-hidden">
    <div class="container mx-auto px-4 relative z-10 text-center">
        <div class="inline-flex items-center gap-3 px-4 py-2 bg-red-50 text-red-600 rounded-full mb-8 animate-entrance">
            <i class="fas fa-hospital-user text-[10px]"></i>
            <span class="text-[10px] font-black uppercase tracking-[0.2em]">Institutional Management Layer</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-black text-gray-900 leading-tight animate-entrance">
            Manage <span class="text-red-600">Centers</span>
        </h1>
        <p class="text-gray-500 font-medium mt-3 max-w-xl mx-auto animate-entrance" style="animation-delay: 0.1s;">Oversee partner medical facilities and logistics endpoints.</p>
    </div>
</div>

<div class="container mx-auto max-w-7xl px-4 pb-24 -mt-10 relative z-20">
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        
        <!-- Add Hospital Form -->
        <div class="lg:col-span-4">
            <div class="bg-white rounded-[2.5rem] shadow-premium p-10 border border-gray-100 sticky top-32 animate-entrance" style="animation-delay: 0.2s;">
                <h3 class="text-xl font-black text-gray-900 mb-8 tracking-tighter uppercase">Initialize New Center</h3>
                
                <form action="?action=add_hospital" method="POST" class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Facility Name</label>
                        <input type="text" name="name" required placeholder="Medical Complex Name" class="form-input-premium w-full p-4 font-bold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Physical Address</label>
                        <input type="text" name="address" required placeholder="Complete Street Address" class="form-input-premium w-full p-4 font-bold text-gray-700">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Core City</label>
                            <input type="text" name="city" required placeholder="City" class="form-input-premium w-full p-4 font-bold text-gray-700">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Contact Phone</label>
                            <input type="text" name="phone" placeholder="Emergency Phone" class="form-input-premium w-full p-4 font-bold text-gray-700">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Institutional Email</label>
                        <input type="email" name="email" placeholder="admin@facility.com" class="form-input-premium w-full p-4 font-bold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Endpoint Image URL (Unsplash)</label>
                        <input type="url" name="image_url" placeholder="https://unsplash.com/..." class="form-input-premium w-full p-4 font-bold text-gray-700">
                    </div>
                    
                    <button type="submit" class="w-full bg-gray-900 text-white font-black py-5 rounded-2xl shadow-xl hover:bg-black transition transform hover:-translate-y-1 btn-glow text-xs uppercase tracking-widest mt-4">
                        <i class="fas fa-plus-circle mr-2 text-red-500"></i> Deploy Facility
                    </button>
                </form>
            </div>
        </div>

        <!-- Hospitals List -->
        <div class="lg:col-span-8">
            <?php if(!empty($success)): ?>
                <div class="bg-green-50 border border-green-100 text-green-600 px-8 py-5 rounded-2xl mb-8 flex items-center gap-4 animate-entrance">
                    <i class="fas fa-circle-check"></i>
                    <span class="text-xs font-black uppercase tracking-widest"><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if(!empty($error)): ?>
                <div class="bg-red-50 border border-red-100 text-red-600 px-8 py-5 rounded-2xl mb-8 flex items-center gap-4 animate-shake">
                    <i class="fas fa-circle-exclamation"></i>
                    <span class="text-xs font-black uppercase tracking-widest"><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <div class="bg-white/70 backdrop-blur-xl rounded-[3rem] shadow-premium border border-white overflow-hidden animate-entrance" style="animation-delay: 0.3s;">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-6 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-100">Medical Asset</th>
                                <th class="px-8 py-6 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-100">Location</th>
                                <th class="px-8 py-6 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-100">Protocols</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50/50">
                            <?php if(count($hospitals) > 0): ?>
                                <?php foreach($hospitals as $h): ?>
                                    <tr class="group hover:bg-white transition">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-4">
                                                <div class="w-12 h-12 rounded-xl overflow-hidden shadow-sm">
                                                    <img src="<?php echo htmlspecialchars($h['image_url'] ?: 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=400&q=80'); ?>" 
                                                         class="w-full h-full object-cover">
                                                </div>
                                                <div>
                                                    <div class="text-sm font-black text-gray-900 group-hover:text-red-600 transition tracking-tight">
                                                        <?php echo htmlspecialchars($h['name']); ?>
                                                    </div>
                                                    <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">
                                                        <?php echo htmlspecialchars($h['phone'] ?: 'No Phone Recorded'); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="text-[10px] font-black text-gray-800 uppercase tracking-widest mb-1"><?php echo htmlspecialchars($h['city']); ?></div>
                                            <div class="text-[9px] font-bold text-gray-400 uppercase tracking-[0.1em] truncate max-w-[150px]"><?php echo htmlspecialchars($h['address']); ?></div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-2">
                                                <a href="?action=delete_hospital&id=<?php echo $h['id']; ?>" 
                                                   onclick="return confirm('Archive hospital registry? This protocol cannot be easily reversed.');"
                                                   class="w-10 h-10 bg-gray-50 text-gray-400 rounded-xl flex items-center justify-center hover:bg-red-50 hover:text-red-600 transition">
                                                    <i class="fas fa-trash text-xs"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="px-8 py-20 text-center">
                                        <div class="w-16 h-16 bg-gray-50 rounded-[1.5rem] flex items-center justify-center mx-auto mb-4 text-gray-200">
                                            <i class="fas fa-hospital-alt text-xl"></i>
                                        </div>
                                        <h3 class="text-lg font-black text-gray-900">Network Empty</h3>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">No medical centers localized in database.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>
