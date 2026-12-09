(function () {
    window.ftAtualizarSacola = function (quantidade) {
        var sacola = document.querySelector('.ft-sacola');
        var contador = document.querySelector('.ft-sacola-contador');
        if (!sacola || !contador) {
            return;
        }
        contador.textContent = quantidade;
        contador.dataset.quantidade = quantidade;
        sacola.setAttribute('aria-label', 'Carrinho: ' + quantidade + (quantidade === 1 ? ' item' : ' itens'));
        sacola.classList.remove('ft-sacola-pulo');
        void sacola.offsetWidth;
        sacola.classList.add('ft-sacola-pulo');
    };

    function avisar(mensagem) {
        var aviso = document.getElementById('ftAvisoCarrinho');
        aviso.querySelector('.ft-aviso-texto').textContent = mensagem;
        bootstrap.Toast.getOrCreateInstance(aviso).show();
    }

    document.querySelectorAll('.ft-form-adicionar').forEach(function (form) {
        form.addEventListener('submit', function (evento) {
            if (!window.fetch) {
                return;
            }
            evento.preventDefault();
            var botao = form.querySelector('button[type="submit"]');
            botao.disabled = true;

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'fetch' }
            })
                .then(function (resposta) { return resposta.json(); })
                .then(function (dados) {
                    window.ftAtualizarSacola(dados.quantidade);
                    avisar(dados.mensagem);
                    if (dados.ok) {
                        botao.classList.add('ft-adicionado');
                        setTimeout(function () { botao.classList.remove('ft-adicionado'); }, 1500);
                    }
                })
                .catch(function () {
                    form.submit();
                })
                .finally(function () {
                    botao.disabled = false;
                });
        });
    });

    document.querySelectorAll('[data-qtd-passo]').forEach(function (botao) {
        botao.addEventListener('click', function () {
            var campo = document.getElementById(botao.getAttribute('aria-controls'));
            if (botao.dataset.qtdPasso === '1') {
                campo.stepUp();
            } else {
                campo.stepDown();
            }
        });
    });
})();

if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
}

document.querySelectorAll('a[href*="#"]').forEach(function (link) {
    link.addEventListener('click', function (evento) {
        if (!link.hash || link.pathname !== location.pathname) {
            return;
        }
        var alvo = document.querySelector(link.hash);
        if (alvo) {
            evento.preventDefault();
            alvo.scrollIntoView({ behavior: 'smooth' });
            var menu = document.getElementById('menuSite');
            if (menu && menu.classList.contains('show')) {
                bootstrap.Collapse.getOrCreateInstance(menu).hide();
            }
        }
    });
});

document.querySelectorAll('.ft-menu a[href], .ft-rodape a[href]').forEach(function (link) {
    link.addEventListener('click', function (evento) {
        if (link.hash || link.pathname !== location.pathname || (link.search && link.search !== location.search)) {
            return;
        }
        if (link.classList.contains('dropdown-toggle') && !window.matchMedia('(hover: hover) and (min-width: 768px)').matches) {
            return;
        }
        evento.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
        var menu = document.getElementById('menuSite');
        if (menu && menu.classList.contains('show')) {
            bootstrap.Collapse.getOrCreateInstance(menu).hide();
        }
    });
});

window.addEventListener('load', function () {
    if (location.hash) {
        var alvo = document.querySelector(location.hash);
        if (alvo) {
            alvo.scrollIntoView();
        }
        history.replaceState(null, '', location.pathname + location.search);
    } else {
        window.scrollTo(0, 0);
    }
});

(function () {
    var item = document.querySelector('.ft-menu-inicio');
    if (!item) {
        return;
    }
    var botao = item.querySelector('.dropdown-toggle');
    botao.focus = function () {
        HTMLElement.prototype.focus.call(botao, { preventScroll: true });
    };
    var submenu = bootstrap.Dropdown.getOrCreateInstance(botao);
    var comMouse = window.matchMedia('(hover: hover) and (min-width: 768px)');
    var timer = null;

    item.addEventListener('mouseenter', function () {
        if (!comMouse.matches) {
            return;
        }
        clearTimeout(timer);
        if (!item.querySelector('.ft-submenu').classList.contains('show')) {
            submenu.show();
            botao.blur();
        }
    });

    item.addEventListener('mouseleave', function () {
        if (!comMouse.matches) {
            return;
        }
        timer = setTimeout(function () {
            submenu.hide();
        }, 200);
    });

    botao.addEventListener('click', function (evento) {
        if (comMouse.matches) {
            evento.stopPropagation();
            if (botao.pathname === location.pathname) {
                evento.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                window.location.href = botao.href;
            }
        }
    });
})();

(function () {
    var menu = document.querySelector('.ft-menu');
    var itens = document.querySelectorAll('.ft-submenu [data-secao]');
    var naHome = document.getElementById('destaques') !== null;
    var secoes = ['quem-sou', 'destaques', 'avaliacoes']
        .map(function (id) { return document.getElementById(id); })
        .filter(function (secao) { return secao !== null; });

    function marcar(chave) {
        itens.forEach(function (item) {
            var ativo = item.dataset.secao === chave;
            item.classList.toggle('active', ativo);
            if (ativo) {
                item.setAttribute('aria-current', 'location');
            } else {
                item.removeAttribute('aria-current');
            }
        });
    }

    function aoRolar() {
        if (menu) {
            menu.classList.toggle('ft-menu-rolando', window.scrollY > 10);
        }
        if (!naHome) {
            return;
        }
        var atual = 'inicio';
        secoes.forEach(function (secao) {
            if (secao.getBoundingClientRect().top <= 140) {
                atual = secao.id;
            }
        });
        marcar(atual);
    }

    window.addEventListener('scroll', aoRolar, { passive: true });
    aoRolar();
})();
