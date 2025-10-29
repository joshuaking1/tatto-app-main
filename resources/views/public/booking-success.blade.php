<x-public-layout>
    @push('styles')
    <style>
        @keyframes checkmark {
            0% {
                stroke-dashoffset: 100;
            }
            100% {
                stroke-dashoffset: 0;
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        
        .checkmark {
            stroke-dasharray: 100;
            stroke-dashoffset: 100;
            animation: checkmark 0.6s ease-in-out 0.5s forwards;
        }
        
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }
        
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        .success-circle {
            background: linear-gradient(135deg, #10b981, #059669);
            box-shadow: 0 0 30px rgba(16, 185, 129, 0.3);
        }
        
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background: #f59e0b;
            animation: confetti-fall 3s linear infinite;
        }
        
        @keyframes confetti-fall {
            0% {
                transform: translateY(-100vh) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }
        
        .confetti:nth-child(2) { background: #ef4444; animation-delay: 0.5s; }
        .confetti:nth-child(3) { background: #3b82f6; animation-delay: 1s; }
        .confetti:nth-child(4) { background: #8b5cf6; animation-delay: 1.5s; }
        .confetti:nth-child(5) { background: #10b981; animation-delay: 2s; }
    </style>
    @endpush

    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-purple-900 to-gray-900 flex items-center justify-center relative overflow-hidden">
        <!-- Confetti Animation -->
        <div class="confetti" style="left: 10%; animation-delay: 0s;"></div>
        <div class="confetti" style="left: 20%; animation-delay: 0.5s;"></div>
        <div class="confetti" style="left: 30%; animation-delay: 1s;"></div>
        <div class="confetti" style="left: 40%; animation-delay: 1.5s;"></div>
        <div class="confetti" style="left: 50%; animation-delay: 2s;"></div>
        <div class="confetti" style="left: 60%; animation-delay: 0.3s;"></div>
        <div class="confetti" style="left: 70%; animation-delay: 0.8s;"></div>
        <div class="confetti" style="left: 80%; animation-delay: 1.3s;"></div>
        <div class="confetti" style="left: 90%; animation-delay: 1.8s;"></div>
        
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <!-- Success Icon -->
            <div class="w-32 h-32 mx-auto success-circle rounded-full flex items-center justify-center mb-8 float-animation">
                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path class="checkmark" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
        </div>
            
            <!-- Main Heading -->
            <h1 class="text-5xl sm:text-6xl font-extrabold text-white mb-4 fade-in-up" style="animation-delay: 0.2s;">
                <span class="bg-gradient-to-r from-green-400 to-blue-500 bg-clip-text text-transparent">
                    Booking Confirmed!
                </span>
            </h1>
            
            <p class="text-xl text-gray-300 mb-12 fade-in-up" style="animation-delay: 0.4s;">
                🎉 Your appointment has been successfully booked!
            </p>
        
        @if(isset($booking))
            <!-- Booking Details Card -->
            <div class="max-w-2xl mx-auto bg-white/10 backdrop-blur-lg rounded-2xl p-8 border border-white/20 fade-in-up" style="animation-delay: 0.6s;">
                <div class="flex items-center justify-center mb-6">
                    <img src="{{ asset('images/sjonblack.png') }}" alt="Sjinkand Beyond" class="w-12 h-12 object-contain mr-4">
                    <h3 class="text-2xl font-bold text-white">Appointment Details</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left">
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-500/20 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-400">Client</p>
                                <p class="text-lg font-semibold text-white">{{ $booking->client->name }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-400">Date & Time</p>
                                <p class="text-lg font-semibold text-white">{{ $booking->start_time->format('M j, Y \a\t g:i A') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-purple-500/20 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-400">Service</p>
                                <p class="text-lg font-semibold text-white">{{ $booking->service->name }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-pink-500/20 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-pink-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-400">Artist</p>
                                <p class="text-lg font-semibold text-white">{{ $booking->artist->name }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 pt-6 border-t border-white/20">
                    <div class="flex items-center justify-center">
                        <div class="w-10 h-10 bg-yellow-500/20 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400">Duration</p>
                            <p class="text-lg font-semibold text-white">{{ $booking->service->duration_minutes }} minutes</p>
                        </div>
                    </div>
            </div>
        </div>
        @endif
        
            <!-- Success Messages -->
            <div class="mt-12 space-y-4 fade-in-up" style="animation-delay: 0.8s;">
                <div class="flex items-center justify-center space-x-2 text-green-400">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                    </svg>
                    <p class="text-lg font-medium">Confirmation email sent to {{ $booking->client->email ?? 'your email' }}</p>
                </div>
                
                <p class="text-gray-400">You'll receive an SMS reminder 24 hours before your appointment</p>
            </div>
            
            <!-- Action Buttons -->
            <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center fade-in-up" style="animation-delay: 1s;">
                <a href="{{ route('public.home') }}" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold px-8 py-4 rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
            Back to Homepage
        </a>
                <a href="{{ route('public.home') }}" class="bg-white/10 backdrop-blur-lg text-white font-semibold px-8 py-4 rounded-xl border border-white/20 hover:bg-white/20 transition-all duration-300 transform hover:scale-105">
                    View Our Artists
                </a>
            </div>
        </div>
    </div>
</x-public-layout>