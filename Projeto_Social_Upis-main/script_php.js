const btnContatoPhp = document.getElementById('btncontatophp');
const btnServicosPhp = document.getElementById('btnservicosphp');
const btnFormPhp = document.getElementById('btnformphp');
const btnEditPhp = document.getElementById('btneditphp');
const btnVoltarPhp = document.getElementById('btnvoltarphp');
const btnLogout = document.getElementById('btnlogout');

btnContatoPhp.addEventListener('click', () => {
    window.location.href = '../html/contato.php';
});

btnServicosPhp.addEventListener('click', () => {
    window.location.href = '../html/servico.php';
});

btnFormPhp.addEventListener('click', () => {
    window.location.href = '../html/form.php';
});

btnVoltarPhp.addEventListener('click', () => {
    window.location.href = '../html/form.php';
});

if (btnLogout) {
    btnLogout.addEventListener('click', () => {
      window.location.href = '../php/logout.php';
    });
}
if (btnEditPhp) {
    btnEdit.addEventListener('click', () => {
      window.location.href = '../php/view.php';
    });
}