@extends('layouts.dashboard')

@section('title', 'Edit Template')
@section('page-title', 'Edit Template')

@section('content')

<style>
.builder-row { display:flex; gap:20px; align-items:flex-start; }
.builder-sidebar { width:240px; }
.builder-canvas { flex:1; min-height:320px; border:2px dashed #e6e9ee; padding:14px; border-radius:10px; background:#fff; }
.field-item { padding:12px; border:1px solid #e9edf2; border-radius:8px; margin-bottom:10px; background:#fff; cursor:grab; }
.field-item.ghost { opacity:0.6; transform:scale(.98); }
.field-actions button { font-size:12px; }
</style>

<div 
    x-data="editTemplateBuilder({{ json_encode($existingFields) }})" 
    x-init="init()" 
    class="mb-4">

    <div class="mb-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Edit Template</h5>
            <small class="text-muted">Modify fields & update template</small>
        </div>
    </div>

    <div class="builder-row">

        <!-- Sidebar -->
        <div class="builder-sidebar">
            <div class="ft-card">
                <h6 class="fw-semibold">Blocks</h6>
                <div class="d-grid gap-2 mt-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" @click="addBlock('short_text')">Short text</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" @click="addBlock('long_text')">Long text</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" @click="addBlock('rating')">Rating (1–5)</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" @click="addBlock('nps')">NPS (0–10)</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" @click="addBlock('multiple_choice')">Multiple choice</button>
                </div>
            </div>
        </div>

        <!-- Canvas -->
        <div style="flex:1">
            <div class="ft-card">
                <h6 class="fw-semibold">Builder Canvas</h6>
                <p class="small text-muted mb-2">Drag to reorder. Click Edit to change label/options.</p>

                <div id="builderCanvas" class="builder-canvas">
                    <template x-for="(f, idx) in fields" :key="f.id">
                        <div class="field-item d-flex justify-content-between align-items-center" :data-id="f.id">
                            <div>
                                <div class="fw-semibold" x-text="f.label"></div>
                                <div class="small text-muted" x-text="displayType(f.type)"></div>
                            </div>

                            <div class="field-actions">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1" @click="editField(idx)">Edit</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" @click="removeField(idx)">Delete</button>
                            </div>
                        </div>
                    </template>

                    <div x-show="fields.length === 0" class="text-center text-muted mt-4">
                        No fields yet — add a block from the left.
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings -->
        <div style="width:320px">
            <div class="ft-card">
                <h6 class="fw-semibold">Template Settings</h6>

                <form method="POST" action="{{ route('templates.update', $template->id) }}" @submit="beforeSubmit">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small fw-medium">Template title</label>
                        <input type="text" name="title" class="form-control form-control-sm" 
                               value="{{ $template->title }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-medium">Description</label>
                        <textarea name="description" class="form-control form-control-sm" 
                                  rows="3">{{ $template->description }}</textarea>
                    </div>

                    <input type="hidden" name="config" id="configJson">

                    <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                </form>
            </div>
        </div>
    </div>


    <!-- Edit Field Modal -->
    <div class="modal fade" id="editFieldModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Edit Field</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-2">
                        <label class="form-label small">Label</label>
                        <input type="text" class="form-control form-control-sm" x-model="editing.label">
                    </div>

                    <template x-if="editing.type === 'multiple_choice'">
                        <div class="mb-2">
                            <label class="form-label small">Options (comma separated)</label>
                            <input type="text" class="form-control form-control-sm" x-model="editing.optionsRaw">
                        </div>
                    </template>

                    <template x-if="editing.type === 'rating'">
                        <div class="mb-2">
                            <label class="form-label small">Max rating</label>
                            <input type="number" min="1" max="10" class="form-control form-control-sm" x-model.number="editing.max">
                        </div>
                    </template>

                    <template x-if="editing.type === 'nps'">
                        <div class="mb-2 text-muted small">NPS stores values 0–10.</div>
                    </template>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary btn-sm" @click="saveEditing()" data-bs-dismiss="modal">Save</button>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://unpkg.com/alpinejs" defer></script>

<script>
function editTemplateBuilder(existing) {
    return {
        fields: [],

        editing: { id:null, type:null, label:'', options:[], optionsRaw:'', max:5 },

        init() {
            // Convert {fields:[...]} into array
            if (existing && typeof existing === "object" && existing.fields) {
                this.fields = existing.fields;
            }
            // Already array
            else if (Array.isArray(existing)) {
                this.fields = existing;
            }

            // Sortable init
            setTimeout(() => {
                new Sortable(document.getElementById('builderCanvas'), {
                    animation: 150,
                    ghostClass: 'ghost',
                    handle: '.field-item',
                    onEnd: () => {
                        const el = document.getElementById('builderCanvas');
                        const ordered = [];
                        el.querySelectorAll('[data-id]').forEach(node => {
                            const found = this.fields.find(f => f.id === node.getAttribute('data-id'));
                            if (found) ordered.push(found);
                        });
                        this.fields = ordered;
                    }
                });
            }, 100);
        },

        displayType(t) {
            return {
                short_text: 'Short answer',
                long_text: 'Long answer',
                rating: 'Rating',
                nps: 'NPS (0-10)',
                multiple_choice: 'Multiple choice'
            }[t] || t;
        },

        defaultLabel(t) {
            return {
                short_text: 'Short answer',
                long_text: 'Long answer',
                rating: 'Rate us',
                nps: 'How likely to recommend?',
                multiple_choice: 'Choose an option'
            }[t];
        },

        addBlock(type) {
            const block = {
                id: 'f_' + Math.random().toString(36).substring(2, 9),
                type,
                label: this.defaultLabel(type),
                required: false
            };

            if (type === 'multiple_choice') {
                block.options = ['Option 1', 'Option 2'];
                block.optionsRaw = block.options.join(',');
            }
            if (type === 'rating') block.max = 5;
            if (type === 'nps') block.max = 10;

            this.fields.push(block);
        },

        editField(index) {
            const f = this.fields[index];
            this.editing = JSON.parse(JSON.stringify(f));
            if (f.options) this.editing.optionsRaw = f.options.join(',');
            this.editing._index = index;

            new bootstrap.Modal('#editFieldModal').show();
        },

        saveEditing() {
            const idx = this.editing._index;

            if (this.editing.type === 'multiple_choice') {
                this.editing.options = this.editing.optionsRaw.split(',').map(s => s.trim());
            }

            delete this.editing._index;
            delete this.editing.optionsRaw;

            this.fields.splice(idx, 1, this.editing);
        },

        removeField(index) {
            if (confirm("Delete this field?")) this.fields.splice(index, 1);
        },

        beforeSubmit() {
            document.getElementById("configJson").value = JSON.stringify({
                fields: this.fields
            });
        }
    }
}
</script>

@endsection
