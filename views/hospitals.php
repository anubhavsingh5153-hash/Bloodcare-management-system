<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-[40vh] flex items-center pt-24 pb-12 relative overflow-hidden">
    <!-- ambient blobs -->
    <div class="absolute top-20 right-20 w-80 h-80 bg-red-100 rounded-full blur-[100px] opacity-60"></div>
    <div class="absolute bottom-10 left-20 w-64 h-64 bg-blue-100 rounded-full blur-[100px] opacity-40"></div>
    
    <div class="container mx-auto px-4 relative z-10 text-center">
        <span class="inline-block py-2 px-4 bg-red-50 text-red-600 text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-6 animate-entrance">
            <i class="fas fa-network-wired mr-2"></i> Our Medical Network
        </span>
        <h1 class="text-5xl md:text-6xl font-black text-charcoal leading-tight animate-entrance">
            Partner <span class="text-red-600">Hospitals</span>
        </h1>
        <p class="text-gray-500 font-medium mt-4 max-w-2xl mx-auto animate-entrance" style="animation-delay: 0.1s;">
            We collaborate with leading healthcare institutions to ensure life-saving resources are always within your reach.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 pb-24 -mt-10 relative z-20">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach($hospitals as $h): ?>
            <div class="bg-white rounded-[2.5rem] shadow-premium-hover border border-gray-100 overflow-hidden group transition-all duration-500 hover:-translate-y-2 animate-entrance" style="animation-delay: 0.2s;">
                <!-- Hospital Image -->
                <div class="h-56 relative overflow-hidden">
                    <img src="<?php echo htmlspecialchars($h['image_url'] ?: 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80'); ?>" 
                         alt="<?php echo htmlspecialchars($h['name']); ?>" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/60 to-transparent"></div>
                    <div class="absolute bottom-6 left-6">
                        <span class="text-[10px] font-black uppercase text-white tracking-widest bg-red-600 px-3 py-1.5 rounded-lg mb-2 inline-block shadow-lg">Verified Partner</span>
                        <h3 class="text-xl font-black text-white"><?php echo htmlspecialchars($h['name']); ?></h3>
                    </div>
                </div>

                <!-- Hospital Details -->
                <div class="p-8">
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 group-hover:text-red-500 transition">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-0.5">Location</div>
                                <div class="text-sm font-bold text-gray-700">
                                    <?php echo htmlspecialchars($h['address']); ?>, <?php echo htmlspecialchars($h['city']); ?>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 group-hover:text-red-500 transition">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-0.5">Emergency Contact</div>
                                <div class="text-sm font-bold text-gray-700"><?php echo htmlspecialchars($h['phone']); ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Live Inventory Section -->
                    <div class="mb-8">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Live Inventory
                        </div>
                        <div class="grid grid-cols-4 gap-2">
                            <?php foreach($h['inventory'] as $inv): ?>
                                <div class="p-2 rounded-xl border <?php echo $inv['quantity'] > 0 ? 'bg-red-50 border-red-100 text-red-600' : 'bg-gray-50 border-gray-100 text-gray-300'; ?> text-center transition hover:scale-105">
                                    <div class="text-[9px] font-black"><?php echo htmlspecialchars($inv['blood_group']); ?></div>
                                    <div class="text-xs font-bold"><?php echo $inv['quantity']; ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-6 border-t border-gray-50">
                        <a href="<?php echo htmlspecialchars($h['website'] ?: '#'); ?>" target="_blank" 
                           class="flex-1 text-center py-4 bg-gray-50 text-gray-700 font-black text-[10px] uppercase tracking-widest rounded-2xl hover:bg-red-50 hover:text-red-600 transition">
                            Visit Website
                        </a>
                        <a href="mailto:<?php echo htmlspecialchars($h['email']); ?>" 
                           class="w-14 h-14 bg-gray-900 text-white flex items-center justify-center rounded-2xl shadow-xl hover:bg-black transition">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if(empty($hospitals)): ?>
            <div class="col-span-full bg-white p-20 rounded-[3rem] text-center border-2 border-dashed border-gray-100">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-hospital-alt text-3xl text-gray-200"></i>
                </div>
                <h3 class="text-2xl font-black text-charcoal">No hospitals registered yet</h3>
                <p class="text-gray-500 mt-2 font-medium">Our medical network is currently expanding. Check back soon!</p>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Info Tip -->
    <div class="mt-16 max-w-3xl mx-auto bg-blue-50/50 backdrop-blur-xl border border-blue-50 p-8 rounded-[2.5rem] flex items-center gap-8 animate-entrance" style="animation-delay: 0.5s;">
        <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center text-blue-500 flex-shrink-0 text-2xl">
            <i class="fas fa-lightbulb"></i>
        </div>
        <div>
            <h4 class="text-sm font-black text-blue-900 uppercase tracking-widest mb-1">Partnership Registry</h4>
            <p class="text-[11px] font-medium text-blue-900/60 uppercase tracking-widest leading-relaxed">
                If you are a medical administrator looking to link your facility with our high-end blood network, please <a href="mailto:partners@bloodcare.com" class="text-blue-600 font-black underline decoration-blue-200 underline-offset-4 hover:decoration-blue-600 transition">contact our operations team</a>.
            </p>
        </div>
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>
