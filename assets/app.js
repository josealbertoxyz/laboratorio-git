(() => {
    'use strict';

    const CLAVE = 'lab-git-progreso-v1';
    const misiones = Array.from(document.querySelectorAll('.mision'));
    const total = misiones.length;
    const contador = document.getElementById('contador');
    const barra = document.getElementById('barra');
    const relleno = document.getElementById('barra-fill');
    const completo = document.getElementById('completo');

    let hechas = [];
    try {
        const guardado = JSON.parse(localStorage.getItem(CLAVE) || '[]');
        if (Array.isArray(guardado)) {
            hechas = guardado.filter((id) => typeof id === 'string' && misiones.some((m) => m.dataset.id === id));
        }
    } catch (e) {
        hechas = [];
    }

    const guardar = () => {
        try {
            localStorage.setItem(CLAVE, JSON.stringify(hechas));
        } catch (e) {
            /* navegación privada: el progreso vive solo en esta sesión */
        }
    };

    const pintar = () => {
        let n = 0;
        misiones.forEach((m) => {
            const on = hechas.includes(m.dataset.id);
            if (on) n++;
            m.classList.toggle('hecha', on);
            const btn = m.querySelector('.check');
            if (btn) {
                btn.setAttribute('aria-pressed', on ? 'true' : 'false');
                btn.textContent = on ? '✓ Hecha' : 'Marcar como hecha';
            }
        });
        if (contador) contador.textContent = n + ' de ' + total;
        if (relleno) relleno.style.width = (total ? (n / total) * 100 : 0) + '%';
        if (barra) barra.setAttribute('aria-valuenow', String(n));
        if (completo) completo.hidden = !(total > 0 && n === total);
    };

    misiones.forEach((m) => {
        const btn = m.querySelector('.check');
        if (!btn) return;
        btn.addEventListener('click', () => {
            const id = m.dataset.id;
            if (hechas.includes(id)) hechas = hechas.filter((x) => x !== id);
            else hechas.push(id);
            guardar();
            pintar();
        });
    });

    pintar();

    const copiarTexto = async (texto) => {
        if (navigator.clipboard && window.isSecureContext) {
            try {
                await navigator.clipboard.writeText(texto);
                return true;
            } catch (e) {
                /* probar el método clásico */
            }
        }
        try {
            const area = document.createElement('textarea');
            area.value = texto;
            area.setAttribute('readonly', '');
            area.style.position = 'fixed';
            area.style.opacity = '0';
            document.body.appendChild(area);
            area.select();
            const ok = document.execCommand('copy');
            area.remove();
            return ok;
        } catch (e) {
            return false;
        }
    };

    document.querySelectorAll('.copiar').forEach((btn) => {
        let timer = null;
        btn.addEventListener('click', async () => {
            const ok = await copiarTexto(btn.dataset.copy || '');
            if (!btn.dataset.label) btn.dataset.label = btn.textContent;
            btn.textContent = ok ? '¡Copiado!' : 'Selecciónalo';
            btn.classList.toggle('copiado', ok);
            clearTimeout(timer);
            timer = setTimeout(() => {
                btn.textContent = btn.dataset.label;
                btn.classList.remove('copiado');
            }, 1600);
        });
    });
})();
