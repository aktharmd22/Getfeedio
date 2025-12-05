@extends('layouts.dashboard')

@section('title','Create Survey')
@section('page-title','Create Survey')

@section('content')
@php
    // short helper for JSON encode in blade
    function js_json($arr){ return json_encode($arr, JSON_HEX_TAG|JSON_UNESCAPED_UNICODE); }
@endphp

<div class="row">
  <div class="col-12">
    @if(session('success'))
      <div class="alert alert-success small">{{ session('success') }}</div>
    @endif
  </div>
</div>

<div class="ft-card">
  <form id="surveyForm" method="POST" action="{{ route('business.questions.store') }}">
    @csrf

    <div class="mb-3 row">
      <div class="col-md-8">
        <label class="form-label fw-semibold">Survey Title</label>
        <input type="text" name="title" class="form-control" placeholder="E.g., Post-service feedback" required>
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold">Thank-you message (optional)</label>
        <input type="text" name="thank_you_message" class="form-control" placeholder="Short thank you message">
      </div>
    </div>

    <div class="row">
      <!-- Left: Blocks palette -->
      <div class="col-lg-3 mb-3">
        <div class="card p-2">
          <h6 class="mb-2">Add block</h6>

          <div id="blockPalette" class="d-grid gap-2">
            @foreach($blockTypes as $bt)
              <button type="button"
                      class="btn btn-outline-secondary btn-sm text-start add-block"
                      data-type="{{ $bt['key'] }}"
                      data-default='@json($bt["defaults"])'>
                <i class="bi {{ $bt['icon'] }} me-2"></i> {{ $bt['label'] }}
              </button>
            @endforeach
          </div>

          <small class="text-muted d-block mt-3">Drag to reorder blocks. Click edit to change labels/options.</small>
        </div>
      </div>

      <!-- Middle: Canvas -->
      <div class="col-lg-6 mb-3">
        <div class="card p-3">
          <h6>Survey Canvas</h6>
          <div id="canvas" class="mt-3">
            <p class="text-muted small">No blocks yet — add on the left.</p>
          </div>
        </div>
      </div>

      <!-- Right: Preview -->
      <div class="col-lg-3 mb-3">
        <div class="card p-3">
          <h6>Live preview</h6>
          <div id="preview" class="mt-3"></div>
        </div>
      </div>
    </div>

    <input type="hidden" name="config" id="configInput">

    <div class="mt-3 d-flex gap-2">
      <button type="button" id="saveSurvey" class="btn btn-primary">Save Survey</button>
      <a href="{{ route('business.questions') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </form>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editBlockModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <form id="blockEditForm">
        <div class="modal-header">
          <h5 class="modal-title">Edit Block</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editBlockId">
          <div class="mb-3">
            <label class="form-label">Label</label>
            <input type="text" id="editLabel" class="form-control">
          </div>

          <div id="editFieldsContainer"></div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save block</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- SortableJS -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
(function(){
  // Utilities
  const uid = () => Math.random().toString(36).slice(2,10);

  const canvas = document.getElementById('canvas');
  const preview = document.getElementById('preview');
  const configInput = document.getElementById('configInput');

  let blocks = []; // array of block objects

  // Initialize Sortable on canvas
  const sortable = Sortable.create(canvas, {
    animation: 150,
    onEnd: () => {
      // reorder blocks to match DOM order
      const ids = Array.from(canvas.querySelectorAll('.block-item')).map(el=>el.dataset.id);
      blocks = ids.map(id => blocks.find(b => b.id === id));
      renderCanvas();
      renderPreview();
    }
  });

  // Add block button handler
  document.querySelectorAll('.add-block').forEach(btn=>{
    btn.addEventListener('click', () => {
      const type = btn.dataset.type;
      const defaults = JSON.parse(btn.dataset.default || '{}');

      const block = {
        id: 'b_' + uid(),
        type: type,
        label: defaults.label || 'Untitled',
        placeholder: defaults.placeholder || '',
        max: defaults.max || null,
        options: defaults.options || null
      };

      blocks.push(block);
      renderCanvas();
      renderPreview();
    });
  });

  // Render canvas
  function renderCanvas(){
    canvas.innerHTML = '';
    if (blocks.length === 0) {
      canvas.innerHTML = '<p class="text-muted small">No blocks yet — add on the left.</p>';
      return;
    }
    blocks.forEach(b=>{
      const el = document.createElement('div');
      el.className = 'block-item border rounded p-2 mb-2 d-flex justify-content-between align-items-start';
      el.dataset.id = b.id;

      const left = document.createElement('div');
      left.innerHTML = `<div class="fw-semibold">${escapeHtml(b.label)}</div><div class="small text-muted">${b.type}</div>`;

      const right = document.createElement('div');
      right.innerHTML = `
        <button class="btn btn-sm btn-outline-secondary me-1 btn-edit" data-id="${b.id}"><i class="bi bi-pencil"></i></button>
        <button class="btn btn-sm btn-outline-danger btn-delete" data-id="${b.id}"><i class="bi bi-trash"></i></button>
      `;

      el.appendChild(left);
      el.appendChild(right);

      canvas.appendChild(el);
    });

    // attach handlers
    canvas.querySelectorAll('.btn-delete').forEach(btn=>{
      btn.addEventListener('click', (e)=>{
        const id = btn.dataset.id;
        blocks = blocks.filter(b => b.id !== id);
        renderCanvas();
        renderPreview();
      });
    });

    canvas.querySelectorAll('.btn-edit').forEach(btn=>{
      btn.addEventListener('click', (e)=>{
        const id = btn.dataset.id;
        openEditModal(id);
      });
    });
  }

  // Render preview
  function renderPreview(){
    preview.innerHTML = '';
    if (blocks.length === 0) {
      preview.innerHTML = '<div class="text-muted small">Preview will appear here.</div>';
      return;
    }

    blocks.forEach(b=>{
      const wrapper = document.createElement('div');
      wrapper.className = 'mb-3';

      const label = document.createElement('label');
      label.className = 'form-label fw-semibold';
      label.textContent = b.label;

      wrapper.appendChild(label);

      if (b.type === 'short_text') {
        const input = document.createElement('input');
        input.className = 'form-control';
        input.placeholder = b.placeholder || '';
        wrapper.appendChild(input);
      } else if (b.type === 'long_text') {
        const ta = document.createElement('textarea');
        ta.className = 'form-control';
        ta.rows = 3;
        ta.placeholder = b.placeholder || '';
        wrapper.appendChild(ta);
      } else if (b.type === 'rating') {
        const stars = document.createElement('div');
        stars.className = 'small text-muted';
        stars.textContent = '★'.repeat(b.max || 5) + '  (rating)';
        wrapper.appendChild(stars);
      } else if (b.type === 'yesno') {
        const yes = document.createElement('div');
        yes.innerHTML = '<div class="form-check"><input class="form-check-input" type="radio" name="'+b.id+'" id="'+b.id+'_y"><label class="form-check-label">Yes</label></div><div class="form-check"><input class="form-check-input" type="radio" name="'+b.id+'" id="'+b.id+'_n"><label class="form-check-label">No</label></div>';
        wrapper.appendChild(yes);
      } else if (b.type === 'single_choice') {
        const sel = document.createElement('select');
        sel.className = 'form-select';
        (b.options||[]).forEach(opt=>{
          const o = document.createElement('option'); o.textContent = opt; sel.appendChild(o);
        });
        wrapper.appendChild(sel);
      } else if (b.type === 'checkboxes') {
        (b.options||[]).forEach((opt, i)=>{
          const div = document.createElement('div');
          div.className = 'form-check';
          div.innerHTML = `<input class="form-check-input" type="checkbox" id="${b.id}_opt_${i}"><label class="form-check-label">${escapeHtml(opt)}</label>`;
          wrapper.appendChild(div);
        });
      } else if (b.type === 'nps') {
        const range = document.createElement('div');
        range.className = 'small text-muted';
        range.textContent = 'NPS 0 — 10';
        wrapper.appendChild(range);
      } else if (b.type === 'divider') {
        const hr = document.createElement('div');
        hr.innerHTML = '<div class="fw-semibold">'+escapeHtml(b.label)+'</div><hr>';
        wrapper.appendChild(hr);
      }

      preview.appendChild(wrapper);
    });
  }

  // Open edit modal for a block
  function openEditModal(id){
    const b = blocks.find(x => x.id === id);
    if (!b) return;
    document.getElementById('editBlockId').value = b.id;
    document.getElementById('editLabel').value = b.label || '';

    const container = document.getElementById('editFieldsContainer');
    container.innerHTML = '';

    // fields by type
    if (b.type === 'short_text' || b.type === 'long_text') {
      container.innerHTML = `
        <div class="mb-3">
          <label class="form-label">Placeholder</label>
          <input id="editPlaceholder" class="form-control" value="${escapeAttr(b.placeholder||'')}">
        </div>
      `;
    } else if (b.type === 'rating') {
      container.innerHTML = `
        <div class="mb-3">
          <label class="form-label">Max rating (stars)</label>
          <input id="editMax" class="form-control" type="number" min="1" value="${b.max || 5}">
        </div>
      `;
    } else if (b.type === 'single_choice' || b.type === 'checkboxes') {
      const opts = (b.options || []).map(opt => `<div class="input-group mb-2"><input class="form-control edit-option" value="${escapeAttr(opt)}"><button type="button" class="btn btn-outline-danger btn-remove-option">Remove</button></div>`).join('');
      container.innerHTML = `
        <div class="mb-2">
          <div id="optionsList">${opts}</div>
          <button type="button" id="addOptionBtn" class="btn btn-sm btn-outline-primary">Add option</button>
        </div>
      `;
      // handlers
      container.querySelectorAll('.btn-remove-option').forEach(btn=>{
        btn.addEventListener('click', (e)=>{
          btn.closest('.input-group').remove();
        });
      });
      container.querySelector('#addOptionBtn').addEventListener('click', ()=>{
        const optHtml = `<div class="input-group mb-2"><input class="form-control edit-option" value=""><button type="button" class="btn btn-outline-danger btn-remove-option">Remove</button></div>`;
        container.querySelector('#optionsList').insertAdjacentHTML('beforeend', optHtml);
        // attach remove
        container.querySelectorAll('.btn-remove-option').forEach(btn=>{
          btn.addEventListener('click', (e)=>{
            btn.closest('.input-group').remove();
          });
        });
      });
    } else if (b.type === 'yesno' || b.type === 'nps' || b.type === 'divider') {
      // no extra fields except label
      container.innerHTML = `<div class="text-muted small">No extra settings for this block.</div>`;
    }

    const editModal = new bootstrap.Modal(document.getElementById('editBlockModal'));
    editModal.show();
  }

  // Save block edit
  document.getElementById('blockEditForm').addEventListener('submit', function(e){
    e.preventDefault();
    const id = document.getElementById('editBlockId').value;
    const b = blocks.find(x => x.id === id);
    if (!b) return;

    b.label = document.getElementById('editLabel').value;

    if (b.type === 'short_text' || b.type === 'long_text') {
      b.placeholder = document.getElementById('editPlaceholder').value;
    } else if (b.type === 'rating') {
      b.max = parseInt(document.getElementById('editMax').value) || 5;
    } else if (b.type === 'single_choice' || b.type === 'checkboxes') {
      const opts = Array.from(document.querySelectorAll('#editFieldsContainer .edit-option')).map(i => i.value).filter(v=>v.trim()!=='');
      b.options = opts;
    }

    renderCanvas();
    renderPreview();

    // hide modal
    bootstrap.Modal.getInstance(document.getElementById('editBlockModal')).hide();
  });

  // Save survey form handler
  document.getElementById('saveSurvey').addEventListener('click', function(){
    // serialize blocks to config
    const cfg = { fields: blocks.map(b=>{
      // ensure canonical shape
      const item = {
        id: b.id,
        type: b.type,
        label: b.label || '',
      };
      if (b.placeholder) item.placeholder = b.placeholder;
      if (b.max) item.max = b.max;
      if (b.options) item.options = b.options;
      return item;
    })};

    configInput.value = JSON.stringify(cfg);
    document.getElementById('surveyForm').submit();
  });

  // Escape helpers
  function escapeHtml(s){ return String(s||'').replace(/[&<>"']/g, function(m){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]; }); }
  function escapeAttr(s){ return String(s||'').replace(/"/g,'&quot;').replace(/'/g,'&#39;'); }

  // initial empty render
  renderCanvas();
  renderPreview();

})();
</script>
@endsection
