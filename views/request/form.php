<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-[35vh] flex items-center pt-24 pb-12 relative overflow-hidden">
    <div class="container mx-auto px-4 relative z-10 text-center">
        <span class="inline-block py-2 px-4 bg-red-50 text-red-600 text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-4 animate-entrance">
            <i class="fas fa-hand-holding-heart mr-2"></i> Survival Protocol
        </span>
        <h1 class="text-4xl md:text-5xl font-black text-gray-900 leading-tight animate-entrance">
            Request <span class="text-red-600">Blood</span>
        </h1>
        <p class="text-gray-500 font-medium mt-3 max-w-xl mx-auto animate-entrance" style="animation-delay: 0.1s;">Coordinate life-saving resources through our emergency response portal.</p>
    </div>
</div>

<div class="container mx-auto px-4 pb-24 -mt-10 relative z-20">
    <div class="max-w-3xl mx-auto bg-white rounded-[3rem] shadow-premium border border-gray-100 overflow-hidden animate-entrance" style="animation-delay: 0.2s;">
        
        <!-- Status Header -->
        <div id="emergency-banner" class="hidden bg-gray-900 p-8 items-center gap-6 border-b border-white/5 relative overflow-hidden">
            <div class="absolute inset-y-0 left-0 w-2 bg-red-600 animate-pulse"></div>
            <div class="w-16 h-16 bg-red-600/10 rounded-2xl flex items-center justify-center text-red-500 shadow-lg border border-red-600/20">
                <i class="fas fa-siren-on animate-bounce text-2xl"></i>
            </div>
            <div class="flex-1">
                <h3 class="text-white font-black text-xl mb-1 flex items-center gap-3 uppercase tracking-tighter">
                    Emergency Mode Activated
                </h3>
                <p class="text-gray-400 text-sm font-medium">This request is now flagged for prioritized dispatch and admin notification.</p>
            </div>
        </div>

        <div class="p-10 md:p-16">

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

            <form action="?action=add_request" method="POST" class="space-y-10" id="request-form">

                <!-- Emergency Toggle Card -->
                <div id="emergency-toggle-card" onclick="toggleEmergency()" 
                     class="flex items-center gap-6 p-6 rounded-[2rem] border-2 border-gray-50 bg-gray-50/30 cursor-pointer transition-all hover:border-red-100">
                    <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center text-red-500 flex-shrink-0 group-hover:rotate-12 transition">
                        <i class="fas fa-ambulance"></i>
                    </div>
                    <div class="flex-1">
                        <div class="font-black text-gray-900 text-sm uppercase tracking-widest">Urgency Toggle</div>
                        <div class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Enable for life-critical cases only</div>
                    </div>
                    <div class="relative w-14 h-8 bg-gray-200 rounded-full p-1 transition-colors duration-300" id="toggle-track">
                        <div class="w-6 h-6 bg-white rounded-full shadow-sm transform transition-transform duration-300" id="toggle-knob"></div>
                    </div>
                    <input type="checkbox" name="is_emergency" id="is_emergency" class="hidden">
                </div>

                <!-- Section: Patient Specifics -->
                <div>
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] mb-8 flex items-center gap-3">
                        <span class="w-2 h-2 bg-red-600 rounded-full"></span>
                        Recipient Intelligence
                    </h3>
                    <div class="space-y-8">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Patient Name</label>
                            <input type="text" name="patient_name" required placeholder="Enter full name"
                                   class="form-input-premium w-full p-4 font-bold text-gray-700">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Compatibility Group</label>
                                <div class="relative">
                                    <select name="blood_group" required class="form-input-premium w-full p-4 appearance-none font-bold text-gray-700 pr-10">
                                        <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g): ?>
                                        <option value="<?php echo $g; ?>"><?php echo $g; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Operational Units</label>
                                <input type="number" name="units_needed" required min="1" max="20"
                                       placeholder="e.g. 2" class="form-input-premium w-full p-4 font-bold text-gray-700">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: Operational Intel (Locked by Emergency) -->
                <div id="extra-fields" class="hidden grid-cols-1 md:grid-cols-2 gap-8 opacity-0 transition-opacity duration-500">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Hospital Complex</label>
                        <div class="relative group">
                            <input type="text" name="hospital_name" list="hospital-options" placeholder="Full medical center name"
                                   class="form-input-premium w-full p-4 pl-12 font-bold text-gray-700">
                            <i class="fas fa-hospital absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-red-500 transition"></i>
                            <datalist id="hospital-options">
                                <?php foreach($hospitals as $h): ?>
                                    <option value="<?php echo htmlspecialchars($h['name']); ?>">
                                        <?php echo htmlspecialchars($h['city']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Dispatch Phone</label>
                        <div class="relative group">
                            <input type="text" name="contact_phone" placeholder="+91 XXXX-XXXXXX"
                                   class="form-input-premium w-full p-4 pl-12 font-bold text-gray-700">
                            <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-red-500 transition"></i>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="pt-8 border-t border-gray-50 flex flex-col sm:flex-row justify-end gap-4">
                    <a href="?action=requests" class="order-2 sm:order-1 flex-1 sm:flex-none text-center bg-white border-2 border-gray-100 text-gray-400 font-black py-4 px-8 rounded-2xl hover:bg-gray-50 transition uppercase tracking-widest text-xs">
                        Cease Request
                    </a>
                    <button type="submit" id="submit-btn" class="order-1 sm:order-2 flex-1 sm:flex-none bg-gray-900 text-white font-black py-4 px-10 rounded-2xl shadow-xl hover:bg-black transition transform hover:-translate-y-1 btn-glow flex items-center justify-center gap-3">
                         <span id="btn-label">Dispatch Request</span> <i class="fas fa-paper-plane text-xs text-red-500"></i>
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Info tip -->
    <div class="mt-10 max-w-3xl mx-auto bg-blue-50/50 backdrop-blur-xl border border-blue-50 p-6 rounded-[2.5rem] flex items-center gap-6 animate-entrance" style="animation-delay: 0.3s;">
        <div class="w-12 h-12 bg-white rounded-2xl shadow-sm flex items-center justify-center text-blue-500 flex-shrink-0 font-black">
            <i class="fas fa-lightbulb"></i>
        </div>
        <p class="text-[11px] font-black text-blue-900/60 uppercase tracking-widest leading-relaxed">
            Interim solution available: You may <a href="?action=find_donors" class="text-blue-600 underline decoration-blue-200 underline-offset-4 hover:decoration-blue-600 transition">query compatible donors</a> directly while the system processes your formal request.
        </p>
    </div>
</div>

<script>
var isEmergency = false;

function toggleEmergency() {
    isEmergency = !isEmergency;

    var card     = document.getElementById('emergency-toggle-card');
    var track    = document.getElementById('toggle-track');
    var knob     = document.getElementById('toggle-knob');
    var checkbox = document.getElementById('is_emergency');
    var banner   = document.getElementById('emergency-banner');
    var extras   = document.getElementById('extra-fields');
    var btn      = document.getElementById('submit-btn');
    var btnLabel = document.getElementById('btn-label');

    checkbox.checked = isEmergency;

    // UI Updates
    if(isEmergency) {
        card.classList.remove('border-gray-50', 'bg-gray-50/30');
        card.classList.add('border-red-600', 'bg-red-50/10');
        track.classList.replace('bg-gray-200', 'bg-red-600');
        knob.classList.add('translate-x-6');
        banner.classList.remove('hidden');
        banner.classList.add('flex');
        extras.classList.remove('hidden');
        extras.classList.add('grid');
        setTimeout(() => extras.classList.replace('opacity-0', 'opacity-100'), 50);
        btn.classList.add('animate-pulse', 'bg-red-800');
        btnLabel.innerText = 'DISPATCH EMERGENCY';
    } else {
        card.classList.add('border-gray-50', 'bg-gray-50/30');
        card.classList.remove('border-red-600', 'bg-red-50/10');
        track.classList.replace('bg-red-600', 'bg-gray-200');
        knob.classList.remove('translate-x-6');
        banner.classList.add('hidden');
        banner.classList.remove('flex');
        extras.classList.add('hidden');
        extras.classList.remove('grid', 'opacity-100');
        extras.classList.add('opacity-0');
        btn.classList.remove('animate-pulse', 'bg-red-800');
        btnLabel.innerText = 'Dispatch Request';
    }
}
</script>

<?php require_once 'views/layout/footer.php'; ?>


<?php require_once 'views/layout/footer.php'; ?>
