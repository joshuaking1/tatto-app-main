<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Queue</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Custom styles for the display screen */
        body { background-color: #111827; font-family: 'Figtree', sans-serif; }
        .display-card { background-color: #1F2937; border: 1px solid #374151; }
    </style>
</head>
<body class="text-white p-8">
    <div class="grid grid-cols-3 gap-8 h-screen">

        <!-- "Now Serving" Column -->
        <div class="col-span-2 flex flex-col gap-8">
            <div class="display-card rounded-2xl p-8 flex-grow flex flex-col">
                <h2 class="text-4xl font-bold text-primary-400 uppercase tracking-widest mb-6">Now Serving</h2>
                <div id="serving-list" class="flex-grow space-y-4">
                    {{-- Content will be injected by JavaScript --}}
                </div>
            </div>
        </div>

        <!-- "Waiting" Column -->
        <div class="col-span-1 flex flex-col gap-8">
            <div class="display-card rounded-2xl p-8 flex-grow flex flex-col">
                <h2 class="text-3xl font-bold text-yellow-400 uppercase tracking-widest mb-6">Waiting</h2>
                <div id="waiting-list" class="flex-grow space-y-3">
                    {{-- Content will be injected by JavaScript --}}
                </div>
            </div>
        </div>

    </div>
    
    <script type="module">
        const servingList = document.getElementById('serving-list');
        const waitingList = document.getElementById('waiting-list');
        
        // --- RENDER FUNCTIONS (Same as before) ---
        function renderServing(items) {
            servingList.innerHTML = ''; // Clear existing items
            if (items.length > 0) {
                items.forEach((item, index) => {
                    const isPrimary = index === 0;
                    const artistName = item.artist ? `with ${item.artist.name}` : '';
                    const cardClass = isPrimary ? 'bg-primary-500 text-white' : 'bg-gray-700';
                    const numberSize = isPrimary ? 'text-9xl' : 'text-7xl';
                    const nameSize = isPrimary ? 'text-5xl' : 'text-3xl';

                    servingList.innerHTML += `
                        <div class="${cardClass} rounded-xl p-6 transform transition-all duration-500">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="${nameSize} font-extrabold">${item.client.name}</p>
                                    <p class="text-2xl font-medium opacity-80">${artistName}</p>
                                </div>
                                <p class="${numberSize} font-black">${item.queue_number}</p>
                            </div>
                        </div>
                    `;
                });
            } else {
                servingList.innerHTML = `<p class="text-3xl text-gray-500 text-center mt-16">No one is currently being served.</p>`;
            }
        }
        
        function renderWaiting(items) {
            waitingList.innerHTML = ''; // Clear
            if (items.length > 0) {
                items.forEach(item => {
                    waitingList.innerHTML += `
                        <div class="flex items-center justify-between text-3xl font-bold bg-gray-800 p-4 rounded-lg">
                            <span>${item.client.name}</span>
                            <span>${item.queue_number}</span>
                        </div>
                    `;
                });
            } else {
                waitingList.innerHTML = `<p class="text-xl text-gray-500 text-center mt-8">The waiting list is empty.</p>`;
            }
        }

        // --- SPEECH SYNTHESIS LOGIC ---
        let lastServedClientId = null; // Variable to track the last announced client
        let lastCompletedClientId = null; // Variable to track completed clients
        let isFirstLoad = true; // A flag to prevent announcing on the first page load

        function announceClient(item) {
            if (!item || !('speechSynthesis' in window)) {
                console.warn("Speech Synthesis not supported by this browser.");
                return;
            }

            // Construct the announcement text for tattoo shop
            const artistName = item.artist ? `with ${item.artist.name}` : '';
            const textToSpeak = `Now serving, number ${item.queue_number}. ${item.client.name}, ${artistName}. Welcome to our tattoo studio, we're excited to create something amazing for you today!`;

            // Create a new speech utterance
            const utterance = new SpeechSynthesisUtterance(textToSpeak);
            
            // Configure the voice to British UK Female
            const voices = window.speechSynthesis.getVoices();
            const britishFemaleVoice = voices.find(voice => 
                voice.name.includes('UK') && 
                voice.name.includes('Female') ||
                voice.name.includes('British') && 
                voice.name.includes('Female') ||
                voice.name === 'Google UK English Female' ||
                voice.name === 'Microsoft Hazel Desktop - English (Great Britain)' ||
                voice.name === 'Microsoft Susan Desktop - English (Great Britain)'
            );
            
            if (britishFemaleVoice) {
                utterance.voice = britishFemaleVoice;
                console.log('Using voice:', britishFemaleVoice.name);
            } else {
                console.log('British UK Female voice not found, using default voice');
            }
            
            utterance.rate = 0.9; // Slightly slower for clarity
            utterance.pitch = 1.0; // Normal pitch for more natural sound
            utterance.lang = 'en-GB'; // Set language to British English

            // Speak the text
            window.speechSynthesis.speak(utterance);
        }

        function announceCompletion(item) {
            if (!item || !('speechSynthesis' in window)) {
                console.warn("Speech Synthesis not supported by this browser.");
                return;
            }

            // Construct the completion announcement text for tattoo shop
            const textToSpeak = `Thank you ${item.client.name} for choosing our tattoo studio! We hope you love your new artwork and we look forward to seeing you again soon. Have a wonderful day!`;

            // Create a new speech utterance
            const utterance = new SpeechSynthesisUtterance(textToSpeak);
            
            // Configure the voice to British UK Female
            const voices = window.speechSynthesis.getVoices();
            const britishFemaleVoice = voices.find(voice => 
                voice.name.includes('UK') && 
                voice.name.includes('Female') ||
                voice.name.includes('British') && 
                voice.name.includes('Female') ||
                voice.name === 'Google UK English Female' ||
                voice.name === 'Microsoft Hazel Desktop - English (Great Britain)' ||
                voice.name === 'Microsoft Susan Desktop - English (Great Britain)'
            );
            
            if (britishFemaleVoice) {
                utterance.voice = britishFemaleVoice;
            }
            
            utterance.rate = 0.9; // Slightly slower for clarity
            utterance.pitch = 1.0; // Normal pitch for more natural sound
            utterance.lang = 'en-GB'; // Set language to British English

            // Speak the text
            window.speechSynthesis.speak(utterance);
        }


        // --- AJAX POLLING LOGIC (UPDATED) ---
        async function fetchQueueData() {
            try {
                const response = await fetch('{{ route("queue.data") }}');
                const data = await response.json();
                
                // Render the visual display
                renderServing(data.serving);
                renderWaiting(data.waiting);

                // --- Announcement Logic ---
                const currentServingClient = data.serving.length > 0 ? data.serving[0] : null;

                if (isFirstLoad) {
                    // On the very first load, just set the initial state without announcing
                    lastServedClientId = currentServingClient ? currentServingClient.id : null;
                    lastCompletedClientId = null;
                    isFirstLoad = false;
                } else {
                    // Check for new client being served
                    if (currentServingClient && currentServingClient.id !== lastServedClientId) {
                        // New client has been called
                        announceClient(currentServingClient);
                        lastServedClientId = currentServingClient.id;
                    } else if (!currentServingClient && lastServedClientId !== null) {
                        // Client has been completed (no longer in serving list)
                        // We need to get the completed client info from the previous state
                        if (lastCompletedClientId !== lastServedClientId) {
                            // This means a client was just completed
                            // We'll announce a generic completion message since we don't have the client details
                            announceCompletion({ client: { name: "valued customer" } });
                            lastCompletedClientId = lastServedClientId;
                        }
                        lastServedClientId = null;
                    }
                }

            } catch (error) {
                console.error("Error fetching queue data:", error);
            }
        }

        // --- INITIALIZATION ---
        // Fetch the data immediately when the page loads
        fetchQueueData();

        // And then fetch the data again every 5 seconds
        setInterval(fetchQueueData, 5000);
    </script>
</body>
</html>