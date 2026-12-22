{{-- BASIC INFORMATION --}}
<div class="client-form-section">

    <div class="client-section-heading">
        <span class="client-section-number">01</span>
        <div>
            <h6>Basic Information</h6>
            <p>General client and business information</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="client-label">Client Name <span>*</span></label>
            <input type="text"
                   name="name"
                   class="form-control client-input @error('name') is-invalid @enderror"
                   value="{{ old('name', $client?->name) }}"
                   placeholder="Enter client name"
                   required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="client-label">Company Name</label>
            <input type="text"
                   name="company_name"
                   class="form-control client-input"
                   value="{{ old('company_name', $client?->company_name) }}"
                   placeholder="Enter registered company name">
        </div>

        <div class="col-md-6">
            <label class="client-label">Client Type <span>*</span></label>
            <select name="customer_type"
                    class="form-select client-input @error('customer_type') is-invalid @enderror"
                    required>
                <option value="">Select client type</option>

                @foreach (['Company', 'Individual'] as $type)
                    <option value="{{ $type }}"
                        @selected(old('customer_type', $client?->customer_type ?? 'Company') === $type)>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
            @error('customer_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="client-label">Contact Person</label>
            <input type="text"
                   name="contact_person"
                   class="form-control client-input"
                   value="{{ old('contact_person', $client?->contact_person) }}"
                   placeholder="Name of contact person">
        </div>

    </div>
</div>


{{-- CONTACT DETAILS --}}
<div class="client-form-section">

    <div class="client-section-heading">
        <span class="client-section-number">02</span>
        <div>
            <h6>Contact Details</h6>
            <p>Phone, email and communication information</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="client-label">Phone Number</label>
            <input type="text"
                   name="phone"
                   class="form-control client-input"
                   value="{{ old('phone', $client?->phone) }}"
                   placeholder="Enter phone number">
        </div>

        <div class="col-md-6">
            <label class="client-label">Alternate Phone</label>
            <input type="text"
                   name="alternate_phone"
                   class="form-control client-input"
                   value="{{ old('alternate_phone', $client?->alternate_phone) }}"
                   placeholder="Enter alternate phone">
        </div>

        <div class="col-md-6">
            <label class="client-label">Email Address</label>
            <input type="email"
                   name="email"
                   class="form-control client-input"
                   value="{{ old('email', $client?->email) }}"
                   placeholder="name@example.com">
        </div>

        <div class="col-md-6">
            <label class="client-label">Website</label>
            <input type="url"
                   name="website"
                   class="form-control client-input"
                   value="{{ old('website', $client?->website) }}"
                   placeholder="https://example.com">
        </div>

    </div>
</div>


{{-- ADDRESS DETAILS --}}
<div class="client-form-section">

    <div class="client-section-heading">
        <span class="client-section-number">03</span>
        <div>
            <h6>Address Details</h6>
            <p>Client's registered or business address</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-12">
            <label class="client-label">Full Address</label>
            <textarea name="address"
                      class="form-control client-input"
                      rows="2"
                      placeholder="Enter full address">{{ old('address', $client?->address) }}</textarea>
        </div>

        <div class="col-md-6">
            <label class="client-label">City</label>
            <input type="text"
                   name="city"
                   class="form-control client-input"
                   value="{{ old('city', $client?->city) }}"
                   placeholder="City">
        </div>

        <div class="col-md-6">
            <label class="client-label">State</label>
            <input type="text"
                   name="state"
                   class="form-control client-input"
                   value="{{ old('state', $client?->state) }}"
                   placeholder="State">
        </div>

        <div class="col-md-6">
            <label class="client-label">PIN Code</label>
            <input type="text"
                   name="pincode"
                   class="form-control client-input"
                   value="{{ old('pincode', $client?->pincode) }}"
                   placeholder="Postal code">
        </div>

        <div class="col-md-6">
            <label class="client-label">Country</label>
            <input type="text"
                   name="country"
                   class="form-control client-input"
                   value="{{ old('country', $client?->country ?? 'India') }}"
                   placeholder="Country">
        </div>

    </div>
</div>


{{-- TAX DETAILS --}}
<div class="client-form-section">

    <div class="client-section-heading">
        <span class="client-section-number">04</span>
        <div>
            <h6>Tax & Registration</h6>
            <p>GST and PAN information</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="client-label">GSTIN</label>
            <input type="text"
                   name="gst_number"
                   class="form-control client-input"
                   value="{{ old('gst_number', $client?->gst_number) }}"
                   placeholder="Enter GSTIN"
                   maxlength="20">
        </div>

        <div class="col-md-6">
            <label class="client-label">PAN Number</label>
            <input type="text"
                   name="pan_number"
                   class="form-control client-input"
                   value="{{ old('pan_number', $client?->pan_number) }}"
                   placeholder="Enter PAN number"
                   maxlength="15">
        </div>

    </div>
</div>


{{-- BANK DETAILS --}}
<div class="client-form-section">

    <div class="client-section-heading">
        <span class="client-section-number">05</span>
        <div>
            <h6>Bank Details</h6>
            <p>Optional payment and banking information</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="client-label">Bank Name</label>
            <input type="text"
                   name="bank_name"
                   class="form-control client-input"
                   value="{{ old('bank_name', $client?->bank_name) }}"
                   placeholder="Bank name">
        </div>

        <div class="col-md-6">
            <label class="client-label">Account Number</label>
            <input type="text"
                   name="account_number"
                   class="form-control client-input"
                   value="{{ old('account_number', $client?->account_number) }}"
                   placeholder="Account number">
        </div>

        <div class="col-md-6">
            <label class="client-label">IFSC Code</label>
            <input type="text"
                   name="ifsc_code"
                   class="form-control client-input"
                   value="{{ old('ifsc_code', $client?->ifsc_code) }}"
                   placeholder="IFSC code">
        </div>

        <div class="col-md-6">
            <label class="client-label">Branch Name</label>
            <input type="text"
                   name="branch_name"
                   class="form-control client-input"
                   value="{{ old('branch_name', $client?->branch_name) }}"
                   placeholder="Branch name">
        </div>

    </div>
</div>


{{-- NOTES AND STATUS --}}
<div class="client-form-section">

    <div class="client-section-heading">
        <span class="client-section-number">06</span>
        <div>
            <h6>Additional Information</h6>
            <p>Internal notes and client status</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-12">
            <label class="client-label">Notes</label>
            <textarea name="notes"
                      class="form-control client-input"
                      rows="3"
                      placeholder="Add any additional information about this client...">{{ old('notes', $client?->notes) }}</textarea>
        </div>

        <div class="col-12">
            <input type="hidden" name="status" value="Inactive">

            <label class="client-active-option">
                <input type="checkbox"
                       name="status"
                       value="Active"
                       @checked(old('status', $client?->status ?? 'Active') === 'Active')>

                <span>
                    <strong>Active Client</strong>
                    <small>This client is currently available for business transactions.</small>
                </span>
            </label>
        </div>

    </div>
</div>



{{-- FORM FOOTER --}}
<div class="client-form-footer">

    @if (!empty($isEdit))

        <a href="{{ route('client.show', $client->id) }}"
           class="client-cancel-btn client-cancel-link">
            Cancel
        </a>

        <button type="submit" class="client-save-btn">
            <i class="bi bi-check2-circle"></i>
            Update Client
        </button>

    @else

        <button type="button"
                class="client-cancel-btn"
                data-bs-dismiss="modal">
            Cancel
        </button>

        <button type="submit" class="client-save-btn">
            <i class="bi bi-check2-circle"></i>
            Save Client
        </button>

    @endif

</div>