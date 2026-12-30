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
            <input type="text" inputmode="decimal" name="budget"
                   class="project-input amount-input"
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

<<<<<<< Updated upstream
{{-- 03 APPROXIMATE COST --}}
=======
{{-- 03 MILESTONES --}}
>>>>>>> Stashed changes
<div class="project-form-section">
    <div class="project-section-heading">
        <span class="project-section-number">03</span>
        <div>
<<<<<<< Updated upstream
            <h6>Approximate Cost</h6>
            <p>Estimated total cost to complete this project</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="project-label">Estimated Total Amount</label>
            <input type="text" inputmode="decimal" name="estimated_cost"
                   class="project-input amount-input @error('estimated_cost') is-invalid @enderror"
                   value="{{ old('estimated_cost', $prj?->estimated_cost) }}"
                   placeholder="0.00">
            @error('estimated_cost') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="project-label">Estimate Notes</label>
            <textarea name="estimated_notes" class="project-input" rows="1"
                      placeholder="Optional notes about the estimate">{{ old('estimated_notes', $prj?->estimated_notes) }}</textarea>
        </div>
    </div>
</div>

{{-- 04 APPROXIMATE MATERIALS --}}
<div class="project-form-section">
    <div class="project-section-heading">
        <span class="project-section-number">04</span>
        <div>
            <h6>Approximate Materials</h6>
            <p>List of materials expected to be used</p>
        </div>
    </div>

    @php
        $materials = old('estimate_items', $prj?->estimated_materials ?? []);
    @endphp

    <style>
        #estimate-materials-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
            margin-bottom: 4px;
        }
        #estimate-materials-table thead th {
            background: transparent;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
            border: none;
            padding: 4px 8px 8px;
        }
        #estimate-materials-table tbody td {
            background: transparent;
            border: none;
            padding: 2px 4px;
            vertical-align: middle;
        }
        #estimate-materials-table .project-input {
            background: #111827 !important;
            border: 1px solid #263244 !important;
            color: #e2e8f0 !important;
            border-radius: 8px;
            padding: 8px 12px;
            width: 100%;
            font-size: 14px;
            height: 40px;
            box-shadow: none !important;
        }
        #estimate-materials-table .project-input:focus {
            border-color: #14b8a6 !important;
            outline: none;
            box-shadow: 0 0 0 2px rgba(20, 184, 166, .18) !important;
        }
        #estimate-materials-table .project-input[readonly] {
            background: #0f172a !important;
            color: #94a3b8 !important;
            border-color: #1e293b !important;
        }
        #estimate-materials-table tfoot th {
            background: #111827;
            border-top: 1px solid #263244;
            border-bottom: 1px solid #263244;
            padding: 10px 12px;
            color: #e2e8f0;
            font-weight: 600;
        }
        #estimate-materials-table tfoot th:first-child {
            border-left: 1px solid #263244;
            border-radius: 8px 0 0 8px;
        }
        #estimate-materials-table tfoot th:last-child {
            border-right: 1px solid #263244;
            border-radius: 0 8px 8px 0;
        }
        #estimate-materials-table .remove-row {
            background: rgba(239, 68, 68, .12);
            border: 1px solid rgba(239, 68, 68, .35);
            color: #f87171;
            border-radius: 8px;
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
        #estimate-materials-table .remove-row:hover {
            background: rgba(239, 68, 68, .25);
            color: #fca5a5;
        }
    </style>

    <div class="table-responsive">
        <table id="estimate-materials-table">
            <thead>
                <tr>
                    <th>Material</th>
                    <th style="width:110px">Qty</th>
                    <th style="width:110px">Unit</th>
                    <th style="width:140px">Unit Cost</th>
                    <th style="width:140px">Total</th>
                    <th style="width:44px"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($materials as $i => $m)
                    <tr>
                        <td><input name="estimate_items[{{ $i }}][material_name]" class="project-input"
                                   placeholder="e.g. Cement"
                                   value="{{ $m['material_name'] ?? '' }}"></td>
                        <td><input name="estimate_items[{{ $i }}][quantity]" type="text" inputmode="decimal"
                                   class="project-input qty amount-input" placeholder="0"
                                   value="{{ $m['quantity'] ?? '' }}"></td>
                        <td><input name="estimate_items[{{ $i }}][unit]" class="project-input"
                                   placeholder="bags"
                                   value="{{ $m['unit'] ?? '' }}"></td>
                        <td><input name="estimate_items[{{ $i }}][unit_cost]" type="text" inputmode="decimal"
                                   class="project-input cost amount-input" placeholder="0.00"
                                   value="{{ $m['unit_cost'] ?? '' }}"></td>
                        <td><input class="project-input row-total" readonly
                                   value="{{ number_format(($m['quantity'] ?? 0) * ($m['unit_cost'] ?? 0), 2) }}"></td>
                        <td><button type="button" class="remove-row" title="Remove">×</button></td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Materials Total</th>
                    <th style="width:140px">
                        <input id="materials-grand-total" class="project-input" readonly value="0.00">
                    </th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <button type="button" class="project-cancel-btn mt-2" id="add-material-row">
        <i class="bi bi-plus-lg"></i> Add Material
    </button>
=======
            <h6>Payment Milestones</h6>
            <p>Set milestone stages for staged billing (e.g. Foundation 20%, Structure 30%)</p>
        </div>
    </div>

    <div class="d-flex justify-content-end mb-2">
        <button type="button" class="project-add-btn" onclick="msAddRow(this)">
            <i class="bi bi-plus-lg"></i> Add Milestone
        </button>
    </div>

    <div class="ms-items-wrap">
        <table class="ms-items-table" data-ms-table>
            <thead>
                <tr>
                    <th style="width:30%">Title</th>
                    <th style="width:20%">% of Budget</th>
                    <th style="width:24%">Due Date</th>
                    <th style="width:20%">Description</th>
                    <th style="width:6%"></th>
                </tr>
            </thead>
            <tbody>
                @if(isset($project) && $project->milestones->count())
                    @foreach($project->milestones as $i => $m)
                        <tr>
                            <td><input type="text" name="milestones[{{ $i }}][title]" class="project-input" value="{{ $m->title }}"></td>
                            <td><input type="number" step="0.01" min="0" max="100" name="milestones[{{ $i }}][percentage]" class="project-input" value="{{ $m->percentage }}"></td>
                            <td><input type="date" name="milestones[{{ $i }}][due_date]" class="project-input" value="{{ $m->due_date?->format('Y-m-d') }}"></td>
                            <td><input type="text" name="milestones[{{ $i }}][description]" class="project-input" value="{{ $m->description }}"></td>
                            <td><button type="button" class="project-action-btn project-delete-btn" onclick="msRemoveRow(this)"><i class="bi bi-x-lg"></i></button></td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
>>>>>>> Stashed changes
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

<script>
(function () {
    const tbody = document.querySelector('#estimate-materials-table tbody');
    if (!tbody) return;

    const addBtn     = document.getElementById('add-material-row');
    const grandTotal = document.getElementById('materials-grand-total');

    // Strip commas/symbols and parse as float
    function parseNum(val) {
        if (!val) return 0;
        const clean = String(val).replace(/[^0-9.\-]/g, '');
        return parseFloat(clean) || 0;
    }

    // Format number with commas and 2 decimals
    function fmtMoney(num) {
        return (Number(num) || 0).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // Live comma formatting for any .amount-input (keeps symbols if user types them, or formats plain numbers)
    function formatAmountInput(el) {
        // Preserve leading non-numeric prefix like "Rs. " or "$ "
        const original = el.value;
        const match = original.match(/^([^0-9\-]*)(.*)$/);
        const prefix = match ? match[1] : '';
        let raw = match ? match[2] : original;

        raw = raw.replace(/[^0-9.\-]/g, '');
        if (raw === '') {
            el.value = prefix;
            return;
        }

        const negative = raw.startsWith('-');
        raw = raw.replace(/-/g, '');

        const parts = raw.split('.');
        const intPart = parts[0].replace(/^0+(?=\d)/, '');
        const decPart = parts[1] !== undefined ? '.' + parts[1].slice(0, 2) : '';

        const withCommas = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        el.value = prefix + (negative ? '-' : '') + withCommas + decPart;
    }

    const rowTmpl = (i) => `
        <tr>
            <td><input name="estimate_items[${i}][material_name]" class="project-input" placeholder="e.g. Cement"></td>
            <td><input name="estimate_items[${i}][quantity]" type="text" inputmode="decimal" class="project-input qty amount-input" placeholder="0"></td>
            <td><input name="estimate_items[${i}][unit]" class="project-input" placeholder="bags"></td>
            <td><input name="estimate_items[${i}][unit_cost]" type="text" inputmode="decimal" class="project-input cost amount-input" placeholder="0.00"></td>
            <td><input class="project-input row-total" readonly value="0.00"></td>
            <td><button type="button" class="remove-row" title="Remove">×</button></td>
        </tr>`;

    let idx = tbody.querySelectorAll('tr').length;

    function recalc() {
        let sum = 0;
        tbody.querySelectorAll('tr').forEach(tr => {
            const q = parseNum(tr.querySelector('.qty')?.value);
            const c = parseNum(tr.querySelector('.cost')?.value);
            const t = q * c;
            tr.querySelector('.row-total').value = fmtMoney(t);
            sum += t;
        });
        grandTotal.value = fmtMoney(sum);
    }

    addBtn?.addEventListener('click', () => {
        tbody.insertAdjacentHTML('beforeend', rowTmpl(idx++));
    });

    tbody.addEventListener('input', e => {
        if (e.target.classList.contains('amount-input')) {
            formatAmountInput(e.target);
        }
        if (e.target.classList.contains('qty') || e.target.classList.contains('cost')) {
            recalc();
        }
    });

    tbody.addEventListener('click', e => {
        if (e.target.classList.contains('remove-row')) {
            e.target.closest('tr').remove();
            recalc();
        }
    });

    // Also apply formatting to Budget and Estimated Total Amount outside the table
    document.querySelectorAll('.amount-input').forEach(el => {
        if (el.value) formatAmountInput(el);
        el.addEventListener('input', () => formatAmountInput(el));
    });

    recalc();
})();
</script>