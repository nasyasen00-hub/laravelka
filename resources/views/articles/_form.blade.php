<div class="form-group">
    <label>Заголовок</label>
    <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" required>
</div>

<div class="form-group">
    <label>Текст статьи</label>
    <textarea name="content" rows="6" required>{{ old('content', $article->content ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>Превью (имя файла, например preview.jpg)</label>
    <input type="text" name="preview_image" value="{{ old('preview_image', $article->preview_image ?? '') }}" required>
</div>

<div class="form-group">
    <label>Полное изображение (например full.jpeg)</label>
    <input type="text" name="full_image" value="{{ old('full_image', $article->full_image ?? '') }}" required>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.article-form textarea').forEach(ta => {
            const autoGrow = () => {
                ta.style.height = 'auto';
                ta.style.height = Math.min(ta.scrollHeight + 4, window.innerHeight * 0.7) + 'px';
            };
            autoGrow();
            ta.addEventListener('input', autoGrow);
        });
    });
</script>
@endpush