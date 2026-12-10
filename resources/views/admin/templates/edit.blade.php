@extends('layouts.admin')

@section('title', 'Edit Template')
@section('page-title', 'Edit Template: ' . $template->name)

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST"
                          action="{{ route('admin.templates.update', $template, false) }}"
                          enctype="multipart/form-data"
                          class="d-flex flex-column gap-3">
                        @csrf
                        @method('PUT')

                        @php
                            $currentThumb = $template->thumbnail_url ?: $template->preview_image;
                            $currentPreview = $template->preview_image_url;
                        @endphp

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <div class="p-3 bg-light border rounded h-100 d-flex flex-column gap-2">
                                    <label for="tplThumbnail" class="form-label fw-semibold mb-0">Card Thumbnail Image (JPG/PNG/WEBP, Max 2MB)</label>
                                    <input id="tplThumbnail" type="file" name="thumbnail" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                                    @if($currentThumb)
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <img src="{{ asset($currentThumb) }}" alt="Thumbnail" class="rounded border object-fit-cover" style="height: 54px; width: 88px;">
                                            <code class="small text-truncate">{{ $currentThumb }}</code>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="p-3 bg-light border rounded h-100 d-flex flex-column gap-2">
                                    <label for="tplPreviewImage" class="form-label fw-semibold mb-0">Hero Demo Preview Image (Auto-syncs into Hero Block)</label>
                                    <input id="tplPreviewImage" type="file" name="preview_image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                                    @if($currentPreview)
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <img src="{{ asset($currentPreview) }}" alt="Preview Image" class="rounded border object-fit-cover" style="height: 54px; width: 88px;">
                                            <code class="small text-truncate">{{ $currentPreview }}</code>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-medium">Template Name</label>
                                <input type="text" name="name" value="{{ old('name', $template->name) }}" class="form-control" required>
                            </div>
                            <div class="col-12 col-md-3">
                                <label class="form-label fw-medium">Category</label>
                                <input type="text" name="category" value="{{ old('category', $template->category) }}" class="form-control" required>
                            </div>
                            <div class="col-12 col-md-3 d-flex align-items-end gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_digital" value="1" id="tplDigital" @checked(old('is_digital', $template->is_digital))>
                                    <label class="form-check-label" for="tplDigital">Digital Mode</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="tplActive" @checked(old('is_active', $template->is_active))>
                                    <label class="form-check-label" for="tplActive">Active</label>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-medium">Theme Colors JSON</label>
                            <textarea name="theme_colors_json" rows="4" class="form-control font-monospace small" required>{{ old('theme_colors_json', json_encode($template->theme_colors, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) }}</textarea>
                        </div>

                        <div>
                            <label class="form-label fw-medium">Default Blocks JSON</label>
                            <textarea name="default_blocks_json" rows="12" class="form-control font-monospace small" required>{{ old('default_blocks_json', json_encode($template->default_blocks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.templates.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Template</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
