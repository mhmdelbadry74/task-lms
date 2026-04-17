<div>
    <button
        type="button"
        wire:click="enroll"
        wire:loading.attr="disabled"
        wire:target="enroll"
        class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-60"
    >
        <span wire:loading.remove wire:target="enroll">Enroll Now</span>
        <span wire:loading wire:target="enroll">Working...</span>
    </button>
    @guest
        <p class="mt-2 text-center text-xs text-gray-500">You will be redirected to sign in, then to a mock payment page to finish enrolling.</p>
    @endguest
</div>
