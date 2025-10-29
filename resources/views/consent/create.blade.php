<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Client Consent Form - Sjinkand Beyond</title>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/crypto-js@4.2.0/crypto-js.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .form-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px dotted #4b5563;
            padding-bottom: 0.5rem;
            margin-top: 1rem;
        }
        .form-question label { flex-grow: 1; }
        .form-question .answers { flex-shrink: 0; padding-left: 1rem; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
    <div class="container mx-auto p-4 sm:p-8 max-w-4xl">
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg p-8">
            
            <!-- Header -->
            <div class="text-center border-b border-gray-700 pb-4 mb-6">
                <div class="flex justify-center mb-4">
                    <img src="{{ asset('images/sjonblack.png') }}" alt="Sjinkand Beyond" class="w-16 h-16 object-contain">
                </div>
                <h1 class="text-4xl font-serif font-bold text-gray-900 dark:text-white">SJ Ink & Beyond</h1>
                <p class="text-lg text-gray-500 dark:text-gray-400 mt-1">The Artistry you love</p>
                <p class="text-xl font-semibold text-gray-800 dark:text-gray-200 mt-4">Client Record/History and Consent</p>
            </div>
            
            <form id="consent-form" action="{{ route('consent.store', $booking) }}" method="POST">
                @csrf
                <input type="hidden" name="signature" id="signature-data">
                <input type="hidden" name="form_content_hash" id="form-content-hash">
                
                <!-- Client Info -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-lg">
                    <div><strong>Name:</strong> {{ $booking->client->name }}</div>
                    <div><strong>Phone:</strong> {{ $booking->client->phone }}</div>
                    <div><strong>City:</strong> <input type="text" name="answers[city]" class="bg-transparent border-b-2 border-dotted w-full focus:outline-none focus:border-primary-500"></div>
                </div>

                <!-- Medical Questions -->
                <div class="mt-8">
                    <h2 class="text-lg font-bold uppercase tracking-wider text-center text-gray-400">Waxing, Piercing, Tattoos and Removal Services</h2>
                    <div class="form-question">
                        <label for="q_cuts">Do you have any cuts or sore on your body or face?</label>
                        <div class="answers space-x-4">
                            <label><input type="radio" name="answers[cuts_or_sores]" value="yes"> Yes</label>
                            <label><input type="radio" name="answers[cuts_or_sores]" value="no" checked> No</label>
                        </div>
                    </div>
                    <div class="form-question">
                        <label for="q_sensitive_skin">Do you have a sensitive skin?</label>
                        <div class="answers space-x-4">
                            <label><input type="radio" name="answers[sensitive_skin]" value="yes"> Yes</label>
                            <label><input type="radio" name="answers[sensitive_skin]" value="no" checked> No</label>
                        </div>
                    </div>
                    <div class="form-question">
                        <label for="q_medication">Are you on any medication? If yes, what for?</label>
                        <div class="answers"><input type="text" name="answers[medication]" class="bg-transparent border-b-2 border-dotted w-48 focus:outline-none focus:border-primary-500"></div>
                    </div>
                    <div class="form-question">
                        <label for="q_pregnant">Are you pregnant? (Female)</label>
                        <div class="answers space-x-4">
                            <label><input type="radio" name="answers[pregnant]" value="yes"> Yes</label>
                            <label><input type="radio" name="answers[pregnant]" value="no" checked> No</label>
                        </div>
                    </div>
                    <div class="form-question">
                        <label for="q_surgery">Have you had any surgery? If yes, please specify.</label>
                        <div class="answers"><input type="text" name="answers[surgery]" class="bg-transparent border-b-2 border-dotted w-48 focus:outline-none focus:border-primary-500"></div>
                    </div>
                    <div class="form-question">
                        <label for="q_diabetic">Are you diabetic?</label>
                        <div class="answers space-x-4">
                            <label><input type="radio" name="answers[diabetic]" value="yes"> Yes</label>
                            <label><input type="radio" name="answers[diabetic]" value="no" checked> No</label>
                        </div>
                    </div>
                    <div class="form-question">
                        <label for="q_allergies">Any allergies?</label>
                        <div class="answers"><input type="text" name="answers[allergies]" class="bg-transparent border-b-2 border-dotted w-48 focus:outline-none focus:border-primary-500"></div>
                    </div>
                    <div class="form-question">
                        <label for="q_video_post">Can we make a video and post?</label>
                        <div class="answers space-x-4">
                            <label><input type="radio" name="answers[video_post]" value="yes" checked> Yes</label>
                            <label><input type="radio" name="answers[video_post]" value="no"> No</label>
                        </div>
                    </div>
                </div>

                <!-- Release Statement -->
                <div id="form-content" class="mt-8">
                    <h2 class="text-lg font-bold text-center text-gray-400">Release Statement</h2>
                    <div class="prose dark:prose-invert max-w-none text-gray-300 mt-4 space-y-4">
                        <p>I am aware of all services and products used today. I hereby release and discharge SJ Ink & Beyond, its agents, employees, successors, and any and all parties in interest from all claims whatsoever including demands, grievances and causes of action of every kind in connection with foregoing including those which may not exist or which may hereafter arise from or out of injuries or application of these products.</p>
                        <p>I have read completely and fully understand this release and freely and voluntarily consent to its's terms without duress and with full knowledge of what I am doing and the rights that I am relinquishing forever. I will release SJ Ink & Beyond and any all parties in interest against any and all claims arising from my misrepresentation in granting this release.</p>
                    </div>
                </div>

                <!-- Signature -->
                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-8 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Signed:</label>
                        <div class="mt-1 relative">
                            <canvas id="signature-canvas" class="w-full h-24 bg-gray-50 dark:bg-gray-700 border-b-2 border-dotted"></canvas>
                            <button type="button" id="clear-signature" class="absolute top-0 right-0 text-xs text-primary-500 hover:underline">Clear</button>
                        </div>
                    </div>
                    <div class="text-lg">
                        <strong>Date:</strong> {{ date('m/d/Y') }}
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-10 text-center">
                    <button type="submit" id="submit-button" class="w-full sm:w-auto inline-flex items-center justify-center rounded-md border border-transparent bg-primary-600 px-8 py-3 text-base font-semibold text-white transition-all hover:bg-primary-700">
                        Submit Consent
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('signature-canvas');
            const signaturePad = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255, 255, 255, 0)'
            });
            
            // Adjust canvas size for high DPI screens
            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                signaturePad.clear(); // otherwise contents will be scaled
            }
            window.addEventListener("resize", resizeCanvas);
            resizeCanvas();

            const form = document.getElementById('consent-form');
            const clearButton = document.getElementById('clear-signature');
            const signatureDataInput = document.getElementById('signature-data');
            const hashInput = document.getElementById('form-content-hash');
            const formContent = document.getElementById('form-content');

            clearButton.addEventListener('click', () => {
                signaturePad.clear();
            });

            form.addEventListener('submit', (event) => {
                if (signaturePad.isEmpty()) {
                    alert("Please provide your signature before submitting.");
                    event.preventDefault();
                } else {
                    // Get the signature as a base64 encoded PNG
                    signatureDataInput.value = signaturePad.toDataURL('image/png');
                    // Create a hash of the legal text to ensure it wasn't changed
                    hashInput.value = CryptoJS.MD5(formContent.innerText).toString();
                }
            });
        });
    </script>
</body>
</html>