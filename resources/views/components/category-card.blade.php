@props(['category'])

<a href="{{ route('shop', ['category' => $category['slug']]) }}" class="block group">
    <div class="bg-white rounded-xl card-shadow overflow-hidden transition-all duration-300 hover:-translate-y-1">
        <div class="p-4 bg-gray-50">
            <img 
                src="{{ $category['image'] }}" 
                alt="{{ $category['name'] }}" 
                class="w-full h-32 object-contain group-hover:scale-105 transition-transform duration-300"
            >
        </div>
        <div class="p-3 text-center">
            <h3 class="font-semibold text-gray-900 text-sm group-hover:text-red-600 transition">
                {{ $category['name'] }}
            </h3>   
        </div>
    </div>
</a>
