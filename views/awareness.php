<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-[40vh] flex items-center pt-24 pb-16 relative overflow-hidden">
    <div class="container mx-auto px-4 text-center relative z-10">
        <span class="inline-block py-2 px-4 bg-red-50 text-red-600 text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-6 animate-entrance">
            <i class="fas fa-heart-pulse mr-2"></i> Safety & Impact
        </span>
        <h1 class="text-4xl md:text-6xl font-black text-gray-900 mb-6 leading-tight animate-entrance">
            Your Health <span class="text-red-600">Matters.</span>
        </h1>
        <p class="max-w-2xl mx-auto text-gray-500 text-lg font-medium leading-relaxed animate-entrance" style="animation-delay: 0.1s;">
            Donating blood is a noble act that saves lives. Explore our curated medical guide to ensure you're prepared for your next donation.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 pb-24">
    
    <!-- Category Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-20">
        
        <!-- Tip 1: Hydration -->
        <div class="bg-white rounded-[2.5rem] shadow-premium-hover border border-gray-100 animate-entrance overflow-hidden group" style="animation-delay: 0.2s;">
            <div class="h-48 overflow-hidden relative">
                <img src="hydration_wellness_medical_1776107572008.png" class="w-full h-full object-cover transition duration-700 group-hover:scale-110" alt="Hydration">
                <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent"></div>
            </div>
            <div class="p-10 pt-0 relative -mt-10">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-blue-100">
                    <i class="fas fa-glass-whiskey"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-4">Hydration is Key</h3>
                <p class="text-gray-500 font-medium text-sm leading-relaxed">
                    Drink plenty of water (at least 500ml) in the 3 hours leading up to your donation. 
                    Proper hydration makes it easier for the medical staff to find a vein and prevents post-donation dizziness.
                </p>
            </div>
        </div>

        <!-- Tip 2: Diet -->
        <div class="bg-white rounded-[2.5rem] shadow-premium-hover border border-gray-100 animate-entrance overflow-hidden group" style="animation-delay: 0.3s;">
            <div class="h-48 overflow-hidden relative">
                <img src="healthy_diet_iron_rich_1776107247921.png" class="w-full h-full object-cover transition duration-700 group-hover:scale-110" alt="Healthy Diet">
                <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent"></div>
            </div>
            <div class="p-10 pt-0 relative -mt-10">
                <div class="w-14 h-14 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-red-100">
                    <i class="fas fa-utensils"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-4">Iron-Rich Diet</h3>
                <p class="text-gray-500 font-medium text-sm leading-relaxed">
                    Boost your hemoglobin by eating spinach, red meat, or beans the night before. 
                    Avoid fatty foods like fried chicken or dairy, as fats can interfere with the blood screening process.
                </p>
            </div>
        </div>

        <!-- Tip 3 -->
        <div class="bg-white p-10 rounded-[2.5rem] shadow-premium-hover border border-gray-100 animate-entrance" style="animation-delay: 0.4s;">
            <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-6">
                <i class="fas fa-bed"></i>
            </div>
            <h3 class="text-2xl font-black text-gray-900 mb-4">Deep Rest</h3>
            <p class="text-gray-500 font-medium text-sm leading-relaxed">
                Ensure you get a solid 7-9 hours of sleep before your donation. 
                A well-rested body manages the temporary decrease in blood volume much more efficiently during the process.
            </p>
        </div>

        <!-- Tip 4/5 Combined/Featured: Aftercare & Recovery -->
        <div class="bg-white rounded-[2.5rem] shadow-premium-hover border border-gray-100 animate-entrance overflow-hidden group" style="animation-delay: 0.5s;">
            <div class="h-48 overflow-hidden relative">
                <img src="post_donation_recovery_peaceful_1776107616401.png" class="w-full h-full object-cover transition duration-700 group-hover:scale-110" alt="Recovery">
                <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent"></div>
            </div>
            <div class="p-10 pt-0 relative -mt-10">
                <div class="w-14 h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-green-100">
                    <i class="fas fa-person-running"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-4">Premium Aftercare</h3>
                <p class="text-gray-500 font-medium text-sm leading-relaxed">
                    Avoid heavy lifting or vigorous exercise. If lightheaded, elevate your feet. 
                    Resting your body in a calm environment helps your blood volume normalize faster.
                </p>
            </div>
        </div>

        <!-- Tip 6: Screening -->
        <div class="bg-white rounded-[2.5rem] shadow-premium-hover border border-gray-100 animate-entrance overflow-hidden group" style="animation-delay: 0.7s;">
            <div class="h-48 overflow-hidden relative">
                <img src="medical_verification_screening_1776107587847.png" class="w-full h-full object-cover transition duration-700 group-hover:scale-110" alt="Screening">
                <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent"></div>
            </div>
            <div class="p-10 pt-0 relative -mt-10">
                <div class="w-14 h-14 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-red-100">
                    <i class="fas fa-microscope"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-4">Health Verification</h3>
                <p class="text-gray-500 font-medium text-sm leading-relaxed">
                    Every donation includes a free mini-checkup of your vitals (BP, Pulse, Hb) and professional lab screening for blood safety.
                </p>
            </div>
        </div>

    </div>

    <!-- Benefits Section -->
    <div class="bg-gray-900 rounded-[3.5rem] p-10 md:p-20 text-white relative overflow-hidden animate-entrance" style="animation-delay: 0.8s;">
        <!-- Deco -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-red-600/10 rounded-full blur-[120px]"></div>
        
        <div class="flex flex-col lg:flex-row items-center gap-16 relative z-10">
            <div class="lg:w-3/5">
                <h2 class="text-4xl md:text-5xl font-black mb-8 leading-tight">Why Your Donation <span class="text-red-500">Actually</span> Matters</h2>
                <p class="text-gray-400 font-medium mb-10 text-lg leading-relaxed">
                    Every 2 seconds, someone in the country needs blood. It could be for a critical surgery, an accident victim, or a mother during childbirth. 
                    Your single donation of 450ml can save up to <span class="text-white font-black underline decoration-red-600 underline-offset-4">3 lives.</span>
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-center gap-3 bg-white/5 p-4 rounded-2xl border border-white/10">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span class="text-sm font-bold">Resets Iron Stores</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white/5 p-4 rounded-2xl border border-white/10">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span class="text-sm font-bold">Renews Red Cells</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white/5 p-4 rounded-2xl border border-white/10">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span class="text-sm font-bold">Free Blood Screening</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white/5 p-4 rounded-2xl border border-white/10">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span class="text-sm font-bold">Psychological Boost</span>
                    </div>
                </div>
            </div>
            <div class="lg:w-2/5 flex justify-center">
                <div class="relative group">
                    <div class="absolute -inset-4 bg-red-600 rounded-[3rem] opacity-20 blur-xl group-hover:opacity-40 transition duration-500"></div>
                    <div class="relative bg-white/5 backdrop-blur-3xl border border-white/10 p-10 rounded-[3rem] text-center shadow-2xl">
                        <i class="fas fa-quote-left text-4xl text-red-600 mb-6 opacity-50"></i>
                        <p class="text-xl font-medium italic mb-8 leading-relaxed">
                            "Giving blood is the most precious gift that anyone can give — the gift of life."
                        </p>
                        <div class="flex items-center justify-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-red-500 to-red-800 shadow-lg"></div>
                            <div class="text-left">
                                <div class="font-black text-sm uppercase tracking-widest">WHO Guidance</div>
                                <div class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">World Health Organization</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php require_once 'views/layout/footer.php'; ?>
