<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-[40vh] flex items-center pt-24 pb-16 relative overflow-hidden">
    <div class="container mx-auto px-4 text-center relative z-10">
        <!-- Animated location pin -->
        <div class="flex justify-center mb-6">
            <div class="relative inline-flex">
                <span class="absolute inset-0 rounded-full bg-red-400 animate-ping opacity-20"></span>
                <div class="bg-white/10 backdrop-blur-xl border border-white/20 p-4 rounded-3xl relative z-10 shadow-premium">
                    <i class="fas fa-map-marker-alt text-3xl text-red-500"></i>
                </div>
            </div>
        </div>

        <h1 class="text-4xl md:text-5xl font-black text-gray-900 mb-4 tracking-tight">
            Donor <span class="text-red-600">Finder</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto mb-8 font-medium leading-relaxed">
            Find blood donors near you in seconds. Search by group and city to connect with life-savers.
        </p>
    </div>
</div>


<!-- ═══════════════ SEARCH FORM ═══════════════ -->
<div class="container mx-auto max-w-4xl px-4 -mt-16 mb-20 relative z-20">
    <div class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-premium border border-gray-100 animate-entrance">
        <h2 class="text-2xl font-black text-gray-900 mb-8 flex items-center gap-3">
            <div class="w-10 h-10 bg-red-50 text-red-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-search text-sm"></i>
            </div>
            Search Parameters
        </h2>

        <form method="GET" action="?action=find_donors" id="finder-form">
            <input type="hidden" name="action" value="find_donors">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Blood Group -->
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">
                        Blood Group
                    </label>
                    <div class="relative">
                        <select name="blood_group" id="blood_group" class="form-input-premium w-full p-4 appearance-none font-bold text-gray-700 pr-10">
                            <option value="">All Groups</option>
                            <?php
                            $groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
                            foreach($groups as $g):
                                $sel = (isset($blood_group) && $blood_group === $g) ? 'selected' : '';
                            ?>
                            <option value="<?php echo $g; ?>" <?php echo $sel; ?>><?php echo $g; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none text-xs"></i>
                    </div>
                </div>

                <!-- City -->
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">
                        Location / City
                    </label>
                    <div class="relative">
                        <input
                            type="text"
                            name="city"
                            id="city_input"
                            value="<?php echo isset($city) ? htmlspecialchars($city) : ''; ?>"
                            placeholder="e.g. Mumbai, Delhi…"
                            class="form-input-premium w-full p-4 pl-11 font-bold text-gray-700"
                            list="city-suggestions"
                            autocomplete="off"
                        >
                        <i class="fas fa-map-pin absolute left-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                    </div>
                    <datalist id="city-suggestions">
                        <?php if (!empty($available_cities)): ?>
                            <?php foreach($available_cities as $ac): ?>
                                <option value="<?php echo htmlspecialchars($ac); ?>">
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </datalist>
                </div>

                <!-- Eligible Only toggle -->
                <div class="flex flex-col justify-end">
                    <label class="flex items-center gap-4 cursor-pointer p-3.5 rounded-2xl border-2 border-gray-50 hover:border-red-100 transition h-[58px] bg-gray-50/30" id="eligible-label">
                        <div class="relative">
                            <input type="checkbox" id="eligible_toggle" name="eligible_only" value="1"
                                <?php echo (isset($eligible_only) && $eligible_only) ? 'checked' : ''; ?>
                                class="sr-only peer"
                                onchange="document.getElementById('eligible-label').classList.toggle('border-red-600', this.checked); document.getElementById('eligible-label').classList.toggle('bg-red-50', this.checked); document.getElementById('eligible-label').classList.toggle('border-gray-50', !this.checked);">
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer-checked:bg-red-600 transition"></div>
                            <div class="absolute top-1 left-1 bg-white w-4 h-4 rounded-full shadow-sm transition peer-checked:translate-x-5"></div>
                        </div>
                        <span class="text-sm font-bold text-gray-600">Eligible Now Only</span>
                    </label>
                </div>
            </div>

            <div class="mt-10 flex flex-col sm:flex-row gap-4">
                <button type="submit"
                    class="flex-1 bg-gray-900 text-white font-black py-4 px-8 rounded-2xl shadow-xl hover:bg-black transition transform hover:-translate-y-1 flex items-center justify-center gap-3">
                    <i class="fas fa-filter"></i> Apply Filters
                </button>
                <a href="?action=find_donors"
                    class="bg-white border-2 border-gray-100 text-gray-400 font-bold py-4 px-8 rounded-2xl hover:bg-gray-50 transition flex items-center justify-center gap-2">
                    <i class="fas fa-redo text-xs"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>


<!-- ═══════════════ RESULTS ═══════════════ -->
<div class="container mx-auto max-w-5xl px-4 pb-16 flex-grow">

    <?php if($searched): ?>

        <!-- Results header / stats -->
        <div class="flex flex-wrap items-center justify-between gap-6 mb-10 pb-6 border-b border-gray-100">
            <h2 class="text-3xl font-black text-gray-900">
                <?php if(count($donors) > 0): ?>
                    Showing <span class="text-red-600"><?php echo count($donors); ?></span> Possible Match<?php echo count($donors) !== 1 ? 'es' : ''; ?>
                <?php else: ?>
                    No matches found
                <?php endif; ?>
            </h2>

            <?php if(count($donors) > 0): ?>
            <div class="flex gap-3 flex-wrap">
                <?php
                $eligible_count  = count(array_filter($donors, fn($d) => $d['is_eligible'] == 1));
                $not_yet_count   = count($donors) - $eligible_count;
                ?>
                <div class="bg-green-50 px-4 py-2 rounded-xl border border-green-100">
                    <div class="text-lg font-black text-green-700 leading-none"><?php echo $eligible_count; ?></div>
                    <div class="text-[10px] text-green-600 font-black uppercase tracking-widest mt-1">Ready to Donate</div>
                </div>
                <div class="bg-yellow-50 px-4 py-2 rounded-xl border border-yellow-100">
                    <div class="text-lg font-black text-yellow-700 leading-none"><?php echo $not_yet_count; ?></div>
                    <div class="text-[10px] text-yellow-600 font-black uppercase tracking-widest mt-1">Cooling Period</div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <?php if(count($donors) > 0): ?>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach($donors as $d): ?>
                <?php
                    // Eligibility label & pill
                    if($d['is_eligible']) {
                        $pill_class = 'bg-green-500 text-white shadow-lg shadow-green-100';
                        $pill_icon  = 'fas fa-check-circle';
                        $pill_label = 'Eligible Now';
                    } elseif($d['days_until_eligible'] <= 30) {
                        $pill_class = 'bg-yellow-400 text-white shadow-lg shadow-yellow-100';
                        $pill_icon  = 'fas fa-hourglass-half';
                        $pill_label = 'In ~' . $d['days_until_eligible'] . ' days';
                    } else {
                        $pill_class = 'bg-red-50 text-red-500';
                        $pill_icon  = 'fas fa-times-circle';
                        $pill_label = 'In ~' . $d['days_until_eligible'] . ' days';
                    }
                ?>
                <div class="bg-white rounded-[2rem] shadow-premium-hover border border-gray-100 p-8 flex flex-col gap-6 group transition">

                    <!-- Top row: blood badge + name + gender -->
                    <div class="flex items-start justify-between">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-black text-gray-900 text-xl leading-tight truncate group-hover:text-red-600 transition"><?php echo htmlspecialchars($d['name']); ?></h3>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="text-xs font-black text-gray-400 uppercase tracking-widest">
                                    <i class="fas fa-<?php echo $d['gender'] === 'Male' ? 'mars' : ($d['gender'] === 'Female' ? 'venus' : 'genderless'); ?> mr-1"></i>
                                    <?php echo htmlspecialchars($d['gender']); ?> &bull; <?php echo htmlspecialchars($d['age']); ?> Yrs
                                </span>
                            </div>
                        </div>
                        <div class="w-14 h-14 bg-red-600 rounded-2xl flex items-center justify-center text-white font-black text-xl shadow-lg shadow-red-100 flex-shrink-0">
                            <?php echo htmlspecialchars($d['blood_group']); ?>
                        </div>
                    </div>

                    <!-- Location Card -->
                    <div class="bg-gray-50/50 rounded-2xl p-4 border border-gray-100 group-hover:bg-white group-hover:border-red-100 transition">
                        <div class="flex items-center gap-3 text-sm text-gray-600">
                            <div class="w-8 h-8 rounded-lg bg-white shadow-sm flex items-center justify-center text-red-500 text-xs">
                                <i class="fas fa-location-arrow"></i>
                            </div>
                            <span class="font-bold text-gray-800"><?php echo !empty($d['city']) ? htmlspecialchars($d['city']) : 'Location Unknown'; ?></span>
                        </div>
                        <?php if(!empty($d['address'])): ?>
                            <p class="mt-2 text-xs text-gray-400 font-medium pl-11">
                                <?php echo htmlspecialchars($d['address']); ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Eligibility Pill -->
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest <?php echo $pill_class; ?>">
                            <i class="<?php echo $pill_icon; ?>"></i>
                            <?php echo $pill_label; ?>
                        </span>
                    </div>

                    <!-- Contact button -->
                    <?php if($d['is_eligible']): ?>
                    <a href="tel:<?php echo htmlspecialchars($d['contact_number']); ?>"
                        class="mt-auto bg-gray-900 text-white font-black py-4 px-6 rounded-2xl text-center flex items-center justify-center gap-2 group-hover:bg-red-600 transition shadow-lg btn-glow">
                        <i class="fas fa-phone-alt animate-bounce-slow"></i>
                        Contact Donor
                    </a>
                    <?php else: ?>
                    <div class="mt-auto bg-gray-50 text-gray-300 font-black py-4 px-6 rounded-2xl text-center flex items-center justify-center gap-2 cursor-not-allowed border border-gray-100 text-xs uppercase tracking-widest">
                        <i class="fas fa-lock text-[10px]"></i> Cooling Period
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>


        <?php else: ?>
            <!-- Empty state -->
            <div class="text-center py-20 bg-white rounded-2xl shadow-md border border-dashed border-red-200">
                <div class="empty-icon"><i class="fas fa-map-marked-alt"></i></div>
                <h3 class="text-xl font-bold text-gray-700 mb-2">No donors found</h3>
                <p class="text-gray-500 max-w-md mx-auto text-sm leading-relaxed">
                    We couldn't find any donors matching your criteria. Try a different blood group, city, or uncheck "Eligible Now Only" to see all donors.
                </p>
                <a href="?action=find_donors" class="mt-6 inline-block bg-red-600 text-white px-6 py-2.5 rounded-xl font-semibold hover:bg-red-700 transition text-sm">
                    <i class="fas fa-redo mr-2"></i>Reset Search
                </a>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <!-- Welcome / call to action -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 text-center hover:shadow-lg transition">
                <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-search-location text-2xl text-red-600"></i>
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Search by Location</h3>
                <p class="text-sm text-gray-500">Enter any city name to instantly find donors registered in that area.</p>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 text-center hover:shadow-lg transition">
                <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check-double text-2xl text-green-600"></i>
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Eligibility Checked</h3>
                <p class="text-sm text-gray-500">We automatically check if a donor is eligible (90-day wait since last donation).</p>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 text-center hover:shadow-lg transition">
                <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-phone-alt text-2xl text-blue-600"></i>
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Direct Contact</h3>
                <p class="text-sm text-gray-500">Get the donor's phone number and call them directly with a tap.</p>
            </div>
        </div>

        <div class="text-center text-gray-400 text-sm py-6">
            <i class="fas fa-arrow-up text-red-400 mr-2"></i>Use the search form above to find a donor near you.
        </div>
    <?php endif; ?>
</div>

<script>
// Animate the toggle label border on page load if already checked
(function(){
    var toggle = document.getElementById('eligible_toggle');
    var label  = document.getElementById('eligible-label');
    if(toggle && toggle.checked && label) {
        label.classList.add('border-red-500', 'bg-red-50');
    }
})();
</script>

<?php require_once 'views/layout/footer.php'; ?>
