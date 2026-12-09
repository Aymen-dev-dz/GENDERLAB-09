<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-outfit font-black text-3xl text-white leading-tight">
                    {{ __('Scanner un QR BioTag') }}
                </h2>
                <p class="text-slate-300 text-sm mt-1">Lecteur caméra WebRTC, pistolet optique USB ou saisie manuelle d'identifiant.</p>
            </div>
            <a href="{{ route('lab.samples') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-300 hover:text-white bg-white/10 hover:bg-white/15 px-4 py-2.5 rounded-xl border border-white/10 transition self-start">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                File du laboratoire
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen"
         x-data="qrScannerComponent()">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-900 px-5 py-4 rounded-2xl shadow-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-bold text-sm">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-3xl p-6 sm:p-10 border border-slate-200/80 text-center">
                <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-5 text-indigo-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                </div>

                <h3 class="text-2xl font-black font-outfit text-slate-900 mb-2">Recherche par QR Code ou Bio-ID</h3>
                <p class="text-slate-500 text-sm max-w-lg mx-auto mb-6">
                    Scannez avec un lecteur optique USB, utilisez la caméra de votre poste, ou saisissez le numéro (<code class="font-mono text-indigo-600">#3</code>), préfixe (<code class="font-mono text-indigo-600">805084bf</code>) ou URL complète <code class="font-mono text-indigo-600">/verify/...</code>.
                </p>

                <form x-ref="scanForm" action="{{ route('lab.scan') }}" method="GET" class="max-w-lg mx-auto flex flex-col sm:flex-row gap-3">
                    <label for="qr_code_input" class="sr-only">Code QR ou Bio-ID</label>
                    <input id="qr_code_input" type="text" name="qr_code" x-model="code" value="{{ old('qr_code') }}" required autofocus
                           placeholder="Ex: DEMO-ARA-999, 550e8400, #3 ou URL..."
                           class="flex-1 border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 rounded-xl text-sm font-mono py-3 px-4">
                    <button type="submit" class="bg-slate-900 hover:bg-indigo-600 text-white font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl transition cursor-pointer">
                        Localiser
                    </button>
                </form>

                <!-- Real WebRTC Camera Scanner Controls -->
                <div class="mt-8 pt-8 border-t border-slate-100">
                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <button type="button" x-show="!scanning" @click="startCamera()"
                                class="inline-flex items-center gap-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs uppercase tracking-wider px-5 py-3 rounded-xl border border-indigo-200 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                            Activer la caméra (WebRTC)
                        </button>
                        <button type="button" x-show="scanning" x-cloak @click="stopCamera()"
                                class="inline-flex items-center gap-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs uppercase tracking-wider px-5 py-3 rounded-xl border border-rose-200 transition cursor-pointer">
                            Arrêter la caméra
                        </button>
                    </div>

                    <p x-show="cameraStatus" x-cloak class="mt-3 text-xs font-medium" :class="cameraError ? 'text-rose-600' : 'text-slate-500'" x-text="cameraStatus"></p>

                    <div x-show="scanning" x-cloak class="mt-5 max-w-sm mx-auto rounded-2xl overflow-hidden border-2 border-indigo-500 bg-black relative">
                        <video x-ref="video" autoplay playsinline muted class="w-full h-64 object-cover"></video>
                        <div class="absolute inset-6 border-2 border-dashed border-cyan-400/70 rounded-xl pointer-events-none"></div>
                    </div>
                </div>
            </div>

            <!-- Quick Access Queue (Pending / Received / Processing) -->
            @if(isset($recentQueue) && $recentQueue->count() > 0)
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                    <h4 class="font-outfit font-bold text-lg text-slate-900 mb-4">Échantillons en cours de traitement</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($recentQueue as $item)
                            <a href="{{ route('lab.sample.show', $item->id) }}"
                               class="p-4 rounded-2xl bg-slate-50 hover:bg-indigo-50 border border-slate-200/80 hover:border-indigo-200 flex items-center justify-between gap-3 transition">
                                <div>
                                    <div class="text-xs font-mono font-bold text-indigo-700">#{{ $item->id }} · {{ substr($item->qr_code, 0, 8) }}</div>
                                    <div class="text-sm font-bold text-slate-900 mt-0.5">{{ $item->custom_species_name ?: ($item->species->name ?? 'Espèce') }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->user->name ?? 'Client' }}</div>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-700">{{ $item->status }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function qrScannerComponent() {
            return {
                code: @js(old('qr_code', '')),
                scanning: false,
                cameraStatus: '',
                cameraError: false,
                stream: null,
                timer: null,
                async startCamera() {
                    this.cameraError = false;
                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        this.cameraError = true;
                        this.cameraStatus = 'La caméra WebRTC n\'est pas supportée par ce navigateur. Utilisez la saisie manuelle ou un lecteur optique USB.';
                        return;
                    }
                    try {
                        this.stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                        this.$refs.video.srcObject = this.stream;
                        this.scanning = true;

                        if ('BarcodeDetector' in window) {
                            const detector = new BarcodeDetector({ formats: ['qr_code'] });
                            this.cameraStatus = 'Caméra active : présentez le QR BioTag devant l\'objectif...';
                            this.timer = setInterval(async () => {
                                if (!this.scanning || this.$refs.video.readyState < 2) return;
                                try {
                                    const codes = await detector.detect(this.$refs.video);
                                    if (codes.length > 0 && codes[0].rawValue) {
                                        this.code = codes[0].rawValue;
                                        this.stopCamera();
                                        this.$nextTick(() => this.$refs.scanForm.submit());
                                    }
                                } catch (_) {}
                            }, 350);
                        } else {
                            this.cameraStatus = 'Caméra active, mais la détection native BarcodeDetector n\'est pas disponible dans ce navigateur. Saisissez le code ci-dessus.';
                        }
                    } catch (err) {
                        this.cameraError = true;
                        this.cameraStatus = 'Impossible d\'accéder à la caméra (' + (err.message || 'permission refusée') + '). Utilisez la saisie manuelle.';
                    }
                },
                stopCamera() {
                    this.scanning = false;
                    if (this.timer) { clearInterval(this.timer); this.timer = null; }
                    if (this.stream) {
                        this.stream.getTracks().forEach(t => t.stop());
                        this.stream = null;
                    }
                }
            };
        }
    </script>
</x-app-layout>
