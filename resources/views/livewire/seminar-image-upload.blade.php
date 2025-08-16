<div>
    @if ($existingImage)
        <div class="mb-3">
            <label class="form-label fw-semibold">Current Image</label>
            <div>
                <img src="{{ asset('storage/' . $existingImage) }}" alt="Seminar Image" class="img-fluid rounded"
                    style="max-height: 300px;">
            </div>
        </div>
    @endif

    <div class="mb-3">
        <label for="imageUpload" class="form-label fw-semibold">Upload Image</label>
        <input type="file" id="imageUpload" wire:model="image" accept="image/*" class="form-control form-control-solid">
        @error('image') <span class="text-danger small">{{ $message }}</span> @enderror
    </div>

    @if ($image)
        <div class="mb-3">
            <label class="form-label fw-semibold">Image Preview</label>
            <div>
                <img src="{{ $image->temporaryUrl() }}" alt="Image Preview" class="img-fluid rounded"
                    style="max-height: 300px;">
            </div>
        </div>
    @endif

    <button wire:click="saveImage" class="btn btn-primary">Save Image</button>

    @if (session()->has('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger mt-3">
            {{ session('error') }}
        </div>
    @endif
</div>