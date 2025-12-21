document.addEventListener('DOMContentLoaded', () => {
    const popup = document.getElementById("popup");
    const addDoctorBtn = document.getElementById("add_doctor-btn");

    if (!addDoctorBtn) return; // nothing to attach

    function showPopup() {
        if (popup) popup.classList.remove("hidden");
        addDoctorBtn.textContent = "Hide The Formule";
    }

    function hiddenPopup() {
        if (popup) popup.classList.add("hidden");
        addDoctorBtn.textContent = "Add Doctor";
    }

    addDoctorBtn.addEventListener("click", () => {
        if (popup && !popup.classList.contains("hidden")) hiddenPopup();
        else showPopup();
    });
});