@php
    $prj = $project ?? null;
    $isEdit = !empty($isEdit);
@endphp

{{-- 01 PROJECT DETAILS --}}
<div class="project-form-section">
    <div class="project-section-heading">
        <span class="project-section-number">01</span>
        <div>
            <h6>Project Details</h6>
            <p>Basic project identification information</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="project-label">Project Name <span>*</span></label>
            <input type="text" name="name"
                   class="project-input @error('name') is-invalid @enderror"
                   value="{{ old('name', $prj?->name) }}"
                   placeholder="Enter project name" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="project-label">Project Code</label>
            <input type="text" name="project_code"
                   class="project-input @error('project_code') is-invalid @enderror"
                   value="{{ old('project_code', $prj?->project_code ?? $nextCode ?? '') }}"
                   placeholder="PRJ-00001">
            @error('project_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="project-label">Client</label>
            <select name="client_id" class="project-input">
                <option value="">Select client</option>
                @foreach($clients as $c)
                    <option value="{{ $c->id }}" @selected(old('client_id', $prj?->client_id) == $c->id)>
                        {{ $c->name }}{{ $c->company_name ? ' · '.$c->company_name : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="project-label">Project Manager</label>
            <select name="project_manager_id" class="project-input">
                <option value="">Select manager</option>
                @foreach($managers as $m)
                    <option value="{{ $m->id }}" @selected(old('project_manager_id', $prj?->project_manager_id) == $m->id)>
                        {{ $m->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="project-label">Site Location</label>
            <input type="text" name="site_location" class="project-input"
                   value="{{ old('site_location', $prj?->site_location) }}"
                   placeholder="Enter site location">
        </div>

        <div class="col-md-6">
            <label class="project-label">Budget</label>
            <input type="number" step="0.01" min="0" name="budget" class="project-input"
                   value="{{ old('budget', $prj?->budget ?? 0) }}"
                   placeholder="0.00">
        </div>

        <div class="col-md-4">
            <label class="project-label">Start Date</label>
            <input type="date" name="start_date" class="project-input"
                   value="{{ old('start_date', $prj?->start_date?->format('Y-m-d')) }}">
        </div>

        <div class="col-md-4">
            <label class="project-label">End Date</label>
            <input type="date" name="end_date" class="project-input"
                   value="{{ old('end_date', $prj?->end_date?->format('Y-m-d')) }}">
        </div>

        <div class="col-md-4">
            <label class="project-label">Status</label>
            <select name="status" class="project-input">
                @foreach(['Planning','In Progress','On Hold','Completed','Cancelled'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $prj?->status ?? 'Planning') === $st)>
                        {{ $st }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

{{-- 02 DESCRIPTION --}}
<div class="project-form-section">
    <div class="project-section-heading">
        <span class="project-section-number">02</span>
        <div>
            <h6>Description</h6>
            <p>Additional information about the project</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <label class="project-label">Description</label>
            <textarea name="description" class="project-input" rows="3"
                      placeholder="Enter project description...">{{ old('description', $prj?->description) }}</textarea>
        </div>
    </div>
</div>

{{-- FOOTER --}}
<div class="project-form-footer">
    @if ($isEdit)
        <a href="{{ route('projects.show', $project) }}" class="project-cancel-btn">Cancel</a>
        <button type="submit" class="project-save-btn">
            <i class="bi bi-check2-circle"></i> Update Project
        </button>
    @else
        <button type="button" class="project-cancel-btn" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="project-save-btn">
            <i class="bi bi-check2-circle"></i> Save Project
        </button>
    @endif
</div>