document.addEventListener("DOMContentLoaded", () => {
    // Mobile navigation toggle.
    const nav = document.querySelector(".header-nav");
    const menuButton = document.querySelector(".menu");
    const menuIcon = document.querySelector(".menu-icon");

    const syncNav = () => {
        if (!nav) return;
        const desktop = window.innerWidth >= 768;
        nav.classList.toggle("is-open", desktop);
        if (menuButton) menuButton.setAttribute("aria-expanded", desktop ? "true" : "false");
        if (menuIcon) menuIcon.src = menuIcon.dataset.menuSrc || menuIcon.src;
    };

    if (nav && menuButton) {
        menuButton.addEventListener("click", () => {
            const isOpen = nav.classList.toggle("is-open");
            menuButton.setAttribute("aria-expanded", isOpen ? "true" : "false");
            if (menuIcon) {
                const openSrc = menuIcon.dataset.menuSrc;
                const closeSrc = menuIcon.dataset.closeSrc;
                menuIcon.src = isOpen && closeSrc ? closeSrc : (openSrc || menuIcon.src);
            }
        });
        window.addEventListener("resize", syncNav);
        syncNav();
    }

    // Hero carousel controls.
    const heroImage = document.querySelector("[data-hero-image]");
    const prevButton = document.querySelector("[data-hero-prev]");
    const nextButton = document.querySelector("[data-hero-next]");
    if (heroImage) {
        const slides = (heroImage.dataset.slides || "").split(",").filter(Boolean);
        let index = 0;
        const show = (nextIndex) => {
            if (!slides.length) return;
            index = (nextIndex + slides.length) % slides.length;
            heroImage.src = slides[index];
        };
        prevButton?.addEventListener("click", () => show(index - 1));
        nextButton?.addEventListener("click", () => show(index + 1));
    }

    // Booking form room filter.
    const hotelSelect = document.getElementById("bookingHotel");
    const roomSelect = document.getElementById("bookingRoom");
    const filterRooms = () => {
        if (!hotelSelect || !roomSelect) return;
        const hotelId = hotelSelect.value;
        Array.from(roomSelect.options).forEach((option) => {
            if (!option.value) return;
            const match = option.dataset.hotel === hotelId;
            option.hidden = !match;
            if (!match && option.selected) roomSelect.value = "";
        });
    };
    if (hotelSelect && roomSelect) {
        hotelSelect.addEventListener("change", filterRooms);
        filterRooms();
    }

    // Room selection shortcut.
    document.querySelectorAll("[data-select-room]").forEach((button) => {
        button.addEventListener("click", () => {
            if (roomSelect) roomSelect.value = button.dataset.selectRoom;
            document.getElementById("booking")?.scrollIntoView({ behavior: "smooth", block: "start" });
        });
    });

    // Date input guard.
    document.querySelectorAll("form").forEach((form) => {
        const arrival = form.querySelector('input[name="arrival_date"]');
        const departure = form.querySelector('input[name="departure_date"]');
        if (!arrival || !departure) return;
        arrival.addEventListener("change", () => {
            if (!arrival.value) return;
            const nextDay = new Date(arrival.value + "T00:00:00");
            nextDay.setDate(nextDay.getDate() + 1);
            const min = nextDay.toISOString().slice(0, 10);
            departure.min = min;
            if (departure.value && departure.value <= arrival.value) departure.value = min;
        });
    });

    // Auto-dismiss flash messages.
    window.setTimeout(() => {
        document.querySelectorAll("[data-auto-dismiss]").forEach((el) => el.classList.add("is-hidden"));
    }, 6000);
});
