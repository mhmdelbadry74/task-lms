<section class="mx-auto max-w-lg px-4 py-10 sm:px-6 lg:px-8">
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">Mock checkout</p>
        <h1 class="mt-2 text-2xl font-bold text-gray-900">Complete enrollment</h1>
        <p class="mt-2 text-sm text-gray-600">
            This is a <strong>simulated</strong> payment step for the demo. No real charges are made. Use the sample card below or keep the prefilled values.
        </p>

        <div class="mt-6 rounded-xl border border-gray-100 bg-gray-50 p-4">
            <p class="text-sm font-semibold text-gray-900">{{ $course->title }}</p>
            @if (! is_null($course->rating))
                <p class="mt-1 text-xs text-gray-500">Course rating {{ number_format((float) $course->rating, 1) }} / 5</p>
            @endif
            <p class="mt-3 text-lg font-bold text-gray-900">$0.00 <span class="text-sm font-normal text-gray-500">(demo)</span></p>
        </div>

        <form wire:submit="completeMockPayment" class="mt-8 space-y-4">
            <div>
                <label for="cardholder" class="block text-sm font-medium text-gray-700">Name on card</label>
                <input
                    id="cardholder"
                    type="text"
                    wire:model="cardholder"
                    autocomplete="cc-name"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    placeholder="Ada Lovelace"
                />
                @error('cardholder')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="card-number" class="block text-sm font-medium text-gray-700">Card number</label>
                <input
                    id="card-number"
                    type="text"
                    wire:model="cardNumber"
                    inputmode="numeric"
                    autocomplete="cc-number"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    placeholder="4242 4242 4242 4242"
                />
                @error('cardNumber')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="card-expiry" class="block text-sm font-medium text-gray-700">Expiry</label>
                    <input
                        id="card-expiry"
                        type="text"
                        wire:model="cardExpiry"
                        autocomplete="cc-exp"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                        placeholder="MM/YY"
                    />
                    @error('cardExpiry')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="card-cvc" class="block text-sm font-medium text-gray-700">CVC</label>
                    <input
                        id="card-cvc"
                        type="text"
                        wire:model="cardCvc"
                        autocomplete="cc-csc"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                        placeholder="123"
                    />
                    @error('cardCvc')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="completeMockPayment"
                class="mt-2 inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow hover:bg-indigo-500 disabled:opacity-60"
            >
                <span wire:loading.remove wire:target="completeMockPayment">Pay $0.00 and enroll</span>
                <span wire:loading wire:target="completeMockPayment">Processing…</span>
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-gray-500">
            <a href="{{ route('courses.show', $course) }}" class="font-medium text-indigo-600 hover:text-indigo-500">← Back to course</a>
        </p>
    </div>
</section>
