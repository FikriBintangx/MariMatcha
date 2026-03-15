<div class="product-card bento-card relative group flex flex-col h-full bg-white rounded-[32px] overflow-hidden border border-matcha-100/50 hover:border-matcha-300 transition-all duration-500 hover:-translate-y-2">
    <!-- Image Section -->
    <div class="relative aspect-square overflow-hidden bg-matcha-50">
        <a href="{{ route('shop.show', $product) }}" class="block w-full h-full">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
        </a>
        
        <!-- Status Tags -->
        <div class="absolute top-4 left-4 flex flex-col gap-2">
            @if($product->is_featured)
                <span class="bg-matcha-500 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-lg">Featured</span>
            @endif
            @if($product->is_best_seller)
                <span class="bg-yellow-400 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-lg">Best Seller</span>
            @endif
        </div>

        @php
            $isInWishlist = false;
            if (auth()->check()) {
                $isInWishlist = auth()->user()->wishlist->contains($product->id);
            } else {
                $isInWishlist = \App\Models\Wishlist::where('product_id', $product->id)
                    ->where('session_id', session()->getId())
                    ->exists();
            }
        @endphp

        <!-- Quick Access -->
        <div class="absolute bottom-4 right-4 flex gap-2 translate-y-20 group-hover:translate-y-0 transition-transform duration-500">
            <button type="button" onclick="handleToggleWishlist({{ $product->id }}, this)" 
                class="bg-white/90 backdrop-blur-md p-3 rounded-2xl shadow-xl hover:bg-matcha-500 hover:text-white transition-colors {{ $isInWishlist ? 'text-red-500' : '' }}">
                <i class="{{ $isInWishlist ? 'fas' : 'far' }} fa-heart"></i>
            </button>
            <form action="{{ route('shop.cart.add', $product) }}" method="POST" class="add-to-cart-form">
                @csrf
                <button type="submit" class="bg-matcha-500 p-3 rounded-2xl shadow-xl text-white hover:bg-matcha-600 transition-colors btn-bounce">
                    <i class="fas fa-shopping-cart"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Info Section -->
    <div class="p-6 flex flex-col flex-1">
        <div class="flex justify-between items-start mb-2">
            <span class="text-xs font-bold text-matcha-600 uppercase tracking-widest">{{ $product->category->name }}</span>
            <div class="flex items-center gap-1 text-yellow-400 text-xs font-bold">
                <i class="fas fa-star"></i>
                <span>{{ number_format($product->average_rating, 1) }}</span>
            </div>
        </div>
        
        <h3 class="text-lg font-black text-slate-800 mb-1 line-clamp-1 hover:text-matcha-600 transition-colors">
            <a href="{{ route('shop.show', $product) }}">{{ $product->name }}</a>
        </h3>
        
        <p class="text-slate-500 text-xs line-clamp-2 mb-4 leading-relaxed">
            {{ $product->description }}
        </p>

        <!-- Social Proof Widget -->
        <div class="flex items-center gap-2 mb-4">
            <div class="flex -space-x-1">
                @for($i = 0; $i < 3; $i++)
                    <div class="w-4 h-4 rounded-full border border-white bg-matcha-200 flex items-center justify-center text-[6px] font-bold">
                        <i class="fas fa-user text-white"></i>
                    </div>
                @endfor
            </div>
            <span class="text-[9px] font-bold text-slate-400 italic">2{{ $product->id % 9 }} lovers ritualizing this today</span>
        </div>

        <div class="mt-auto flex items-center justify-between pt-4 border-t border-slate-50">
            <span class="text-xl font-black text-matcha-700 bg-matcha-50/50 px-3 py-1 rounded-xl">@currency($product->price)</span>
            <div class="flex -space-x-2">
                 @for($i = 0; $i < 3; $i++)
                    <img class="w-6 h-6 rounded-full border-2 border-white" src="https://ui-avatars.com/api/?name=User+{{ $i }}&background=8bc34a&color=fff" alt="">
                 @endfor
                 <div class="w-6 h-6 rounded-full border-2 border-white bg-slate-100 flex items-center justify-center text-[8px] font-bold text-slate-400">
                     +12
                 </div>
            </div>
        </div>
    </div>
</div>