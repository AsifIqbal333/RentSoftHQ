<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-purple text-white">
                    <h5 class="mb-0">
                        @if ($isEditing)
                            <i class="fas fa-edit"></i> Update Repair Request
                            <span
                                class="badge {{ $status === 'pending' ? 'badge-warning' : ($status === 'in_progress' ? 'badge-info' : ($status === 'completed' ? 'badge-success' : 'badge-danger')) }} ml-2">
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </span>
                        @else
                            <i class="fas fa-tools"></i> Submit Repair Request
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    @include('partials.alert')

                    <form wire:submit.prevent="submit" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name"><i class="fas fa-user"></i> Full Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        wire:model.defer="name" id="name" placeholder="Enter your full name">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email"><i class="fas fa-envelope"></i> Email Address <span
                                            class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        wire:model.defer="email" id="email" placeholder="Enter your email">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone"><i class="fas fa-phone"></i> Phone Number <span
                                            class="text-danger">*</span></label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                        wire:model.defer="phone" id="phone" placeholder="Enter your phone number">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="contactMethod"><i class="fas fa-file-contract"></i> Preferred Contact
                                        Method
                                        <span class="text-danger">*</span></label>
                                    <select id="contactMethod" wire:model.defer="contactMethod"
                                        class="form-control text-capitalize @error('contactMethod') is-invalid @enderror">
                                        <option>Select preferred contact method</option>
                                        @foreach ($methods as $method)
                                            <option value="{{ $method }}">{{ $method }}</option>
                                        @endforeach

                                    </select>
                                    @error('contactMethod')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="property"><i class="fas fa-door-closed"></i> Property
                                <span class="text-danger">*</span></label>
                            <select id="property" wire:model.defer="property"
                                class="form-control text-capitalize @error('property') is-invalid @enderror">
                                <option>Select property</option>
                                @foreach ($properties as $property)
                                    <option value="{{ $property->id }}">
                                        {{ $property->house_no . '-' . $property->location }}</option>
                                @endforeach

                            </select>
                            @error('property')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description"><i class="fas fa-clipboard-list"></i> Repair Description <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" wire:model.defer="description"
                                id="description" rows="4" placeholder="Please describe the issue in detail..."></textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Existing Files (only show when editing) -->
                        @if ($isEditing && count($existingFiles) > 0)
                            <div class="form-group">
                                <label><i class="fas fa-images"></i> Current Files</label>
                                <div class="row">
                                    @foreach ($existingFiles as $file)
                                        <div class="col-md-4 mb-3">
                                            <div class="card">
                                                <div class="card-body p-2">
                                                    @if ($file['file_type'] === 'image')
                                                        <img src="{{ Storage::url($file['file_path']) }}"
                                                            class="img-fluid rounded mb-2"
                                                            style="max-height: 150px; width: 100%; object-fit: cover;">
                                                    @else
                                                        <div class="text-center p-3 bg-light rounded mb-2">
                                                            <i class="fas fa-video fa-3x text-muted"></i>
                                                            <p class="mb-0 mt-2">{{ $file['original_name'] }}</p>
                                                        </div>
                                                    @endif
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <small
                                                            class="text-muted">{{ number_format($file['file_size'] / 1024, 1) }}
                                                            KB</small>
                                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                            wire:click="removeExistingFile({{ $file['id'] }})"
                                                            onclick="return confirm('Are you sure you want to delete this file?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- File Upload -->
                        <div class="form-group">
                            <label for="files"><i class="fas fa-upload"></i> Upload Files (Images & Videos)</label>
                            <input type="file" class="form-control-file @error('files.*') is-invalid @enderror"
                                wire:model="files" id="files" multiple accept="image/*,video/*">
                            <small class="form-text text-muted">
                                You can upload multiple images and videos. Maximum file size: 10MB per file.
                                Supported formats: JPG, JPEG, PNG, GIF, MP4, MOV, AVI, WMV
                            </small>
                            @error('files.*')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- File Preview -->
                        @if ($files && count($files) > 0)
                            <div class="form-group">
                                <label><i class="fas fa-eye"></i> File Preview</label>
                                <div class="row">
                                    @foreach ($files as $index => $file)
                                        <div class="col-md-4 mb-3" wire:key="file-{{ $index }}">
                                            <div class="card">
                                                <div class="card-body p-2">
                                                    @if (str_starts_with($file->getMimeType(), 'image/'))
                                                        <img src="{{ $file->temporaryUrl() }}"
                                                            class="img-fluid rounded mb-2"
                                                            style="max-height: 150px; width: 100%; object-fit: cover;">
                                                    @else
                                                        <div class="text-center p-3 bg-light rounded mb-2">
                                                            <i class="fas fa-video fa-3x text-muted"></i>
                                                            <p class="mb-0 mt-2">{{ $file->getClientOriginalName() }}
                                                            </p>
                                                        </div>
                                                    @endif
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <small
                                                            class="text-muted">{{ number_format($file->getSize() / 1024, 1) }}
                                                            KB</small>
                                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                            wire:click="removeFile({{ $index }})">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                                <span wire:loading.remove>
                                    @if ($isEditing)
                                        <i class="fas fa-save"></i> Update Request
                                    @else
                                        <i class="fas fa-paper-plane"></i> Submit Request
                                    @endif
                                </span>
                                <span wire:loading>
                                    <i class="fas fa-spinner fa-spin"></i> Processing...
                                </span>
                            </button>

                            @if ($isEditing)
                                <a href="{{ route('tenant.repairs.create') }}"
                                    class="btn btn-outline-secondary ml-2">
                                    <i class="fas fa-plus"></i> New Request
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
    <style>
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .alert {
            border: none;
            border-radius: 0.5rem;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
    </style>
@endpush
