<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/navbar.php'; ?>

<div class="bg-mesh min-h-[40vh] flex items-center pt-24 pb-12 relative overflow-hidden">
    <!-- ambient blobs -->
    <div class="absolute top-20 right-20 w-80 h-80 bg-red-100 rounded-full blur-[100px] opacity-60"></div>
    <div class="absolute bottom-10 left-20 w-64 h-64 bg-blue-100 rounded-full blur-[100px] opacity-40"></div>
    
    <div class="container mx-auto px-4 relative z-10 text-center">
        <div class="inline-flex items-center gap-3 px-4 py-2 bg-red-50 text-red-600 rounded-full mb-8 animate-entrance">
            <i class="fas fa-radar text-[10px] animate-pulse"></i>
            <span class="text-[10px] font-black uppercase tracking-[0.2em]">Real-Time Resource Monitoring</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-black text-gray-900 leading-tight animate-entrance">
            Blood <span class="text-red-600">Inventory</span>
        </h1>
        <p class="text-gray-500 font-medium mt-3 max-w-xl mx-auto animate-entrance" style="animation-delay: 0.1s;">
            Live telemetry reflecting synchronized stock levels across our entire national network.
        </p>

        <!-- Sync Indicator -->
        <div class="mt-12 max-w-sm mx-auto animate-entrance" style="animation-delay: 0.2s;">
            <div class="flex justify-between text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">
                <span>Network Sync Process</span>
                <span id="countdown-text">10s</span>
            </div>
            <div class="bg-white/50 backdrop-blur-xl rounded-full h-2 p-0.5 border border-white">
                <div id="countdown-bar" class="h-full bg-red-600 rounded-full transition-all duration-1000" style="width:100%"></div>
            </div>
        </div>
    </div>
</div>

<div class="container mx-auto max-w-7xl px-4 pb-24 -mt-10 relative z-20">
    
    <!-- Urgent Depletion Alerts -->
    <div id="urgency-container" class="mb-12 space-y-4"></div>

    <!-- Section A: Global Pulse -->
    <div class="mb-20">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] flex items-center gap-3">
                <span class="w-1.5 h-1.5 bg-red-600 rounded-full"></span>
                Global Network Pulse
            </h3>
            <div class="flex items-center gap-4 bg-white/50 backdrop-blur-xl px-4 py-2 rounded-xl border border-white text-[10px] font-black text-gray-400 uppercase tracking-widest">
                <i class="fas fa-signal text-green-500"></i> Updated: <span id="updated-time" class="text-gray-900"><?php echo date('H:i:s'); ?></span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Total Liquidity Card -->
            <div class="lg:col-span-4">
                <div class="bg-gray-900 rounded-[3rem] p-10 h-full text-white relative overflow-hidden shadow-2xl animate-entrance">
                    <div class="absolute -top-20 -right-20 w-80 h-80 bg-red-600/20 rounded-full blur-[100px]"></div>
                    <div class="relative z-10 flex flex-col justify-between h-full">
                        <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-red-500 text-2xl mb-8">
                            <i class="fas fa-cubes-stacked"></i>
                        </div>
                        <div>
                            <div class="text-[10px] text-gray-400 font-black uppercase tracking-[0.3em] mb-2">Total Combined Reserve</div>
                            <div id="total-units" class="text-7xl font-black tracking-tighter">
                                <?php echo $totalUnits; ?>
                            </div>
                            <p class="text-gray-400 text-xs font-medium mt-4">Calculated across all verified medical institutions in the network.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Global Stock Breakdown -->
            <div class="lg:col-span-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4" id="stock-grid">
                    <?php foreach($stocks as $stock): 
                        $qty = (int)$stock['quantity'];
                        $color = $qty == 0 ? 'bg-red-600' : ($qty <= 5 ? 'bg-orange-500' : ($qty <= 15 ? 'bg-yellow-500' : 'bg-green-500'));
                    ?>
                    <div class="bg-white/80 backdrop-blur-xl p-6 rounded-[2.5rem] border border-white shadow-premium text-center group hover:bg-red-600 transition duration-500 animate-entrance"
                         id="card-<?php echo str_replace(['+','-'],['p','n'], $stock['blood_group']); ?>">
                        <div class="text-[10px] font-black text-gray-400 group-hover:text-red-100 uppercase tracking-widest mb-1"><?php echo htmlspecialchars($stock['blood_group']); ?></div>
                        <div class="text-3xl font-black text-charcoal group-hover:text-white transition qty-display" id="qty-<?php echo str_replace(['+','-'],['p','n'], $stock['blood_group']); ?>"><?php echo $qty; ?></div>
                        <div class="mt-4 flex justify-center">
                            <div class="w-1.5 h-1.5 rounded-full status-dot <?php echo $color; ?> group-hover:bg-white transition shadow-sm"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Section B: Institutional breakdown -->
    <div class="animate-entrance" style="animation-delay: 0.4s;">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] flex items-center gap-3">
                <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span>
                Institutional Liquidity Mapping
            </h3>
            <div class="hidden md:block">
                <select id="hospital-filter" onchange="filterStability()" class="bg-white/50 backdrop-blur-xl border border-white p-3 rounded-xl font-black text-[10px] uppercase tracking-widest text-gray-600 focus:ring-2 focus:ring-blue-100 transition outline-none">
                    <option value="all">Every Center</option>
                    <?php foreach($hospitals as $h): ?>
                        <option value="<?php echo $h['id']; ?>"><?php echo htmlspecialchars($h['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="hospital-breakdown">
            <?php foreach($hospitals as $h): ?>
                <div class="hospital-block bg-white/70 backdrop-blur-xl p-8 rounded-[3rem] border border-white shadow-premium hover:shadow-premium-hover transition duration-500 group" data-hospital-id="<?php echo $h['id']; ?>">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-400 group-hover:text-blue-500 transition">
                            <i class="fas fa-building-medical"></i>
                        </div>
                        <div>
                            <div class="font-black text-gray-900 tracking-tight leading-tight"><?php echo htmlspecialchars($h['name']); ?></div>
                            <div class="text-[9px] font-black text-gray-400 uppercase tracking-[0.1em] mt-1"><?php echo htmlspecialchars($h['city']); ?></div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-4 gap-3">
                        <?php foreach($h['inventory'] as $inv): ?>
                            <div class="text-center p-3 rounded-2xl border transition hover:scale-105 <?php echo $inv['quantity'] > 0 ? 'bg-blue-50/50 border-blue-100 text-blue-600' : 'bg-gray-50/50 border-gray-100 text-gray-300'; ?>">
                                <div class="text-[9px] font-black mb-1"><?php echo htmlspecialchars($inv['blood_group']); ?></div>
                                <div class="text-sm font-black"><?php echo $inv['quantity']; ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
(function () {
    const INTERVAL = 10;
    let countdown = INTERVAL;
    const countdownBar = document.getElementById('countdown-bar');
    const countdownText = document.getElementById('countdown-text');
    const updatedTimeEl = document.getElementById('updated-time');
    const totalUnitsEl  = document.getElementById('total-units');
    const urgencyContainer = document.getElementById('urgency-container');

    function animateNum(el, newVal) {
        if (!el || el.innerText == newVal) return;
        el.innerText = newVal;
        el.classList.add('animate-num-pop');
        setTimeout(() => el.classList.remove('animate-num-pop'), 400);
    }

    function fetchStock() {
        fetch('?action=api_stock')
            .then(r => r.json())
            .then(data => {
                // Urgency Alerts
                const urgencies = data.stocks.filter(s => parseInt(s.quantity) === 0);
                urgencyContainer.innerHTML = '';
                urgencies.forEach(s => {
                    urgencyContainer.innerHTML += `
                        <div class="bg-gray-900 text-white p-6 rounded-[2.5rem] flex items-center gap-6 shadow-2xl animate-shake">
                            <div class="w-12 h-12 bg-red-600/20 rounded-2xl flex items-center justify-center text-red-500 shadow-lg border border-red-600/10">
                                <i class="fas fa-triangle-exclamation text-xl"></i>
                            </div>
                            <div>
                                <span class="block text-[10px] font-black text-red-500 uppercase tracking-[0.2em] mb-1">Stock Depletion protocol triggered</span>
                                <h4 class="font-black text-lg tracking-tight">${s.blood_group} Critical Vacuum — Cross-Institutional sourcing required now.</h4>
                            </div>
                        </div>`;
                });

                // Update Global Cards
                data.stocks.forEach(s => {
                    const key = s.blood_group.replace('+','p').replace('-','n');
                    const qty = parseInt(s.quantity);
                    const color = qty == 0 ? 'bg-red-600' : (qty <= 5 ? 'bg-orange-500' : (qty <= 15 ? 'bg-yellow-500' : 'bg-green-500'));

                    const qtyEl = document.getElementById('qty-' + key);
                    if (qtyEl) animateNum(qtyEl, qty);

                    const cardEl = document.getElementById('card-' + key);
                    if (cardEl) {
                        const dot = cardEl.querySelector('.status-dot');
                        if (dot) {
                            dot.className = `w-1.5 h-1.5 rounded-full status-dot ${color} group-hover:bg-white transition shadow-sm`;
                        }
                    }
                });

                // Update Institutional Breakdown
                if (data.hospitals) {
                    data.hospitals.forEach(h => {
                        const block = document.querySelector(`.hospital-block[data-hospital-id="${h.id}"]`);
                        if (block && h.inventory) {
                            const grid = block.querySelector('.grid');
                            grid.innerHTML = ''; // Re-render mini-grid
                            h.inventory.forEach(inv => {
                                const styles = inv.quantity > 0 ? 'bg-blue-50/50 border-blue-100 text-blue-600' : 'bg-gray-50/50 border-gray-100 text-gray-300';
                                grid.innerHTML += `
                                    <div class="text-center p-3 rounded-2xl border transition hover:scale-105 ${styles}">
                                        <div class="text-[9px] font-black mb-1">${inv.blood_group}</div>
                                        <div class="text-sm font-black">${inv.quantity}</div>
                                    </div>`;
                            });
                        }
                    });
                }

                animateNum(totalUnitsEl, data.totalUnits);
                if (updatedTimeEl) updatedTimeEl.innerText = data.lastUpdated;
                countdown = INTERVAL;
            })
            .catch(err => console.warn('Sync intermittent:', err));
    }

    setInterval(() => {
        countdown--;
        if (countdown <= 0) {
            countdown = INTERVAL;
            fetchStock();
        }
        const pct = (countdown / INTERVAL) * 100;
        if (countdownBar)  countdownBar.style.width = pct + '%';
        if (countdownText) countdownText.innerText  = countdown + 's';
    }, 1000);

    fetchStock();
})();

function filterStability() {
    const hospitalId = document.getElementById('hospital-filter').value;
    const blocks = document.querySelectorAll('.hospital-block');
    
    blocks.forEach(block => {
        if (hospitalId === 'all' || block.dataset.hospitalId === hospitalId) {
            block.style.display = 'block';
            block.classList.add('animate-entrance');
        } else {
            block.style.display = 'none';
        }
    });
}
</script>

<?php require_once 'views/layout/footer.php'; ?>


<?php require_once 'views/layout/footer.php'; ?>
