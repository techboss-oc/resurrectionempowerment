<?php
require_once 'config/config.php';
require_once 'core/functions.php';

$page_title = "The Modern Ajo";
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative min-h-screen pt-32 pb-20 px-6 flex flex-col justify-center items-center overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-[1200px] pointer-events-none z-0">
        <div class="absolute top-[10%] left-[20%] w-[500px] h-[500px] bg-primary/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[10%] right-[10%] w-[400px] h-[400px] bg-blue-500/10 rounded-full blur-[100px]"></div>
    </div>
    <div class="relative z-10 max-w-5xl mx-auto text-center flex flex-col items-center">
        <!-- Trust Badge -->
        <div class="animate-fade-up glass-panel px-4 py-1.5 rounded-full inline-flex items-center gap-2 mb-8 border border-primary/20">
            <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
            <span class="text-xs font-semibold text-primary uppercase tracking-wider">Trusted by 5,000+ Nigerians</span>
        </div>
        <!-- Headlines -->
        <h1 class="animate-fade-up delay-100 text-5xl md:text-7xl font-bold tracking-tight mb-6 leading-[1.1]">
            The Modern <span class="text-gradient-primary">Ajo.</span><br />
            Multiply Your <span class="text-white relative inline-block">
                Naira
                <svg class="absolute -bottom-2 left-0 w-full h-3 text-primary" preserveaspectratio="none" viewbox="0 0 100 10">
                    <path d="M0 5 Q 50 10 100 5" fill="none" opacity="0.6" stroke="currentColor" stroke-width="3"></path>
                </svg>
            </span> Weekly.
        </h1>
        <p class="animate-fade-up delay-200 text-lg md:text-xl text-gray-400 max-w-2xl mx-auto mb-10 leading-relaxed">
            Join Resurrection Empowerment. Contribute <strong class="text-white">₦5,000 weekly</strong> and cash out with up to <strong class="text-primary">25% interest</strong>. Secure, transparent, and built specifically for your financial growth.
        </p>
        <!-- CTA Buttons -->
        <div class="animate-fade-up delay-300 flex flex-wrap justify-center gap-4 mb-16">
            <a href="register.php" class="bg-primary hover:bg-primary-hover text-background-dark text-base font-bold px-8 py-4 rounded-full shadow-neon transition-all hover:-translate-y-1 active:translate-y-0 min-w-[200px] flex items-center justify-center gap-2">
                Start Contributing
                <span class="material-symbols-outlined text-[20px]">payments</span>
            </a>
            <a href="#how-it-works" class="glass-panel hover:bg-white/10 text-white text-base font-bold px-8 py-4 rounded-full transition-all hover:-translate-y-1 active:translate-y-0 min-w-[180px] border border-white/10 text-center flex items-center justify-center">
                How it Works
            </a>
        </div>
        <!-- Hero Image / Dashboard Preview -->
        <div class="animate-fade-up delay-300 w-full max-w-4xl relative group">
            <div class="absolute -inset-1 bg-gradient-to-r from-primary to-blue-600 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-1000"></div>
            <div class="relative rounded-2xl overflow-hidden glass-panel border border-white/10 shadow-2xl aspect-[16/9] md:aspect-[2/1] bg-surface-dark/50" data-alt="Abstract 3D dashboard interface displaying financial growth charts in dark mode with neon green accents">
                <div class="absolute inset-0 flex items-center justify-center bg-black/40">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-8 w-full h-full items-center">
                        <!-- Card 1 -->
                        <div class="glass-panel p-6 rounded-xl border-t border-white/10 flex flex-col gap-3 h-full justify-center">
                            <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary mb-2">
                                <span class="material-symbols-outlined">account_balance_wallet</span>
                            </div>
                            <div class="text-sm text-gray-400">Your Weekly Contribution</div>
                            <div class="text-3xl font-bold text-white">₦5,000</div>
                            <div class="text-xs text-primary bg-primary/10 px-2 py-1 rounded-md self-start">Active Cycle</div>
                        </div>
                        <!-- Card 2 -->
                        <div class="glass-panel p-6 rounded-xl border-t border-white/10 flex flex-col gap-3 h-full justify-center bg-white/5 scale-105 shadow-xl border-primary/30">
                            <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400 mb-2">
                                <span class="material-symbols-outlined">trending_up</span>
                            </div>
                            <div class="text-sm text-gray-400">Projected Payout (8 Wks)</div>
                            <div class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400">₦45,000</div>
                            <div class="text-xs text-blue-300 bg-blue-500/10 px-2 py-1 rounded-md self-start flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">bolt</span> 25% Growth
                            </div>
                        </div>
                        <!-- Card 3 -->
                        <div class="glass-panel p-6 rounded-xl border-t border-white/10 flex flex-col gap-3 h-full justify-center">
                            <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center text-purple-400 mb-2">
                                <span class="material-symbols-outlined">group</span>
                            </div>
                            <div class="text-sm text-gray-400">Next Contribution In</div>
                            <div class="text-3xl font-bold text-white">2 Days</div>
                            <div class="w-full bg-gray-700 h-1.5 rounded-full mt-2 overflow-hidden">
                                <div class="bg-primary h-full rounded-full w-3/4"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-10 bg-background-dark border-y border-white/5">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="flex flex-col items-center md:items-start text-center md:text-left">
                <p class="text-3xl font-bold text-white mb-1">₦150M+</p>
                <p class="text-sm text-gray-400">Total Payouts</p>
            </div>
            <div class="flex flex-col items-center md:items-start text-center md:text-left">
                <p class="text-3xl font-bold text-white mb-1">5,000+</p>
                <p class="text-sm text-gray-400">Active Members</p>
            </div>
            <div class="flex flex-col items-center md:items-start text-center md:text-left">
                <p class="text-3xl font-bold text-primary mb-1">25%</p>
                <p class="text-sm text-gray-400">Max ROI</p>
            </div>
            <div class="flex flex-col items-center md:items-start text-center md:text-left">
                <p class="text-3xl font-bold text-white mb-1">100%</p>
                <p class="text-sm text-gray-400">Transparency</p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-24 relative overflow-hidden" id="how-it-works">
    <div class="absolute top-1/2 left-0 w-[400px] h-[400px] bg-primary/5 rounded-full blur-[120px] -translate-y-1/2"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">How the <span class="text-primary">Full Hand</span> Works</h2>
            <p class="text-gray-400 text-lg">Transparent growth tiers designed for your financial empowerment. No hidden fees, just smart savings.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Step 1 -->
            <div class="glass-panel p-8 rounded-2xl hover-glow transition-all duration-300 group">
                <div class="w-14 h-14 rounded-full bg-surface-dark border border-white/10 flex items-center justify-center text-white mb-6 group-hover:bg-primary group-hover:text-background-dark transition-colors">
                    <span class="material-symbols-outlined text-[28px]">payments</span>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">1. Weekly Contribution</h3>
                <p class="text-gray-400 leading-relaxed">Join a verified circle and contribute <strong class="text-white">₦5,000 weekly</strong> to the secure pool via bank transfer or card.</p>
            </div>
            <!-- Step 2 -->
            <div class="glass-panel p-8 rounded-2xl hover-glow transition-all duration-300 group relative">
                <!-- Connector Line (Desktop) -->
                <div class="hidden md:block absolute top-1/2 -left-3 w-6 h-[1px] bg-gradient-to-r from-transparent to-white/20"></div>
                <div class="w-14 h-14 rounded-full bg-surface-dark border border-white/10 flex items-center justify-center text-white mb-6 group-hover:bg-primary group-hover:text-background-dark transition-colors">
                    <span class="material-symbols-outlined text-[28px]">hourglass_top</span>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">2. Choose Maturity</h3>
                <p class="text-gray-400 leading-relaxed">Select your goal duration. Wait for <strong class="text-white">4 weeks</strong> for quick returns or <strong class="text-white">8 weeks</strong> for maximum yield.</p>
            </div>
            <!-- Step 3 -->
            <div class="glass-panel p-8 rounded-2xl hover-glow transition-all duration-300 group relative">
                <!-- Connector Line (Desktop) -->
                <div class="hidden md:block absolute top-1/2 -left-3 w-6 h-[1px] bg-gradient-to-r from-transparent to-white/20"></div>
                <div class="w-14 h-14 rounded-full bg-surface-dark border border-white/10 flex items-center justify-center text-white mb-6 group-hover:bg-primary group-hover:text-background-dark transition-colors">
                    <span class="material-symbols-outlined text-[28px]">savings</span>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">3. Cash Out with Interest</h3>
                <p class="text-gray-400 leading-relaxed">Receive your payout automatically. Up to <strong class="text-primary">25% ROI</strong> deposited directly to your Nigerian bank account.</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing/Calculator Section -->
<section class="py-24 bg-surface-dark/30 relative" id="calculator">
    <div class="absolute right-0 top-0 w-1/3 h-full bg-gradient-to-l from-primary/5 to-transparent pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col md:flex-row items-center gap-12">
            <div class="flex-1">
                <h2 class="text-3xl md:text-5xl font-bold mb-6">Choose Your <br /><span class="text-primary">Growth Cycle</span></h2>
                <p class="text-gray-400 text-lg mb-8 max-w-md">Our tiered system rewards patience. The longer you keep your funds in the circle, the higher your return.</p>
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-4 text-white">
                        <span class="w-6 h-6 rounded-full bg-primary/20 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-sm">check</span>
                        </span>
                        <span>Secure Flutterwave Integration</span>
                    </div>
                    <div class="flex items-center gap-4 text-white">
                        <span class="w-6 h-6 rounded-full bg-primary/20 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-sm">check</span>
                        </span>
                        <span>Automated Weekly Reminders</span>
                    </div>
                    <div class="flex items-center gap-4 text-white">
                        <span class="w-6 h-6 rounded-full bg-primary/20 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-sm">check</span>
                        </span>
                        <span>No Withdrawal Fees</span>
                    </div>
                </div>
                <a href="register.php" class="mt-10 text-primary font-semibold hover:text-white flex items-center gap-2 transition-colors">
                    View Detailed Calculator <span class="material-symbols-outlined">arrow_right_alt</span>
                </a>
            </div>
            <div class="flex-1 w-full grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Standard Card -->
                <div class="glass-panel rounded-3xl p-8 border border-white/5 hover:border-white/20 transition-all flex flex-col justify-between h-full">
                    <div>
                        <div class="text-sm font-semibold text-gray-400 uppercase tracking-widest mb-4">Standard Cycle</div>
                        <div class="flex items-baseline gap-1 mb-2">
                            <span class="text-4xl font-bold text-white">₦22,500</span>
                        </div>
                        <div class="text-sm text-gray-400 mb-6">Total Payout after 4 Weeks</div>
                        <div class="space-y-3 mb-8">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-400">Contribution</span>
                                <span class="text-white">₦5k / week</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-400">Duration</span>
                                <span class="text-white">4 Weeks</span>
                            </div>
                            <div class="flex justify-between text-sm pt-3 border-t border-white/10">
                                <span class="text-primary font-semibold">Interest</span>
                                <span class="text-primary font-bold">12.5%</span>
                            </div>
                        </div>
                    </div>
                    <a href="register.php" class="block w-full text-center py-3 rounded-full border border-white/20 text-white font-semibold hover:bg-white hover:text-background-dark transition-all">Start Standard</a>
                </div>
                <!-- Premium Card -->
                <div class="glass-panel rounded-3xl p-8 border border-primary/50 relative overflow-hidden flex flex-col justify-between h-full bg-gradient-to-b from-primary/5 to-transparent">
                    <div class="absolute top-0 right-0 px-3 py-1 bg-primary text-background-dark text-xs font-bold rounded-bl-xl">POPULAR</div>
                    <div>
                        <div class="text-sm font-semibold text-primary uppercase tracking-widest mb-4">Premium Cycle</div>
                        <div class="flex items-baseline gap-1 mb-2">
                            <span class="text-4xl font-bold text-white">₦45,000</span>
                        </div>
                        <div class="text-sm text-gray-400 mb-6">Total Payout after 8 Weeks</div>
                        <div class="space-y-3 mb-8">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-400">Contribution</span>
                                <span class="text-white">₦5k / week</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-400">Duration</span>
                                <span class="text-white">8 Weeks</span>
                            </div>
                            <div class="flex justify-between text-sm pt-3 border-t border-white/10">
                                <span class="text-primary font-semibold">Interest</span>
                                <span class="text-primary font-bold">25%</span>
                            </div>
                        </div>
                    </div>
                    <a href="register.php" class="block w-full text-center py-3 rounded-full bg-primary text-background-dark font-bold hover:bg-white transition-all shadow-neon">Start Premium</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonial / Trust Section -->
<section class="py-24 relative">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <span class="material-symbols-outlined text-6xl text-primary/30 mb-6">format_quote</span>
        <h2 class="text-2xl md:text-4xl font-bold text-white mb-8 leading-snug">"I used to do manual Ajo with my colleagues, but tracking payments was a headache. Resurrection Empowerment automated everything and I got my ₦45k right on time."</h2>
        <div class="flex items-center justify-center gap-4">
            <div class="w-12 h-12 rounded-full bg-gray-700 overflow-hidden" data-alt="Portrait of a happy Nigerian customer" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuANyb04gHbUpEO_2aHzsL34F6Fa1CJ9OMneBwJhxPYLooNjZbhctZwKIbfS8b-r3K10a7hFqHUI94UBohWSflJmMM5Mr33eGha3HUClujO1Vgp_zE7RtTUNpcN0LrHabhnhSQ-ZPZ30X156ahC5Wx3FFkiClUa_Uwc2Dp0cPlY2U1vpaJiRy9ZUppVgZAPS1y-QVOUzAdiXTgf_tsThWIl1qj0pHW7Lei5r7dWDVLa4CB-1wnq6vG7nIHhBmMDBM9zutouz6va41KfO'); background-size: cover;"></div>
            <div class="text-left">
                <div class="text-white font-bold">Chiamaka O.</div>
                <div class="text-primary text-sm">Lagos, Nigeria</div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 border-t border-white/5 bg-background-dark" id="faqs">
    <div class="max-w-3xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-12">Frequently Asked Questions</h2>
        <div class="space-y-4">
            <details class="group glass-panel rounded-xl open:bg-surface-dark transition-all duration-300">
                <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                    <span class="font-semibold text-white">Is my money secure?</span>
                    <span class="material-symbols-outlined transition-transform group-open:rotate-180">expand_more</span>
                </summary>
                <div class="px-6 pb-6 text-gray-400">
                    Absolutely. We use bank-grade encryption and partner with licensed payment processors in Nigeria to ensure your funds are safe and payouts are guaranteed.
                </div>
            </details>
            <details class="group glass-panel rounded-xl open:bg-surface-dark transition-all duration-300">
                <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                    <span class="font-semibold text-white">Can I contribute more than ₦5,000?</span>
                    <span class="material-symbols-outlined transition-transform group-open:rotate-180">expand_more</span>
                </summary>
                <div class="px-6 pb-6 text-gray-400">
                    Currently, our standard slots are fixed at ₦5,000 per week to maintain system stability. You can, however, join multiple slots if you wish to contribute more.
                </div>
            </details>
            <details class="group glass-panel rounded-xl open:bg-surface-dark transition-all duration-300">
                <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                    <span class="font-semibold text-white">When do payouts happen?</span>
                    <span class="material-symbols-outlined transition-transform group-open:rotate-180">expand_more</span>
                </summary>
                <div class="px-6 pb-6 text-gray-400">
                    Payouts are processed automatically every Friday. If your maturity date falls on a weekend, you will receive your funds on the next business day.
                </div>
            </details>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>