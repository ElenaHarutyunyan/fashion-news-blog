function del() {
    return confirm("Ջնջե՞լ այս նյութը");
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        let reader = new FileReader();

        reader.onload = function (e) {
            let img = document.getElementById("preview");
            img.src = e.target.result;
            img.style.display = "block";
        };

        reader.readAsDataURL(input.files[0]);
    }
}
