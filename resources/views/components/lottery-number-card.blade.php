{{-- resources/views/components/lottery-number-card.blade.php --}}
<div class="flex justify-between items-center bg-[#121414] rounded px-3 py-2 hover:bg-[#1a1c1c] transition">
    <span class="text-gray-300 text-sm font-medium">
        {{ $label }}
    </span>
    <span class="{{ $getTextSizeClass() }} {{ $getTextColorClass() }} font-bold tracking-wider">
        {{ $value }}
    </span>
</div>
