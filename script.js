function buscarEmprestimos() {
    let input = document.getElementById("busca");
    if(input) {
        let filter = input.value.toUpperCase();
        let table = document.getElementById("tabelaEmprestimos");
        if(table) {
            let tr = table.getElementsByTagName("tr");
            for (let i = 1; i < tr.length; i++) {
                let tdUsuario = tr[i].getElementsByTagName("td")[1];
                let tdEquip = tr[i].getElementsByTagName("td")[0];
                if (tdUsuario || tdEquip) {
                    let txtValue = (tdUsuario.textContent || tdUsuario.innerText) + 
                                   (tdEquip.textContent || tdEquip.innerText);
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    }
}

function mascaraTelefone(input) {
    let value = input.value.replace(/\D/g, '');
    if (value.length <= 10) {
        value = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
    } else {
        value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
    }
    input.value = value;
}

document.addEventListener('DOMContentLoaded', function() {
    const telefoneInputs = document.querySelectorAll('input[type="tel"]');
    telefoneInputs.forEach(input => {
        input.addEventListener('input', function() {
            mascaraTelefone(this);
        });
    });
});