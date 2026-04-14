<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-[40vh] flex items-center pt-24 pb-12 relative overflow-hidden">
    <div class="container mx-auto px-4 relative z-10 text-center">
        <span class="inline-block py-2 px-4 bg-red-50 text-red-600 text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-4 animate-entrance">
            <i class="fas fa-heart-circle-plus mr-2"></i> Altruism Protocol
        </span>
        <h1 class="text-4xl md:text-5xl font-black text-gray-900 leading-tight animate-entrance">
            Register as a <span class="text-red-600">Donor</span>
        </h1>
        <p class="text-gray-500 font-medium mt-3 max-w-xl mx-auto animate-entrance" style="animation-delay: 0.1s;">Provide your vitals to enter the life-saving network.</p>
    </div>
</div>

<div class="container mx-auto px-4 pb-24 -mt-10 relative z-20">
    <div class="max-w-3xl mx-auto bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-premium border border-white p-10 md:p-16 animate-entrance" style="animation-delay: 0.2s;">
        
        <?php if(!empty($success)): ?>
            <div class="bg-green-50 border border-green-100 text-green-600 px-6 py-4 rounded-2xl mb-10 flex items-center gap-4">
                <i class="fas fa-circle-check text-sm"></i>
                <span class="text-xs font-black uppercase tracking-widest"><?php echo htmlspecialchars($success); ?></span>
            </div>
        <?php endif; ?>

        <?php if(!empty($error)): ?>
            <div class="bg-red-50 border border-red-100 text-red-600 px-6 py-4 rounded-2xl mb-10 flex items-center gap-4 animate-shake">
                <i class="fas fa-circle-exclamation text-sm"></i>
                <span class="text-xs font-black uppercase tracking-widest"><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <form action="?action=add_donor" method="POST" class="space-y-10">
            
            <!-- Section: Personal Info -->
            <div>
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] mb-8 flex items-center gap-3">
                    <span class="w-2 h-2 bg-red-600 rounded-full"></span>
                    Biometric & Personal Data
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Full Legal Name</label>
                        <input type="text" name="name" required placeholder="e.g. John Doe" 
                            class="form-input-premium w-full p-4 font-bold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Chronological Age</label>
                        <input type="number" name="age" required min="18" max="65" placeholder="18-65"
                            class="form-input-premium w-full p-4 font-bold text-gray-700">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Gender Identification</label>
                    <div class="relative">
                        <select name="gender" required class="form-input-premium w-full p-4 appearance-none font-bold text-gray-700 pr-10">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none text-xs"></i>
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Blood Classification</label>
                    <div class="relative">
                        <select name="blood_group" required class="form-input-premium w-full p-4 appearance-none font-bold text-gray-700 pr-10">
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none text-xs text-red-600"></i>
                    </div>
                </div>
            </div>

            <!-- Section: Contact & Location -->
            <div>
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] mb-8 mt-4 flex items-center gap-3">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Connectivity & Logistics
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Primary Contact</label>
                        <input type="text" name="contact_number" required placeholder="+91 00000 00000"
                            class="form-input-premium w-full p-4 font-bold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">City / Region</label>
                        <input type="text" name="city" required placeholder="e.g. Mumbai, Delhi"
                            class="form-input-premium w-full p-4 font-bold text-gray-700">
                    </div>
                </div>
            </div>

            <div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Recent Cycle Date</label>
                        <input type="date" name="last_donation_date" 
                            class="form-input-premium w-full p-4 font-bold text-gray-700">
                        <p class="text-[9px] text-gray-400 font-bold uppercase mt-2 ml-1 tracking-widest">Leave empty if first time</p>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Physical Address</label>
                        <input type="text" name="address" placeholder="Bldg/Street Name"
                            class="form-input-premium w-full p-4 font-bold text-gray-700">
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="pt-8 border-t border-gray-50 flex flex-col sm:flex-row justify-end gap-4">
                <a href="?action=donors" class="order-2 sm:order-1 flex-1 sm:flex-none text-center bg-white border-2 border-gray-100 text-gray-400 font-black py-4 px-8 rounded-2xl hover:bg-gray-50 transition uppercase tracking-widest text-xs">
                    Abrogate
                </a>
                <button type="submit" class="order-1 sm:order-2 flex-1 sm:flex-none bg-gray-900 text-white font-black py-4 px-10 rounded-2xl shadow-xl hover:bg-black transition transform hover:-translate-y-1 btn-glow flex items-center justify-center gap-3">
                    <i class="fas fa-check-circle text-red-500"></i> Save Record
                </button>
            </div>
        </form>
    </div>
</div>


<?php require_once 'views/layout/footer.php'; ?>
