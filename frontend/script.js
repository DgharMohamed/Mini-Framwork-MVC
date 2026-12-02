const API_URL = "/backend/API/api.php";

const formSection = document.getElementById("form-section");
const formArticle = document.getElementById("form-article");
const listeSections = document.getElementById("liste-sections");
const selectSection = document.getElementById("article-section");
const listeArticles = document.getElementById("liste-articles");
const toast = document.getElementById("toast");

function showToast(message, isSuccess = true) {
    toast.textContent = message;
    toast.className = "fixed top-5 right-5 px-4 py-3 rounded text-white shadow-lg " +
        (isSuccess ? "bg-green-600" : "bg-red-600");

    setTimeout(() => {
        toast.classList.add("hidden");
    }, 3000);
}

async function chargerSections() {
    const response = await fetch(API_URL + "?route=/sections");
    const sections = await response.json();

    listeSections.innerHTML = "";
    selectSection.innerHTML = '<option value="">-- Choisir une section --</option>';

    sections.forEach(section => {
        const badge = document.createElement("span");
        badge.className = "px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium";
        badge.textContent = section.nom;
        listeSections.appendChild(badge);

        const option = document.createElement("option");
        option.value = section.id;
        option.textContent = section.nom;
        selectSection.appendChild(option);
    });
}

async function chargerArticles() {
    const response = await fetch(API_URL + "?route=/articles");
    const articles = await response.json();

    listeArticles.innerHTML = "";

    if (articles.length === 0) {
        const empty = document.createElement("p");
        empty.className = "text-gray-500";
        empty.textContent = "Aucun article pour le moment.";
        listeArticles.appendChild(empty);
        return;
    }

    articles.forEach(article => {
        const card = document.createElement("article");
        card.className = "bg-white p-5 rounded-lg shadow-sm border border-gray-200 space-y-2";

        const header = document.createElement("div");
        header.className = "flex justify-between items-center";

        const titre = document.createElement("h3");
        titre.className = "text-lg font-bold text-gray-900";
        titre.textContent = article.titre;

        const badge = document.createElement("span");
        badge.className = "px-2.5 py-1 bg-gray-100 text-gray-700 rounded text-xs font-semibold";
        badge.textContent = article.section_nom;

        const contenu = document.createElement("p");
        contenu.className = "text-gray-700";
        contenu.textContent = article.contenu;

        const date = document.createElement("p");
        date.className = "text-xs text-gray-400";
        date.textContent = "Publié le " + article.created_at;

        header.appendChild(titre);
        header.appendChild(badge);
        card.appendChild(header);
        card.appendChild(contenu);
        card.appendChild(date);

        listeArticles.appendChild(card);
    });
}

formSection.addEventListener("submit", async (e) => {
    e.preventDefault();
    const nom = document.getElementById("section-nom").value;

    const response = await fetch(API_URL + "?route=/sections", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ nom })
    });

    const data = await response.json();
    showToast(data.message, data.success);

    if (data.success) {
        formSection.reset();
        await chargerSections();
    }
});

formArticle.addEventListener("submit", async (e) => {
    e.preventDefault();
    const titre = document.getElementById("article-titre").value;
    const section_id = document.getElementById("article-section").value;
    const contenu = document.getElementById("article-contenu").value;

    const response = await fetch(API_URL + "?route=/articles", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ titre, section_id, contenu })
    });

    const data = await response.json();
    showToast(data.message, data.success);

    if (data.success) {
        formArticle.reset();
        await chargerArticles();
    }
});

document.addEventListener("DOMContentLoaded", () => {
    chargerSections();
    chargerArticles();
});
