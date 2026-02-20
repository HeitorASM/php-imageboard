// Função para enviar dados via POST JSON
async function postData(url: string, data: any): Promise<any> {
    const response = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    if (!response.ok) {
        // Tenta ler o erro como JSON, caso contrário lança texto
        try {
            const errorData = await response.json();
            throw new Error(errorData.error || 'Erro desconhecido');
        } catch {
            throw new Error(`HTTP error ${response.status}`);
        }
    }
    return response.json();
}

// Função para carregar mais threads (exemplo)
async function loadThreads(boardSlug: string, page: number = 1) {
    const response = await fetch(`api/get_threads.php?slug=${boardSlug}&page=${page}`);
    const json = await response.json();
    return json.data;
}

// Adiciona evento ao formulário de nova thread (página board.php)
const threadForm = document.getElementById('new-thread-form') as HTMLFormElement | null;
if (threadForm) {
    threadForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(threadForm);
        const data = {
            board_slug: formData.get('board_slug'),
            title: formData.get('title'),
            content: formData.get('content')
        };

        // Validação básica no front-end
        if (!data.board_slug || !data.title || !data.content) {
            alert('Preencha todos os campos!');
            return;
        }

        try {
            const result = await postData('api/create_thread.php', data);
            if (result.success) {
                window.location.href = `thread.php?id=${result.thread_id}`;
            } else {
                alert('Erro ao criar thread: ' + result.error);
            }
        } catch (err: any) {
            alert('Erro na requisição: ' + err.message);
        }
    });
}

// Adiciona evento ao formulário de novo post (página thread.php)
const postForm = document.getElementById('new-post-form') as HTMLFormElement | null;
if (postForm) {
    postForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(postForm);
        const data = {
            thread_id: formData.get('thread_id'),
            content: formData.get('content')
        };

        if (!data.thread_id || !data.content) {
            alert('Preencha todos os campos!');
            return;
        }

        try {
            const result = await postData('api/create_post.php', data);
            if (result.success) {
                window.location.reload();
            } else {
                alert('Erro ao responder: ' + result.error);
            }
        } catch (err: any) {
            alert('Erro na requisição: ' + err.message);
        }
    });
}
// se o diabo e real ele usa TS para o front-end, se ele é real ele tem um TSconfig, se ele é real ele tem um webpack, se ele é real ele tem um eslint, se ele é real ele tem um prettier, se ele é real ele tem um husky, se ele é real ele tem um lint-staged, se ele é real ele tem um commitlint, se ele é real ele tem um semantic-release, se ele é real ele tem um conventional-changelog, se ele é real ele tem um commitizen, se ele é real ele tem um cz-conventional-changelog, se o diabo e real...