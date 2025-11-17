@extends('layouts.articles')

@section('title', 'Articles - EcoEvents')

@section('content')
<div class="py-12 px-4">
    <div class="max-w-7xl mx-auto">
        <!-- Search and Controls Bar -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                <!-- Search Form -->
                <form action="{{ route('articles.index') }}" method="GET" class="flex-1 max-w-md">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Rechercher des articles..."
                               class="w-full glass-effect rounded-full px-6 py-3 pl-12 pr-4 border-0 focus:ring-2 focus:ring-logo-teal/50 text-logo-forest placeholder-logo-forest/60">
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                            <svg class="w-5 h-5 text-logo-forest/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        @if(request('search'))
                            <a href="{{ route('articles.index') }}" class="absolute right-4 top-1/2 transform -translate-y-1/2">
                                <svg class="w-5 h-5 text-logo-forest/60 hover:text-logo-forest" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Category Filter -->
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <select onchange="changeCategory(this.value)"
                                class="glass-effect rounded-full px-4 py-2 border-0 focus:ring-2 focus:ring-logo-teal/50 text-logo-forest text-sm">
                            <option value="">Toutes les catégories</option>
                            @foreach(\App\Models\Category::active()->get() as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->icon }} {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort Options -->
                    <div class="relative">
                        <select onchange="changeSort(this.value)"
                                class="glass-effect rounded-full px-4 py-2 border-0 focus:ring-2 focus:ring-logo-teal/50 text-logo-forest text-sm">
                            <option value="published_at_desc" {{ request('sort', 'published_at') == 'published_at' && request('order', 'desc') == 'desc' ? 'selected' : '' }}>
                                Plus récents
                            </option>
                            <option value="published_at_asc" {{ request('sort') == 'published_at' && request('order') == 'asc' ? 'selected' : '' }}>
                                Plus anciens
                            </option>
                            <option value="title_asc" {{ request('sort') == 'title' && request('order') == 'asc' ? 'selected' : '' }}>
                                Titre A-Z
                            </option>
                            <option value="title_desc" {{ request('sort') == 'title' && request('order') == 'desc' ? 'selected' : '' }}>
                                Titre Z-A
                            </option>
                            <option value="views_count_desc" {{ request('sort') == 'views_count' && request('order') == 'desc' ? 'selected' : '' }}>
                                Plus populaires
                            </option>
                        </select>
                    </div>

                    @auth
                        <a href="{{ route('articles.create') }}" class="bg-gradient-to-r from-logo-green to-logo-teal px-6 py-3 rounded-full text-white font-semibold hover:scale-105 hover:shadow-lg hover:shadow-logo-teal/40 transition-all duration-300">
                            Écrire un article
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Search Results Info -->
            @if(request('search'))
                <div class="mt-4 text-center">
                    <p class="text-logo-forest/70">
                        Résultats pour "<span class="font-semibold text-logo-forest">{{ request('search') }}</span>"
                        ({{ $articles->total() }} article{{ $articles->total() > 1 ? 's' : '' }} trouvé{{ $articles->total() > 1 ? 's' : '' }})
                    </p>
                </div>
            @endif
        </div>

        @if(session('success'))
            <div class="glass-card rounded-xl p-4 mb-8 border border-logo-green/50 mx-auto max-w-md">
                <p class="text-logo-green font-medium text-center">{{ session('success') }}</p>
            </div>
        @endif

        @if($articles->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($articles as $article)
                    <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 hover:shadow-xl transition-all duration-300 animate-scale-in">
                        @if($article->image)
                            <div class="h-48 bg-gradient-to-br from-logo-green to-logo-lime relative">
                                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="h-48 bg-gradient-to-br from-logo-green to-logo-lime flex items-center justify-center">
                                <svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                                </svg>
                            </div>
                        @endif

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-logo-forest mb-3">
                                <a href="{{ route('articles.show', $article) }}" class="hover:text-logo-teal transition-colors duration-300">
                                    {{ $article->title }}
                                </a>
                            </h3>

                            @if($article->excerpt)
                                <p class="text-logo-forest/70 mb-4 line-clamp-3">{{ $article->excerpt }}</p>
                            @endif

                            @if($article->tags->count() > 0)
                                <div class="flex flex-wrap gap-2 mb-4">
                                    @foreach($article->tags->take(3) as $tag)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium"
                                              style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">
                                            {{ $tag->name }}
                                        </span>
                                    @endforeach
                                    @if($article->tags->count() > 3)
                                        <span class="text-xs text-logo-forest/60">+{{ $article->tags->count() - 3 }}</span>
                                    @endif
                                </div>
                            @endif

                            <div class="flex justify-between items-center text-sm text-logo-forest/60 mb-4">
                                <span>Par {{ $article->user->name }}</span>
                                <span>{{ $article->published_at->format('d M Y') }}</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <div class="flex items-center text-sm text-logo-forest/60">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M11,6V8H13V6H11M11,10V18H13V10H11Z"/>
                                    </svg>
                                    {{ $article->views_count }} vues
                                </div>

                                @auth
                                    @if(auth()->id() === $article->user_id)
                                        <div class="flex space-x-2">
                                            <a href="{{ route('articles.edit', $article) }}" class="text-logo-teal hover:text-logo-green transition-colors duration-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                            <form action="{{ route('articles.destroy', $article) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 transition-colors duration-300" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                {{ $articles->links() }}
            </div>
        @else
            <div class="glass-card rounded-3xl p-12 text-center max-w-2xl mx-auto">
                <svg class="w-16 h-16 text-logo-forest/40 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="text-2xl font-bold text-logo-forest mb-4">Aucun article publié</h3>
                <p class="text-logo-forest/70 mb-6">Soyez le premier à partager vos connaissances sur l'écologie !</p>
                @auth
                    <a href="{{ route('articles.create') }}" class="bg-gradient-to-r from-logo-green to-logo-teal px-8 py-4 rounded-full text-white font-semibold hover:scale-105 hover:shadow-lg hover:shadow-logo-teal/40 transition-all duration-300 inline-block">
                        Écrire le premier article
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-gradient-to-r from-logo-green to-logo-teal px-8 py-4 rounded-full text-white font-semibold hover:scale-105 hover:shadow-lg hover:shadow-logo-teal/40 transition-all duration-300 inline-block">
                        Connectez-vous pour écrire
                    </a>
                @endauth
            </div>
        @endif

        <script>
        function changeSort(value) {
            const url = new URL(window.location);
            const [sort, order] = value.split('_');
            url.searchParams.set('sort', sort);
            url.searchParams.set('order', order);
            window.location.href = url.toString();
        }

        function changeCategory(value) {
            const url = new URL(window.location);
            if (value) {
                url.searchParams.set('category', value);
            } else {
                url.searchParams.delete('category');
            }
            window.location.href = url.toString();
        }
        </script>
    </div>
</div>
@endsection