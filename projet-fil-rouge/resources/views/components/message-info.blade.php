<div class="flex items-center p-4 rounded-lg shadow-md
    @if($type == 'primary') bg-blue-100 border-l-4 border-blue-500 text-blue-700
    @elseif($type == 'warning') bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700
    @else bg-red-100 border-l-4 border-red-500 text-red-700
    @endif
">
    <!-- Icône du message -->
    <div class="mr-4 text-2xl">
        @if($type == 'primary')
            ✅
        @elseif($type == 'warning')
            ⚠️
        @else
            ❗️
        @endif
    </div>

    <!-- Texte du message -->
    <div class="flex-1 text-sm font-medium">
        {{ $message }}
    </div>
</div>
