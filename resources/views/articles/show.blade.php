@extends('layouts.articles')

@section('title', $article->title . ' - Articles EcoEvents')

@section('content')
<div class="py-20 px-4">
    <div class="max-w-4xl mx-auto">
        <article class="glass-card rounded-3xl p-8 md:p-12 mb-8">
            <header class="mb-8">
                <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-logo-forest to-logo-teal bg-clip-text text-transparent mb-6 leading-tight">
                    {{ $article->title }}
                </h1>

                @if($article->image)
                    <div class="mb-8 rounded-2xl overflow-hidden shadow-xl">
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-64 md:h-96 object-cover">
                    </div>
                @endif

                <div class="flex flex-wrap items-center justify-between text-logo-forest/70 border-b border-logo-green/20 pb-6">
                    <div class="flex items-center space-x-4 mb-4 md:mb-0">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M11,6V8H13V6H11M11,10V18H13V10H11Z"/>
                            </svg>
                            <span class="font-medium">{{ $article->user->name }}</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-logo-green" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M11,6V8H13V6H11M11,10V18H13V10H11Z"/>
                            </svg>
                            <span>{{ $article->published_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-logo-forest" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M11,6V8H13V6H11M11,10V18H13V10H11Z"/>
                            </svg>
                            <span>{{ $article->views_count }} vues</span>
                        </div>
                    </div>

                    @auth
                        @if(auth()->id() === $article->user_id)
                            <div class="flex space-x-3">
                                <a href="{{ route('articles.edit', $article) }}" class="flex items-center text-logo-teal hover:text-logo-green transition-colors duration-300">
                                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Modifier
                                </a>
                                <form action="{{ route('articles.destroy', $article) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="flex items-center text-red-500 hover:text-red-700 transition-colors duration-300" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </header>

            <div class="prose prose-lg max-w-none text-logo-forest/90 leading-relaxed article-content">
                {!! $article->content !!}
            </div>

            <!-- Tags -->
            @if($article->tags->count() > 0)
                <div class="mt-8 pt-8 border-t border-logo-green/20">
                    <h3 class="text-lg font-semibold text-logo-forest mb-4">Tags associés</h3>
                    <div class="flex flex-wrap gap-3">
                        @foreach($article->tags as $tag)
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 hover:scale-105"
                                  style="background-color: {{ $tag->color }}20; color: {{ $tag->color }}; border: 1px solid {{ $tag->color }}40;">
                                <span class="w-2 h-2 rounded-full mr-2" style="background-color: {{ $tag->color }}"></span>
                                {{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Social Sharing -->
            <div class="mt-12 pt-8 border-t border-logo-green/20">
                <h3 class="text-lg font-semibold text-logo-forest mb-4">Partager cet article</h3>
                <div class="flex flex-wrap gap-4">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank"
                       class="flex items-center glass-effect px-6 py-3 rounded-full text-logo-forest hover:bg-logo-teal/20 hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2 fill-current" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ urlencode($article->title) }}" target="_blank"
                       class="flex items-center glass-effect px-6 py-3 rounded-full text-logo-forest hover:bg-logo-green/20 hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2 fill-current" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                        Twitter
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . url()->current()) }}" target="_blank"
                       class="flex items-center glass-effect px-6 py-3 rounded-full text-logo-forest hover:bg-logo-lime/20 hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2 fill-current" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                        </svg>
                        WhatsApp
                    </a>
                </div>
            </div>
        </article>

        <!-- Comments Section -->
        <div class="glass-card rounded-3xl p-8 md:p-12">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold bg-gradient-to-r from-logo-forest to-logo-teal bg-clip-text text-transparent">
                    Commentaires (<span class="comment-count">{{ $comments->count() }}</span>)
                </h2>
                @auth
                    <div class="text-sm text-logo-forest/70">
                        Connecté en tant que {{ auth()->user()->name }}
                    </div>
                @endauth
            </div>

            @auth
                <form action="{{ route('comments.store', $article) }}" method="POST" class="mb-8">
                    @csrf
                    <div class="space-y-4">
                        <label for="content" class="block text-lg font-medium text-logo-forest">Ajouter un commentaire</label>
                        <textarea name="content" id="content" rows="4"
                                  class="w-full glass-effect rounded-xl p-4 border-0 focus:ring-2 focus:ring-logo-teal/50 resize-none"
                                  placeholder="Partagez vos pensées sur cet article..."></textarea>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-gradient-to-r from-logo-green to-logo-teal px-6 py-3 rounded-full text-white font-semibold hover:scale-105 hover:shadow-lg hover:shadow-logo-teal/40 transition-all duration-300">
                                Publier le commentaire
                            </button>
                        </div>
                    </div>
                </form>
            @else
                <div class="glass-effect rounded-xl p-6 mb-8 text-center">
                    <p class="text-logo-forest/70 mb-4">Connectez-vous pour laisser un commentaire</p>
                    <a href="{{ route('login') }}" class="bg-gradient-to-r from-logo-green to-logo-teal px-6 py-3 rounded-full text-white font-semibold hover:scale-105 hover:shadow-lg hover:shadow-logo-teal/40 transition-all duration-300 inline-block">
                        Se connecter
                    </a>
                </div>
            @endauth

            @if($comments->count() > 0)
                <div class="space-y-6">
                    @include('articles.partials.comments', ['comments' => $comments, 'article' => $article, 'level' => 0])
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-logo-forest/30 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <h3 class="text-xl font-semibold text-logo-forest/60 mb-2">Aucun commentaire</h3>
                    <p class="text-logo-forest/40">Soyez le premier à commenter cet article !</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection