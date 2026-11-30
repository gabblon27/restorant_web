document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.querySelector(".menu-toggle");
    const nav = document.querySelector(".main-nav");
    if (toggle && nav) {
        toggle.addEventListener("click", function () {
            const open = nav.classList.toggle("open");
            toggle.setAttribute("aria-expanded", open ? "true" : "false");
            toggle.textContent = open ? "✕" : "☰";
        });
    }

    const search = document.getElementById("menuSearch");
    const filterButtons = document.querySelectorAll(".filter-btn");
    const menuItems = document.querySelectorAll(".menu-item");
    const noResults = document.getElementById("noMenuResults");
    let activeCategory = "all";

    function filterMenu() {
        const term = search ? search.value.toLowerCase().trim() : "";
        let visible = 0;
        menuItems.forEach(function (item) {
            const matchesCategory = activeCategory === "all" || item.dataset.category === activeCategory;
            const matchesSearch = item.dataset.name.includes(term) || item.textContent.toLowerCase().includes(term);
            const show = matchesCategory && matchesSearch;
            item.hidden = !show;
            if (show) visible++;
        });
        if (noResults) noResults.hidden = visible !== 0;
    }
    if (search) search.addEventListener("input", filterMenu);
    filterButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            filterButtons.forEach(btn => btn.classList.remove("active"));
            button.classList.add("active");
            activeCategory = button.dataset.filter;
            filterMenu();
        });
    });

    const reservationForm = document.getElementById("reservationForm");
    if (reservationForm) {
        reservationForm.addEventListener("submit", function (event) {
            const dateInput = reservationForm.querySelector('[name="reservation_date"]');
            if (dateInput.value && dateInput.value < new Date().toISOString().slice(0, 10)) {
                event.preventDefault();
                alert("Please choose today or a future date.");
            }
        });
    }
});