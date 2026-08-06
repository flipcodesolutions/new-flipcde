@php
    $p = $project ?? null;
@endphp

<div class="form-row">
    <div class="form-col">
        <div class="form-group">
            <label for="title">Title <span class="text-danger">*</span></label>
            <input type="text" id="title" name="title" class="form-control" placeholder="Enter project title"
                value="{{ old('title', $p->title ?? '') }}" required maxlength="255">
            @error('title')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="form-col">
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="active" @selected(old('status', $p->status ?? 'active') === 'active')>Active</option>
                <option value="inactive" @selected(old('status', $p->status ?? 'active') === 'inactive')>Inactive
                </option>
            </select>
            @error('status')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<h3 class="mt-3 mb-2" style="font-size: 1rem; font-weight: 600;">Images</h3>
<div class="form-row">
    <div class="form-col">
        <div class="form-group">
            <label for="image">Image (main)</label>
            <input type="file" class="form-control" name="image" id="image" accept="image/*">
            @error('image')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            @if ($p && $p->image)
                <p class="mt-1 mb-0"><small>Current:</small></p>
                <img src="{{ asset($p->image) }}" alt="" width="120" class="mt-1"
                    style="border-radius: 4px;">
            @endif
        </div>
    </div>
    <div class="form-col">
        <div class="form-group">
            <label for="image_mobile">Image (mobile)</label>
            <input type="file" class="form-control" name="image_mobile" id="image_mobile" accept="image/*">
            @error('image_mobile')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            @if ($p && $p->image_mobile)
                <p class="mt-1 mb-0"><small>Current:</small></p>
                <img src="{{ asset($p->image_mobile) }}" alt="" width="120" class="mt-1"
                    style="border-radius: 4px;">
            @endif
        </div>
    </div>
</div>

<h3 class="mt-3 mb-2" style="font-size: 1rem; font-weight: 600;">Content</h3>
<div class="form-group">
    <label for="detail">Detail</label>
    <textarea id="detail" name="detail" class="form-control rich-editor" rows="6"
        placeholder="Main project description">{!! old('detail', $p->detail ?? '') !!}</textarea>
    @error('detail')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div class="form-group">
    <label for="detail_mobile">Detail (mobile)</label>
    <textarea id="detail_mobile" name="detail_mobile" class="form-control rich-editor" rows="6"
        placeholder="Mobile-specific content">{!! old('detail_mobile', $p->detail_mobile ?? '') !!}</textarea>
    @error('detail_mobile')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div class="form-group">
    <label for="detail_seo">Detail (SEO)</label>
    <textarea id="detail_seo" name="detail_seo" class="form-control rich-editor" rows="6"
        placeholder="SEO-oriented copy">{!! old('detail_seo', $p->detail_seo ?? '') !!}</textarea>
    @error('detail_seo')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div class="form-group">
    <label for="detail_social_media">Detail (social media)</label>
    <textarea id="detail_social_media" name="detail_social_media" class="form-control rich-editor" rows="6"
        placeholder="Social / Open Graph content">{!! old('detail_social_media', $p->detail_social_media ?? '') !!}</textarea>
    @error('detail_social_media')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div class="form-row">
    <div class="form-col">
        <div class="form-group">
            <label for="platform">Platform <span class="text-danger">*</span></label>
            <select id="platform" name="platform" class="form-control" required>
                <option value="web" @selected(old('platform', $p->platform ?? 'web') === 'web')>Web</option>
                <option value="mobile" @selected(old('platform', $p->platform ?? 'web') === 'mobile')>Mobile
                </option>
                <option value="both" @selected(old('platform', $p->platform ?? 'web') === 'both')>Web &amp; Mobile
                </option>
            </select>
            @error('platform')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>
