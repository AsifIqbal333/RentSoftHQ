<?php

namespace App\Livewire\Repairs;

use App\Enums\RepairStatus;
use App\Models\Lease;
use App\Models\Property;
use App\Models\RepairRequest;
use App\Models\RepairFile;
use App\Models\Tenant;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Upsert extends Component
{
    use WithFileUploads;

    public $properties;
    public $repairRequestId;
    public $name = '';
    public $email = '';
    public $phone = '';
    public $contactMethod = '';
    public $property = '';
    public $description = '';
    public $status = 'pending';
    public $files = [];
    public $existingFiles = [];
    public $isEditing = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'contactMethod' => 'required|string|in:phone,email',
        'property' => 'required|exists:properties,id',
        'description' => 'required|string|min:10',
        'files.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi,wmv|max:10240', // 10MB max
    ];

    protected $messages = [
        'files.*.mimes' => 'Each file must be an image (jpg, jpeg, png, gif) or video (mp4, mov, avi, wmv).',
        'files.*.max' => 'Each file must not exceed 10MB.',
    ];

    public function mount($repairRequestId = null)
    {
        $leasesIds = tenant_lease_ids();
        $propertiesIds = Lease::whereIn('id', $leasesIds)->pluck('property_id');
        $this->properties = Property::select(['id', 'house_no', 'location'])->find($propertiesIds);

        if ($repairRequestId) {
            $this->repairRequestId = $repairRequestId;
            $this->isEditing = true;
            $this->loadRepairRequest();
        } else {
            $tenant = Tenant::where('user_id', auth()->id())->first();
            $this->name = $tenant->fullname;
            $this->email = $tenant->email;
            $this->phone = $tenant->phone_number;
        }
    }

    public function loadRepairRequest()
    {
        $repairRequest = RepairRequest::with('files')->findOrFail($this->repairRequestId);

        $this->name = $repairRequest->name;
        $this->email = $repairRequest->email;
        $this->phone = $repairRequest->phone;
        $this->description = $repairRequest->description;
        $this->status = $repairRequest->status;
        $this->contactMethod = $repairRequest->preferred_contact_method;
        $this->property = $repairRequest->property_id;
        $this->existingFiles = $repairRequest->files->toArray();
    }

    public function updatedFiles()
    {
        $this->validate([
            'files.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi,wmv|max:10240',
        ]);
    }

    public function removeFile($index)
    {
        if (isset($this->files[$index])) {
            unset($this->files[$index]);
            $this->files = array_values($this->files); // Reindex array
        }
    }

    public function removeExistingFile($fileId)
    {
        $file = RepairFile::find($fileId);
        if ($file && $file->repair_request_id == $this->repairRequestId) {
            // Delete file from storage
            if (Storage::exists($file->file_path)) {
                Storage::delete($file->file_path);
            }

            // Delete from database
            $file->delete();

            // Remove from existingFiles array
            $this->existingFiles = array_filter($this->existingFiles, function ($existingFile) use ($fileId) {
                return $existingFile['id'] != $fileId;
            });

            session()->flash('message', 'File removed successfully.');
        }
    }

    public function submit()
    {
        $this->validate();

        try {
            if ($this->isEditing) {
                $repairRequest = RepairRequest::findOrFail($this->repairRequestId);
                $repairRequest->update([
                    'name' => $this->name,
                    'email' => $this->email,
                    'phone' => $this->phone,
                    'description' => $this->description,
                    'property_id' => $this->property,
                    'preferred_contact_method' => $this->contactMethod,
                ]);
            } else {
                $repairRequest = RepairRequest::create([
                    'tenant_id' => tenant_id(),
                    'property_id' => $this->property,
                    'name' => $this->name,
                    'email' => $this->email,
                    'phone' => $this->phone,
                    'preferred_contact_method' => $this->contactMethod,
                    'description' => $this->description,
                    'status' => RepairStatus::PENDING->value,
                ]);
            }

            // Handle file uploads
            if ($this->files) {
                foreach ($this->files as $file) {
                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $filePath = $file->storeAs('repair-files', $filename, 'public');

                    $fileType = str_starts_with($file->getMimeType(), 'image/') ? 'image' : 'video';

                    RepairFile::create([
                        'repair_request_id' => $repairRequest->id,
                        'filename' => $filename,
                        'original_name' => $file->getClientOriginalName(),
                        'file_path' => $filePath,
                        'file_type' => $fileType,
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            $message = $this->isEditing ? 'Repair request updated successfully!' : 'Repair request submitted successfully!';
            session()->flash('success', $message);

            if (!$this->isEditing) {
                return redirect()->route('tenant.repairs.edit', $repairRequest->id);
            } else {
                $this->loadRepairRequest(); // Reload to show updated data
                $this->files = []; // Clear new files
            }

        } catch (\Exception $e) {
            // session()->flash('error', 'An error occurred. Please try again.');
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.repairs.upsert', [
            'methods' => ['email', 'phone']
        ]);
    }
}
