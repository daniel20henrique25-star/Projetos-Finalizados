const btnContato = document.getElementById('btncontato');
const btnServicos = document.getElementById('btnservicos');
const btnFormPhp = document.getElementById('btnformphp');
const btnEdit = document.getElementById('btnedit');
const btnPessoa = document.getElementById('btnpessoa');
const btnOng = document.getElementById('btnong');
const btnVoltar = document.getElementById('btnvoltar');
const btnLogin = document.getElementById('btnlogin');
const btnLogout = document.getElementById('btnlogout');

btnContato.addEventListener('click', () => {
    window.location.href = '../html/contato.php';
});

btnServicos.addEventListener('click', () => {
    window.location.href = '../html/servico.php';
});

btnFormPhp.addEventListener('click', () => {
    window.location.href = '../html/form.php';
});

if (btnEdit) {
    btnEdit.addEventListener('click', () => {
      window.location.href = '../php/view.php';
    });
}

if (btnLogout) {
    btnLogout.addEventListener('click', () => {
      window.location.href = '../php/logout.php';
    });
}

btnPessoa.addEventListener('click', () => {
    window.location.href = '../php/form_v.php';
}); 

btnOng.addEventListener('click', () => {
    window.location.href = '../html/form_ong.php';
});

btnVoltar.addEventListener('click', () => {
    window.location.href = '../html/form.php';
})

btnLogin.addEventListener('click', () => {
    window.location.href = '../html/login.php';
})

// CARROSSEL

let cont = 1;

document.getElementById("radio-1").checked = true;

setInterval(() => {
  cont++;
  if (cont > 4) cont = 1;
  document.getElementById("radio-" + cont).checked = true;
}, 5000);
