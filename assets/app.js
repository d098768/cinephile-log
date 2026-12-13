document.addEventListener("DOMContentLoaded", () => {
    const themeToggleBtn = document.getElementById("themeToggle");
    const savedTheme = localStorage.getItem("cinephile_theme") || "light";

    if (savedTheme === "dark") {
        document.body.classList.add("dark-theme");
        if (themeToggleBtn) themeToggleBtn.textContent = "☀️ Aydınlık Mod";
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener("click", () => {
            document.body.classList.toggle("dark-theme");
            const isDark = document.body.classList.contains("dark-theme");
            localStorage.setItem("cinephile_theme", isDark ? "dark" : "light");
            themeToggleBtn.textContent = isDark ? "☀️ Aydınlık Mod" : "🌙 Karanlık Mod";
        });
    }

    const statusFilter = document.getElementById("statusFilter");
    const searchInput = document.getElementById("searchInput");
    const movieCards = document.querySelectorAll(".movie-card");
    const noFilterResultMsg = document.getElementById("noFilterResult");

    if (statusFilter && movieCards.length > 0) {
        const savedFilter = localStorage.getItem("cinephile_status_filter") || "Tümü";
        statusFilter.value = savedFilter;

        function filtrele() {
            const secilenDurum = statusFilter.value;
            const arananMetin = searchInput ? searchInput.value.toLowerCase().trim() : "";
            let gorunenSayisi = 0;

            localStorage.setItem("cinephile_status_filter", secilenDurum);

            movieCards.forEach(card => {
                const kartDurum = card.getAttribute("data-durum");
                const kartBaslik = card.getAttribute("data-baslik").toLowerCase();
                const kartTur = card.getAttribute("data-tur").toLowerCase();

                const durumUygun = (secilenDurum === "Tümü" || kartDurum === secilenDurum);
                const aramaUygun = (kartBaslik.includes(arananMetin) || kartTur.includes(arananMetin));

                if (durumUygun && aramaUygun) {
                    card.style.display = "flex";
                    gorunenSayisi++;
                } else {
                    card.style.display = "none";
                }
            });

            if (noFilterResultMsg) {
                noFilterResultMsg.style.display = (gorunenSayisi === 0) ? "block" : "none";
            }
        }

        filtrele();

        statusFilter.addEventListener("change", filtrele);
        if (searchInput) {
            searchInput.addEventListener("input", filtrele);
        }
    }
});