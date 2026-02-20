"use strict";
var __awaiter = (this && this.__awaiter) || function (thisArg, _arguments, P, generator) {
    function adopt(value) { return value instanceof P ? value : new P(function (resolve) { resolve(value); }); }
    return new (P || (P = Promise))(function (resolve, reject) {
        function fulfilled(value) { try { step(generator.next(value)); } catch (e) { reject(e); } }
        function rejected(value) { try { step(generator["throw"](value)); } catch (e) { reject(e); } }
        function step(result) { result.done ? resolve(result.value) : adopt(result.value).then(fulfilled, rejected); }
        step((generator = generator.apply(thisArg, _arguments || [])).next());
    });
};
// Função para enviar dados via POST JSON
function postData(url, data) {
    return __awaiter(this, void 0, void 0, function* () {
        const response = yield fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        if (!response.ok) {
            // Tenta ler o erro como JSON, caso contrário lança texto
            try {
                const errorData = yield response.json();
                throw new Error(errorData.error || 'Erro desconhecido');
            }
            catch (_a) {
                throw new Error(`HTTP error ${response.status}`);
            }
        }
        return response.json();
    });
}
// Função para carregar mais threads (exemplo)
function loadThreads(boardSlug_1) {
    return __awaiter(this, arguments, void 0, function* (boardSlug, page = 1) {
        const response = yield fetch(`api/get_threads.php?slug=${boardSlug}&page=${page}`);
        const json = yield response.json();
        return json.data;
    });
}
// Adiciona evento ao formulário de nova thread (página board.php)
const threadForm = document.getElementById('new-thread-form');
if (threadForm) {
    threadForm.addEventListener('submit', (e) => __awaiter(void 0, void 0, void 0, function* () {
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
            const result = yield postData('api/create_thread.php', data);
            if (result.success) {
                window.location.href = `thread.php?id=${result.thread_id}`;
            }
            else {
                alert('Erro ao criar thread: ' + result.error);
            }
        }
        catch (err) {
            alert('Erro na requisição: ' + err.message);
        }
    }));
}
// Adiciona evento ao formulário de novo post (página thread.php)
const postForm = document.getElementById('new-post-form');
if (postForm) {
    postForm.addEventListener('submit', (e) => __awaiter(void 0, void 0, void 0, function* () {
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
            const result = yield postData('api/create_post.php', data);
            if (result.success) {
                window.location.reload();
            }
            else {
                alert('Erro ao responder: ' + result.error);
            }
        }
        catch (err) {
            alert('Erro na requisição: ' + err.message);
        }
    }));
}
