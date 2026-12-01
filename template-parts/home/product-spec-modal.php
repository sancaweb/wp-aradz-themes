<!-- Interactive Technical Spec Modal -->
    <div id="specModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white max-w-2xl w-full rounded-3xl shadow-2xl overflow-hidden border border-slate-100 max-h-[90vh] flex flex-col">
            <div class="p-6 bg-brand-sand/40 border-b border-brand-sand flex justify-between items-start">
                <div>
                    <span id="modalCategory" class="text-xs font-bold uppercase tracking-wider text-brand-red">Technical Specifications</span>
                    <h3 id="modalTitle" class="text-2xl font-extrabold text-slate-900 mt-1">Product Title</h3>
                </div>
                <button data-close-modal="true" class="text-slate-400 hover:text-slate-700 text-2xl font-bold p-1">&times;</button>
            </div>

            <div class="p-6 overflow-y-auto space-y-4 text-sm" id="modalContent">
                <!-- Specs injected dynamically via JS -->
            </div>

            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-between items-center">
                <button data-download-spec="true" class="text-xs font-bold text-slate-600 hover:text-brand-red flex items-center gap-1.5">
                    <i class="fa-solid fa-file-pdf text-red-600"></i> Download Spec Sheet (PDF)
                </button>
                <a href="#rfq" data-close-modal="true" class="bg-brand-red text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-brand-darkred transition">
                    Request Quote for this Product
                </a>
            </div>
        </div>
    </div>
