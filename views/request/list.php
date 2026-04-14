<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-[30vh] flex items-center pt-24 pb-12 relative overflow-hidden">
    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-wrap justify-between items-end gap-6 animate-entrance">
            <div>
                <span class="inline-block py-2 px-4 bg-red-50 text-red-600 text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-4">
                    <i class="fas fa-hand-holding-heart mr-2"></i> Operational Intelligence
                </span>
                <h1 class="text-4xl md:text-5xl font-black text-gray-900 leading-tight">
                    Blood <span class="text-red-600">Requests</span>
                </h1>
                <p class="text-gray-500 font-medium mt-2">Manage and monitor life-saving transmissions.</p>
            </div>
            <?php if($_SESSION['user_role'] === 'user'): ?>
            <a href="?action=add_request"
               class="bg-gray-900 text-white font-black py-4 px-8 rounded-2xl shadow-xl hover:bg-black transition transform hover:-translate-y-1 flex items-center gap-3 btn-glow">
                <i class="fas fa-plus-circle text-sm text-red-500"></i> Submit Request
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 pb-20">

    <!-- Stock error -->
    <?php if(isset($_GET['error']) && $_GET['error'] == 'not_enough_stock'): ?>
    <div class="flex items-center gap-4 bg-red-50 border border-red-100 text-red-600 px-6 py-5 rounded-[2rem] mb-8 animate-entrance shadow-sm">
        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center flex-shrink-0 text-red-500 animate-pulse">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div>
            <div class="font-black text-xs uppercase tracking-widest mb-1">Stock Depletion</div>
            <p class="text-sm font-bold opacity-80">Cannot approve request: Insufficient units available in the live blood bank.</p>
        </div>
    </div>
    <?php endif; ?>

    <!-- Emergency count alert bar -->
    <?php if(isset($pendingEmergencies) && $pendingEmergencies > 0): ?>
    <div class="bg-gray-900 rounded-[2rem] p-6 pr-10 border border-white/5 shadow-2xl overflow-hidden relative mb-10 animate-entrance">
        <!-- Pulse effect -->
        <div class="absolute inset-y-0 left-0 w-2 bg-red-600 animate-pulse"></div>
        <div class="flex flex-col md:flex-row items-center gap-6 relative z-10">
            <div class="w-16 h-16 bg-red-600/10 rounded-2xl flex items-center justify-center text-red-500 shadow-lg border border-red-600/20">
                <i class="fas fa-ambulance animate-bounce text-2xl"></i>
            </div>
            <div class="flex-1 text-center md:text-left">
                <h3 class="text-white font-black text-xl mb-1 flex items-center justify-center md:justify-start gap-3">
                    Critical Alert: <?php echo $pendingEmergencies; ?> Urgent Case<?php echo $pendingEmergencies > 1 ? 's' : ''; ?>
                </h3>
                <p class="text-gray-400 text-sm font-medium">Prioritize these High-Emergency requests immediately to save lives.</p>
            </div>
            <div class="flex items-center gap-6">
                 <div class="flex -space-x-3">
                    <?php for($i=0; $i<min(3, $pendingEmergencies); $i++): ?>
                        <div class="w-10 h-10 rounded-full border-4 border-gray-900 bg-red-800 flex items-center justify-center text-[10px] font-black text-white">EMG</div>
                    <?php endfor; ?>
                 </div>
            </div>
        </div>
    </div>
    <?php endif; ?>


    <!-- Table section -->
    <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 overflow-hidden animate-entrance" style="animation-delay: 0.1s;">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50">
                        <?php if($_SESSION['user_role'] === 'admin'): ?>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Requester</th>
                        <?php endif; ?>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Patient Details</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Resource</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Medical Center</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Execution Status</th>
                        <?php if($_SESSION['user_role'] === 'admin'): ?>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-right">Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                <?php if(count($requests) > 0): ?>
                    <?php foreach($requests as $req): ?>
                    <?php $isEmg = !empty($req['is_emergency']) && $req['is_emergency'] == 1; ?>
                    <tr class="<?php echo $isEmg ? 'bg-red-50/20' : 'hover:bg-gray-50/50'; ?> transition group">

                        <?php if($_SESSION['user_role'] === 'admin'): ?>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-xs font-black text-gray-500">
                                    <?php echo strtoupper(substr($req['requester_name'],0,1)); ?>
                                </div>
                                <span class="font-bold text-gray-800 text-sm"><?php echo htmlspecialchars($req['requester_name'] ?? '—'); ?></span>
                            </div>
                        </td>
                        <?php endif; ?>

                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div>
                                    <div class="font-black text-gray-900 text-sm"><?php echo htmlspecialchars($req['patient_name']); ?></div>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest"><?php echo htmlspecialchars(date('d M, h:i A', strtotime($req['request_date']))); ?></span>
                                        <?php if($isEmg): ?>
                                            <span class="px-2 py-0.5 bg-red-600 text-white text-[9px] font-black rounded uppercase tracking-widest animate-pulse">Urgent</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-red-600 flex items-center justify-center text-white font-black text-sm shadow-lg shadow-red-100">
                                    <?php echo htmlspecialchars($req['blood_group']); ?>
                                </div>
                                <div class="text-xs font-black text-gray-500 uppercase tracking-widest">
                                    <?php echo htmlspecialchars($req['units_needed']); ?> unit<?php echo $req['units_needed']>1?'s':'';?>
                                </div>
                            </div>
                        </td>

                        <td class="px-8 py-6">
                            <?php
                            $hosp = !empty($req['hospital_name']) ? $req['hospital_name'] : '';
                            $phone = !empty($req['contact_phone']) ? $req['contact_phone'] : '';
                            ?>
                            <div class="text-sm font-bold text-gray-700"><?php echo htmlspecialchars($hosp ?: 'Unspecified'); ?></div>
                            <?php if($phone): ?>
                            <a href="tel:<?php echo htmlspecialchars($phone); ?>" class="text-[10px] font-black text-red-500 hover:text-red-700 uppercase tracking-widest mt-1 inline-block">
                                <i class="fas fa-phone mr-1"></i> <?php echo htmlspecialchars($phone); ?>
                            </a>
                            <?php endif; ?>
                        </td>

                        <td class="px-8 py-6">
                            <?php
                            $statusLabel = $req['status'];
                            $statusColor = 'text-yellow-600 bg-yellow-50';
                            if($statusLabel === 'Approved') $statusColor = 'text-green-600 bg-green-50';
                            if($statusLabel === 'Rejected') $statusColor = 'text-red-600 bg-red-50';
                            ?>
                            <span class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest <?php echo $statusColor; ?>">
                                <?php echo htmlspecialchars($statusLabel); ?>
                            </span>
                        </td>

                        <?php if($_SESSION['user_role'] === 'admin'): ?>
                        <td class="px-8 py-6 text-right">
                            <?php if($req['status'] === 'Pending'): ?>
                            <div class="flex justify-end gap-2">
                                <a href="?action=view_matches&id=<?php echo $req['id']; ?>"
                                   class="w-8 h-8 bg-purple-50 text-purple-600 hover:bg-purple-600 hover:text-white rounded-lg flex items-center justify-center transition shadow-sm"
                                   title="Smart Match">
                                    <i class="fas fa-magic text-xs"></i>
                                </a>
                                <form action="?action=update_request" method="POST" class="inline">
                                    <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                    <input type="hidden" name="status" value="Approved">
                                    <button type="submit" class="w-8 h-8 bg-green-50 text-green-600 hover:bg-green-600 hover:text-white rounded-lg flex items-center justify-center transition shadow-sm">
                                        <i class="fas fa-check text-xs"></i>
                                    </button>
                                </form>
                                <form action="?action=update_request" method="POST" class="inline">
                                    <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                    <input type="hidden" name="status" value="Rejected">
                                    <button type="submit" class="w-8 h-8 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-lg flex items-center justify-center transition shadow-sm">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </form>
                            </div>
                            <?php else: ?>
                            <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest italic">Archived</span>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-8 py-20 text-center">
                            <i class="fas fa-inbox text-5xl text-gray-100 mb-4 block"></i>
                            <span class="text-sm font-bold text-gray-400">No requests found in the database.</span>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>

<?php require_once 'views/layout/footer.php'; ?>
