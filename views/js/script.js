document.addEventListener('DOMContentLoaded', () => {
    
    // Función auxiliar para abrir/cerrar modales
    const toggleModal = (id, show) => {
        const modal = document.getElementById(id);
        if(modal) {
            if(show) {
                modal.style.display = 'flex';
                setTimeout(() => modal.classList.add('active'), 10);
            } else {
                modal.classList.remove('active');
                setTimeout(() => modal.style.display = 'none', 300);
            }
        }
    };

    // 1. MODAL USUARIO (Crear)
    const btnUser = document.getElementById('btn-registrar-usuario-modulo');
    const modUser = document.getElementById('modal-usuario');
    if(btnUser && modUser) {
        btnUser.onclick = () => toggleModal('modal-usuario', true);
        document.getElementById('btn-cerrar-modal').onclick = () => toggleModal('modal-usuario', false);
        document.getElementById('btn-cancelar-modal').onclick = () => toggleModal('modal-usuario', false);
        modUser.onclick = (e) => { if(e.target === modUser) toggleModal('modal-usuario', false); };
    }

    // 2. MODAL CLIENTE (Crear)
    const btnCli = document.getElementById('btn-registrar-cliente');
    const modCli = document.getElementById('modal-cliente');
    if(btnCli && modCli) {
        btnCli.onclick = () => toggleModal('modal-cliente', true);
        document.getElementById('btn-cerrar-modal-cli').onclick = () => toggleModal('modal-cliente', false);
        document.getElementById('btn-cancelar-modal-cli').onclick = () => toggleModal('modal-cliente', false);
        modCli.onclick = (e) => { if(e.target === modCli) toggleModal('modal-cliente', false); };
    }

    // 3. MODAL VER/EDITAR CLIENTE (Delegación de eventos)
    document.addEventListener('click', (e) => {
        if(e.target.classList.contains('btn-ver-cliente')) {
            e.preventDefault();
            const t = e.target;
            document.getElementById('edit-cli-id').value = t.dataset.id;
            document.getElementById('edit-cli-nombre').value = t.dataset.nombre;
            document.getElementById('edit-cli-dni').value = t.dataset.dni;
            document.getElementById('edit-cli-telefono').value = t.dataset.telefono;
            document.getElementById('edit-cli-correo').value = t.dataset.correo;
            document.getElementById('edit-cli-direccion').value = t.dataset.direccion;
            document.getElementById('edit-cli-creacion').value = t.dataset.creacion || 'N/A';
            document.getElementById('edit-cli-modificacion').value = t.dataset.modificacion || 'Sin cambios';
            toggleModal('modal-ver-cliente', true);
        }
    });

    // Cerrar modal ver cliente
    const closeVerCli = () => toggleModal('modal-ver-cliente', false);
    document.getElementById('btn-cerrar-modal-ver')?.addEventListener('click', closeVerCli);
    document.getElementById('btn-cancelar-modal-ver')?.addEventListener('click', closeVerCli);
    document.getElementById('modal-ver-cliente')?.addEventListener('click', (e) => { if(e.target.id === 'modal-ver-cliente') closeVerCli(); });

    // 4. MODAL PROYECTO (Crear)
    const btnProy = document.getElementById('btn-registrar-proyecto');
    const modProy = document.getElementById('modal-proyecto');
    if(btnProy && modProy) {
        btnProy.onclick = () => toggleModal('modal-proyecto', true);
        document.getElementById('btn-cerrar-modal-proy-reg').onclick = () => toggleModal('modal-proyecto', false);
        document.getElementById('btn-cancelar-modal-proy-reg').onclick = () => toggleModal('modal-proyecto', false);
        modProy.onclick = (e) => { if(e.target === modProy) toggleModal('modal-proyecto', false); };
    }

    // 5. MODAL VER/EDITAR PROYECTO
    document.addEventListener('click', (e) => {
        if(e.target.classList.contains('btn-ver-proyecto')) {
            e.preventDefault();
            const t = e.target;
            document.getElementById('edit-proy-id').value = t.dataset.id;
            document.getElementById('edit-proy-nombre').value = t.dataset.nombre;
            document.getElementById('edit-proy-descripcion').value = t.dataset.descripcion;
            document.getElementById('edit-proy-fecha-inicio').value = t.dataset.fechaInicio;
            document.getElementById('edit-proy-fecha-fin').value = t.dataset.fechaFinEstimada;
            document.getElementById('edit-proy-estado').value = t.dataset.estado;
            
            // Seleccionar cliente por texto
            const selCli = document.getElementById('edit-proy-cliente');
            if(selCli && t.dataset.cliente) {
                for(let i=0; i<selCli.options.length; i++) {
                    if(selCli.options[i].text === t.dataset.cliente) selCli.selectedIndex = i;
                }
            }
            
            // Seleccionar personal por ID
            const selPer = document.getElementById('edit-proy-personal');
            if(selPer && t.dataset.idUsuario) selPer.value = t.dataset.idUsuario;

            toggleModal('modal-ver-proyecto', true);
        }
    });

    const closeVerProy = () => toggleModal('modal-ver-proyecto', false);
    document.getElementById('btn-cerrar-modal-proy-ver')?.addEventListener('click', closeVerProy);
    document.getElementById('btn-cancelar-modal-proy-edit')?.addEventListener('click', closeVerProy);
    document.getElementById('modal-ver-proyecto')?.addEventListener('click', (e) => { if(e.target.id === 'modal-ver-proyecto') closeVerProy(); });

    // 6. MODAL VER/EDITAR USUARIO
    document.addEventListener('click', (e) => {
        if(e.target.classList.contains('btn-ver-usuario')) {
            e.preventDefault();
            const t = e.target;
            document.getElementById('edit-user-id').value = t.dataset.id;
            document.getElementById('edit-user-nombre').value = t.dataset.nombre;
            document.getElementById('edit-user-apellidos').value = t.dataset.apellidos;
            document.getElementById('edit-user-correo').value = t.dataset.correo;
            document.getElementById('edit-user-rol').value = t.dataset.rol;
            toggleModal('modal-ver-usuario', true);
        }
    });

    const closeVerUser = () => toggleModal('modal-ver-usuario', false);
    document.getElementById('btn-cerrar-modal-user-ver')?.addEventListener('click', closeVerUser);
    document.getElementById('btn-cancelar-modal-user-edit')?.addEventListener('click', closeVerUser);
    document.getElementById('modal-ver-usuario')?.addEventListener('click', (e) => { if(e.target.id === 'modal-ver-usuario') closeVerUser(); });

    // 7. MODAL ELIMINAR
    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('.btn-eliminar-trigger');
        if(trigger) {
            e.preventDefault();
            document.getElementById('btn-aceptar-eliminar').href = trigger.dataset.url;
            const tipo = trigger.dataset.tipo;
            const textos = {
                'cliente': 'El cliente y su historial serán borrados permanentemente.',
                'proyecto': 'El proyecto tecnológico será borrado permanentemente.',
                'usuario': 'El usuario perderá acceso al sistema permanentemente.'
            };
            document.getElementById('confirm-delete-text').textContent = textos[tipo] || 'Esta acción no se puede deshacer.';
            toggleModal('modal-confirmar-eliminar', true);
        }
    });

    const closeDel = () => toggleModal('modal-confirmar-eliminar', false);
    document.getElementById('btn-cancelar-eliminar')?.addEventListener('click', closeDel);
    document.getElementById('modal-confirmar-eliminar')?.addEventListener('click', (e) => { if(e.target.id === 'modal-confirmar-eliminar') closeDel(); });
});