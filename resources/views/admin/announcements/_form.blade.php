@csrf

<div class="admin-form-grid">
    <div class="admin-form-main">
        <div class="admin-field">
            <label for="date">Date <span class="admin-required">*</span></label>
            <input type="date" id="date" name="date" value="{{ old('date', optional($announcement->date)->format('Y-m-d')) }}" required>
            @error('date')
                <span class="admin-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="admin-field">
            <label for="text">Text <span class="admin-required">*</span></label>
            <textarea id="text" name="text" rows="3" required maxlength="2000" placeholder="Announcement text shown on the home page…">{{ old('text', $announcement->text) }}</textarea>
            @error('text')
                <span class="admin-error">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <aside class="admin-form-side">
        <div class="admin-side-card">
            <h3>Visibility</h3>
            <label class="admin-switch">
                <input type="checkbox" name="active" value="1" @checked(old('active', $announcement->active))>
                <span class="admin-switch-track"><span class="admin-switch-thumb"></span></span>
                <span class="admin-switch-label">Active — visible on the home page</span>
            </label>
            <p class="admin-hint">Hidden announcements stay in the list but are not shown publicly.</p>
        </div>
    </aside>
</div>

<div class="admin-form-actions">
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('admin.announcements.index') }}" class="admin-btn admin-btn-ghost">Cancel</a>
</div>
