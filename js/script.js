const senha  = document.getElementById('pass');
const confirma = document.getElementById('passConf');
const msgErro = document.getElementById('msgErro');
const btn = document.querySelector('#btnCadastrar');

btn.disabled = true;
    
    senha.addEventListener("input", validarSenha);
    confirma.addEventListener("input", validarSenha);

    function validarSenha() {
        if(confirma.value.length === 0){
            msgErro.textContent = "";
            btn.disabled = true;
            return false;
        }
        
        if(senha.value !== confirma.value)
        {
            msgErro.textContent = "Senhas não conferem!";
            msgErro.style.color = "red";
            return false;
        }
            msgErro.textContent = "Senhas conferem!";
            msgErro.style.color = "green";
            btn.disabled = false;
            return true;
    };

    window.addEventListener("pageshow", function(event){
        if(event.persisted || (window.performance && window.performance.getEntriesByType("navigation")[0].type === "back_forward" ))
        {
            window.location.reload(true);
        }
    }); 
    