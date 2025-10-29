<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            POS Terminal
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-12 gap-6">

                <!-- Left Column: Product/Service Selection -->
                <div class="col-span-12 lg:col-span-7">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Services</h3>
                        <div id="service-list" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                            @foreach ($services as $service)
                                <button class="add-item-btn p-4 border rounded-lg text-center hover:bg-gray-100 dark:border-gray-600 dark:hover:bg-gray-700 transition"
                                    data-id="{{ $service->id }}"
                                    data-name="{{ $service->name }}"
                                    data-price="{{ $service->price }}"
                                    data-type="App\Models\Service">
                                    <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $service->name }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">GHS {{ number_format($service->price, 2) }}</p>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Products</h3>
                        <div id="product-list" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                            @forelse ($products as $product)
                                <button class="add-item-btn p-4 border rounded-lg text-center hover:bg-gray-100 dark:border-gray-600 dark:hover:bg-gray-700 transition @if($product->quantity <= 0) opacity-50 cursor-not-allowed @endif"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->sale_price }}"
                                    data-type="App\Models\Product"
                                    data-quantity="{{ $product->quantity }}"
                                    @if($product->quantity <= 0) disabled @endif>
                                    
                                    <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $product->name }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">GHS {{ number_format($product->sale_price, 2) }}</p>
                                    <span class="text-xs text-gray-400 dark:text-gray-500">Stock: {{ $product->quantity }}</span>
                                </button>
                            @empty
                                <p class="col-span-full text-gray-500 text-sm">No products available for sale.</p>
                            @endforelse
                        </div>
                    </div>

                </div>

                <!-- Right Column: Cart / Checkout -->
                <div class="col-span-12 lg:col-span-5">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 sticky top-24">
                        
                        {{-- ===== ADD THIS NEW SECTION ===== --}}
                        <div id="booking-linker" class="mb-4 pb-4 border-b dark:border-gray-600">
                            <label for="booking-search" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Attach Booking (optional)</label>
                            <select id="booking-search" placeholder="Search by client name..."></select>
                            <div id="linked-booking-info" class="hidden mt-2 p-2 bg-primary-50 dark:bg-gray-700/50 rounded-lg text-sm"></div>
                        </div>
                        {{-- ===== END OF NEW SECTION ===== --}}
                        
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Current Sale</h3>
                        
                        <!-- Cart Items -->
                        <div id="cart-items" class="divide-y dark:divide-gray-600">
                            <!-- Cart items will be dynamically added here -->
                            <p id="cart-empty-msg" class="text-gray-500 py-4 text-center">Your cart is empty.</p>
                        </div>

                        <!-- Totals Section -->
                        <div class="mt-6 border-t dark:border-gray-600 pt-4 space-y-2">
                            <div class="flex justify-between text-gray-700 dark:text-gray-300">
                                <span>Subtotal</span>
                                <span id="cart-subtotal">GHS 0.00</span>
                            </div>
                            <div class="flex justify-between text-gray-700 dark:text-gray-300">
                                <span>Tax (0%)</span>
                                <span id="cart-tax">GHS 0.00</span>
                            </div>
                            <div class="flex justify-between font-bold text-lg text-gray-900 dark:text-white">
                                <span>Total</span>
                                <span id="cart-total">GHS 0.00</span>
                            </div>
                        </div>
                        
                        <!-- Payments Section -->
                        <div class="mt-6 border-t dark:border-gray-600 pt-4">
                            <div id="payment-list" class="space-y-2 mb-4">
                                <!-- Applied payments will be added here -->
                            </div>
                            
                            <div class="flex gap-2 items-center mb-4">
                                <input type="number" id="payment-amount" placeholder="Amount" class="w-1/2 bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md">
                                <select id="payment-method" class="w-1/2 bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md">
                                    <option>Cash</option>
                                    <option>Card</option>
                                    <option>Mobile Money</option>
                                </select>
                            </div>
                            <button id="add-payment-btn" class="w-full text-sm font-semibold text-primary-600 hover:bg-primary-50 dark:hover:bg-gray-700 p-2 rounded-md">
                                + Add Payment
                            </button>
                        </div>

                        <!-- Totals & Checkout -->
                        <div class="mt-4 border-t dark:border-gray-600 pt-4 space-y-2">
                            <div class="flex justify-between font-semibold text-lg">
                                <span>Total Due</span>
                                <span id="cart-total">GHS 0.00</span>
                            </div>
                            <div class="flex justify-between text-primary-500">
                                <span>Total Paid</span>
                                <span id="total-paid">GHS 0.00</span>
                            </div>
                            <div class="flex justify-between font-bold text-xl text-green-500">
                                <span>Remaining</span>
                                <span id="amount-remaining">GHS 0.00</span>
                            </div>
                        </div>

                        <!-- Checkout Button -->
                        <div class="mt-6">
                            <button id="checkout-btn" disabled class="w-full inline-flex items-center justify-center gap-2 rounded-md border border-transparent bg-green-600 px-4 py-3 text-base font-semibold text-white transition-all hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-50 disabled:cursor-not-allowed">
                                Complete Sale
                            </button>
                        </div>

                        <!-- Paystack Payment Form -->
                        <div class="mt-4">
                            <form action="{{ route('paystack.initiate') }}" method="POST" id="paystack-form">
                                @csrf
                                <input type="hidden" name="cart_data" id="cart_data_input">
                                <input type="hidden" name="total_amount" id="total_amount_input">
                                <input type="hidden" name="booking_id" id="booking_id_input">
                                
                                <button type="submit" id="paystack-btn" disabled class="w-full inline-flex items-center justify-center gap-2 rounded-md border border-transparent bg-primary-600 px-4 py-3 text-base font-semibold text-white transition-all hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-50 disabled:cursor-not-allowed">
                                    Pay with Paystack
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // --- STATE ---
        const cart = [];
        const payments = [];
        const linkedBookingInfo = document.getElementById('linked-booking-info');
        let linkedBooking = null;

        // --- DOM ELEMENTS ---
        const cartItemsContainer = document.getElementById('cart-items');
        const cartTotalEl = document.getElementById('cart-total');
        const checkoutBtn = document.getElementById('checkout-btn');
        const addPaymentBtn = document.getElementById('add-payment-btn');
        const paymentAmountInput = document.getElementById('payment-amount');
        const paymentMethodSelect = document.getElementById('payment-method');
        const paymentListContainer = document.getElementById('payment-list');
        const totalPaidEl = document.getElementById('total-paid');
        const amountRemainingEl = document.getElementById('amount-remaining');
        const cartEmptyMsg = document.getElementById('cart-empty-msg');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const bookingIdInput = document.getElementById('booking_id_input');

        // --- TOM SELECT INITIALIZATION for Booking Search ---
        const bookingSelect = new TomSelect("#booking-search", {
            valueField: 'id',
            labelField: 'client.name',
            searchField: 'client.name',
            load: function(query, callback) {
                fetch('{{ route("api.bookings.search") }}?q=' + encodeURIComponent(query))
                    .then(response => response.json())
                    .then(bookings => {
                        // Add a custom property for display
                        bookings.forEach(b => {
                            b.displayText = `${b.client.name} @ ${new Date(b.start_time).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}`;
                        });
                        callback(bookings);
                    })
                    .catch(() => callback());
            },
            render: {
                option: function(data, escape) {
                    return `<div>${escape(data.displayText)}</div>`;
                },
                item: function(data, escape) {
                    return `<div>${escape(data.displayText)}</div>`;
                }
            },
            onChange: function(value) {
                if (!value) {
                    linkedBooking = null;
                    linkedBookingInfo.classList.add('hidden');
                    bookingIdInput.value = ''; // Clear the input when un-linking
                    // Remove deposit payment if it exists
                    const depositIndex = payments.findIndex(p => p.method === 'Deposit');
                    if (depositIndex > -1) {
                        payments.splice(depositIndex, 1);
                    }
                } else {
                    // Find the full booking object
                    this.load( (data) => {
                        const booking = this.options[value];
                        linkedBooking = booking;
                        bookingIdInput.value = booking.id; // Set the input when linking

                        if (booking.deposit_paid > 0) {
                            // Check if a deposit is already applied
                            if (!payments.some(p => p.method === 'Deposit')) {
                                payments.push({
                                    amount: parseFloat(booking.deposit_paid),
                                    method: 'Deposit',
                                    readonly: true // A custom flag to prevent removal
                                });
                            }
                        }
                        linkedBookingInfo.innerHTML = `Linked to <strong>${booking.displayText}</strong>`;
                        linkedBookingInfo.classList.remove('hidden');
                    });
                }
                renderPayments(); // Re-render payments to show the deposit
            }
        });

        // --- Event Listener for adding items ---
        document.getElementById('service-list').parentElement.addEventListener('click', function (e) {
            const button = e.target.closest('.add-item-btn');
            if (!button) return;
            addToCart(button);
        });

        document.getElementById('product-list').addEventListener('click', function (e) {
            const button = e.target.closest('.add-item-btn');
            if (!button) return;
            addToCart(button);
        });

        // --- CORE FUNCTIONS ---
        function addToCart(button) {
            // If the item is a product, check stock levels
            if (button.dataset.type === 'App\\Models\\Product') {
                const availableStock = parseInt(button.dataset.quantity);
                const existingItem = cart.find(item => item.id === button.dataset.id && item.type === button.dataset.type);
                const currentQuantityInCart = existingItem ? existingItem.quantity : 0;

                if (currentQuantityInCart >= availableStock) {
                    alert(`Error: Cannot add more of "${button.dataset.name}". Only ${availableStock} available in stock.`);
                    return;
                }
            }
            
            // Find if the item already exists in the cart
            const existingItemInCart = cart.find(item => item.id === button.dataset.id && item.type === button.dataset.type);

            if (existingItemInCart) {
                existingItemInCart.quantity++;
            } else {
                const cartItem = {
                    id: button.dataset.id,
                    name: button.dataset.name,
                    price: parseFloat(button.dataset.price),
                    type: button.dataset.type,
                    quantity: 1
                };
                // If it's a product, also store its max available stock
                if (cartItem.type === 'App\\Models\\Product') {
                    cartItem.availableStock = parseInt(button.dataset.quantity);
                }
                cart.push(cartItem);
            }
            renderCart();
        }

        function updateQuantity(index, newQuantity) {
            const item = cart[index];

            // Check stock only for products
            if (item.type === 'App\\Models\\Product' && newQuantity > item.availableStock) {
                alert(`Error: Cannot set quantity to ${newQuantity}. Only ${item.availableStock} of "${item.name}" available in stock.`);
                renderCart(); 
                return;
            }

            if (newQuantity <= 0) {
                cart.splice(index, 1);
            } else {
                item.quantity = newQuantity;
            }
            renderCart();
        }

        // --- RENDER & CALCULATION FUNCTIONS ---
        function renderCart() {
            cartItemsContainer.innerHTML = '';

            if (cart.length === 0) {
                cartItemsContainer.appendChild(cartEmptyMsg);
                cartEmptyMsg.style.display = 'block';
            } else {
                cartEmptyMsg.style.display = 'none';
                cart.forEach((item, index) => {
                    const itemEl = document.createElement('div');
                    itemEl.className = 'flex items-center justify-between py-3';
                    itemEl.innerHTML = `
                        <div class="flex-grow">
                            <p class="font-semibold text-gray-800 dark:text-gray-200">${item.name}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Price:</span>
                                <input type="number" step="0.01" min="0" value="${item.price.toFixed(2)}" class="w-28 bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md price-input" data-index="${index}">
                            </div>
                        </div>
                        <div class="flex items-center">
                            <input type="number" value="${item.quantity}" min="1" class="w-16 text-center bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md quantity-input" data-index="${index}">
                        </div>
                        <div class="ml-4">
                            <p class="font-semibold text-gray-800 dark:text-gray-200">GHS ${(item.price * item.quantity).toFixed(2)}</p>
                        </div>
                    `;
                    cartItemsContainer.appendChild(itemEl);
                });
            }

            updateTotals();
        }

        function renderPayments() {
            paymentListContainer.innerHTML = '';
            payments.forEach((p, index) => {
                const paymentEl = document.createElement('div');
                paymentEl.className = 'flex justify-between items-center text-sm p-2 bg-gray-50 dark:bg-gray-700/50 rounded';
                paymentEl.innerHTML = `
                    <span>${p.method}: <strong>GHS ${p.amount.toFixed(2)}</strong></span>
                    ${p.readonly ? '' : '<button class="remove-payment-btn text-red-500 hover:text-red-700" data-index="' + index + '">&times;</button>'}
                `;
                paymentListContainer.appendChild(paymentEl);
            });
            updateTotals();
        }

        function updateTotals() {
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const totalPaid = payments.reduce((sum, p) => sum + p.amount, 0);
            const remaining = total - totalPaid;

            cartTotalEl.textContent = `GHS ${total.toFixed(2)}`;
            totalPaidEl.textContent = `GHS ${totalPaid.toFixed(2)}`;
            amountRemainingEl.textContent = `GHS ${remaining.toFixed(2)}`;
            
            // Set the default payment amount to the remaining balance
            if (remaining > 0) {
                paymentAmountInput.value = remaining.toFixed(2);
            } else {
                paymentAmountInput.value = '';
            }

            // Enable checkout only if the full amount is paid
            checkoutBtn.disabled = Math.abs(remaining) > 0.01 || cart.length === 0;
            
            // Enable Paystack button if there are items in cart
            const paystackBtn = document.getElementById('paystack-btn');
            paystackBtn.disabled = cart.length === 0;
        }

        // --- EVENT LISTENERS ---
        addPaymentBtn.addEventListener('click', () => {
            const amount = parseFloat(paymentAmountInput.value);
            const method = paymentMethodSelect.value;
            if (isNaN(amount) || amount <= 0) {
                alert('Please enter a valid payment amount.');
                return;
            }
            payments.push({ amount, method });
            renderPayments();
        });

        paymentListContainer.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-payment-btn')) {
                const index = parseInt(e.target.dataset.index);
                payments.splice(index, 1);
                renderPayments();
            }
        });

        // Event listener for quantity changes
        cartItemsContainer.addEventListener('change', function(e) {
            if (e.target.classList.contains('quantity-input')) {
                const index = parseInt(e.target.dataset.index);
                const newQuantity = parseInt(e.target.value);
                updateQuantity(index, newQuantity);
            } else if (e.target.classList.contains('price-input')) {
                const index = parseInt(e.target.dataset.index);
                const newPrice = parseFloat(e.target.value);
                if (isNaN(newPrice) || newPrice < 0) {
                    e.target.value = cart[index].price.toFixed(2);
                    return;
                }
                cart[index].price = newPrice;
                renderCart();
            }
        });

        // --- SUCCESS MODAL FUNCTIONALITY ---
        const successModal = document.getElementById('successModal');
        const printReceiptBtn = document.getElementById('print-receipt-btn');
        const newSaleBtn = document.getElementById('new-sale-btn');
        let lastSaleId = null;

        function showSuccessModal(saleId) {
            lastSaleId = saleId;
            successModal.classList.remove('hidden');
        }

        function startNewSale() {
            cart.length = 0;
            payments.length = 0;
            
            // Also clear the linked booking from the UI and state
            if (typeof bookingSelect !== 'undefined' && bookingSelect.clear) {
                bookingSelect.clear();
            }
            linkedBooking = null;
            document.getElementById('linked-booking-info').classList.add('hidden');
            document.getElementById('booking_id_input').value = '';

            renderCart(); // This calls updateTotals() internally
            successModal.classList.add('hidden');
        }

        printReceiptBtn.addEventListener('click', () => {
            if (lastSaleId) {
                // Construct the URL to the receipt page
                const url = `/sales/${lastSaleId}/receipt`;
                window.open(url, '_blank');
            }
        });

        newSaleBtn.addEventListener('click', startNewSale);
        
        checkoutBtn.addEventListener('click', function() {
            if (cart.length === 0) return;

            const totalAmount = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            const saleData = {
                items: cart,
                payments: payments,
                total_amount: totalAmount,
                booking_id: linkedBooking ? linkedBooking.id : null
            };

            checkoutBtn.disabled = true;
            checkoutBtn.textContent = 'Processing...';

            fetch('{{ route("pos.checkout") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(saleData)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Checkout failed!');
                }
                return response.json();
            })
            .then(data => {
                showSuccessModal(data.sale_id);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            })
            .finally(() => {
                checkoutBtn.disabled = false;
                checkoutBtn.textContent = 'Complete Sale';
            });
        });

        // --- PAYSTACK FORM HANDLING ---
        document.getElementById('paystack-form').addEventListener('submit', function(e) {
            if (cart.length === 0) {
                e.preventDefault();
                alert('Your cart is empty');
                return;
            }

            const totalAmount = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            // Set the form data before submission
            document.getElementById('cart_data_input').value = JSON.stringify(cart);
            document.getElementById('total_amount_input').value = totalAmount;
            
            // Let the form submit normally - the server will redirect to Paystack
        });

        // --- INITIALIZATION ---
        renderCart();
        renderPayments();
        
        // Check for Paystack success redirect
        @if(session('sale_success'))
            showSuccessModal({{ session('sale_success') }});
        @endif
    });
    </script>
    @endpush

    <!-- Sale Success Modal -->
    <div id="successModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-sm p-8 text-center">
            <div class="w-16 h-16 mx-auto bg-green-100 dark:bg-green-800/50 rounded-full flex items-center justify-center">
                <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h3 class="mt-5 text-2xl font-bold text-gray-900 dark:text-white">Sale Completed!</h3>
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                <button id="print-receipt-btn" class="w-full inline-flex items-center justify-center gap-2 rounded-md border border-transparent bg-primary-600 px-6 py-3 text-sm font-semibold text-white">
                    Print Receipt
                </button>
                <button id="new-sale-btn" class="w-full inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-6 py-3 text-sm font-semibold text-gray-700 dark:text-gray-200">
                    Start New Sale
                </button>
            </div>
        </div>
    </div>
</x-app-layout>