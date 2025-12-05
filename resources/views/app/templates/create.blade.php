@extends('layouts.dashboard')

@section('title', 'Create Template')
@section('page-title', 'Create Template')

@section('content')

<style>
/* small builder styles */
.builder-row { display:flex; gap:20px; align-items:flex-start; }
.builder-sidebar { width:240px; }
.builder-canvas { flex:1; min-height:320px; border:2px dashed #e6e9ee; padding:14px; border-radius:10px; background:#fff; }
.field-item { padding:12px; border:1px solid #e9edf2; border-radius:8px; margin-bottom:10px; background:#fff; cursor:grab; }
.field-item.ghost { opacity:0.6; transform:scale(.98); }
.field-actions button { font-size:12px; }
</style>

<div x-data="templateBuilder()" x-init="init()" class="mb-4">

  <div class="mb-3 d-flex justify-content-between align-items-center">
    <div>
      <h5 class="mb-0">Create Template</h5>
      <small class="text-muted">Build a reusable survey with drag & drop</small>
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
        <p class="small text-muted mb-2">Drag each field to reorder. Click Edit to change label / options.</p>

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

    <!-- Settings / Save -->
    <div style="width:320px">
      <div class="ft-card">
        <h6 class="fw-semibold">Template Settings</h6>

        <form method="POST" action="{{ route('templates.store') }}" @submit="beforeSubmit">
          @csrf

          <div class="mb-3">
            <label class="form-label small fw-medium">Template title</label>
            <input type="text" name="title" class="form-control form-control-sm" required placeholder="Customer feedback">
          </div>

          <div class="mb-3">
            <label class="form-label small fw-medium">Description</label>
            <textarea name="description" class="form-control form-control-sm" rows="3" placeholder="Short description (optional)"></textarea>
          </div>

          <input type="hidden" name="config" :value="jsonConfig">

          <button type="submit" class="btn btn-primary w-100" :disabled="fields.length === 0">Save Template</button>
        </form>
      </div>
    </div>

  </div>


  <!-- Edit Field Modal (Bootstrap) -->
  <div class="modal fade" id="editFieldModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h6 class="modal-title">Edit Field</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
              <div class="small text-muted mt-1">Example: Good,Average,Poor</div>
            </div>
          </template>

          <template x-if="editing.type === 'rating'">
            <div class="mb-2">
              <label class="form-label small">Max rating</label>
              <input type="number" min="1" max="10" class="form-control form-control-sm" x-model.number="editing.max">
            </div>
          </template>

          <template x-if="editing.type === 'nps'">
            <div class="mb-2">
              <div class="small text-muted">NPS will store numeric 0–10</div>
            </div>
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

<!-- Load SortableJS FIRST, then Alpine -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://unpkg.com/alpinejs@3.12.0/dist/cdn.min.js" defer></script>

<script>
function templateBuilder () {
  return {
    fields: [],

    // editing state
    editing: { id:null, type:null, label:'', options:[], optionsRaw:'', max:5 },

    init() {
      console.log('builder init — Sortable', typeof Sortable !== 'undefined');

      // initialize Sortable on the canvas after small delay to ensure DOM present
      setTimeout(() => {
        const el = document.getElementById('builderCanvas');
        if (!el || typeof Sortable === 'undefined') {
          console.warn('Sortable or canvas not available yet');
          return;
        }

        new Sortable(el, {
          animation: 150,
          ghostClass: 'ghost',
          handle: '.field-item',
          onEnd: (evt) => {
            // Rebuild fields in the order present in DOM
            const ordered = [];
            el.querySelectorAll('[data-id]').forEach(node => {
              const id = node.getAttribute('data-id');
              const found = this.fields.find(f => f.id === id);
              if (found) ordered.push(found);
            });
            // replace fields array contents preserving reactivity
            this.fields.splice(0, this.fields.length, ...ordered);
            console.log('reordered fields', this.fields.map(f => f.id));
          }
        });
      }, 80);
    },

    // helpers
    displayType(t) {
      const map = {
        short_text: 'Short answer',
        long_text: 'Long answer',
        rating: 'Rating (1-5)',
        nps: 'NPS (0-10)',
        multiple_choice: 'Multiple choice'
      };
      return map[t] || t;
    },

    addBlock(type) {
      const base = {
        id: 'f_' + Math.random().toString(36).substring(2,9),
        type: type,
        label: this.defaultLabel(type),
        required: false
      };

      if (type === 'multiple_choice') {
        base.options = ['Option 1', 'Option 2'];
        base.optionsRaw = base.options.join(',');
      }
      if (type === 'rating') base.max = 5;
      if (type === 'nps') base.max = 10;

      this.fields.push(base);
      // small flash
      setTimeout(()=> {
        const el = document.querySelector(`[data-id="${base.id}"]`);
        if (el) el.classList.add('bg-success','bg-opacity-10');
        setTimeout(()=> el && el.classList.remove('bg-success','bg-opacity-10'), 700);
      }, 60);
    },

    defaultLabel(type) {
      switch(type) {
        case 'short_text': return 'Short answer';
        case 'long_text': return 'Long answer';
        case 'rating': return 'Rate us';
        case 'nps': return 'How likely to recommend (0-10)?';
        case 'multiple_choice': return 'Choose an option';
      }
      return 'Untitled';
    },

    editField(index) {
      const f = this.fields[index];
      this.editing = JSON.parse(JSON.stringify(f)); // clone
      if (this.editing.options) this.editing.optionsRaw = this.editing.options.join(',');
      // show bootstrap modal
      const modal = new bootstrap.Modal(document.getElementById('editFieldModal'));
      modal.show();
      // store editing index so saveEditing knows where to put back
      this.editing._index = index;
    },

    saveEditing() {
      const idx = this.editing._index;
      if (this.editing.type === 'multiple_choice') {
        this.editing.options = (this.editing.optionsRaw || '').split(',').map(s => s.trim()).filter(Boolean);
      }
      // keep only allowed keys
      const toSave = Object.assign({}, this.editing);
      delete toSave._index;
      delete toSave.optionsRaw;
      this.$nextTick(() => {
        this.fields.splice(idx, 1, toSave);
      });
    },

    removeField(index) {
      if (!confirm('Delete this field?')) return;
      this.fields.splice(index, 1);
    },

    get jsonConfig() {
      // return structured config object (fields array)
      return JSON.stringify({ fields: this.fields });
    },

    beforeSubmit(e) {
      // on form submit, ensure hidden input contains JSON — but we're using name="config" bound below,
      // add a short check to prevent empty submit
      if (this.fields.length === 0) {
        alert('Add at least one field before saving.');
        e.preventDefault();
        return false;
      }
     
      // but blade binding isn't available for Alpine inside template; instead we set a hidden input value now:
      const hidden = document.querySelector('input[name="config"]');
      if (hidden) hidden.value = this.jsonConfig;
      // continue
    }
  }
}
</script>

@endsection
