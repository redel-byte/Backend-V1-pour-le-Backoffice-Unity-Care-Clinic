// Simple JavaScript for modal handling
document.addEventListener('DOMContentLoaded', function () {
    const addBtn = document.getElementById('add_patient-btn');
    const popup = document.getElementById('popup');
    const removeBtn = document.getElementById('remove-form');
    const cancelBtn = document.getElementById('cancel-patient');
    const form = document.getElementById('add-patient-form');

    // Show modal
    addBtn.addEventListener('click', () => {
        popup.classList.toggle('hidden')
        if (!popup.classList.contains("hidden"))
            addBtn.innerText = "Close Popup"
        else
            addBtn.innerText = "Add Formule"
    }

    );

    // Hide modal
    [removeBtn, cancelBtn].forEach(btn => {
        btn.addEventListener('click', () => {
            popup.classList.add('hidden');
            form.reset();
        });
    });

    // Handle form submission with AJAX
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = {
            firstName: document.getElementById('first_name').value.trim(),
            lastName: document.getElementById('last_name').value.trim(),
            gender: document.getElementById('gender').value.trim(),
            phone: document.getElementById('phone').value.trim(),
            email: document.getElementById('email').value.trim(),
            dateOfBirth: document.getElementById('date_of_birth').value.trim()
        };

        fetch('', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    popup.classList.add('hidden');
                    form.reset();
                    location.reload(); // Reload to show new patient
                } else {
                    console.log('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    });
});