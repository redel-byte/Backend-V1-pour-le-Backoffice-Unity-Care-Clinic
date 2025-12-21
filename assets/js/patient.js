// Simple JavaScript for modal handling
document.addEventListener('DOMContentLoaded', function () {
    const addBtn = document.getElementById('add_patient-btn');
    const popup = document.getElementById('popup');
    const removeBtn = document.getElementById('remove-form');
    const cancelBtn = document.getElementById('cancel-patient');
    const form = document.getElementById('add-patient-form');
    // Show modal (only if button and popup exist)
    if (addBtn && popup) {
        addBtn.addEventListener('click', () => {
            popup.classList.toggle('hidden');
            if (!popup.classList.contains("hidden"))
                addBtn.innerText = "Close Popup";
            else
                addBtn.innerText = "Add Formule";
        });
    }

    // Hide modal (only attach to existing buttons)
    [removeBtn, cancelBtn].filter(Boolean).forEach(btn => {
        btn.addEventListener('click', () => {
            if (popup) popup.classList.add('hidden');
            if (form) form.reset();
        });
    });

    // No AJAX submission: let the form submit normally if present.
    // (Removed unused fetch to avoid posting to an empty URL.)
});