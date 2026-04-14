<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-[35vh] flex items-center pt-24 pb-12 relative overflow-hidden">
    <div class="container mx-auto px-4 relative z-10 text-center">
        <div class="inline-flex items-center gap-3 px-4 py-2 bg-red-50 text-red-600 rounded-full mb-8 animate-entrance">
            <i class="fas fa-users-viewfinder text-[10px]"></i>
            <span class="text-[10px] font-black uppercase tracking-[0.2em]">Institutional Registry</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-black text-gray-900 leading-tight animate-entrance">
            Donor <span class="text-red-600">Database</span>
        </h1>
        <p class="text-gray-500 font-medium mt-3 max-w-xl mx-auto animate-entrance" style="animation-delay: 0.1s;">Comprehensive management of our biological resource network.</p>
    </div>
</div>

<div class="container mx-auto max-w-7xl px-4 pb-24 -mt-10 relative z-20">
    
    <!-- Actions Bar -->
    <div class="flex flex-wrap items-center justify-between mb-8 gap-6 animate-entrance" style="animation-delay: 0.2s;">
        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
            Confirmed Personnel: <?php echo count($donors); ?>
        </span>
        <a href="?action=add_donor" class="bg-gray-900 text-white font-black px-8 py-4 rounded-2xl shadow-xl hover:bg-black transition flex items-center gap-3 text-[10px] uppercase tracking-widest btn-glow transform hover:-translate-y-1">
            <i class="fas fa-plus-circle text-red-500"></i> Register New Asset
        </a>
    </div>

    <!-- Table Container -->
    <div class="bg-white/70 backdrop-blur-xl rounded-[3rem] shadow-premium border border-white overflow-hidden animate-entrance" style="animation-delay: 0.3s;">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-50/50">
                        <th class="px-10 py-6 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-100">Personnel Intel</th>
                        <th class="px-10 py-6 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-100">Classification</th>
                        <th class="px-10 py-6 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-100">Communication</th>
                        <th class="px-10 py-6 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-100">Cycle Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50/50">
                    <?php if(count($donors) > 0): ?>
                        <?php foreach($donors as $donor): ?>
                            <tr class="group hover:bg-white transition">
                                <td class="px-10 py-8">
                                    <div class="flex items-center gap-6">
                                        <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-400 group-hover:bg-red-50 group-hover:text-red-500 transition">
                                            <i class="fas fa-user-shield"></i>
                                        </div>
                                        <div>
                                            <div class="text-lg font-black text-gray-900 group-hover:text-red-600 transition tracking-tighter">
                                                <?php echo htmlspecialchars($donor['name']); ?>
                                            </div>
                                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">
                                                <?php echo htmlspecialchars($donor['gender']); ?> • <?php echo htmlspecialchars($donor['age']); ?> Years
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-10 py-8">
                                    <div class="inline-flex items-center gap-3 px-4 py-2 bg-red-50 text-red-600 rounded-xl font-black text-xs ring-4 ring-white shadow-sm border border-red-50">
                                        <i class="fas fa-dna text-[10px]"></i>
                                        <?php echo htmlspecialchars($donor['blood_group']); ?>
                                    </div>
                                </td>
                                <td class="px-10 py-8">
                                    <div class="text-sm font-bold text-gray-700 leading-none mb-1"><?php echo htmlspecialchars($donor['contact_number']); ?></div>
                                    <div class="text-[9px] font-black text-gray-300 uppercase tracking-widest"><?php echo htmlspecialchars($donor['address']); ?></div>
                                </td>
                                <td class="px-10 py-8">
                                    <div class="flex items-center gap-3">
                                        <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse-slow"></div>
                                        <div>
                                            <div class="text-[10px] font-black text-gray-900 uppercase tracking-widest">Last Donation</div>
                                            <div class="text-[9px] font-bold text-gray-400"><?php echo htmlspecialchars($donor['last_donation_date'] ?: 'No Record'); ?></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="px-10 py-24 text-center">
                                <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6">
                                    <i class="fas fa-users-slash text-2xl text-gray-200"></i>
                                </div>
                                <h3 class="text-xl font-black text-gray-900 mb-2">Registry Vacant</h3>
                                <p class="text-gray-400 font-medium max-w-xs mx-auto text-sm">No donor protocols have been initialized in the system database yet.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<?php require_once 'views/layout/footer.php'; ?>
