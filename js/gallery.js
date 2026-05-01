// ================================
// AUTO LOAD 81 IMAGES
// ================================

const gallery = document.getElementById("gallery");

for (let i = 1; i <= 80; i++) {
    let img = document.createElement("img");
    img.src = `images/gallery/ZOO (${i}).jpg`;
    img.alt = "Zoo Image " + i;
    img.onclick = function () {
        openModal(this);
    };
    gallery.appendChild(img);
}


// ================================
// OPEN MODAL
// ================================

function openModal(img) {
    const modal = document.getElementById("imageModal");
    const modalImg = document.getElementById("modalImg");

    modal.style.display = "block";
    modalImg.src = img.src;
}


// ================================
// CLOSE MODAL
// ================================

function closeModal() {
    document.getElementById("imageModal").style.display = "none";
}


// ================================
// CLOSE WHEN CLICK OUTSIDE IMAGE
// ================================

window.onclick = function (event) {
    const modal = document.getElementById("imageModal");
    if (event.target === modal) {
        modal.style.display = "none";
    }
};


// ================================
// CLOSE WITH ESC KEY
// ================================

document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
        closeModal();
    }
});
