<div class="comment-item {{ $level ?? 0 > 0 ? 'ml-8' : '' }}" data-comment-id="{{ $comment->id }}">
    <div class="glass-effect rounded-xl p-6 {{ $comment->is_approved ? 'bg-white/60' : 'bg-yellow-50/60 border-l-4 border-yellow-400' }}">
        <!-- Comment Header -->
        <div class="flex justify-between items-start mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-r from-logo-teal to-logo-dark-teal rounded-full flex items-center justify-center text-white font-bold">
                    {{ substr($comment->user->name, 0, 1) }}
                </div>
                <div>
                    <h4 class="font-semibold text-logo-forest">{{ $comment->user->name }}</h4>
                    <p class="text-sm text-logo-forest/60">{{ $comment->created_at->diffForHumans() }}</p>
                </div>
                @if(!$comment->is_approved)
                    <span class="px-2 py-1 text-xs bg-yellow-200 text-yellow-800 rounded-full">En attente</span>
                @endif
            </div>

            <!-- Admin/Owner Actions -->
            @auth
                @if(auth()->id() === $comment->user_id || auth()->id() === $article->user_id)
                    <div class="flex space-x-2">
                        @if(!$comment->is_approved && auth()->id() === $article->user_id)
                            <form action="{{ route('comments.approve', $comment) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-green-600 hover:text-green-800 transition-colors duration-300 text-sm font-medium">
                                    Approuver
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 transition-colors duration-300 text-sm font-medium" onclick="return confirm('Supprimer ce commentaire ?')">
                                Supprimer
                            </button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>

        <!-- Comment Content -->
        <p class="text-logo-forest/90 leading-relaxed mb-4">{{ $comment->content }}</p>

        <!-- Like/Dislike and Reply Actions -->
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <!-- Like/Dislike Buttons -->
                @auth
                    <div class="flex items-center space-x-2">
                        <button onclick="toggleLike({{ $comment->id }}, 'like')"
                                class="like-btn flex items-center space-x-1 px-3 py-1 rounded-full text-sm transition-all duration-300 {{ $comment->user_interaction === 'like' ? 'bg-logo-green/20 text-logo-green' : 'text-logo-forest/60 hover:text-logo-green hover:bg-logo-green/10' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                            </svg>
                            <span class="likes-count">{{ $comment->likes_count }}</span>
                        </button>

                        <button onclick="toggleLike({{ $comment->id }}, 'dislike')"
                                class="dislike-btn flex items-center space-x-1 px-3 py-1 rounded-full text-sm transition-all duration-300 {{ $comment->user_interaction === 'dislike' ? 'bg-red-500/20 text-red-500' : 'text-logo-forest/60 hover:text-red-500 hover:bg-red-500/10' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.737 3h4.017c.163 0 .326.02.485.06L17 4m-7 10v5a2 2 0 002 2h.095c.5 0 .905-.405.905-.905 0-.714.211-1.412.608-2.006L17 13V4m-7 10h2"/>
                            </svg>
                            <span class="dislikes-count">{{ $comment->dislikes_count }}</span>
                        </button>
                    </div>
                @else
                    <div class="flex items-center space-x-2 text-logo-forest/40">
                        <div class="flex items-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                            </svg>
                            <span>{{ $comment->likes_count }}</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.737 3h4.017c.163 0 .326.02.485.06L17 4m-7 10v5a2 2 0 002 2h.095c.5 0 .905-.405.905-.905 0-.714.211-1.412.608-2.006L17 13V4m-7 10h2"/>
                            </svg>
                            <span>{{ $comment->dislikes_count }}</span>
                        </div>
                    </div>
                @endauth

                <!-- Reply Button -->
                @auth
                    <button onclick="showReplyForm({{ $comment->id }})"
                            class="reply-btn text-logo-teal hover:text-logo-green transition-colors duration-300 text-sm font-medium">
                        Répondre
                    </button>
                @endauth
            </div>
        </div>
    </div>

    <!-- Reply Form (hidden by default) -->
    <div id="reply-form-{{ $comment->id }}" class="reply-form-container hidden mt-3">
        <div class="flex items-start space-x-3">
            <!-- Reply indicator line -->
            <div class="flex-shrink-0 w-0.5 bg-gradient-to-b from-logo-teal to-logo-green h-full rounded-full"></div>

            <!-- Reply avatar -->
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-gradient-to-r from-logo-teal to-logo-dark-teal rounded-full flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M11,6V8H13V6H11M11,10V18H13V10H11Z"/>
                    </svg>
                </div>
            </div>

            <!-- Reply form -->
            <div class="flex-1">
                <div class="glass-card rounded-xl p-4 border border-logo-teal/30 bg-gradient-to-r from-logo-teal/5 to-transparent">
                    <div class="text-sm text-logo-teal font-medium mb-3 flex items-center">
                        <span>Répondre à</span>
                        <span class="font-semibold ml-1">{{ '@' . $comment->user->name }}</span>
                    </div>

                    <form class="reply-form" action="{{ route('comments.store', $article) }}" method="POST">
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                        <textarea name="content" rows="3" class="w-full glass-effect rounded-lg px-4 py-3 border-0 focus:ring-2 focus:ring-logo-teal/50 text-logo-forest placeholder-logo-forest/60 resize-none text-sm" placeholder="Écrivez votre réponse..." required></textarea>
                        <div class="flex justify-end items-center mt-3 space-x-3">
                            <button type="button" onclick="hideReplyForm({{ $comment->id }})" class="cancel-reply text-logo-forest/60 hover:text-logo-forest text-sm font-medium transition-colors duration-300 px-3 py-1 rounded-lg hover:bg-logo-forest/10">
                                Annuler
                            </button>
                            <button type="submit" class="bg-gradient-to-r from-logo-green to-logo-teal text-white px-4 py-2 rounded-lg hover:scale-105 transition-all duration-300 text-sm font-medium">
                                Répondre
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Nested Replies -->
    @if($comment->replies->count() > 0)
        <div class="replies-container mt-4">
            @include('articles.partials.comments', ['comments' => $comment->replies, 'article' => $article, 'level' => ($level ?? 0) + 1])
        </div>
    @endif
</div>