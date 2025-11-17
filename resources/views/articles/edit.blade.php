@extends('layouts.articles')

@section('title', 'Modifier l\'article - EcoEvents')

@section('head')
<script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/super-build/ckeditor.js"></script>
@endsection

@section('content')
<div class="py-20 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="glass-card rounded-3xl p-8 md:p-12">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold bg-gradient-to-r from-logo-forest to-logo-teal bg-clip-text text-transparent mb-4">
                    Modifier l'article
                </h1>
                <p class="text-lg text-logo-forest/70">
                    Apportez des modifications à votre article
                </p>
            </div>

            @if(session('success'))
                <div class="glass-effect rounded-xl p-4 mb-6 border border-logo-green/50">
                    <p class="text-logo-green font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf @method('PUT')

                <div>
                    <label for="title" class="block text-lg font-semibold text-logo-forest mb-3">
                        Titre de l'article *
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}"
                           class="w-full glass-effect rounded-xl px-6 py-4 border-0 focus:ring-2 focus:ring-logo-teal/50 text-lg"
                           placeholder="Un titre accrocheur pour votre article" required>
                    @error('title')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="excerpt" class="block text-lg font-semibold text-logo-forest mb-3">
                        Résumé (optionnel)
                    </label>
                    <textarea name="excerpt" id="excerpt" rows="3"
                              class="w-full glass-effect rounded-xl px-6 py-4 border-0 focus:ring-2 focus:ring-logo-teal/50 resize-none"
                              placeholder="Un bref résumé de votre article...">{{ old('excerpt', $article->excerpt) }}</textarea>
                    @error('excerpt')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="content" class="block text-lg font-semibold text-logo-forest mb-3">
                        Contenu de l'article *
                    </label>
                    <div class="glass-effect rounded-xl border-0 focus-within:ring-2 focus-within:ring-logo-teal/50">
                        <textarea name="content" id="content" rows="15"
                                  class="w-full px-6 py-4 border-0 focus:ring-0 resize-none bg-transparent text-logo-forest placeholder-logo-forest/60"
                                  placeholder="Écrivez votre article ici..." required>{{ old('content', $article->content) }}</textarea>
                    </div>
                    @error('content')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="block text-lg font-semibold text-logo-forest mb-3">
                        Image d'illustration (optionnel)
                    </label>
                    <div class="glass-effect rounded-xl p-6 border-2 border-dashed border-logo-green/30 hover:border-logo-teal/50 transition-colors duration-300">
                        <input type="file" name="image" id="image"
                               class="w-full file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-logo-green file:text-white hover:file:bg-logo-teal file:transition-colors file:duration-300"
                               accept="image/*">
                        <p class="text-sm text-logo-forest/60 mt-2">Formats acceptés: JPEG, PNG, JPG, GIF. Taille max: 2MB</p>
                        @if($article->image)
                            <div class="mt-4">
                                <p class="text-sm text-logo-forest/70 mb-2">Image actuelle:</p>
                                <img src="{{ asset('storage/' . $article->image) }}" alt="Current image" class="w-32 h-32 object-cover rounded-lg border border-logo-green/20">
                            </div>
                        @endif
                    </div>
                    @error('image')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-lg font-semibold text-logo-forest mb-3">
                        Catégorie (optionnel)
                    </label>
                    <select name="category_id" id="category_id"
                            class="w-full glass-effect rounded-xl px-6 py-4 border-0 focus:ring-2 focus:ring-logo-teal/50 text-logo-forest">
                        <option value="">Sélectionner une catégorie</option>
                        @foreach(\App\Models\Category::active()->get() as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->icon }} {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-lg font-semibold text-logo-forest mb-3">
                        Statut de publication *
                    </label>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <input type="radio" name="status" id="draft" value="draft" {{ old('status', $article->status) == 'draft' ? 'checked' : '' }}
                                   class="w-4 h-4 text-logo-teal focus:ring-logo-teal/50">
                            <label for="draft" class="ml-3 text-logo-forest">
                                <span class="font-medium">Brouillon</span>
                                <span class="text-sm text-logo-forest/60 block">Article sauvegardé mais non visible publiquement</span>
                            </label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" name="status" id="published" value="published" {{ old('status', $article->status) == 'published' ? 'checked' : '' }}
                                   class="w-4 h-4 text-logo-teal focus:ring-logo-teal/50">
                            <label for="published" class="ml-3 text-logo-forest">
                                <span class="font-medium">Publié</span>
                                <span class="text-sm text-logo-forest/60 block">Article visible par tous les visiteurs</span>
                            </label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" name="status" id="archived" value="archived" {{ old('status', $article->status) == 'archived' ? 'checked' : '' }}
                                   class="w-4 h-4 text-logo-teal focus:ring-logo-teal/50">
                            <label for="archived" class="ml-3 text-logo-forest">
                                <span class="font-medium">Archivé</span>
                                <span class="text-sm text-logo-forest/60 block">Article retiré de la liste publique</span>
                            </label>
                        </div>
                    </div>
                    @error('status')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tags" class="block text-lg font-semibold text-logo-forest mb-3">
                        Tags (optionnel)
                    </label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach(\App\Models\Tag::active()->get() as $tag)
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                       {{ $article->tags->contains($tag->id) ? 'checked' : '' }}
                                       class="w-4 h-4 text-logo-teal focus:ring-logo-teal/50 rounded">
                                <span class="text-logo-forest flex items-center">
                                    <span class="w-3 h-3 rounded-full mr-2" style="background-color: {{ $tag->color }}"></span>
                                    {{ $tag->name }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('tags')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col sm:flex-row gap-4 justify-end pt-6 border-t border-logo-green/20">
                    <a href="{{ route('articles.show', $article) }}"
                       class="px-6 py-3 glass-effect rounded-full text-logo-forest font-semibold hover:bg-logo-green/20 hover:scale-105 transition-all duration-300 text-center">
                        Annuler
                    </a>
                    <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-logo-green to-logo-teal rounded-full text-white font-semibold hover:scale-105 hover:shadow-lg hover:shadow-logo-teal/40 transition-all duration-300">
                        Mettre à jour l'article
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    CKEDITOR.create(document.querySelector('#content'), {
        toolbar: [
            'heading', '|',
            'bold', 'italic', 'underline', '|',
            'bulletedList', 'numberedList', '|',
            'link', 'blockQuote', '|',
            'undo', 'redo'
        ],
        language: 'fr',
        height: 400
    }).then(editor => {
        console.log('CKEditor loaded successfully');
    }).catch(error => {
        console.error('CKEditor failed to load:', error);
    });
});
</script>
@endsection