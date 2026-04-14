<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-[35vh] flex items-center pt-24 pb-12 relative overflow-hidden">
    <div class="container mx-auto px-4 relative z-10 text-center">
        <div class="inline-flex items-center gap-3 px-4 py-2 bg-red-50 text-red-600 rounded-full mb-8 animate-entrance">
            <i class="fas fa-hammer text-[10px]"></i>
            <span class="text-[10px] font-black uppercase tracking-[0.2em]">Administrative Control Center</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-black text-gray-900 leading-tight animate-entrance">
            System <span class="text-red-600">Overview</span>
        </h1>
        <p class="text-gray-500 font-medium mt-3 max-w-xl mx-auto animate-entrance" style="animation-delay: 0.1s;">Real-time resource management and institutional diagnostics.</p>
    </div>
</div>

<div class="container mx-auto max-w-7xl px-4 pb-24 -mt-10 relative z-20">
    
    <!-- Stats Banner -->
    <div class="bg-gray-900 rounded-[3rem] p-10 text-white relative overflow-hidden shadow-2xl mb-12 animate-entrance" style="animation-delay: 0.2s;">
        <div class="absolute -top-20 -right-20 w-80 h-80 bg-red-600/20 rounded-full blur-[100px]"></div>
        <div class="flex flex-wrap items-center justify-between gap-8 relative z-10">
            <div class="flex items-center gap-8">
                <div class="w-20 h-20 bg-white/10 rounded-[2rem] flex items-center justify-center text-red-500 text-3xl">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <div class="text-[10px] text-gray-400 font-black uppercase tracking-[0.3em] mb-2">Aggregate Inventory</div>
                    <div class="text-6xl font-black tracking-tighter">
                        <?php echo $totalUnits; ?> <span class="text-xl text-gray-500 font-bold uppercase tracking-widest ml-2">Units</span>
                    </div>
                </div>
            </div>
            <div class="flex flex-col items-end">
                <div class="text-[10px] text-gray-400 font-black uppercase tracking-widest mb-3">Core Health</div>
                <div class="flex items-center gap-2 px-4 py-2 bg-green-500/10 text-green-500 rounded-xl border border-green-500/20">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    <span class="text-[10px] font-black tracking-widest uppercase">Operational</span>
                </div>
            </div>
        </div>
    </div>

                        </div>
                        <div class="text-right">
                             <div class="text-[8px] font-black text-gray-300 uppercase tracking-widest leading-none mb-1">Stock Level</div>
                             <div class="text-[9px] font-black text-<?php echo $statusColor; ?>-600 uppercase tracking-widest"><?php echo $isEmpty ? 'Critical' : 'Ready'; ?></div>
                        </div>
                    </div>
                    <div class="flex items-baseline justify-between mb-2">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Liquid Units</span>
                        <span class="text-3xl font-black text-gray-900 leading-none"><?php echo htmlspecialchars($stock['quantity']); ?></span>
                    </div>
                    <div class="h-1 bg-gray-50 rounded-full overflow-hidden">
                        <div class="h-full bg-<?php echo $statusColor; ?>-600" style="width: <?php echo min(100, $stock['quantity'] * 5); ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Quick Actions -->
    <div>
        <h2 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] mb-8 flex items-center gap-3">
            <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
            Strategic Actions
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <a href="?action=donors" class="bg-white p-10 rounded-[3rem] shadow-premium border border-white hover:border-red-100 group transition">
                <div class="flex items-start gap-8">
                    <div class="w-20 h-20 bg-red-50 text-red-600 rounded-[2rem] flex items-center justify-center text-3xl group-hover:scale-110 transition">
                        <i class="fas fa-users-gear"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-black text-gray-900 group-hover:text-red-600 transition tracking-tighter mb-2">Donor Management</h3>
                        <p class="text-sm font-medium text-gray-400 leading-relaxed">Review records, authenticate new donors, and coordinate logistics cycles.</p>
                        <div class="mt-6 inline-flex items-center gap-2 text-[10px] font-black text-red-600 uppercase tracking-widest">
                            Access Registry <i class="fas fa-arrow-right text-[8px] group-hover:translate-x-1 transition"></i>
                        </div>
                    </div>
                </div>
            </a>
            
            <a href="?action=requests" class="bg-white p-10 rounded-[3rem] shadow-premium border border-white hover:border-orange-100 group transition">
                <div class="flex items-start gap-8">
                    <div class="w-20 h-20 bg-orange-50 text-orange-600 rounded-[2rem] flex items-center justify-center text-3xl group-hover:scale-110 transition">
                        <i class="fas fa-heart-pulse"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-black text-gray-900 group-hover:text-orange-600 transition tracking-tighter mb-2">Request Center</h3>
                        <p class="text-sm font-medium text-gray-400 leading-relaxed">Prioritize emergency dispatches and adjudicate pending blood applications.</p>
                        <div class="mt-6 inline-flex items-center gap-2 text-[10px] font-black text-orange-600 uppercase tracking-widest">
                            Review Stream <i class="fas fa-arrow-right text-[8px] group-hover:translate-x-1 transition"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>


<?php require_once 'views/layout/footer.php'; ?>
