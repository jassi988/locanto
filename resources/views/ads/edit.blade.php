@extends('layouts.app')
@section('title', 'Edit Ad')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.min.css">
<style>
:root { --orange:#27187E; --orange-light:#ece9ff; --border:#d8d5ea; --radius:12px; }
.ts-wrapper .ts-control {
    border: 1.5px solid var(--border) !important;
    border-radius: var(--radius) !important;
    padding: 9px 14px !important;
    font-size: 13px !important;
    font-family: 'Nunito', sans-serif !important;
    box-shadow: none !important;
    min-height: 42px;
    cursor: pointer;
}
.ts-wrapper.focus .ts-control { border-color: var(--orange) !important; }
.ts-wrapper .ts-dropdown { border-radius: var(--radius) !important; border: 1.5px solid var(--border) !important; box-shadow: 0 8px 24px rgba(0,0,0,.1) !important; }
.ts-wrapper .ts-dropdown .option { font-size: 13px; padding: 9px 14px; }
.ts-wrapper .ts-dropdown .option:hover,
.ts-wrapper .ts-dropdown .option.active { background: var(--orange-light) !important; color: var(--orange) !important; }
.ts-wrapper.disabled .ts-control { background: #f9f9f9 !important; opacity: .6; cursor: not-allowed; }
.ts-wrapper .ts-control input { font-family: 'Nunito', sans-serif !important; }
.page { max-width: 700px; margin: 0 auto; padding: 28px 16px 80px; }
.page-title { font-size: 22px; font-weight: 900; color: #111; margin-bottom: 3px; }
.page-sub { font-size: 13px; color: #aaa; margin-bottom: 28px; }
.section-card {
    background: #fff; border-radius: 18px;
    border: 1.5px solid var(--border);
    padding: 22px 20px; margin-bottom: 16px;
}
.section-title {
    font-size: 13px; font-weight: 900; color: #111; text-transform: uppercase;
    letter-spacing: .4px; margin-bottom: 18px;
    display: flex; align-items: center; gap: 8px;
}
.badge { background: var(--orange-light); color: var(--orange); font-size: 10px; padding: 3px 9px; border-radius: 20px; font-weight: 800; text-transform: none; }
.badge-optional { background: #f4f4f4 !important; color: #aaa !important; }
.field-label { font-size: 11px; font-weight: 800; color: #888; margin-bottom: 5px; display: block; text-transform: uppercase; letter-spacing: .3px; }
.mb-field { margin-bottom: 14px; }
.row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }
.inp {
    width: 100%; padding: 10px 14px;
    border: 1.5px solid var(--border); border-radius: var(--radius);
    font-size: 13px; font-family: 'Nunito', sans-serif;
    outline: none; transition: border-color .2s;
    background: #fff; color: #111; box-sizing: border-box;
}
.inp:focus { border-color: var(--orange); }
.inp.is-invalid { border-color: #e53e3e; }
.invalid-feedback { font-size: 11px; color: #e53e3e; margin-top: 4px; }
.img-upload-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(88px, 1fr)); gap: 8px; margin-bottom: 8px; }
.img-slot {
    aspect-ratio: 1; border-radius: 12px; border: 2px dashed #e0e0e0;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; position: relative; overflow: hidden;
    background: #fafafa; transition: border-color .2s;
}
.img-slot:hover { border-color: var(--orange); }
.img-slot img { width:100%; height:100%; object-fit:cover; }
.img-slot .add-icon { font-size: 26px; color: #ccc; line-height: 1; }
.img-slot .remove-btn {
    position: absolute; top: 3px; right: 3px;
    background: rgba(0,0,0,.65); color: #fff;
    width: 20px; height: 20px; border-radius: 50%;
    font-size: 13px; border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
}
.img-slot .cover-badge {
    position: absolute; bottom: 3px; left: 3px;
    background: var(--orange); color: #fff;
    font-size: 9px; font-weight: 800; padding: 2px 6px; border-radius: 4px;
}
.img-hint { font-size: 11px; color: #ccc; }
.char-count { font-size: 11px; color: #ccc; text-align: right; margin-top: 3px; }
.services-search {
    width: 100%; padding: 10px 14px;
    border: 1.5px solid var(--border); border-radius: var(--radius);
    font-size: 13px; font-family: 'Nunito', sans-serif;
    margin-bottom: 14px; outline: none; box-sizing: border-box;
}
.services-search:focus { border-color: var(--orange); }
.category-block { margin-bottom: 18px; }
.category-name { font-size: 10px; font-weight: 900; color: #bbb; text-transform: uppercase; letter-spacing: .7px; margin-bottom: 8px; }
.service-pills { display: flex; flex-wrap: wrap; gap: 6px; }
.service-pill {
    padding: 7px 14px; border-radius: 20px;
    border: 1.5px solid var(--border);
    font-size: 12px; font-weight: 700;
    cursor: pointer; transition: all .15s;
    background: #fff; color: #666; user-select: none;
}
.service-pill:hover { border-color: var(--orange); color: var(--orange); }
.service-pill.selected { background: var(--orange); border-color: var(--orange); color: #fff; }
.selected-count { font-size: 12px; color: var(--orange); font-weight: 700; margin-top: 10px; }
.action-bar {
    position: sticky; bottom: 0;
    background: #fff; border-top: 1.5px solid var(--border);
    padding: 14px 16px; margin: 0 -16px;
    display: flex; gap: 10px; z-index: 10;
}
.btn-draft {
    flex: 1; padding: 13px;
    background: #f4f4f4; color: #666;
    border: none; border-radius: 12px;
    font-size: 14px; font-weight: 800; font-family: 'Nunito', sans-serif;
    cursor: pointer; transition: background .2s;
}
.btn-draft:hover { background: #eaeaea; }
.btn-publish {
    flex: 2; padding: 13px;
    background: var(--orange); color: #fff;
    border: none; border-radius: 12px;
    font-size: 14px; font-weight: 800; font-family: 'Nunito', sans-serif;
    cursor: pointer; transition: background .2s;
}
.btn-publish:hover { background: #1d1260; }
.existing-img-slot { border-style: solid; border-color: #e0e0e0; }
.existing-img-slot .delete-overlay {
    position: absolute; inset: 0;
    background: rgba(229,62,62,.75);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 11px; font-weight: 800;
}
@media(max-width:560px) {
    .row-2, .row-3 { grid-template-columns: 1fr !important; }
}
</style>
@endpush

@section('content')
<div class="page">
    <div class="page-title">Edit ad</div>
    <div class="page-sub">Update the details below. Changes will be reviewed before going live.</div>

    @if($errors->any())
        <div style="background:#fff5f5;border:1.5px solid #feb2b2;color:#c53030;padding:12px 16px;border-radius:12px;font-size:13px;margin-bottom:16px">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('ads.update', $ad) }}" enctype="multipart/form-data" id="adForm" novalidate>
        @csrf
        @method('PUT')
        <input type="hidden" name="action" id="formAction" value="draft">

        {{-- Location --}}
        <div class="section-card">
            <div class="section-title">📍 Location <span class="badge">Required</span></div>
            <div class="row-2">
                <div class="mb-field">
                    <label class="field-label">State</label>
                    <select name="state_id" id="stateSelect" required>
                        <option value="">Select state…</option>
                        @foreach($states as $state)
                            <option value="{{ $state->id }}"
                                {{ (old('state_id', $ad->district->state->id ?? '') == $state->id) ? 'selected' : '' }}>
                                {{ $state->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('state_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-field">
                    <label class="field-label">District</label>
                    <select name="district_id" id="districtSelect" required disabled>
                        <option value="">Select district…</option>
                    </select>
                    @error('district_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Ad info --}}
        <div class="section-card">
            <div class="section-title">📝 Ad info <span class="badge">Required</span></div>
            <div class="mb-field">
                <label class="field-label">Ad title</label>
                <input type="text" name="title" id="titleInput"
                    class="inp @error('title') is-invalid @enderror"
                    value="{{ old('title', $ad->title) }}"
                    placeholder="Write a catchy title…"
                    maxlength="150" oninput="updateCount(this,'titleCount')" required>
                <div class="char-count"><span id="titleCount">{{ strlen(old('title', $ad->title)) }}</span>/150</div>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-field">
                <label class="field-label">Description</label>
                <textarea name="description" id="descInput"
                    class="inp @error('description') is-invalid @enderror"
                    rows="6" placeholder="Describe your services in detail…"
                    oninput="updateCount(this,'descCount')" required
                    style="resize:vertical;min-height:120px">{{ old('description', $ad->description) }}</textarea>
                <div class="char-count"><span id="descCount">{{ strlen(old('description', $ad->description)) }}</span> characters</div>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Photos --}}
        <div class="section-card">
            <div class="section-title">
                🖼 Photos
                <span class="badge">Min {{ $settings->min_images }} · Max {{ $settings->max_images }}</span>
            </div>

            {{-- Existing images --}}
            @if($ad->images->count())
            <div style="margin-bottom:10px;">
                <div class="field-label" style="margin-bottom:8px;">Existing photos</div>
                <div class="img-upload-grid" id="existingGrid">
                    @foreach($ad->images->sortBy('sort_order') as $image)
                    <div class="img-slot existing-img-slot" id="existing-slot-{{ $image->id }}" data-id="{{ $image->id }}">
                        <img src="{{ asset('storage/' . $image->path) }}" alt="">
                        @if($loop->first)<div class="cover-badge">Cover</div>@endif
                        <button type="button" class="remove-btn" onclick="markDeleteExisting({{ $image->id }})">×</button>
                        <input type="hidden" name="keep_images[]" value="{{ $image->id }}" id="keep-{{ $image->id }}">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- New images --}}
            <div class="field-label" style="margin-bottom:8px;">Add new photos</div>
            <div class="img-upload-grid" id="imageGrid"></div>
            <input type="file" id="imageInput" name="images[]" multiple accept="image/*" style="display:none">
            <div class="img-hint">First existing photo = cover. JPG/PNG/WEBP, max 5 MB each.</div>
            @error('images')<div class="invalid-feedback" style="display:block;margin-top:6px">{{ $message }}</div>@enderror
        </div>

        {{-- Personal info --}}
        <div class="section-card">
            <div class="section-title">👤 Personal info <span class="badge">Required</span></div>
            <div class="row-2">
                <div class="mb-field">
                    <label class="field-label">Display name</label>
                    <input type="text" name="name"
                        class="inp @error('name') is-invalid @enderror"
                        value="{{ old('name', $ad->name) }}"
                        placeholder="Name shown on ad" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-field">
                    <label class="field-label">Age</label>
                    <input type="number" name="age"
                        class="inp @error('age') is-invalid @enderror"
                        value="{{ old('age', $ad->age) }}"
                        placeholder="18–99" min="18" max="99" required>
                    @error('age')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row-3">
                <div class="mb-field">
                    <label class="field-label">Gender</label>
                    <select name="gender" class="inp @error('gender') is-invalid @enderror" required>
                        <option value="">Select</option>
                        @foreach(['female'=>'Female','male'=>'Male','transgender'=>'Transgender','other'=>'Other'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('gender', $ad->gender) == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                    @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-field">
                    <label class="field-label">Nationality</label>
                    <select name="nationality" class="inp @error('nationality') is-invalid @enderror" required>
                        <option value="">Select</option>
                        @foreach(['Indian','Russian','Thai','Filipino','Colombian','Brazilian','European','American','African','Other'] as $n)
                            <option value="{{ $n }}" {{ old('nationality', $ad->nationality) == $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                    @error('nationality')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-field">
                    <label class="field-label">Ethnicity</label>
                    <select name="ethnicity" class="inp @error('ethnicity') is-invalid @enderror" required>
                        <option value="">Select</option>
                        @foreach(['Asian','South Asian','East Asian','European','Latin','African','Middle Eastern','Mixed','Other'] as $e)
                            <option value="{{ $e }}" {{ old('ethnicity', $ad->ethnicity) == $e ? 'selected' : '' }}>{{ $e }}</option>
                        @endforeach
                    </select>
                    @error('ethnicity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Contact info --}}
        <div class="section-card">
            <div class="section-title">📞 Contact info <span class="badge">Required</span></div>
            <div class="row-2">
                <div class="mb-field">
                    <label class="field-label">WhatsApp number</label>
                    <input type="tel" name="whatsapp_number"
                        class="inp @error('whatsapp_number') is-invalid @enderror"
                        value="{{ old('whatsapp_number', $ad->whatsapp_number) }}"
                        placeholder="+91 98765 43210" required>
                    @error('whatsapp_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-field">
                    <label class="field-label">Alt. contact <span style="font-weight:400;color:#ccc">(optional)</span></label>
                    <input type="tel" name="alt_contact" class="inp"
                        value="{{ old('alt_contact', $ad->alt_contact) }}"
                        placeholder="+91 98765 43210">
                </div>
            </div>
        </div>

        {{-- Services --}}
        <div class="section-card">
            <div class="section-title">✅ Services <span class="badge">Select one or more</span></div>
            <input type="text" class="services-search" placeholder="🔍 Search services…" id="serviceSearch" oninput="filterServices(this.value)">
            <div id="servicesContainer">
                @foreach($categories as $category)
                    @php $activeServices = $category->services->where('is_active', true); @endphp
                    @if($activeServices->count())
                    <div class="category-block" data-cat="{{ strtolower($category->name) }}">
                        <div class="category-name">{{ $category->name }}</div>
                        <div class="service-pills">
                            @foreach($activeServices as $service)
                                <div class="service-pill" data-id="{{ $service->id }}" data-name="{{ strtolower($service->name) }}">
                                    {{ $service->name }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
            <div class="selected-count" id="serviceCount">0 services selected</div>
            <div id="serviceInputs"></div>
            @error('services')<div class="invalid-feedback" style="display:block;margin-top:6px">{{ $message }}</div>@enderror
        </div>

        {{-- Body details --}}
        <div class="section-card">
            <div class="section-title">💪 Body details <span class="badge badge-optional">Optional</span></div>
            @php $body = $ad->bodyDetail; @endphp
            <div class="row-2">
                <div class="mb-field">
                    <label class="field-label">Body type</label>
                    <select name="body_type" class="inp">
                        <option value="">Select</option>
                        @foreach(['Slim','Athletic','Average','Curvy','Plus-size'] as $b)
                            <option value="{{ $b }}" {{ old('body_type', $body->body_type ?? '') == $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-field">
                    <label class="field-label">Hair color</label>
                    <select name="hair_color" class="inp">
                        <option value="">Select</option>
                        @foreach(['Black','Dark Brown','Brown','Blonde','Red','Auburn','Grey','Dyed'] as $h)
                            <option value="{{ $h }}" {{ old('hair_color', $body->hair_color ?? '') == $h ? 'selected' : '' }}>{{ $h }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-field">
                    <label class="field-label">Breast size</label>
                    <input type="text" name="breast_size" class="inp"
                        placeholder="e.g. 34C"
                        value="{{ old('breast_size', $body->breast_size ?? '') }}" maxlength="10">
                </div>
                <div class="mb-field">
                    <label class="field-label">Breast type</label>
                    <select name="breast_type" class="inp">
                        <option value="">Select</option>
                        <option value="Natural" {{ old('breast_type', $body->breast_type ?? '') == 'Natural' ? 'selected' : '' }}>Natural</option>
                        <option value="Implants" {{ old('breast_type', $body->breast_type ?? '') == 'Implants' ? 'selected' : '' }}>Implants</option>
                    </select>
                </div>
                <div class="mb-field">
                    <label class="field-label">Height</label>
                    <input type="text" name="height" class="inp"
                        placeholder="e.g. 5ft 4in"
                        value="{{ old('height', $body->height ?? '') }}" maxlength="20">
                </div>
                <div class="mb-field">
                    <label class="field-label">Weight</label>
                    <input type="text" name="weight" class="inp"
                        placeholder="e.g. 55 kg"
                        value="{{ old('weight', $body->weight ?? '') }}" maxlength="20">
                </div>
                <div class="mb-field">
                    <label class="field-label">Eye color</label>
                    <select name="eye_color" class="inp">
                        <option value="">Select</option>
                        @foreach(['Brown','Black','Blue','Green','Grey','Hazel'] as $e)
                            <option value="{{ $e }}" {{ old('eye_color', $body->eye_color ?? '') == $e ? 'selected' : '' }}>{{ $e }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-field">
                    <label class="field-label">Skin tone</label>
                    <select name="skin_tone" class="inp">
                        <option value="">Select</option>
                        @foreach(['Fair','Light','Wheatish','Medium','Olive','Dark'] as $s)
                            <option value="{{ $s }}" {{ old('skin_tone', $body->skin_tone ?? '') == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="action-bar">
            <button type="button" class="btn-draft" onclick="submitForm('draft')">Save draft</button>
            <button type="button" class="btn-publish" onclick="submitForm('publish')">Update ad ✦</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
const statesData   = @json($states);
const oldStateId   = @json(old('state_id', $ad->district->state->id ?? ''));
const oldDistrictId= @json(old('district_id', $ad->district_id));
let tsState = null, tsDistrict = null;

tsState = new TomSelect('#stateSelect', {
    placeholder: 'Search state…',
    allowEmptyOption: true,
    onChange(value) { rebuildDistricts(value); }
});

tsDistrict = new TomSelect('#districtSelect', {
    placeholder: 'Select state first…',
    allowEmptyOption: true,
});
tsDistrict.disable();

function rebuildDistricts(stateId) {
    tsDistrict.clear(true);
    tsDistrict.clearOptions();
    tsDistrict.disable();
    if (!stateId) return;
    const state = statesData.find(s => String(s.id) === String(stateId));
    if (!state?.districts) return;
    state.districts.forEach(d => tsDistrict.addOption({ value: d.id, text: d.name }));
    tsDistrict.enable();
    if (oldDistrictId) tsDistrict.setValue(String(oldDistrictId), true);
}

// ── Services ──────────────────────────────────────────────
const preSelected = @json($selected);  // ids from controller
const selectedServices = new Set(preSelected.map(Number));

function toggleService(pill) {
    const id = Number(pill.dataset.id);
    selectedServices.has(id) ? selectedServices.delete(id) : selectedServices.add(id);
    pill.classList.toggle('selected', selectedServices.has(id));
    syncServiceInputs();
}

function syncServiceInputs() {
    const c = document.getElementById('serviceInputs');
    c.innerHTML = '';
    selectedServices.forEach(id => {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'services[]'; inp.value = id;
        c.appendChild(inp);
    });
    const n = selectedServices.size;
    document.getElementById('serviceCount').textContent =
        n === 0 ? '0 services selected' : `${n} service${n !== 1 ? 's' : ''} selected`;
}

function filterServices(query) {
    const q = query.toLowerCase().trim();
    document.querySelectorAll('.service-pill').forEach(p => {
        p.style.display = (!q || p.dataset.name.includes(q)) ? '' : 'none';
    });
    document.querySelectorAll('.category-block').forEach(b => {
        b.style.display = [...b.querySelectorAll('.service-pill')].some(p => p.style.display !== 'none') ? '' : 'none';
    });
}

// ── Existing image delete ─────────────────────────────────
const deletedImages = new Set();

function markDeleteExisting(id) {
    const slot = document.getElementById('existing-slot-' + id);
    if (deletedImages.has(id)) {
        // undo
        deletedImages.delete(id);
        slot.querySelector('.delete-overlay')?.remove();
        document.getElementById('keep-' + id).disabled = false;
    } else {
        deletedImages.add(id);
        document.getElementById('keep-' + id).disabled = true;
        const overlay = document.createElement('div');
        overlay.className = 'delete-overlay';
        overlay.innerHTML = '🗑 Marked for removal<br><small>Click × again to undo</small>';
        slot.appendChild(overlay);
    }
}

// ── New image upload ──────────────────────────────────────
const MAX_IMAGES = {{ $settings->max_images }};
const MIN_IMAGES = {{ $settings->min_images }};
let newImageFiles = [];

function renderImageGrid() {
    const grid = document.getElementById('imageGrid');
    grid.innerHTML = '';
    newImageFiles.forEach((file, i) => {
        const slot = document.createElement('div');
        slot.className = 'img-slot';
        slot.innerHTML = `
            <img src="${URL.createObjectURL(file)}" alt="">
            <button type="button" class="remove-btn" onclick="removeNewImage(${i})">×</button>`;
        grid.appendChild(slot);
    });
    const existingKept = document.querySelectorAll('.existing-img-slot input[type=hidden]:not(:disabled)').length;
    if (existingKept + newImageFiles.length < MAX_IMAGES) {
        const add = document.createElement('div');
        add.className = 'img-slot';
        add.innerHTML = '<div class="add-icon">+</div>';
        add.onclick = () => document.getElementById('imageInput').click();
        grid.appendChild(add);
    }
}

document.getElementById('imageInput').addEventListener('change', function () {
    const existingKept = document.querySelectorAll('.existing-img-slot input[type=hidden]:not(:disabled)').length;
    const remaining = MAX_IMAGES - existingKept - newImageFiles.length;
    newImageFiles = [...newImageFiles, ...Array.from(this.files).slice(0, remaining)];
    renderImageGrid();
    this.value = '';
});

function removeNewImage(i) {
    newImageFiles.splice(i, 1);
    renderImageGrid();
}

renderImageGrid();

// ── Form submit ───────────────────────────────────────────
document.getElementById('adForm').addEventListener('submit', function (e) {
    const existingKept = document.querySelectorAll('.existing-img-slot input[type=hidden]:not(:disabled)').length;
    const total = existingKept + newImageFiles.length;
    if (total < MIN_IMAGES) {
        e.preventDefault();
        alert(`Please keep at least ${MIN_IMAGES} photo${MIN_IMAGES !== 1 ? 's' : ''}.`);
        return;
    }
    if (newImageFiles.length > 0) {
        const dt = new DataTransfer();
        newImageFiles.forEach(f => dt.items.add(f));
        document.getElementById('imageInput').files = dt.files;
    }
});

function updateCount(el, spanId) {
    document.getElementById(spanId).textContent = el.value.length;
}

function submitForm(action) {
    document.getElementById('formAction').value = action;
    document.getElementById('adForm').requestSubmit();
}

// ── Init on DOM ready ─────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    // Pills
    document.querySelectorAll('.service-pill').forEach(pill => {
        if (selectedServices.has(Number(pill.dataset.id))) pill.classList.add('selected');
        pill.addEventListener('click', () => toggleService(pill));
    });
    syncServiceInputs();

    // Location
    if (oldStateId) {
        tsState.setValue(String(oldStateId), true);
        rebuildDistricts(oldStateId);
    }
});
</script>
@endpush