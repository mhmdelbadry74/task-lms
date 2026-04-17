<div>
    <button
        type="button"
        wire:click="markComplete"
        wire:loading.attr="disabled"
        wire:target="markComplete"
        class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-60"
    >
        <span wire:loading.remove wire:target="markComplete">Mark as complete</span>
        <span wire:loading wire:target="markComplete">Saving...</span>
    </button>
</div>
