function templateBuilder(existingFields = []) {
    return {
        fields: existingFields,     // load JSON into builder
        editingIndex: null,         // which field is being edited
        editData: {},

        // -------------------------
        // ADD FIELD
        // -------------------------
        addField(type) {
            const newField = {
                id: 'f_' + Math.random().toString(36).substring(2, 9),
                type,
                label: this.defaultLabel(type),
                options: type === 'multiple_choice' ? ["Option 1", "Option 2"] : [],
            };

            this.fields.push(newField);
            this.updateJSON();
        },

        defaultLabel(type) {
            switch(type) {
                case 'short_text': return "Short answer";
                case 'long_text': return "Your response";
                case 'rating': return "Rate us";
                case 'nps': return "How likely to recommend (0–10)?";
                case 'multiple_choice': return "Choose one";
                default: return "Untitled";
            }
        },

        // -------------------------
        // EDIT FIELD
        // -------------------------
        openEditModal(index) {
            this.editingIndex = index;
            this.editData = JSON.parse(JSON.stringify(this.fields[index])); // clone

            // If type has options, show option UI
            document.getElementById("editOptionsContainer").style.display =
                this.editData.type === 'multiple_choice' ? "block" : "none";

            document.getElementById("editLabel").value = this.editData.label;
            if (this.editData.options) {
                document.getElementById("editOptions").value = this.editData.options.join(",");
            }

            new bootstrap.Modal("#editFieldModal").show();
        },

        saveEdit() {
            const label = document.getElementById("editLabel").value.trim();
            const optionsInput = document.getElementById("editOptions").value.trim();

            this.fields[this.editingIndex].label = label;

            if (this.fields[this.editingIndex].type === "multiple_choice") {
                this.fields[this.editingIndex].options = optionsInput
                    .split(",")
                    .map(o => o.trim())
                    .filter(o => o.length > 0);
            }

            this.updateJSON();

            bootstrap.Modal.getInstance(document.getElementById("editFieldModal")).hide();
        },

        // -------------------------
        // DELETE FIELD
        // -------------------------
        deleteField(index) {
            if (confirm("Delete this field?")) {
                this.fields.splice(index, 1);
                this.updateJSON();
            }
        },

        // -------------------------
        // UPDATE JSON HIDDEN FIELD
        // -------------------------
        updateJSON() {
            document.getElementById("configJson").value = JSON.stringify(this.fields);
        },

        // -------------------------
        // INIT SORTABLE (DRAG & DROP)
        // -------------------------
        initSortable() {
            const self = this;
            Sortable.create(document.getElementById("fieldList"), {
                animation: 140,
                ghostClass: "sortable-ghost",
                onEnd(evt) {
                    const moved = self.fields.splice(evt.oldIndex, 1)[0];
                    self.fields.splice(evt.newIndex, 0, moved);
                    self.updateJSON();
                }
            });
        }
    };
}
