function formataCPF(cpf) {
    var valorCpf = cpf.value;

    if (isNaN(valorCpf[valorCpf.length-1]) || valorCpf[valorCpf.length-1] == " ") {
       cpf.value = valorCpf.substring(0, valorCpf.length-1);
       return;
    }
    if (valorCpf[3] && valorCpf[3] != ".") {
       cpf.value = valorCpf.substring(0, 3) + "." + valorCpf.substring(3, valorCpf.length-1);
       return;
    }
    
    cpf.setAttribute("maxlength", "14");
    if (valorCpf.length == 3 || valorCpf.length == 7) {
        cpf.value += ".";
    }  
    if (valorCpf.length == 11) {
        cpf.value += "-";
    }
}

function formataCEP(cep) {
    var valorCep = cep.value;

    if (isNaN(valorCep[valorCep.length-1]) || valorCep[valorCep.length-1] == " ") {
       cep.value = valorCep.substring(0, valorCep.length-1);
       return;
    }

    if (valorCep[5] && valorCep[5] != "-") {
       cep.value = valorCep.substring(0, 5) + "-" + valorCep.substring(5, valorCep[valorCep.length]);
       return;
    }

    cep.setAttribute("maxlength", "9");
    if (valorCep.length == 5) {
        cep.value += "-";
    }  
}

function formataTelefone(telefone) {
    var valorTelefone = telefone.value;

    if ((isNaN(valorTelefone[valorTelefone.length-1]) || valorTelefone[valorTelefone.length-1] == " ") && (valorTelefone[valorTelefone.length -1] != "+" && valorTelefone.length != 0)) {
       telefone.value = valorTelefone.substring(0, valorTelefone.length-1);
       return;
    }
    
    if (valorTelefone[0] != "+") {
       telefone.value = "+" + valorTelefone.substring(1, valorTelefone.length-1);
    }
    if (valorTelefone[3] && valorTelefone[3] != " ") {
       telefone.value = valorTelefone.substring(0, 3) + " (" + valorTelefone.substring(5, valorTelefone.length-1);
       return;
    }
    if (valorTelefone[4] && valorTelefone[4] != "(") {
       telefone.value = valorTelefone.substring(0, 4) + "(" + valorTelefone.substring(6, valorTelefone.length-1);
       return;
    }
    if (valorTelefone[7] && valorTelefone[7] != ")") {
       telefone.value = valorTelefone.substring(0, 7) + ") " + valorTelefone.substring(8, valorTelefone.length-1);
       return;
    }
    if (valorTelefone[8] && valorTelefone[8] != " ") {
       telefone.value = valorTelefone.substring(0, 8) + " " + valorTelefone.substring(9, valorTelefone.length-1);
       return;
    }
    if (valorTelefone[14] && valorTelefone[14] != "-") {
       telefone.value = valorTelefone.substring(0, 14) + "-" + valorTelefone.substring(15, valorTelefone.length-1);
       return;
    }

    telefone.setAttribute("maxlength", "19");
    if (valorTelefone.length <= 0) {
        telefone.value += "+";
    }  
    if (valorTelefone.length == 3) {
        telefone.value += " (";
    }
    if (valorTelefone.length == 4) {
        telefone.value += "(";
    }
    if (valorTelefone.length == 7) {
        telefone.value += ") ";
    }
    if (valorTelefone.length == 8) {
        telefone.value += " ";
    }
    if (valorTelefone.length == 14) {
        telefone.value += "-";
    }
}

function limparCampos(form) {
    form.querySelectorAll('input').forEach(function(input) {
        if ($(input).attr('type') == 'text' || $(input).attr('type') == 'date' || $(input).attr('type') == 'password' || $(input).attr('type') == 'email' || $(input).attr('type') == 'tel') {
            input.value = "";
        } else if ($(input).attr('type') == 'select') {
            input.prop('selectedIndex', 0);
        }
    })
}

if (document.querySelector("#btnAtualizaCarrinho")) {
    document.querySelector("#btnAtualizaCarrinho").addEventListener('click', function() {
        var todosProd = document.querySelectorAll(".cart-table .item_cart");
        var todasQuant = document.querySelectorAll('.cart-table .item_cart .js-number');

        var todasQuantValores = [];
        var todosProdValores = [];

        todosProd.forEach(prod => {
            todosProdValores.push(prod.id.split('_')[1]);
        });

        todasQuant.forEach(quant => {
            todasQuantValores.push(quant.value);
        });

        // enviar para atualizar_carrinho.php
        $.post('php/atualizar_carrinho.php', {novasQuant: todasQuantValores, idProd: todosProdValores});
        history.go(0);
    });
}

if (document.querySelector('.qty.input-text.js-number')) {
    var quantAntiga;
    var idProd;

    document.querySelectorAll('.qty.input-text.js-number').forEach(input => input.addEventListener('focus', function() {
        quantAntiga = this.value;
        idProd = input.id.split('_')[1];
    }));

    document.querySelectorAll('.qty.input-text.js-number').forEach(input => input.addEventListener('blur', function() {
        $.post('php/verificar_quant_carrinho.php', {idProd: idProd, novaQuant: input.value},
        function(quantValida) {
            if (!quantValida) {
                input.value = quantAntiga;
            }

            quantAntiga = 0;
            idProd = 0;
        });
    }));
}

if (document.querySelector('.btn-add-cart.available')) {
    document.querySelector('.btn-add-cart.available').addEventListener('click', function() {
        $.post('php/verificar_login.php', {}, function(statusLogado) {
            if (!statusLogado) {
                window.location.assign('login_cadastro.php');
                return;
            }
            
            const parametros = new URLSearchParams(window.location.search);
            idProd = parametros.get('produto');
    
            var quantProd = document.querySelector('.qty.input-text.js-number').value;
            
            let quantDisponivel = false;
            $.post('php/adicionar_carrinho.php', {idProd: idProd, quantProd: quantProd}, function(response) {
                quantDisponivel = response;
            })
            .done(function() {
                if (!quantDisponivel) {
                    alert('Este produto não está disponível na quantidade desejada')
                } else {
                    window.location.assign('carrinho.php');
                }
            })
        });

    });
}


if (document.querySelector('#mostrarMais')) {
    var mostrarMais = true;
    const parametros = new URLSearchParams(window.location.search);
    pesquisa = parametros.get('pesquisa');
    categoria = parametros.get('categoria');

    document.querySelector('#mostrarMais').addEventListener('click', function() {
        if (mostrarMais) {
            $.post('php/lib.php', {function: 'mostrarMais', pesquisa: pesquisa, categoria: categoria}, function(categ) {
                document.querySelector('.e-filter.brand-filter').innerHTML += categ;
                console.log(categ);
            });

            this.innerText = 'Mostrar menos -';
        } else {
            $.post('php/lib.php', {function: 'mostrarMenos', pesquisa: pesquisa, categoria: categoria}, function(categ) {
                document.querySelector('.e-filter.brand-filter').innerHTML = categ;
            });

            this.innerText = 'Mostrar mais +';
        }

        mostrarMais = !mostrarMais;
    });
}

if (document.querySelector('#inputCateg')) {
    document.querySelector('#inputCateg').addEventListener('change', function() {
        document.querySelector('#especifCateg').hidden = this.value != "";
        document.querySelector('#inputEspecifCateg').required = this.value == "";

        if (this.value != "") {
            document.querySelector('#inputEspecifCateg').value = "";
        }
    });
}

if (document.querySelector('#inputCondicao')) {
    document.querySelector('#inputCondicao').addEventListener('change', function() {
        document.querySelector('#inputEstadoDisco').disabled = this.value == "Novo";
        document.querySelector('#inputEstadoDisco').required = this.value == "Usado";

        document.querySelector('#inputEstadoCapa').disabled = this.value == "Novo";
        document.querySelector('#inputEstadoCapa').required = this.value == "Usado";

        if (this.value == "Usado") {
            document.querySelector('#astEstadoDisco').innerText = '*';
            document.querySelector('#astEstadoCapa').innerText = '*';
        } else {
            document.querySelector('#astEstadoDisco').innerText = '';
            document.querySelector('#astEstadoCapa').innerText = '';
        }
    });
}

function adicionarAoCarrinho(e) {
    var idProd = $(e).attr('data-id');
    $.post('php/adicionar_carrinho.php', {idProd: idProd, quantProd: 1}, function(quantDisponivel) {
        if (!quantDisponivel) {
            alert('Este produto não está disponível na quantidade desejada')
        } else {
            window.location.assign('carrinho.php');
        }
    });
}

if ($('.alter-product')) {
    $('.alter-product').click(function() {
        var idProd = $(this).attr('data-id');
        $.post("php/lib.php", {function: 'sessionIdProd', idProd: idProd}, function() {
            window.location.assign("alterar_produto.php");
        });
    });
}

if ($('.alter-punishment')) {
    $('.alter-punishment').click(function() {
        var idPunicao = $(this).attr('data-id');
        $.post("php/lib.php", {function: 'sessionIdPunicao', idPunicao: idPunicao})
        .then(window.location.assign("alterar_punicao.php"));
    });
}

if ($('#adicionarEndereco')) {
    $('#adicionarEndereco').click(function() {
        document.querySelector('#endereco_modal').style.display = 'block';
        document.querySelector('#endereco_modal').classList.add('open');
        document.querySelector('.quick-modal.add-alter-endereco').classList.add('show');
    });
}

if ($('#estado_end')) {
    $('#estado_end').change(function() {     
        $.post('php/lib.php', {function: 'atualizarCidade', idEstado: this.value, cidadeSelecionada: $('#cidade_end').val()}, function(cidades) {
            document.querySelector('#cidade_end').innerHTML = cidades;
        }).done(function() {
            $('#cidade_end').trigger('change');
        });
    });
}

if ($('#cidade_end')) {
    $('#cidade_end').change(function() {
        $.post('php/lib.php', {function: 'atualizarBairro', idCidade: this.value, bairroSelecionado: $('#bairro_end').val()}, function(bairros) {
            document.querySelector('#bairro_end').innerHTML = bairros;
        })
        .done(function() {
            $('#bairro_end').trigger('change');
        })
    });
}

if ($('#bairro_end')) {
    $('#bairro_end').change(function() {
        $.post('php/lib.php', {function: 'atualizarLogradouro', idBairro: this.value}, function(logradouros) {
            document.querySelector('#logradouro_end').innerHTML = logradouros;
        })
        .done(function() {
            $('#logradouro_end').trigger('change');
        })

        if (document.querySelector('#div_especif_bairro')) {
            document.querySelector('#div_especif_bairro').hidden = document.querySelector('#bairro_end').value != "outro";
            document.querySelector('#div_especif_bairro').required = document.querySelector('#bairro_end').value == "outro";

        } 
    });
}

if (document.querySelector('#logradouro_end')) {
    if ($('#div_especif_logradouro')) {
        document.querySelector('#div_especif_logradouro').hidden = document.querySelector('#logradouro_end').value != "outro";
        document.querySelector('#div_especif_logradouro').required = document.querySelector('#logradouro_end').value == "outro";

        $('#logradouro_end').change(function() {
            document.querySelector('#div_especif_logradouro').hidden = document.querySelector('#logradouro_end').value != "outro";
            document.querySelector('#div_especif_logradouro').required = document.querySelector('#logradouro_end').value == "outro";
        });
    }
}

if ($('#voltarExclusao')) {
    $('#voltarExclusao').click(function() {
        $('.quickview-wrapper').hide();
        $('.quickview-wrapper').removeClass('open');
        $('.quick-modal').removeClass('show');
    });
}

if ($('#alterarDados')) {
    var alterar = true;
    var valores = [];
    $('#alterarDados').click(function() {
        i = 0;
        
        $('.alterar').each(function() {
            this.disabled = !alterar;

            if (!(this instanceof HTMLButtonElement)) {
                if (alterar) {
                    valores.push(this.value);

                    $('#alterarDados').text('Desfazer alterações');
                } else {
                    this.value = valores[i];
                    i++;

                    $('#alterarDados').text('Alterar dados');
                }
                
            } else {
                this.style.display = alterar ? 'inline' : 'none';
            }
        })
        alterar = !alterar;
    });
}

if ($('#desativarConta')) {
    $('#desativarConta').click(function() {
        document.querySelector('#desativar_conta_modal').style.display = 'block';
        document.querySelector('#desativar_conta_modal').classList.add('open');
        document.querySelector('.conta.quick-modal').classList.add('show');
    });
}

if ($('#voltarDesativacao')) {
    $('#voltarDesativacao').click(function() {
        $('#desativar_conta_modal').hide();
        $('#desativar_conta_modal').removeClass('open');
        $('.conta.quick-modal').removeClass('show');
    });
}

if ($('#id_usuario')) {
    $('#id_usuario').blur(function() {
        let idBanido = $(this).val() ? $(this).val() : 0;
        
        $.post('php/lib.php', {function: 'encontrarNomeBanido', idBanido: idBanido}, function(nomeBanidoNovo) {
            $('#nome_banido').val(nomeBanidoNovo); 
            nomeBanido = nomeBanidoNovo;
        })
        .done(function() {   
            document.querySelector('#motivo_punicao').disabled = document.querySelector('#nome_banido').value == "";
            document.querySelector('#tipo_punicao').disabled = document.querySelector('#nome_banido').value == "";
            document.querySelector('.btn-submit').disabled = document.querySelector('#nome_banido').value == ""; 
        });
        
    });
}

if ($('#btn_cadastro')) {
    $('#btn_cadastro').click(function() {
        var camposValidos = true;
        var senhaConfirmada = true;
        document.querySelector('#form_cadastro').querySelector('.form-group').querySelectorAll('input').forEach(function(element) {
            let regexFone = /\+\d\d\s\(\d\d\)\s\d\d\d\d\d-\d\d\d\d/i;
            let regexCpf = /\d\d\d\.\d\d\d\.\d\d\d-\d\d/i;
            let regexCep = /\d\d\d\d\d-\d\d\d/i;

            if (!camposValidos) {
                return;
            }

            if ($(element).attr('name') == 'telefone_cad') {
                camposValidos = regexFone.test(element.value);
            } else if ($(element).attr('name') == 'cpf_cad') {
                camposValidos = regexCpf.test(element.value);
            } else if($(element).attr('name') == 'cep_end') {
                camposValidos = regexCep.test(element.value);
            } else if ($(element).attr('name').includes('especif_')) {
                let campoPai = $(element).attr('name').split('_')[1];
                camposValidos = $(`#${campoPai}_end`).val() != 'outro' || ($(`#${campoPai}_end`).val() =='outro' && $(`#especif_${campoPai}_end`));
            } else {
                camposValidos = Boolean(element.value);
            }
        });

        senhaConfirmada = $('#password2').val() == $('#confirm_password2').val();

        if (!senhaConfirmada || !camposValidos) {
            document.querySelector('#punido_modal').style.display = 'block';
            document.querySelector('#punido_modal').classList.add('open');
            document.querySelector('.conta.quick-modal').classList.add('show');
            document.querySelector('#mensagem_punicao').innerText =  !senhaConfirmada ? 'Senha não pôde ser confirmada. Digite a mesma senha em ambos os campos' : 'Preencha todos os campos corretamente.';

            document.querySelector('#form_cadastro').querySelector('.form-group').querySelectorAll('[required]').forEach(function(element) {
                if ($(element).attr('name') == 'telefone_cad') {
                    element.value = "+";
                } else {
                    element.value = "";
                }
            });

            return;
        }

        var emailValido = false;
        var cpfValido = false;
        var telefoneValido = false;
        var exit = false;
        $.post('php/lib.php', {function: 'verificaConta', emailUsuario: $('#email2').val()}, function(qtdeContas) {
            emailValido = qtdeContas == 0;
        }).done(function() {
            if (!emailValido) {
                exit = true;
                document.querySelector('#punido_modal').style.display = 'block';
                document.querySelector('#punido_modal').classList.add('open');
                document.querySelector('.conta.quick-modal').classList.add('show');
                document.querySelector('#mensagem_punicao').innerText =  !senhaConfirmada ? 'Senha não pôde ser confirmada. Digite a mesma senha em ambos os campos' : 'Preencha todos os campos corretamente.';
            }
        })

        $.post('php/lib.php', {function: 'verificaCpf', cpfUsuario: $('#cpf2').val()}, function(response) {
            cpfValido = !Boolean(response);
        })
        .done(function() {
            if (!cpfValido) {
                exit = true;

                document.querySelector('#punido_modal').style.display = 'block';
                document.querySelector('#punido_modal').classList.add('open');
                document.querySelector('.conta.quick-modal').classList.add('show');
                document.querySelector('#mensagem_punicao').innerText =  'O CPF digitado já foi cadastrado. Adicione um novo CPF.';
            }
        })

        $.post('php/lib.php', {function: 'verificaTelefone', foneUsuario: $('#telefone_cad').val()}, function(response) {
            telefoneValido = !Boolean(response);
        })
        .done(function() {
            if (!telefoneValido) {
                exit = true;

                document.querySelector('#punido_modal').style.display = 'block';
                document.querySelector('#punido_modal').classList.add('open');
                document.querySelector('.conta.quick-modal').classList.add('show');
                document.querySelector('#mensagem_punicao').innerText =  'O telefone digitado já foi cadastrado. Adicione um novo telefone.';
            }
        });

        if (exit) {
            return;
        }

        $('#form_cadastro').submit();
    })
}

if ($('#btn_login')) {
    $('#btn_login').click(function() {
        var punicaoArr = [];
        var codPunido = "";
        var tipoPunicao = "";
        var motivoPunicao = "";

        var contaValida = false;

        $.post('php/lib.php', {function: 'verificaConta', emailUsuario: $('#email').val()}, function(qtdeContas) {
            contaValida = qtdeContas > 0;
        })
        .done(function() {
            if (!contaValida) {
                document.querySelector('#punido_modal').style.display = 'block';
                document.querySelector('#punido_modal').classList.add('open');
                document.querySelector('.conta.quick-modal').classList.add('show');
                document.querySelector('#mensagem_punicao').innerText = 'Informações de login incorretas.';
                
                $('#email').val('');
                $('#password').val('');
                
                return;
            }

            $.post('php/lib.php', {function: 'verificaPunicao', emailUsuario: $('#email').val()}, function(punicao) {    
                punicaoArr = punicao.split('/?\\');
            })
            .done(function() {
                codPunido = punicaoArr[0];
                tipoPunicao = punicaoArr[1];
                motivoPunicao = punicaoArr[2];
                
                if (tipoPunicao == 'Banimento') {
                    document.querySelector('#punido_modal').style.display = 'block';
                    document.querySelector('#punido_modal').classList.add('open');
                    document.querySelector('.conta.quick-modal').classList.add('show');
                    document.querySelector('#mensagem_punicao').innerText = 'Conta banida, não é possível fazer login.';
                    document.querySelector('#motivo_punicao').innerText = "Motivo da punição: " + motivoPunicao;
                    
                    return;
                    
                }
                
                if (tipoPunicao == 'Expulsao') {
                    document.querySelector('#punido_modal').style.display = 'block';
                    document.querySelector('#punido_modal').classList.add('open');
                    document.querySelector('.conta.quick-modal').classList.add('show');
                    document.querySelector('#mensagem_punicao').innerText = 'Conta desativada por um administrador. Não será possível fazer login até a penalidade ser cumprida.';
                    document.querySelector('#motivo_punicao').innerText = "Motivo da punição: " + motivoPunicao;
                    
                    return;                
                }
                
                var usuarioAtivo = true;
                $.post('php/lib.php', {function: 'verificaAtividade', emailUsuario: $('#email').val()}, function(statusUsuario) {
                    usuarioAtivo = statusUsuario == 'Ativo';
                })
                .done(function() {
                    if (!usuarioAtivo) {
                        document.querySelector('#punido_modal').style.display = 'block';
                        document.querySelector('#punido_modal').classList.add('open');
                        document.querySelector('.conta.quick-modal').classList.add('show');
                        document.querySelector('#mensagem_punicao').innerText = 'Conta desativada. Não será possível fazer login.';
                    
                        return;
                    }
    
                    // login
                    var statusLogado = false;
                    $.post('php/logar_usuario.php', {email_login: $('#email').val(), senha_login: $('#password').val()}, function(logado) {
                        statusLogado = Boolean(logado);
                    })
                    .done(function() {
                        if (statusLogado) {
                            window.location.assign('home.php');
                            return;
                        }
    
                        document.querySelector('#punido_modal').style.display = 'block';
                        document.querySelector('#punido_modal').classList.add('open');
                        document.querySelector('.conta.quick-modal').classList.add('show');
                        document.querySelector('#mensagem_punicao').innerText = 'Informações de login incorretas.';
    
                        $('#email').val('');
                        $('#password').val('');
                    });
                });
            });
        });
    });
}
    

if ($('#voltarContaPunida')) {
    $('#voltarContaPunida').click(function() {
        $('#punido_modal').hide();
        $('#punido_modal').removeClass('open');
        $('.conta.quick-modal').removeClass('show');
    });
}


if ($('#voltarExclusaoPuni')) {
    $('#voltarExclusaoPuni').click(function() {
        $('.quickview-wrapper').hide();
        $('.quickview-wrapper').removeClass('open');
        $('.punicao.quick-modal').removeClass('show');
    });
}

var idPunicaoExcluir = 0;

if ($('.delete-punishment')) {
    $('.delete-punishment').click(function() {
        document.querySelector('#excluir_punicao_modal').style.display = 'block';
        document.querySelector('#excluir_punicao_modal').classList.add('open');
        document.querySelector('.punicao.quick-modal').classList.add('show');
        idPunicaoExcluir = $(this).attr('data-id');
    });
}

if ($('#excluirPunicao')) {
    $('#excluirPunicao').click(function() {
        $.post('php/lib.php', {function: 'excluirPunicao', idPunicao: idPunicaoExcluir})
        .done(function() {
            $('#voltarExclusaoPuni').trigger('click');
            document.querySelector('#punicao_excluida_modal').style.display = 'block';
            document.querySelector('#punicao_excluida_modal').classList.add('open');
            document.querySelector('.punicao-excluida.quick-modal').classList.add('show');

            idUsuarioExcluir = 0;
        });
    });
}

if ($('#voltarPunicaoExcluida')) {
    $('#voltarPunicaoExcluida').click(function() {
        $('#punicao_excluida_modal').hide();
        $('#punicao_excluida_modal').removeClass('open');
        $('.punicao-excluida.quick-modal').removeClass('show');
        history.go(0);
    });
}

if ($('#finalizarPunicao')) {
    ($('#finalizarPunicao')).click(function() {
        var senhaCorreta = false;
        $.post('php/lib.php', {function: 'verificaSenha', senha: $('#senha_carrasco').val()}, function(senhaValida) {
            senhaCorreta = Boolean(senhaValida);
        })
        .done(function() {
            if (senhaCorreta) {
                $.post('php/punicao_usuario.php', {idPunido: $('#id_usuario').val(), tipoPunicao: $('#tipo_punicao').val(), motivoPunicao: $('#motivo_punicao').val()});
            } else {

            }
        });
    });
}

if ($('#atualizarPunicao')) {
    $('#atualizarPunicao').click(function() {
        var senhaCorreta = false;
        let sucesso = false;
        
        $.post('php/lib.php', {function: 'verificaSenha', senha: $('#senha_carrasco').val()}, function(senhaValida) {
            senhaCorreta = Boolean(senhaValida);
        })
        .done(function() {
            if (!senhaCorreta) {
                document.querySelector('#gerenciar_punicao_modal').style.display = 'block';
                document.querySelector('#gerenciar_punicao_modal').classList.add('open');
                document.querySelector('.gerenciar-punicao.quick-modal').classList.add('show');
                $('#mensagem_punicao').text('A senha foi digitada incorretamente.');

                return;
            }

            $.post('php/lib.php', {function: 'alterarPunicao', idPunido: $('#id_usuario').val(), tipoPunicao: $('#tipo_punicao').val(), motivoPunicao: $('#motivo_punicao').val(), statusPunicao: $('#status_punicao').val()}, function(response) {
                sucesso = Boolean(response);
                console.log(response);
            })
            .done(function() {
                if (sucesso) {
                    window.location.assign('visualizar_punicoes.php');
                }
            });
        });
    });
}

if (window.location.pathname.split('/')[window.location.pathname.split('/').length -1] == 'alterar_punicao.php') {
    window.addEventListener('beforeunload', function() {
        $.post('php/lib.php', {function: 'unsetIdPunicao'});
    })
}

if ($('#voltarGerenciarPunicao')) {
    $('#voltarGerenciarPunicao').click(function() {
        $('#gerenciar_punicao_modal').hide();
        $('#gerenciar_punicao_modal').removeClass('open');
        $('.gerenciar-punicao.quick-modal').removeClass('show');

        $('#senha_carrasco').val('');
    });
}

if ($('#punirUsuario')) {
    document.querySelectorAll('#punirUsuario').forEach(punir => $(punir).click(function() {
        var idUsuarioPunir = $(this).attr('data-id');
        
        $.post('php/lib.php', {function: 'sessionIdUsuarioPunir', idUsuarioPunir: idUsuarioPunir})
        .done(function() {
            window.location.assign('punir_usuario.php');
        });
    })
    );
}

var idUsuarioExcluir = 0;

if ($('#excluirUsuario')) {
    document.querySelectorAll('#excluirUsuario').forEach(excluir => $(excluir).click(function() {
        document.querySelector('#excluir_usuario_modal').style.display = 'block';
        document.querySelector('#excluir_usuario_modal').classList.add('open');
        document.querySelector('.excluir-usuario.quick-modal').classList.add('show');
        idUsuarioExcluir = $(this).attr('data-id');
    }));
}

if ($('#voltarExclusaoUsuario')) {
    $('#voltarExclusaoUsuario').click(function() {
        $('#excluir_usuario_modal').hide();
        $('#excluir_usuario_modal').removeClass('open');
        $('.excluir-usuario.quick-modal').removeClass('show');
    });
}

if ($('#confirmaExclusaoUsuario')) {
    $('#confirmaExclusaoUsuario').click(function() {
        var usuarioExcluido = false;
        $.post('php/lib.php', {function: 'excluirUsuario', idUsuarioExcluir: idUsuarioExcluir}, function(response) {
            usuarioExcluido = Boolean(response)
        })
        .done(function() {
            $('#voltarExclusaoUsuario').trigger('click');
            
            if (!usuarioExcluido) {
                document.querySelector('#usuario_excluido_modal').style.display = 'block';
                document.querySelector('#usuario_excluido_modal').classList.add('open');
                document.querySelector('.usuario-excluido.quick-modal').classList.add('show');
                
                document.querySelector('.titulo-mensagem.usuario').innerText = 'Ops...';
                document.querySelector('.mensagem.usuario').innerText = 'Não foi possível excluir o usuário. Isso pode ter acontecido pois o usuário que deseja excluir já realizou uma compra ou venda, ou já ofertou um produto.';
                
                return;
            }
            
            document.querySelector('#usuario_excluido_modal').style.display = 'block';
            document.querySelector('#usuario_excluido_modal').classList.add('open');
            document.querySelector('.usuario-excluido.quick-modal').classList.add('show');
            
            document.querySelector('.titulo-mensagem.usuario').innerText = 'Sucesso!';
            document.querySelector('.mensagem.usuario').innerText = 'Usuário excluído com sucesso!';
        });
    })
}

if ($('#voltarUsuarioExcluido')) {
    $('#voltarUsuarioExcluido').click(function() {
        history.go(0);
    });
}

if ($('#excluirProduto')) {
    $('#excluirProduto').click(function() {
        document.querySelector('#excluir_produto_modal').style.display = 'block';
        document.querySelector('#excluir_produto_modal').classList.add('open');
        document.querySelector('.quick-modal').classList.add('show');
    });
};

if ($('#voltarExclusaoProd')) {
    $('#voltarExclusaoProd').click(function() {
        $('#senha_excluir_prod').val('');
        $('#excluir_produto_modal').hide();
        $('#excluir_produto_modal').removeClass('open');
        $('.excluir-produto.quick-modal').removeClass('show');
        $('#motivo_exclusao_prod').val('');
    });
};

if ($('#voltarErro')) {
    $('#voltarErro').click(function() {
        $('#erro_modal').hide();
        $('#erro_modal').removeClass('open');
        $('.erro.quick-modal').removeClass('show');
        history.go(0);
    });
};

if ($('#confirmaExclusaoProduto')) {
    $('#confirmaExclusaoProduto').click(function() {
        let senhaCorreta = false;
        $.post('php/lib.php', {function: 'verificaSenha', senha: $('#senha_excluir_prod').val()}, function(senhaValida) {
            senhaCorreta = Boolean(senhaValida);
        })
        .done(function() {
            if (!senhaCorreta) {
                $('#voltarExclusaoProd').trigger('click');

                document.querySelector('#erro_modal').style.display = 'block';
                document.querySelector('#erro_modal').classList.add('open');
                document.querySelector('.erro.quick-modal').classList.add('show');
                $('#mensagem_erro').text('A senha digitada está incorreta');

                return;
            }
            
            var statusRemocao = ''
            $.post('php/lib.php', {function: 'excluirProduto', idProd: $('#confirmaExclusaoProduto').attr('data-id'), motivo: $('#motivo_exclusao_prod').val()}, function(response) {
                statusRemocao = response;
                console.log(response)
            })
            .done(function() {
                return;
                switch (statusRemocao) {
                    case 'Desativado':
                        document.querySelector('#erro_modal').style.display = 'block';
                        document.querySelector('#erro_modal').classList.add('open');
                        document.querySelector('.erro.quick-modal').classList.add('show');
                        $('#titulo_erro').text('Produto desativado com sucesso');
                        $('#mensagem_erro').text('O produto foi desativado com sucesso. Não foi possível realizar a exclusão do produto, pois o mesmo já foi vendido pelo menos uma vez.');
                        break;
                    case 'Excluido':
                        document.querySelector('#erro_modal').style.display = 'block';
                        document.querySelector('#erro_modal').classList.add('open');
                        document.querySelector('.erro.quick-modal').classList.add('show');
                        $('#titulo_erro').text('Produto removido com sucesso');
                        $('#mensagem_erro').text('O produto foi removido com sucesso.');
                        break;
                    case '':
                        document.querySelector('#erro_modal').style.display = 'block';
                        document.querySelector('#erro_modal').classList.add('open');
                        document.querySelector('.erro.quick-modal').classList.add('show');
                        $('#titulo_erro').text('Ops...');
                        $('#mensagem_erro').text('Ocorreu um erro ao excluir o produto');
                        break;
                }
            });
        });
    })
}