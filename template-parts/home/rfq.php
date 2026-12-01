<!-- RFQ Form Section -->
    <section id="rfq" class="py-20 bg-brand-mahogany text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-10">
                <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">B2B Trade Inquiries</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold mt-1">Request Product Specs & Quotation</h2>
                <p class="text-amber-100/70 text-sm mt-2">Fill in your requirements below and our international trade desk will reply within 24 hours.</p>
            </div>

            <!-- Programmer Note: Hook form action to send_mail.php -->
            <form class="bg-white/5 backdrop-blur-md p-8 rounded-3xl border border-white/10 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2">Your Name *</label>
                        <input type="text" required placeholder="John Doe" class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-brand-red">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2">Company Name *</label>
                        <input type="text" required placeholder="Global Foods Ltd." class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-brand-red">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2">Work Email *</label>
                        <input type="email" required placeholder="john@company.com" class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-brand-red">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2">Phone / WhatsApp *</label>
                        <input type="text" required placeholder="+1 (555) 000-0000" class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-brand-red">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2">Product Interest *</label>
                        <select required class="w-full bg-slate-800 border border-white/20 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-brand-red">
                            <option value="">Select Category</option>
                            <option value="spices">Premium Spices</option>
                            <option value="coffee">Green Coffee Beans</option>
                            <option value="coconut">Coconut Derivatives & Oil</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2">Estimated Volume / Incoterm</label>
                        <input type="text" placeholder="e.g., 1x20' FCL FOB Tanjung Priok" class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-brand-red">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2">Specification & Order Details</label>
                    <textarea rows="4" placeholder="Detail your target moisture, grade, destination port, or sample request..." class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-brand-red"></textarea>
                </div>

                <button type="submit" class="w-full bg-brand-red hover:bg-brand-darkred text-white font-bold py-4 rounded-xl shadow-lg transition text-base uppercase tracking-wider">
                    Submit Inquiry To Trade Desk
                </button>
            </form>
        </div>
    </section>
