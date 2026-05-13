document.addEventListener("DOMContentLoaded", () => {

    // FORMULARZ
    const form = document.getElementById("contactForm");

    // MODAL
    const modalElement = document.getElementById("statusModal");

    const modalText = document.getElementById("modalText");

    const closeBtn = document.getElementById("closeModalBtn");

    // Bootstrap modal
    const modal = new bootstrap.Modal(modalElement);


    // WYSYŁANIE FORMULARZA
    form.addEventListener("submit", async (e) => {

        e.preventDefault();

        const formData = new FormData(form);

        try {

            const response = await fetch("../wyslij.php", {

                method: "POST",
                body: formData

            });

            const data = await response.text();


            // tekst w modalu
            modalText.innerHTML = data;


            // pokazanie modala
            modal.show();


            // reset formularza po sukcesie
            if (!data.includes("Błąd")) {

                form.reset();

            }

        } catch(error) {

            console.log(error);

            modalText.innerHTML =
                "❌ Wystąpił problem z wysłaniem formularza.";

            modal.show();

        }

    });


    // ZAMYKANIE MODALA
    closeBtn.onclick = function () {

        modal.hide();

    };

});