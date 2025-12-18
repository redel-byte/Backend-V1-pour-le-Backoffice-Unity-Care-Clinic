const popup = document.getElementById("popup");
const addDoctorBtn = document.getElementById("add_doctor-btn");



function showPopup() {
    popup.classList.remove("hidden");
    addDoctorBtn.textContent = "Hide The Formule"
}
function hiddenPopup() {
    popup.classList.add("hidden");
    addDoctorBtn.textContent = "Add Doctor"
}

addDoctorBtn.addEventListener("click", () => {
    if (!popup.classList.contains("hidden"))
        hiddenPopup()
    else showPopup()
})