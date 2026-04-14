<?php $action = $action ?? 'home'; ?>
<header class="sticky top-0 z-[100] px-4 py-4 pointer-events-none">
    <nav class="container mx-auto glass rounded-2xl shadow-premium pointer-events-auto">
        <div class="px-6">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center gap-8">
                    <a href="?action=home" class="text-red-600 font-extrabold text-2xl flex items-center gap-2 group transition">
                        <div class="bg-red-50 p-2 rounded-lg group-hover:bg-red-100 transition shadow-sm">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <span class="font-outfit text-charcoal tracking-tight">BloodCare</span>
                    </a>
                    
                    <div class="hidden lg:flex items-center gap-1">
                        <!-- Blood Availability is always visible -->
                        <a href="?action=blood_availability" class="px-4 py-2 hover:bg-gray-50 rounded-xl transition text-sm flex items-center gap-2 font-bold text-gray-700">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            </span>
                            Live Stock
                        </a>
                        <a href="?action=awareness" class="px-4 py-2 hover:bg-gray-50 rounded-xl transition text-sm flex items-center gap-2 font-bold text-gray-700 <?php echo $action == 'awareness' ? 'bg-red-50 text-red-600' : ''; ?>">
                            <i class="fas fa-info-circle <?php echo $action == 'awareness' ? 'text-red-600' : 'text-blue-500 opacity-70'; ?>"></i> Health Tips
                        </a>
                        <a href="?action=hospitals" class="px-4 py-2 hover:bg-gray-50 rounded-xl transition text-sm flex items-center gap-2 font-bold text-gray-700 <?php echo $action == 'hospitals' ? 'bg-red-50 text-red-600' : ''; ?>">
                            <i class="fas fa-hospital <?php echo $action == 'hospitals' ? 'text-red-600' : 'text-gray-400 opacity-70'; ?>"></i> Hospitals
                        </a>
                    </div>
                </div>

                <div class="hidden md:flex items-center space-x-2">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php 
                            require_once 'models/Notification.php';
                            $notifModel = new Notification();
                            $unreadCount = $notifModel->getUnreadCount($_SESSION['user_id']);
                        ?>
                        <div class="relative mr-4">
                            <a href="?action=notifications" class="text-gray-600 hover:text-red-500 transition p-2 flex items-center">
                                <i class="fas fa-bell text-xl"></i>
                                <?php if($unreadCount > 0): ?>
                                    <span class="absolute top-1 right-1 bg-red-600 text-white text-[10px] font-black px-1 py-0.5 rounded-full border-2 border-white">
                                        <?php echo $unreadCount; ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        </div>

                        <div class="hidden lg:flex items-center gap-3 bg-gray-50/50 p-1.5 rounded-xl border border-gray-100 mr-2">
                            <div class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center font-black text-xs">
                                <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                            </div>
                            
                            <?php if($_SESSION['user_role'] === 'admin'): ?>
                                <a href="?action=admin_hospitals" class="text-gray-700 hover:text-red-600 font-bold text-[10px] uppercase tracking-widest px-3 py-2 transition <?php echo $action == 'admin_hospitals' ? 'text-red-600' : ''; ?>">Mng Hosp</a>
                                <a href="?action=dashboard" class="text-gray-700 hover:text-red-600 font-bold text-[10px] uppercase tracking-widest px-3 py-2 transition <?php echo $action == 'dashboard' ? 'text-red-600' : ''; ?>">Dash</a>
                            <?php endif; ?>

                            <a href="?action=requests" class="text-gray-700 hover:text-red-600 font-bold text-[10px] uppercase tracking-widest px-3 py-2 transition <?php echo $action == 'requests' ? 'text-red-600' : ''; ?>"><?php echo $_SESSION['user_role'] === 'admin' ? 'Req' : 'My Requests'; ?></a>
                            <a href="?action=find_donors" class="bg-gray-900 text-white hover:bg-black font-bold text-[10px] uppercase tracking-widest px-4 py-2 rounded-xl shadow-lg transition flex items-center gap-2">
                                <i class="fas fa-search text-[10px]"></i> Finder
                            </a>
                        </div>
                        
                        <a href="?action=logout" class="hidden lg:flex text-red-600 hover:bg-red-50 p-2.5 rounded-xl transition" title="Logout">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    <?php else: ?>
                        <div class="hidden lg:flex items-center space-x-2">
                            <a href="?action=login" class="text-gray-700 font-bold px-5 py-2 hover:text-red-600 transition">Login</a>
                            <a href="?action=register" class="bg-red-600 text-white px-6 py-2.5 rounded-xl shadow-lg shadow-red-200 hover:bg-red-700 transition font-bold text-sm">Join</a>
                        </div>
                    <?php endif; ?>

                    <!-- Mobile Toggle -->
                    <button onclick="toggleMobileMenu()" class="lg:hidden w-10 h-10 flex items-center justify-center bg-gray-50 rounded-xl text-gray-900 border border-gray-100">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Mobile Menu Drawer -->
<div id="mobile-overlay" onclick="toggleMobileMenu()" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-[110] hidden opacity-0 transition-opacity duration-300"></div>
<div id="mobile-menu" class="fixed top-0 right-0 w-[80%] max-w-sm h-full bg-white z-[120] shadow-2xl hidden translate-x-full transition-transform duration-300 pointer-events-auto">
    <div class="p-8 flex flex-col h-full">
        <div class="flex items-center justify-between mb-12">
            <span class="font-outfit font-black text-2xl text-charcoal">Menu</span>
            <button onclick="toggleMobileMenu()" class="w-10 h-10 flex items-center justify-center bg-red-50 text-red-600 rounded-xl">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="space-y-4 flex-grow overflow-y-auto pr-2">
            <a href="?action=home" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-gray-50 transition font-bold text-gray-700">
                <i class="fas fa-home text-blue-500 w-5"></i> Home
            </a>
            <a href="?action=blood_availability" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-gray-50 transition font-bold text-gray-700">
                <i class="fas fa-tint text-red-500 w-5"></i> Live Stock
            </a>
            <a href="?action=find_donors" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-gray-50 transition font-bold text-gray-700">
                <i class="fas fa-search text-purple-500 w-5"></i> Donor Finder
            </a>
            <a href="?action=awareness" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-gray-50 transition font-bold text-gray-700">
                <i class="fas fa-info-circle text-green-500 w-5"></i> Health Tips
            </a>
            <a href="?action=hospitals" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-gray-50 transition font-bold text-gray-700">
                <i class="fas fa-hospital text-orange-500 w-5"></i> Hospitals
            </a>
            
            <hr class="border-gray-100 my-4">

            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="p-4 bg-gray-50 rounded-2xl mb-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center font-black">
                            <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                        </div>
                        <div>
                            <div class="font-black text-sm"><?php echo $_SESSION['user_name']; ?></div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest"><?php echo $_SESSION['user_role']; ?></div>
                        </div>
                    </div>
                    <?php if($_SESSION['user_role'] === 'admin'): ?>
                        <a href="?action=dashboard" class="block py-2 text-sm font-bold text-gray-700">Admin Dashboard</a>
                        <a href="?action=admin_hospitals" class="block py-2 text-sm font-bold text-gray-700">Manage Hospitals</a>
                    <?php endif; ?>
                    <a href="?action=requests" class="block py-2 text-sm font-bold text-gray-700">Blood Requests</a>
                </div>
                <a href="?action=logout" class="flex items-center gap-4 p-4 rounded-2xl bg-red-50 text-red-600 transition font-bold">
                    <i class="fas fa-sign-out-alt w-5"></i> Logout
                </a>
            <?php else: ?>
                <a href="?action=login" class="flex items-center gap-4 p-4 rounded-2xl bg-gray-900 text-white transition font-bold">
                    <i class="fas fa-sign-in-alt w-5"></i> Login
                </a>
                <a href="?action=register" class="flex items-center gap-4 p-4 rounded-2xl bg-red-600 text-white transition font-bold">
                    <i class="fas fa-user-plus w-5"></i> Join Network
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

