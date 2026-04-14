<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-[35vh] flex items-center pt-24 pb-12 relative overflow-hidden">
    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-wrap justify-between items-end gap-6 animate-entrance">
            <div>
                <a href="?action=requests" class="inline-flex items-center gap-2 text-xs font-black text-red-600 uppercase tracking-widest mb-6 hover:translate-x-[-4px] transition">
                    <i class="fas fa-arrow-left"></i> Return to Registry
                </a>
                <h1 class="text-4xl md:text-5xl font-black text-gray-900 leading-tight">
                    Smart <span class="text-red-600">Matching</span> Engine
                </h1>
                <p class="text-gray-500 font-medium mt-2">Analytical results for Patient: <span class="text-gray-900 font-bold"><?php echo htmlspecialchars($request['patient_name']); ?></span></p>
            </div>
            
            <div class="bg-white/80 backdrop-blur-xl border border-white p-6 rounded-[2rem] shadow-premium flex items-center gap-6 animate-entrance" style="animation-delay: 0.1s;">
                <div class="w-16 h-16 bg-red-600 rounded-2xl flex items-center justify-center text-white text-2xl font-black shadow-lg shadow-red-100">
                    <?php echo htmlspecialchars($request['blood_group']); ?>
                </div>
                <div>
                    <div class="text-[10px] text-gray-400 font-black uppercase tracking-widest mb-1">Target Resource</div>
                    <div class="text-gray-900 font-black text-xl"><?php echo htmlspecialchars($request['units_needed']); ?> Units</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 pb-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Sidebar Filters -->
        <div class="lg:col-span-3">
            <div class="sticky top-24 space-y-8 animate-entrance" style="animation-delay: 0.2s;">
                
                <!-- Filter Card -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-premium border border-gray-100">
                    <h3 class="font-black text-gray-900 text-sm uppercase tracking-widest mb-6 flex items-center gap-3">
                        <i class="fas fa-sliders-h text-red-500 text-xs"></i>
                        Refine Results
                    </h3>
                    <form action="index.php" method="GET" class="space-y-6">
                        <input type="hidden" name="action" value="view_matches">
                        <input type="hidden" name="id" value="<?php echo $request['id']; ?>">
                        
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 ml-1">Geographic Filter</label>
                            <div class="relative">
                                <select name="city" class="form-input-premium w-full p-4 appearance-none font-bold text-gray-700 pr-10">
                                    <option value="">All Regions</option>
                                    <?php foreach($allCities as $city): ?>
                                        <option value="<?php echo htmlspecialchars($city); ?>" <?php echo $cityFilter == $city ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($city); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none text-xs"></i>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-gray-900 text-white font-black py-4 rounded-2xl shadow-xl hover:bg-black transition transform hover:-translate-y-1">
                             Recalculate
                        </button>
                    </form>
                </div>

                <!-- Context Card -->
                <div class="bg-gray-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden shadow-2xl">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-red-600/20 rounded-full blur-3xl"></div>
                    <h4 class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-6 relative z-10">Request Intelligence</h4>
                    <div class="space-y-6 relative z-10">
                        <div class="flex items-start gap-4">
                             <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center text-red-500 text-xs">
                                <i class="fas fa-hospital"></i>
                             </div>
                             <div>
                                 <div class="text-xs font-black"><?php echo htmlspecialchars($request['hospital_name'] ?: 'External Field'); ?></div>
                                 <div class="text-[9px] text-gray-500 font-bold uppercase tracking-widest mt-1">Medical Facility</div>
                             </div>
                        </div>
                        <?php if($request['contact_phone']): ?>
                        <div class="flex items-start gap-4">
                             <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center text-blue-400 text-xs">
                                <i class="fas fa-phone"></i>
                             </div>
                             <div>
                                 <div class="text-xs font-black"><?php echo htmlspecialchars($request['contact_phone']); ?></div>
                                 <div class="text-[9px] text-gray-500 font-bold uppercase tracking-widest mt-1">Emergency Line</div>
                             </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Donors List -->
        <div class="lg:col-span-9">
            <?php if(count($donors) > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 animate-entrance" style="animation-delay: 0.3s;">
                    <?php foreach($donors as $donor): ?>
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-premium-hover border border-gray-100 flex flex-col gap-6 group transition">
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 bg-red-600 rounded-2xl flex items-center justify-center text-white text-xl font-black shadow-lg shadow-red-100">
                                    <?php echo htmlspecialchars($donor['blood_group']); ?>
                                </div>
                                <div>
                                    <h4 class="text-xl font-black text-gray-900 group-hover:text-red-600 transition"><?php echo htmlspecialchars($donor['name']); ?></h4>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest"><i class="fas fa-location-arrow text-red-500 mr-1"></i> <?php echo htmlspecialchars($donor['city'] ?: 'Unknown'); ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Eligibility Indicator -->
                            <?php if($donor['is_eligible']): ?>
                                <span class="px-3 py-1.5 bg-green-50 text-green-600 text-[9px] font-black rounded-lg uppercase tracking-widest border border-green-100">Eligible</span>
                            <?php else: ?>
                                <span class="px-3 py-1.5 bg-yellow-50 text-yellow-600 text-[9px] font-black rounded-lg uppercase tracking-widest border border-yellow-100">Locked (<?php echo $donor['days_until_eligible']; ?>d)</span>
                            <?php endif; ?>
                        </div>

                        <!-- Data Grid -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-50/50 p-4 rounded-2xl border border-gray-100 group-hover:bg-white group-hover:border-red-100 transition">
                                <span class="block text-[9px] text-gray-400 font-black uppercase tracking-widest mb-1 leading-none">Vitals</span>
                                <span class="text-sm font-black text-gray-700"><?php echo $donor['age']; ?>y / <?php echo $donor['gender']; ?></span>
                            </div>
                            <div class="bg-gray-50/50 p-4 rounded-2xl border border-gray-100 group-hover:bg-white group-hover:border-red-100 transition">
                                <span class="block text-[9px] text-gray-400 font-black uppercase tracking-widest mb-1 leading-none">Last Cycle</span>
                                <span class="text-sm font-black text-gray-700">
                                    <?php echo $donor['last_donation_date'] ? date('d M', strtotime($donor['last_donation_date'])) : 'Never'; ?>
                                </span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-3 mt-auto">
                            <a href="tel:<?php echo $donor['contact_number']; ?>" 
                               class="flex-1 bg-gray-900 text-white font-black text-xs py-4 rounded-2xl transition flex items-center justify-center gap-3 btn-glow hover:bg-red-600">
                                <i class="fas fa-phone-alt text-[10px] animate-bounce-slow"></i> Dispatch Call
                            </a>
                            <button class="w-12 h-12 bg-white border-2 border-gray-100 text-gray-400 hover:text-red-500 hover:border-red-100 rounded-2xl transition flex items-center justify-center" title="Send Notification">
                                <i class="fas fa-bell"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-[3.5rem] p-20 text-center border border-dashed border-gray-200 animate-entrance">
                    <div class="w-24 h-24 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-8 shadow-sm">
                        <i class="fas fa-search-minus text-4xl text-gray-200"></i>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-4">Zero Matches Found</h3>
                    <p class="text-gray-500 font-medium max-w-sm mx-auto leading-relaxed">Consider expanding your geographic radius or manually searching for compatible types.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<?php require_once 'views/layout/footer.php'; ?>
