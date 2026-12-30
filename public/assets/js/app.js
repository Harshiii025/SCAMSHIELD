
document.addEventListener("DOMContentLoaded", () => {
    const links = document.querySelectorAll("[data-page]");
    const pageTitle = document.getElementById("page-title");

    links.forEach(link => {
        link.addEventListener("click", event => {
            event.preventDefault();

            const page = link.dataset.page;
            const title = page.charAt(0).toUpperCase() + page.slice(1);

            // Update active sidebar item
            document.querySelectorAll(".nav-link").forEach(item => {
                item.classList.toggle("active", item.dataset.page === page);
            });

            // Update page heading
            pageTitle.textContent = title;

            if (page !== "overview") {
                alert(title + " module is planned. We will implement it in a later development step.");
            }
        });
    });
});
