@csrf

<div class="admin-form-grid">
    <div class="admin-form-main">
        <div class="admin-field">
            <label for="title">Title <span class="admin-required">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $news->title) }}" required maxlength="255" placeholder="e.g. BLII-TTO signs MoU with…">
            @error('title')
                <span class="admin-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="admin-field-row">
            <div class="admin-field">
                <label for="date">Date <span class="admin-required">*</span></label>
                <input type="date" id="date" name="date" value="{{ old('date', optional($news->date)->format('Y-m-d')) }}" required>
                @error('date')
                    <span class="admin-error">{{ $message }}</span>
                @enderror
            </div>
            <div class="admin-field">
                <label for="link">Link</label>
                <input type="text" id="link" name="link" value="{{ old('link', $news->link) }}" placeholder="about.php#vision or https://…">
                <span class="admin-hint">Legacy path or full URL. Leave empty for no link.</span>
                @error('link')
                    <span class="admin-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="admin-field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" maxlength="2000" placeholder="Short summary shown on the news card…">{{ old('description', $news->description) }}</textarea>
            @error('description')
                <span class="admin-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="admin-field">
            <label for="image">Image</label>
            @if ($news->image_url)
                <div class="admin-image-preview">
                    <img src="{{ $news->image_url }}" alt="">
                    <span class="admin-hint">Current image — upload a new file to replace it.</span>
                </div>
            @endif
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
            <span class="admin-hint">JPEG, PNG or WebP, up to 2 MB. Recommended 600×400.</span>
            @error('image')
                <span class="admin-error">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <aside class="admin-form-side">
        <div class="admin-side-card">
            <h3>Publish</h3>
            <label class="admin-switch">
                <input type="checkbox" name="published" value="1" @checked(old('published', $news->published))>
                <span class="admin-switch-track"><span class="admin-switch-thumb"></span></span>
                <span class="admin-switch-label">Published — visible on the home page</span>
            </label>
            <p class="admin-hint">Drafts are hidden from the public site. You can toggle this later from the news list without opening this form.</p>
        </div>

        <div class="admin-side-card admin-preview-card">
            <h3>Preview</h3>
            <p class="admin-hint">How this will look on the home page (approx).</p>
            <div class="admin-news-preview">
                <div class="admin-news-preview-image">
                    @if ($news->image_url)
                        <img src="{{ $news->image_url }}" alt="">
                    @else
                        <span class="admin-thumb-placeholder" aria-hidden="true">No image</span>
                    @endif
                </div>
                <div class="admin-news-preview-body">
                    <span class="admin-news-preview-title">{{ $news->title ?: 'News title' }}</span>
                    <span class="admin-news-preview-date">{{ optional($news->date)->format('M d, Y') ?: now()->format('M d, Y') }}</span>
                    <span class="admin-news-preview-desc">{{ $news->description ?: 'Description will appear here.' }}</span>
                </div>
            </div>
        </div>
    </aside>
</div>

<div class="admin-form-actions">
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('admin.news.index') }}" class="admin-btn admin-btn-ghost">Cancel</a>
</div>
