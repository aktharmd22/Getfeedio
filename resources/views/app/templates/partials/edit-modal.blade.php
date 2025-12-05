<!-- Edit Template Modal -->
<div class="modal fade" id="editTemplateModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Edit Template Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form id="editTemplateForm" method="POST" action="{{ route('templates.update', $template->id ?? 0) }}">
                    @csrf

                    {{-- Title --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Template Title</label>
                        <input type="text"
                               class="form-control"
                               name="title"
                               id="edit_template_title"
                               value="{{ $template->title ?? '' }}"
                               required>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control"
                                  name="description"
                                  id="edit_template_description"
                                  rows="3"
                                  placeholder="Short description of this template...">{{ $template->description ?? '' }}</textarea>
                    </div>

                    {{-- READ-ONLY Config Preview --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Template Fields</label>

                        <div class="border rounded p-3 bg-light small" style="max-height:200px; overflow:auto;">
                            <div id="edit_template_fields_preview" class="text-muted">
                                <!-- Filled dynamically from Alpine or JS -->
                                @if(isset($template->config))
                                    <pre class="m-0">{{ json_encode($template->config, JSON_PRETTY_PRINT) }}</pre>
                                @else
                                    <em>No fields added yet.</em>
                                @endif
                            </div>
                        </div>

                        <small class="text-muted">Fields can be modified inside the drag & drop builder.</small>
                    </div>

                    {{-- Hidden JSON storage --}}
                    <input type="hidden" name="config" id="edit_template_config">

                </form>
            </div>

            <div class="modal-footer">
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary" onclick="document.getElementById('editTemplateForm').submit();">
                    Save Changes
                </button>
            </div>
        </div>
    </div>
</div>
