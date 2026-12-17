
{{-- BASIC INFORMATION --}}
<div class="supplier-form-section">

    <div class="supplier-section-heading">
        <span class="supplier-section-number">01</span>
        <div>
            <h6>Basic Information</h6>
            <p>General supplier and business information</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="supplier-label">Supplier Name <span>*</span></label>
            <input type="text"
                   name="name"
                   class="form-control supplier-input @error('name') is-invalid @enderror"
                   value="{{ old('name', $supplier?->name) }}"
                   placeholder="Enter supplier name"
                   required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="supplier-label">Company Name</label>
            <input type="text"
                   name="company_name"
                   class="form-control supplier-input"
                   value="{{ old('company_name', $supplier?->company_name) }}"
                   placeholder="Enter registered company name">
        </div>

        <div class="col-md-6">
            <label class="supplier-label">Supplier Type <span>*</span></label>
            <select name="supplier_type"
                    class="form-select supplier-input @error('supplier_type') is-invalid @enderror"
                    required>
                <option value="">Select supplier type</option>

                @foreach (['Material', 'Labour', 'Equipment', 'Service'] as $type)
                    <option value="{{ $type }}"
                        @selected(old('supplier_type', $supplier?->supplier_type ?? 'Material') === $type)>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
            @error('supplier_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="supplier-label">Contact Person</label>
            <input type="text"
                   name="contact_person"
                   class="form-control supplier-input"
                   value="{{ old('contact_person', $supplier?->contact_person) }}"
                   placeholder="Name of contact person">
        </div>

    </div>
</div>


{{-- CONTACT DETAILS --}}
<div class="supplier-form-section">

    <div class="supplier-section-heading">
        <span class="supplier-section-number">02</span>
        <div>
            <h6>Contact Details</h6>
            <p>Phone, email and communication information</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="supplier-label">Phone Number</label>
            <input type="text"
                   name="phone"
                   class="form-control supplier-input"
                   value="{{ old('phone', $supplier?->phone) }}"
                   placeholder="Enter phone number">
        </div>

        <div class="col-md-6">
            <label class="supplier-label">Alternate Phone</label>
            <input type="text"
                   name="alternate_phone"
                   class="form-control supplier-input"
                   value="{{ old('alternate_phone', $supplier?->alternate_phone) }}"
                   placeholder="Enter alternate phone">
        </div>

        <div class="col-md-6">
            <label class="supplier-label">Email Address</label>
            <input type="email"
                   name="email"
                   class="form-control supplier-input"
                   value="{{ old('email', $supplier?->email) }}"
                   placeholder="name@example.com">
        </div>

        <div class="col-md-6">
            <label class="supplier-label">Website</label>
            <input type="url"
                   name="website"
                   class="form-control supplier-input"
                   value="{{ old('website', $supplier?->website) }}"
                   placeholder="https://example.com">
        </div>

    </div>
</div>


{{-- ADDRESS DETAILS --}}
<div class="supplier-form-section">

    <div class="supplier-section-heading">
        <span class="supplier-section-number">03</span>
        <div>
            <h6>Address Details</h6>
            <p>Supplier's registered or business address</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-12">
            <label class="supplier-label">Full Address</label>
            <textarea name="address"
                      class="form-control supplier-input"
                      rows="2"
                      placeholder="Enter full address">{{ old('address', $supplier?->address) }}</textarea>
        </div>

        <div class="col-md-6">
            <label class="supplier-label">City</label>
            <input type="text"
                   name="city"
                   class="form-control supplier-input"
                   value="{{ old('city', $supplier?->city) }}"
                   placeholder="City">
        </div>

        <div class="col-md-6">
            <label class="supplier-label">State</label>
            <input type="text"
                   name="state"
                   class="form-control supplier-input"
                   value="{{ old('state', $supplier?->state) }}"
                   placeholder="State">
        </div>

        <div class="col-md-6">
            <label class="supplier-label">PIN Code</label>
            <input type="text"
                   name="pincode"
                   class="form-control supplier-input"
                   value="{{ old('pincode', $supplier?->pincode) }}"
                   placeholder="Postal code">
        </div>

        <div class="col-md-6">
            <label class="supplier-label">Country</label>
            <input type="text"
                   name="country"
                   class="form-control supplier-input"
                   value="{{ old('country', $supplier?->country ?? 'India') }}"
                   placeholder="Country">
        </div>

    </div>
</div>


{{-- TAX DETAILS --}}
<div class="supplier-form-section">

    <div class="supplier-section-heading">
        <span class="supplier-section-number">04</span>
        <div>
            <h6>Tax & Registration</h6>
            <p>GST and PAN information</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="supplier-label">GSTIN</label>
            <input type="text"
                   name="gst_number"
                   class="form-control supplier-input"
                   value="{{ old('gst_number', $supplier?->gst_number) }}"
                   placeholder="Enter GSTIN"
                   maxlength="20">
        </div>

        <div class="col-md-6">
            <label class="supplier-label">PAN Number</label>
            <input type="text"
                   name="pan_number"
                   class="form-control supplier-input"
                   value="{{ old('pan_number', $supplier?->pan_number) }}"
                   placeholder="Enter PAN number"
                   maxlength="15">
        </div>

    </div>
</div>


{{-- BANK DETAILS --}}
<div class="supplier-form-section">

    <div class="supplier-section-heading">
        <span class="supplier-section-number">05</span>
        <div>
            <h6>Bank Details</h6>
            <p>Optional payment and banking information</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="supplier-label">Bank Name</label>
            <input type="text"
                   name="bank_name"
                   class="form-control supplier-input"
                   value="{{ old('bank_name', $supplier?->bank_name) }}"
                   placeholder="Bank name">
        </div>

        <div class="col-md-6">
            <label class="supplier-label">Account Number</label>
            <input type="text"
                   name="account_number"
                   class="form-control supplier-input"
                   value="{{ old('account_number', $supplier?->account_number) }}"
                   placeholder="Account number">
        </div>

        <div class="col-md-6">
            <label class="supplier-label">IFSC Code</label>
            <input type="text"
                   name="ifsc_code"
                   class="form-control supplier-input"
                   value="{{ old('ifsc_code', $supplier?->ifsc_code) }}"
                   placeholder="IFSC code">
        </div>

        <div class="col-md-6">
            <label class="supplier-label">Branch Name</label>
            <input type="text"
                   name="branch_name"
                   class="form-control supplier-input"
                   value="{{ old('branch_name', $supplier?->branch_name) }}"
                   placeholder="Branch name">
        </div>

    </div>
</div>


{{-- NOTES AND STATUS --}}
<div class="supplier-form-section">

    <div class="supplier-section-heading">
        <span class="supplier-section-number">06</span>
        <div>
            <h6>Additional Information</h6>
            <p>Internal notes and supplier status</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-12">
            <label class="supplier-label">Notes</label>
            <textarea name="notes"
                      class="form-control supplier-input"
                      rows="3"
                      placeholder="Add any additional information about this supplier...">{{ old('notes', $supplier?->notes) }}</textarea>
        </div>

        <div class="col-12">
            <input type="hidden" name="is_active" value="0">

            <label class="supplier-active-option">
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       @checked(old('is_active', $supplier?->is_active ?? true))>

                <span>
                    <strong>Active Supplier</strong>
                    <small>This supplier is currently available for business transactions.</small>
                </span>
            </label>
        </div>

    </div>
</div>



{{-- FORM FOOTER --}}
<div class="supplier-form-footer">

    @if (!empty($isEdit))

        <a href="{{ route('supplier.show', $supplier) }}"
           class="supplier-cancel-btn supplier-cancel-link">
            Cancel
        </a>

        <button type="submit" class="supplier-save-btn">
            <i class="bi bi-check2-circle"></i>
            Update Supplier
        </button>

    @else

        <button type="button"
                class="supplier-cancel-btn"
                data-bs-dismiss="modal">
            Cancel
        </button>

        <button type="submit" class="supplier-save-btn">
            <i class="bi bi-check2-circle"></i>
            Save Supplier
        </button>

    @endif

</div>
