const form = document.querySelector('#article-form');
const titleInput = document.querySelector('#titre');
const contentInput = document.querySelector('#contenu');
const submitButton = document.querySelector('#submit-button');
const buttonLabel = submitButton.querySelector('.button-label');
const articleList = document.querySelector('#article-list');
const articleCount = document.querySelector('#article-count');
const toastContainer = document.querySelector('#toast-container');

const listUrl = '../Controller/ArticleController.php?action=list';
const createUrl = '../Controller/ArticleController.php?action=create';

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
    toast.textContent = message;
    toastContainer.append(toast);

    window.setTimeout(() => {
        toast.classList.add('toast-hiding');
        toast.addEventListener('transitionend', () => toast.remove(), { once: true });
        window.setTimeout(() => toast.remove(), 300);
    }, 3500);
}

async function requestJson(url, options = {}) {
    let response;

    try {
        response = await fetch(url, options);
    } catch {
        throw new Error('Impossible de joindre le serveur. Vérifiez votre connexion.');
    }

    let result;
    try {
        result = await response.json();
    } catch {
        throw new Error('Le serveur a retourné une réponse invalide.');
    }

    if (!response.ok || result.success !== true) {
        throw new Error(result.message || 'La requête a échoué.');
    }

    return result;
}

function renderArticles(articles) {
    articleList.replaceChildren();
    articleCount.textContent = String(articles.length);

    if (articles.length === 0) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = 3;
        cell.className = 'table-message';
        cell.textContent = 'Aucun article pour le moment. Ajoutez votre premier article ci-dessus.';
        row.append(cell);
        articleList.append(row);
        return;
    }

    for (const article of articles) {
        const row = document.createElement('tr');
        const idCell = document.createElement('td');
        const titleCell = document.createElement('td');
        const contentCell = document.createElement('td');

        idCell.textContent = String(article.id);
        idCell.className = 'id-cell';
        titleCell.textContent = article.titre;
        contentCell.textContent = article.contenu;

        row.append(idCell, titleCell, contentCell);
        articleList.append(row);
    }
}

async function loadArticles() {
    articleList.innerHTML = '<tr><td colspan="3" class="table-message">Chargement des articles…</td></tr>';

    try {
        const result = await requestJson(listUrl);
        if (!Array.isArray(result.data)) {
            throw new Error('Le serveur a retourné une liste invalide.');
        }
        renderArticles(result.data);
    } catch (error) {
        articleCount.textContent = '—';
        articleList.innerHTML = '<tr><td colspan="3" class="table-message">Les articles ne peuvent pas être chargés.</td></tr>';
        showToast(error.message, 'error');
    }
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const titre = titleInput.value.trim();
    const contenu = contentInput.value.trim();

    if (titre === '' || contenu === '') {
        showToast('Veuillez saisir le titre et le contenu de l\'article.', 'warning');
        if (titre === '') {
            titleInput.focus();
        } else {
            contentInput.focus();
        }
        return;
    }

    submitButton.disabled = true;
    submitButton.classList.add('is-loading');
    buttonLabel.textContent = 'Ajout en cours…';

    try {
        const result = await requestJson(createUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ titre, contenu }),
        });

        form.reset();
        showToast(result.message || 'Article ajouté avec succès', 'success');
        await loadArticles();
        titleInput.focus();
    } catch (error) {
        showToast(error.message, 'error');
    } finally {
        submitButton.disabled = false;
        submitButton.classList.remove('is-loading');
        buttonLabel.textContent = 'Ajouter';
    }
});

loadArticles();
