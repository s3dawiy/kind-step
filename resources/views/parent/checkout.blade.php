<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-2xl border-t-4 border-indigo-500">
                <div class="p-8">
                    <div class="mb-8 flex items-center gap-4 p-4 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl border border-indigo-100 dark:border-indigo-800">
                        <div class="w-12 h-12 bg-white dark:bg-gray-800 rounded-full flex items-center justify-center text-2xl shadow-sm">
                            👶
                        </div>
                        <div>
                            @if(isset($isAll) && $isAll)
                                <h4 class="font-bold text-gray-900 dark:text-white">Subscribing for: All Registered Children</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Global Family Unlock</p>
                            @else
                                <h4 class="font-bold text-gray-900 dark:text-white">Subscribing for: {{ $child->name }}</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Username: {{ $child->username }}</p>
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('parent.payment.process') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="child_id" value="{{ isset($isAll) && $isAll ? 'all' : $child->id }}">
                        
                        <div class="mb-8">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Select a Plan</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <label class="relative flex flex-col p-6 rounded-xl border-2 border-gray-200 dark:border-gray-700 cursor-pointer hover:border-indigo-500 transition has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 dark:has-[:checked]:bg-indigo-900/20">
                                    <input type="radio" name="plan" value="monthly" checked class="absolute top-4 right-4 text-indigo-600 focus:ring-indigo-500" onclick="document.getElementById('amount_display').innerText = '29.99'; document.getElementById('amount_input').value = '29.99';">
                                    <span class="font-bold text-lg text-gray-900 dark:text-white">Monthly Plan</span>
                                    <span class="text-gray-500 dark:text-gray-400 text-sm mt-1">Billed every month</span>
                                    <span class="mt-4 text-2xl font-extrabold text-indigo-600">$29.99</span>
                                </label>

                                <label class="relative flex flex-col p-6 rounded-xl border-2 border-gray-200 dark:border-gray-700 cursor-pointer hover:border-indigo-500 transition has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 dark:has-[:checked]:bg-indigo-900/20">
                                    <input type="radio" name="plan" value="yearly" class="absolute top-4 right-4 text-indigo-600 focus:ring-indigo-500" onclick="document.getElementById('amount_display').innerText = '299.99'; document.getElementById('amount_input').value = '299.99';">
                                    <span class="font-bold text-lg text-gray-900 dark:text-white">Yearly Plan</span>
                                    <span class="text-green-600 text-sm font-bold mt-1">Save 15%</span>
                                    <span class="mt-4 text-2xl font-extrabold text-indigo-600">$299.99</span>
                                </label>
                            </div>
                        </div>

                        <input type="hidden" name="amount" id="amount_input" value="29.99">

                        <div class="mb-8 p-6 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-700">
                            <h3 class="font-bold text-gray-800 dark:text-white mb-4">Payment Summary</h3>
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-600 dark:text-gray-400">Subscription for {{ isset($isAll) && $isAll ? 'All Children' : $child->name }}</span>
                                <span class="font-bold text-gray-900 dark:text-white">$<span id="amount_display">{{ isset($isAll) && $isAll ? '49.99' : '29.99' }}</span></span>
                            </div>
                            <div class="flex justify-between border-t border-gray-200 dark:border-gray-700 pt-2 mt-2">
                                <span class="font-bold text-gray-900 dark:text-white">Total</span>
                                <span class="font-extrabold text-xl text-indigo-600">$<span id="amount_total">{{ isset($isAll) && $isAll ? '49.99' : '29.99' }}</span></span>
                            </div>
                        </div>

                        <div class="mb-8">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Manual Payment Details (Vodafone Cash / InstaPay)</h3>
                            <div class="bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 p-4 mb-6 rounded-r-lg">
                                <p class="text-sm text-blue-800 dark:text-blue-200 font-bold mb-2">Transfer the required amount to one of the following:</p>
                                <ul class="list-disc list-inside text-sm text-blue-700 dark:text-blue-300 font-mono">
                                    <li>Vodafone Cash: 01012345678</li>
                                    <li>InstaPay: center@instapay</li>
                                </ul>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Transfer Method</label>
                                    <select name="method" required class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="vodafone_cash">Vodafone Cash</option>
                                        <option value="instapay">InstaPay</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Sender Phone Number / Handle</label>
                                    <input type="text" name="sender_number" required placeholder="e.g. 010xxxxxxxx" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Upload Transfer Receipt (Screenshot)</label>
                                    <input type="file" name="receipt" required accept="image/*" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-gray-700 dark:text-gray-300 p-2 border rounded-lg">
                                    <p class="text-xs text-gray-500 mt-1">Please ensure the transaction ID is clearly visible.</p>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-lg rounded-xl shadow-lg transition-transform hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2">
                            <i data-lucide="upload-cloud" class="w-6 h-6"></i>
                            Submit Transfer for Verification
                        </button>
                    </form>

                    <p class="text-center text-xs text-gray-400 mt-6">
                        Once submitted, the admin will verify your transaction manually. This usually takes between 1-3 hours.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Update total display when amount changes
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === "characterData" || mutation.type === "childList") {
                    document.getElementById('amount_total').innerText = mutation.target.innerText;
                }
            });
        });
        observer.observe(document.getElementById('amount_display'), { childList: true, characterData: true, subtree: true });
    </script>
</x-app-layout>
