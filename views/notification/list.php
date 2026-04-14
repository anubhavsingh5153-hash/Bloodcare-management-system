<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-[35vh] flex items-center pt-24 pb-12 relative overflow-hidden">
    <div class="container mx-auto px-4 relative z-10 text-center">
        <div class="inline-flex items-center gap-3 px-4 py-2 bg-red-50 text-red-600 rounded-full mb-8 animate-entrance">
            <i class="fas fa-signal-stream text-[10px]"></i>
            <span class="text-[10px] font-black uppercase tracking-[0.2em]">Live Communication Hub</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-black text-gray-900 leading-tight animate-entrance">
            Your <span class="text-red-600">Updates</span>
        </h1>
        <p class="text-gray-500 font-medium mt-3 max-w-xl mx-auto animate-entrance" style="animation-delay: 0.1s;">
            Transactional logs and critical system alerts summarized.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 pb-24 -mt-10 relative z-20 max-w-4xl">
    
    <!-- Actions Bar -->
    <div class="flex items-center justify-between mb-8 animate-entrance" style="animation-delay: 0.2s;">
        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
            Showing <?php echo count($notifications); ?> logs
        </span>
        <?php if($unreadCount > 0): ?>
        <a href="?action=mark_all_notifs_read" 
           class="flex items-center gap-2 px-6 py-3 bg-white text-red-600 border border-red-50 rounded-2xl shadow-sm font-black text-[10px] uppercase tracking-widest hover:bg-red-50 transition">
            <i class="fas fa-check-double text-[8px]"></i> Purge Unread
        </a>
        <?php endif; ?>
    </div>

    <!-- Notification Container -->
    <div class="bg-white/70 backdrop-blur-xl rounded-[3rem] shadow-premium border border-white overflow-hidden animate-entrance" style="animation-delay: 0.3s;">
        <?php if(count($notifications) > 0): ?>
            <div class="divide-y divide-gray-50/50">
                <?php foreach($notifications as $n): ?>
                    <div class="group p-8 flex gap-6 hover:bg-white transition relative overflow-hidden <?php echo !$n['is_read'] ? 'bg-red-50/20' : ''; ?>">
                        
                        <!-- Unread Indicator -->
                        <?php if(!$n['is_read']): ?>
                        <div class="absolute left-0 inset-y-0 w-1 bg-red-600"></div>
                        <?php endif; ?>

                        <!-- Icon Logic -->
                        <div class="flex-shrink-0">
                            <?php 
                            $icon = 'fa-info-circle'; $bg = 'bg-blue-600'; $lightBg = 'bg-blue-50';
                            if($n['type'] === 'success') { $icon = 'fa-check-circle'; $bg = 'bg-green-600'; $lightBg = 'bg-green-50'; }
                            if($n['type'] === 'request') { $icon = 'fa-burn'; $bg = 'bg-red-600'; $lightBg = 'bg-red-50'; }
                            if($n['type'] === 'error')   { $icon = 'fa-exclamation-circle'; $bg = 'bg-gray-900'; $lightBg = 'bg-gray-100'; }
                            ?>
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white <?php echo $bg; ?> shadow-lg shadow-gray-100 group-hover:scale-110 transition">
                                <i class="fas <?php echo $icon; ?> text-xl"></i>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="flex-1">
                            <div class="flex items-start justify-between gap-4 mb-2">
                                <h4 class="text-lg font-black text-gray-900 tracking-tight group-hover:text-red-600 transition">
                                    <?php echo htmlspecialchars($n['title']); ?>
                                </h4>
                                <span class="text-[9px] font-black text-gray-300 uppercase tracking-widest bg-gray-50 px-3 py-1.5 rounded-lg">
                                    <?php echo date('H:i', strtotime($n['created_at'])); ?>
                                </span>
                            </div>
                            <p class="text-sm font-medium text-gray-500 leading-relaxed mb-4">
                                <?php echo htmlspecialchars($n['message']); ?>
                            </p>
                            
                            <div class="flex items-center gap-4">
                                <?php if(!$n['is_read']): ?>
                                    <a href="?action=mark_notif_read&id=<?php echo $n['id']; ?>&redirect=<?php echo urlencode('?action=notifications'); ?>" 
                                       class="text-[9px] font-black uppercase tracking-[0.2em] text-red-600 hover:underline">
                                        Acknowledge
                                    </a>
                                <?php endif; ?>
                                <span class="text-[9px] font-black uppercase tracking-[0.2em] text-gray-300">
                                    <?php echo date('d M Y', strtotime($n['created_at'])); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- Empty Hub -->
            <div class="p-20 text-center">
                <div class="w-24 h-24 bg-gray-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-8 shadow-sm">
                    <i class="fas fa-bell-slash text-3xl text-gray-200"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-4">System Quiescent</h3>
                <p class="text-gray-500 font-medium max-w-sm mx-auto leading-relaxed">No new transmission protocols detected. All status indicators are nominal.</p>
                <a href="?action=home" class="inline-flex mt-10 bg-gray-900 text-white font-black px-10 py-5 rounded-2xl shadow-xl transition transform hover:-translate-y-1 btn-glow text-xs uppercase tracking-widest">
                    Return to Dashboard
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Interface Legend -->
    <div class="mt-12 flex items-center gap-10 justify-center">
        <div class="flex items-center gap-3 text-[9px] font-black text-gray-400 uppercase tracking-widest">
            <span class="w-2 h-2 rounded-full bg-red-600"></span> Protocol Unseen
        </div>
        <div class="flex items-center gap-3 text-[9px] font-black text-gray-400 uppercase tracking-widest">
            <span class="w-2 h-2 rounded-full bg-gray-200"></span> Log Archived
        </div>
    </div>
</div>


<?php require_once 'views/layout/footer.php'; ?>
