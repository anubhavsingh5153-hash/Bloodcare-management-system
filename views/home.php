<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<!-- Hero Section with Mesh Gradient -->
<div class="bg-mesh min-h-[85vh] flex items-center pt-10 pb-20 relative overflow-hidden">
    <div class="container mx-auto px-4 flex flex-col lg:flex-row items-center relative z-10">
        <div class="lg:w-1/2 mb-16 lg:mb-0 text-center lg:text-left">
            <div class="inline-flex items-center gap-2 bg-red-50 text-red-600 px-4 py-2 rounded-full text-xs font-black uppercase tracking-widest mb-6 animate-entrance">
                <i class="fas fa-certificate animate-spin-slow"></i> Trusted by 10,000+ Donors
            </div>
            <h1 class="text-5xl md:text-7xl font-black text-gray-900 mb-6 leading-[1.1] animate-entrance">
                Donate Blood, <br><span class="text-red-600">Save a Life.</span>
            </h1>
            <p class="text-xl mb-10 text-gray-500 font-medium leading-relaxed max-w-xl mx-auto lg:mx-0 animate-entrance" style="animation-delay: 0.1s;">
                Every drop counts. Join our elite network of life-savers and make an impact that lasts forever.
            </p>
            <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4 animate-entrance" style="animation-delay: 0.2s;">
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <a href="?action=register" class="bg-red-600 text-white font-black py-4 px-10 rounded-2xl shadow-xl shadow-red-200 hover:bg-red-700 transition transform hover:-translate-y-1 btn-glow">
                        Become a Donor
                    </a>
                    <a href="?action=find_donors" class="bg-white border-2 border-gray-100 text-gray-700 font-bold py-4 px-10 rounded-2xl hover:bg-gray-50 transition">
                        Find a Donor
                    </a>
                <?php else: ?>
                    <a href="?action=add_request" class="bg-red-600 text-white font-black py-4 px-10 rounded-2xl shadow-xl shadow-red-200 hover:bg-red-700 transition transform hover:-translate-y-1 btn-glow">
                        Request Blood Now
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="lg:w-1/2 flex justify-center relative animate-entrance" style="animation-delay: 0.3s;">
            <!-- Floating Aesthetic Shape -->
            <div class="relative">
                <div class="absolute -inset-4 bg-red-100 rounded-full opacity-30 blur-3xl animate-pulse"></div>
                <div class="w-80 h-80 md:w-[28rem] md:h-[28rem] rounded-[3rem] border-8 border-white flex items-center justify-center bg-gradient-to-br from-red-500 to-red-800 overflow-hidden shadow-premium transition-transform hover:scale-[1.02] duration-700">
                    <i class="fas fa-tint text-[12rem] text-white opacity-90 drop-shadow-2xl animate-pulse" style="animation-duration: 3s;"></i>
                    <div class="absolute bottom-10 left-0 right-0 text-center">
                        <div class="text-white/50 text-xs font-black uppercase tracking-widest">Lives Saved Daily</div>
                        <div class="text-white text-4xl font-black">240+</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Banner -->
<div class="container mx-auto px-4 -mt-12 relative z-20">
    <div class="bg-white rounded-3xl shadow-premium border border-gray-100 grid grid-cols-2 md:grid-cols-4 divide-x divide-gray-100 p-8">
        <div class="text-center p-4">
            <div class="text-3xl font-black text-gray-900">25k+</div>
            <div class="text-xs text-gray-400 font-bold uppercase tracking-wider mt-1">Donors</div>
        </div>
        <div class="text-center p-4">
            <div class="text-3xl font-black text-gray-900">12k+</div>
            <div class="text-xs text-gray-400 font-bold uppercase tracking-wider mt-1">Requests</div>
        </div>
        <div class="text-center p-4">
            <div class="text-3xl font-black text-green-600">99%</div>
            <div class="text-xs text-gray-400 font-bold uppercase tracking-wider mt-1">Matching</div>
        </div>
        <div class="text-center p-4">
            <div class="text-3xl font-black text-red-600">24h</div>
            <div class="text-xs text-gray-400 font-bold uppercase tracking-wider mt-1">Support</div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="py-32 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-20">
            <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">Precision Life Recovery</h2>
            <div class="w-20 h-1.5 bg-red-600 mx-auto rounded-full"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="bg-white p-10 rounded-[2.5rem] border border-gray-100 shadow-premium-hover transition text-center group">
                <div class="w-20 h-20 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center mx-auto mb-8 transform group-hover:rotate-6 transition">
                    <i class="fas fa-bolt text-3xl"></i>
                </div>
                <h3 class="text-2xl font-black mb-4 text-gray-900">Instant Matching</h3>
                <p class="text-gray-500 font-medium leading-relaxed">Our smart algorithm connects you with compatible donors within your immediate vicinity in real-time.</p>
            </div>
            
            <div class="bg-white p-10 rounded-[2.5rem] border border-gray-100 shadow-premium-hover transition text-center group">
                <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-8 transform group-hover:rotate-6 transition">
                    <i class="fas fa-shield-heart text-3xl"></i>
                </div>
                <h3 class="text-2xl font-black mb-4 text-gray-900">Strict Safety</h3>
                <p class="text-gray-500 font-medium leading-relaxed">Every donor is pre-verified. We track eligibility intervals to ensure the highest safety standards for recipients.</p>
            </div>
            
            <div class="bg-white p-10 rounded-[2.5rem] border border-gray-100 shadow-premium-hover transition text-center group">
                <div class="w-20 h-20 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-8 transform group-hover:rotate-6 transition">
                    <i class="fas fa-bell text-3xl"></i>
                </div>
                <h3 class="text-2xl font-black mb-4 text-gray-900">Live Notifications</h3>
                <p class="text-gray-500 font-medium leading-relaxed">Stay updated with push alerts for the status of your requests. Communication between users is seamless and fast.</p>
            </div>
        </div>
    </div>
</div>

<!-- Awareness CTA Section -->
<div class="py-20 bg-gray-50 overflow-hidden relative">
    <div class="container mx-auto px-4 relative z-10">
        <div class="bg-gradient-to-r from-gray-900 to-black rounded-[3rem] p-8 md:p-20 flex flex-col lg:flex-row items-center justify-between gap-12 shadow-2xl relative overflow-hidden">
            <!-- Decorative circle -->
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-red-600/10 rounded-full blur-3xl"></div>
            
            <div class="lg:w-3/5 relative z-10">
                <h2 class="text-4xl md:text-6xl font-black text-white mb-6 leading-[1.1]">Ready to Save a Life? <br><span class="text-red-500">Get Informed First.</span></h2>
                <p class="text-gray-400 text-lg mb-10 max-w-xl font-medium">
                    Knowing what to eat and how to prepare can make your donation experience seamless and safe. 
                    Explore our professional health guide for donors and recipients.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="?action=awareness" class="inline-block bg-white text-gray-900 font-black py-4 px-10 rounded-2xl shadow-xl hover:bg-gray-100 transition transform hover:-translate-y-1">
                        Read Health Guide
                    </a>
                    <a href="?action=find_donors" class="inline-block bg-red-600/10 border border-red-600/20 text-red-500 font-black py-4 px-10 rounded-2xl hover:bg-red-600/20 transition">
                        Quick Finder
                    </a>
                </div>
            </div>
            <div class="lg:w-2/5 flex justify-center relative">
                <div class="absolute inset-0 bg-red-600 opacity-20 blur-[100px] animate-pulse"></div>
                <div class="relative z-10 w-full max-w-sm rounded-[3rem] overflow-hidden shadow-2xl border-4 border-white/10 group transition-transform hover:scale-105 duration-700">
                    <img src="awareness_banner_premium_ui_1776107661393.png" class="w-full h-full object-cover" alt="Health Awareness">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6">
                        <div class="text-[10px] font-black text-red-500 uppercase tracking-widest mb-1">Clinical Excellence</div>
                        <div class="text-white font-bold text-sm">Verified Health Guidance</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php require_once 'views/layout/footer.php'; ?>

