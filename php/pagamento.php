<?php
	// Carrinho de Compra
	$idCarrinho = isset($_GET['id_carrinho']) ? $_GET['id_carrinho'] : 0;
	$valortotal = $valortotalitens = 0;

    $conn = new PDO("mysql:host=localhost;dbname=song_valley;port=3306","root",);

    // Seleciona os dados do carrinho de compras no banco
    $sqlCarrinhoItem        = "SELECT b.id produto,a.qtde,a.valor FROM td_ecommerce_carrinhoitem a, td_ecommerce_produto b WHERE a.produto = b.id AND carrinho = " . $idCarrinho;
	$queryCarrinhoItem      = $conn->query($sqlCarrinhoItem);
	if ($queryCarrinhoItem->rowCount() <= 0){
		echo 'Carrinho de compras não encontrado';
		exit;
	}else{
		$ids = array();
        // Calcula o valor total de itens do carrinho de compras
		while ($linhaCarrinhoItem = $queryCarrinhoItem->fetch()){
			array_push($ids,$linhaCarrinhoItem["produto"]);
			$valortotalitens += (int)$linhaCarrinhoItem["qtde"] * (float)$linhaCarrinhoItem["valor"];
		}
		if (sizeof($ids) <= 0){
			echo $produtomsgerro;
			exit;
		}
	}

    // Valor do frete dos correios
	$cep_default					= '88800-001'; # CEP da Loja ( Envio )
	$cep_origem						= '88804-770'; # CEP do Cliente


	/* CORREIOS */
	$peso = $comprimento = $altura = $largura = $diametro = 0;

    $cep_destino                    = str_replace(array(' ','-','.'),'',tdc::r('cep_destino'));
	$parms                          = new stdClass;
	$parms->nCdEmpresa 				= "";
	$parms->sDsSenha				= "";
	$parms->nCdServico				= "04014"; # "40010"
	$parms->sCepOrigem				= str_replace(array(".","-"),array(""),$cep_origem==''?$cep_default:$cep_origem);
	$parms->sCepDestino				= str_replace(array(".","-"),array(""),$cep_destino);
	$parms->nVlPeso					= (($peso == 0 || $peso == "" || $peso < 0.3 || $peso > 30)?0.3:$peso);
	$parms->nCdFormato				= 1;
	$parms->nVlComprimento			= (($comprimento == 0 || $comprimento == "" || $comprimento < 16)?16:$comprimento);
	$parms->nVlAltura				= $altura <= 0 ? 1 : $altura;
	$parms->nVlLargura				= (($largura == 0 || $largura == "" || $largura < 11)?11:$largura);
	$parms->nVlDiametro				= $diametro;
	$parms->sCdMaoPropria			= "n";
	$parms->nVlValorDeclarado		= 0;
	$parms->sCdAvisoRecebimento		= "n";

	// Retorna os dados da requisição em JSON	
	try{
		$soap               = new SoapClient("http://ws.correios.com.br/calculador/CalcPrecoPrazo.asmx?wsdl");
		$retorno["dados"]   = $soap->CalcPrecoPrazo($parms);
	}catch(Throwable $t){
		var_dump($t);
	}

	$sqlVendedor    = "SELECT email,token,notificacaourl,producao FROM td_ecommerce_pagseguro WHERE id = 1";
	$queryVendedor  = $conn->query($sqlVendedor);
	if ($linhaVendedor = $queryVendedor->fetch()){
		// Dados do Vendedor
		$emailVendedor 	= $linhaVendedor["email"];
		$tokenVendedor 	= $linhaVendedor["token"];
		$notificacaourl = $linhaVendedor["notificacaourl"];
		$isproducao 	= $linhaVendedor["producao"] == 0 ? false : true;
	}else{
		echo '<div class="alert alert-danger text-center" role="alert"><b>Ops!</b> Credenciais do vendedor do PagSeguro não encontrada.</div>';
		exit;
	}

	$userid = isset($_SESSION["userid"])?$_SESSION["userid"]:0;
	if ($userid <= 0){
		echo '	<div class="alert alert-danger text-center" role="alert">
					<b>Ops!</b> Você precisa estar logado para finalizar a compra.
				</div>
		';
		exit;
	}

	// Dados do Comprador
	$sqlUsuario     = "SELECT * FROM td_ecommerce_cliente WHERE id = " . $userid;
	$queryUsuario   = $conn->query($sqlUsuario);
	$linhaUsuario   = $queryUsuario->fetch();

	$nome 							= $linhaUsuario["nome"];
	$email 							= $linhaUsuario["email"];
	$telefone 						= explode(" ",$linhaUsuario["telefone"]);
	$codAreaTelefone 				= str_replace(array("(",")"," "),array(""),$telefone[0]);
	$numeroTelefone 				= str_replace(array("-"," "),array(""),$telefone[1]);
	#$cnpj 							= $linhaUsuario["cnpj"];
	$cpf 							= $linhaUsuario["cpf"];
	$documentoIdentificacao 		= str_replace(array("-","/","."),"",$linhaUsuario["cpf"]);
	$telefoneusuario 				= str_replace(array("-"," ",".","(",")"),"",$linhaUsuario["telefone"]);

	// Dados do Endereço ( LISTA )
	$sqlListaEndereco   = "SELECT regfilho FROM td_lista WHERE entidadepai = ".getEntidadeId("ecommerce_cliente",$conn)." AND entidadefilho = ".getEntidadeId("ecommerce_endereco",$conn)." AND regpai = " . $_SESSION["userid"]." ORDER BY id DESC LIMIT 1;";
	$queryListaEndereco = $conn->query($sqlListaEndereco);
	if ($queryListaEndereco->rowcount() > 0){
		$linhaListaEndereco = $queryListaEndereco->fetch();
		$enderecoID = $linhaListaEndereco["regfilho"];
	}

	// Dados do Endereço
	$sqlEndereco = "
		SELECT a.logradouro,a.numero,a.complemento,a.cep,
		(SELECT c.nome FROM td_ecommerce_bairro c WHERE c.id = a.bairro) bairro,
		(SELECT c.cidade FROM td_ecommerce_bairro c WHERE c.id = a.bairro) cidade
		FROM td_ecommerce_endereco a
		WHERE a.id = ".$enderecoID."
		ORDER BY a.id DESC;
	";
	fwrite($fpDebug,$sqlEndereco);
	$queryEndereco = $conn->query($sqlEndereco);
	$linhaEndereco = $queryEndereco->fetch();

	// Dados da Cidade
	$sqlCidade      = "SELECT a.nome, b.sigla uf FROM td_ecommerce_cidade a,td_ecommerce_uf b WHERE a.uf = b.id AND a.id = " . $linhaEndereco["cidade"] . ";";
	fwrite($fpDebug,$sqlCidade);
	$queryCidade    = $conn->query($sqlCidade);
	$linhaCidade    = $queryCidade->fetch();
	
	if (isset($_POST["op"])){

		
		$cliente = $userid;

		$cpf 				= str_replace(array(".","-","/"),array(""),$_POST["cpf"]);
		$hash 				= $_POST["hash"];
		$valor 				= $_POST["valor"];
		$datanascimento 	= '27/11/1983';
		$telefone 			= explode(" ",$_POST["telefone"]);
		$codAreaTelefone 	= str_replace(array("(",")"," "),array(""),$telefone[0]);
		$numeroTelefone 	= str_replace(array("-"," "),array(""),$telefone[1]);
		$logradouro 		= $linhaEndereco["logradouro"];
		$numero 			= ($linhaEndereco["numero"]==""?"S/N":$linhaEndereco["numero"]);
		$complemento 		= $linhaEndereco["complemento"];
		$bairro 			= "Centro";
		$cep 				= $linhaEndereco["cep"];
		$cidade 			= $linhaCidade["nome"];
		$uf 				= $linhaCidade["uf"];

		$itens 				= array();
		$i 					= 1;

        // Monta a estrutura de dados para enviar ao pagseguro
		$sqlCarrinhoItem = "SELECT a.id item,a.descricao,b.id produto,a.qtde,a.valor FROM td_ecommerce_carrinhoitem a, td_ecommerce_produto b WHERE a.produto = b.id AND carrinho = " . $idCarrinho;
		$queryCarrinhoItem = $conn->query($sqlCarrinhoItem);
		while ($linhaCarrinhoItem = $queryCarrinhoItem->fetch()){
			$itens["itemId" . $i] 			= $linhaCarrinhoItem["item"];
			$itens["itemDescription" . $i] 	= utf8_decode($linhaCarrinhoItem["descricao"]);
			$itens["itemAmount" . $i] 		= number_format($linhaCarrinhoItem["valor"],2);
			$itens["itemQuantity" . $i] 	= (int)$linhaCarrinhoItem["qtde"];
			$i++;
		}


		if ($_POST["op"] == "pagar_com_cartaocredito"){

			// Dados do Pagamento com Cartão
			$token 		= $_POST["token"];
			$qtde 		= $_POST["qtde"];
			$titular 	= $_POST["titular"];
			$dados 		=  array(
				'email' => trim($emailVendedor),
				'token' => trim($tokenVendedor),
				'paymentMode' => 'default',
				'paymentMethod' => 'creditCard',
				'receiverEmail' => trim($emailVendedor),
				'currency' => 'BRL',
				'extraAmount' => '0.00',				
				'notificationURL' => $notificacaourl,
				'reference' => $idCarrinho,
				'senderName' => $nome,
				'senderCPF' => $cpf,
				'senderAreaCode' => $codAreaTelefone,
				'senderPhone' => $numeroTelefone,
				'senderEmail' => $email,
				'senderHash' => $hash,
				'shippingAddressStreet' => $logradouro,
				'shippingAddressNumber' => $numero,
				'shippingAddressComplement' => $complemento,
				'shippingAddressDistrict' => $bairro,
				'shippingAddressPostalCode' => $cep,
				'shippingAddressCity' => $cidade,
				'shippingAddressState' => $uf,
				'shippingAddressCountry' => 'BRA',
				'shippingType' => 3,
				'shippingCost' => $valorfrete,
				'creditCardToken' => $token,
				'installmentQuantity' => $qtde,
				'installmentValue' => $valor,
				'creditCardHolderName' => $titular,
				'creditCardHolderCPF' => $cpf,
				'creditCardHolderBirthDate' => $datanascimento,
				'creditCardHolderAreaCode' => $codAreaTelefone,
				'creditCardHolderPhone' => $numeroTelefone,
				'billingAddressStreet' => $logradouro,
				'billingAddressNumber' => $numero,
				'billingAddressComplement' => $complemento,
				'billingAddressDistrict' => $bairro,
				'billingAddressPostalCode' => $cep,
				'billingAddressCity' => $cidade,
				'billingAddressState' => $uf,
				'billingAddressCountry' => 'BRA'
			);

			// XML de Envio
			$xml            = array_merge($itens,$dados);
			$postFileds     = $postFields = ($xml ? http_build_query($xml, '', '&') : "");
			$methodOptions  = array(
				CURLOPT_POST => true,
				CURLOPT_POSTFIELDS => $postFileds,
			);
				
		   $options = array(
				CURLOPT_HTTPHEADER => array(
					"Content-Type: application/x-www-form-urlencoded; charset=UTF-8",
					strlen($postFields)
				),
				CURLOPT_URL => "https://ws".($isproducao?"":".sandbox").".pagseguro.uol.com.br/v2/transactions/",
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_HEADER => false,
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false,
				CURLOPT_CONNECTTIMEOUT => 20
			);
			
			$options = ($options + $methodOptions);
			
			$curl           = curl_init();
			curl_setopt_array($curl, $options);
			$resp           = curl_exec($curl);
			$info           = curl_getinfo($curl);
			$error          = curl_errno($curl);
			$errorMessage   = curl_error($curl);			
			curl_close($curl);

			$respXML = new SimpleXMLElement($resp);
			$conn->begintransaction();
			switch((int)$respXML->status){
				case 1:
					echo '[{"status":"1","msg":"<div class=\'alert alert-success\' role=\'alert\'><b>Transação Realizada com Sucesso! </b> Estamos aguardando a confirmação do pagamento junto com a operadora do cartão. Assim que tivermos uma resposta da operadora lhe enviaremos um e-mail.</div>"}]';
				break;
				case 2:
					echo '[{"status":"2","msg":"<div class=\'alert alert-success\' role=\'alert\'><b>Transação Realizada com Sucesso! </b> Estamos analisando a situação do seu cartão de crédito junto com a operadora. Assim que tivermos uma resposta da operadora lhe enviaremos um e-mail.</div>"}]';
				break;
				case 3:
					echo '[{"status":"3","msg":"<div class=\'alert alert-success\' role=\'alert\'><b>Transação Realizada com Sucesso! </b> Obrigado, seu pedido foi finalizado com sucesso.</div>"}]';
				break;
				case 4:
					echo 'Disponível';
				break;
				default:
					echo '[{"status":"0","msg":"';
                        echo '<div class=\'alert alert-danger\' role=\'alert\'>';
                        echo '<b>Foram encontrados os seguintes Erros: </b><br/>';
                        echo '<ul id=\'lista-erro-pagseguro\'>';
                                foreach ($respXML as $erro){
                                    echo '<li> [<b class=\'codigo-erro-pagseguro\'>'.$erro->code.'</b>] - <span class=\'msg-erro-pagseguro\'>'.$erro->message.'</span></li>';
                                }
                        echo '</ul>';
                        echo '</div>';
                    echo '"}]';
			}
			$conn->commit();
			exit;
		}

		/* ** BOLETO ** */
		if ($_POST["op"] == "pagar_com_boleto"){
			
			// Dados
			$dados =  array(
				"email" => trim($emailVendedor),
				"token" => trim($tokenVendedor),
				"paymentMode" => "default",
				"paymentMethod" => "boleto",
				"receiverEmail" => trim($emailVendedor),
				"currency" => "BRL",
				"extraAmount" => "0.00",
				"notificationURL" => $notificacaourl,
				"reference" => $idCarrinho,
				"senderName" => $nome,
				"senderCPF"	=> $cpf,
				"senderAreaCode" => $codAreaTelefone,
				"senderPhone" => $numeroTelefone,
				"senderEmail" => $email,
				"senderHash" => $hash,
				"shippingAddressStreet" => $logradouro,
				"shippingAddressNumber"	=> $numero,
				"shippingAddressComplement" => $complemento,
				"shippingAddressDistrict" => $bairro,
				"shippingAddressPostalCode" => $cep,
				"shippingAddressCity" =>$cidade,
				"shippingAddressState" => $uf,
				"shippingAddressCountry" => "BRA",
				'shippingType' => 3,
				'shippingCost' => $valorfrete,
			);

			$xml            = array_merge($itens,$dados);
			$postFileds     = $postFields = ($xml ? http_build_query($xml, '', '&') : "");
			$methodOptions  = array(
				CURLOPT_POST => true,
				CURLOPT_POSTFIELDS => $postFileds,
			);
				
		   $options = array(
				CURLOPT_HTTPHEADER => array(
					"Content-Type: application/x-www-form-urlencoded; charset=ISO-8859-1",
					strlen($postFields)
				),
				CURLOPT_URL => "https://ws".($isproducao?"":".sandbox").".pagseguro.uol.com.br/v2/transactions/",
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_HEADER => false,
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false,
				CURLOPT_CONNECTTIMEOUT => 20
			);	

			$options        = ($options + $methodOptions);	
			$curl           = curl_init();
			curl_setopt_array($curl, $options);
			$resp           = curl_exec($curl);
			$info           = curl_getinfo($curl);
			$error          = curl_errno($curl);
			$errorMessage   = curl_error($curl);	
			curl_close($curl);	
			$respXML        = new SimpleXMLElement($resp);

			$linkManual = "<a href='".$respXML->paymentLink."' target='_blank'><b>Clique Aqui</b>, para abrir o boleto manualmente.</a>";
			echo '[{"status":"1","link":"'.$respXML->paymentLink.'","msg":"<div class=\'alert alert-success\' role=\'alert\'><b>Transação Realizada com Sucesso! </b> Estamos aguardando a confirmação do pagamento do boleto. Assim que tivermos uma resposta da instituição bancária lhe enviaremos um e-mail.</div>'.$linkManual.'"}]';
			exit;
		}
	}
	
	/* ** Busca o SESSION ID do PagSeguro ** */	
	// Credenciais	
	$credenciais =  array(
		"email" => trim($emailVendedor),
		"token" => trim($tokenVendedor)
	);

	$postFileds = $postFields = ($credenciais ? http_build_query($credenciais, '', '&') : "");	
	$methodOptions = array(
		CURLOPT_POST => true,
		CURLOPT_POSTFIELDS => $postFileds,
	);

   $options = array(
		CURLOPT_HTTPHEADER => array(
			"Content-Type: application/x-www-form-urlencoded; charset=ISO-8859-1",
			strlen($postFields)
		),
		CURLOPT_URL => "https://ws".($isproducao?"":".sandbox").".pagseguro.uol.com.br/v2/sessions",
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_HEADER => false,
		CURLOPT_SSL_VERIFYPEER => false,
		CURLOPT_SSL_VERIFYHOST => false,
		CURLOPT_CONNECTTIMEOUT => 20
	);
	$options        = ($options + $methodOptions);	
	$curl           = curl_init();
	curl_setopt_array($curl, $options);
	$resp           = curl_exec($curl);
	$info           = curl_getinfo($curl);
	$error          = curl_errno($curl);
	$errorMessage   = curl_error($curl);	
	curl_close($curl);
	if ($resp == "Unauthorized"){
		echo '<div class="alert alert-danger text-center" role="alert"><b>Ops! </b>Conexão com o <b>PAGSEGURO</b> não autorizada.</div>';
		exit;
	}
	$respXML = new SimpleXMLElement($resp);
	$sessionID = $respXML[0]->id;

?>
<link href="<?=URL_LOJA?>pagamento.css" rel="stylesheet" />
<script src="<?=URL_JQUERY_MASK?>"></script>
<script src="<?=URL_JQUERY_PAYMENT?>" ></script>
<div id="valortotalcompra-pagamento" class="alert alert-info" role="alert"><p class="label-valortotal">Valor Total da Compra:</p> <b class="valor-total-compra-checkout">R$ <?=number_format($valortotal,2,",",".")?> </b></div>
<div id="valorsubtotal-pagamento" class="alert" role="alert"><small>Subtotal: <b class="subtotal-checkout">R$ <?=number_format($valortotalitens,2,",",".")?> </b></div>
<div id="valorfrete-pagamento" class="alert" role="alert"><small>FRETE: <b class="frete-checkout">R$ <?=number_format($valorfrete,2,",",".")?> </b></div>

<div class="pagamento-lista">
	<img class="logo-forma-pagamento" src="<?=URL_LOJA?>imagens/logo-pagseguro.png" style="width:200px !important"/>
	<br/>
	<div id="btns-metodo-pagamento"class="btn-group btn-group-justified" role="group" aria-label="Métodos de Pagamento">
		<a href="#" class="btn btn-info active" id="btn-div-cartao">Cartão de Crédito</a>
		<a href="#" class="btn btn-info" id="btn-div-boleto">Boleto</a>
	</div>	
	<div id="div-pagamento-cartaocredito">
		<div id="retorno-pagamento-cartao"></div>
		<div class="pagamento-cartaocredito">	
			<form autocomplete="false">
				<center>
					<div class="radio-inline">
						<label>
							<input type="radio" name="optionsRadios" id="soutitularcartao1" value="S" checked>
							Sou titular
						</label>
					</div>
					<div class="radio-inline">
						<label>
							<input type="radio" name="optionsRadios" id="soutitularcartao2" value="N">
							Não Sou titular
						</label>
					</div>
				</center>	
				<hr />	
				<div class="form-group">
					<label for="bandeira">Bandeira</label>
					<select class="form-control" id="bandeira" name="bandeira" required>
					</select>
				</div>
				<div class="form-group">
					<label for="titularcartao">Titular</label>
					<input type="text" class="form-control" id="titularcartao" name="titularcartao" placeholder="Nome do Titular do Cartão" required>
				</div>			
				<div class="form-group">
                    <label for="numerocartao">Número do Cartão de Crédito <span class="aviso-label">( Apenas Números )</span></label>
					<input type="text" class="form-control" id="numerocartao" name="numerocartao" placeholder="xxxx xxxx xxxx xxxx" required autocomplete="off">
					<input type="hidden" class="form-control" id="bandeiracartao" name="bandeiracartao">
                    <div id="msg-erro-numerocartao"  class="alert alert-danger msg-error-formgroup"></div>
				</div>
				<div class="form-group" style="display:none;">
					<label for="senha">Senha</label>
					<input type="password" class="form-control" id="senha" name="senha" placeholder="Senha" autocomplete="false">
				</div>
				<div class="form-group">
					<label for="datavencimento">Validade do Cartão de Crédito</label>
					<input type="text" class="form-control" id="datavencimento" name="datavencimento" placeholder="xx / xxxx" autocomplete="off">
                    <div id="msg-erro-datavencimento"  class="alert alert-danger msg-error-formgroup"></div>
				</div>
				<div class="form-group">
					<label for="codigoseguranca">Código de Segurança <span class="aviso-label">( Apenas Números )</span></label>
					<input type="text" class="form-control" id="codigoseguranca" name="codigoseguranca" placeholder="" autocomplete="off">
                    <div id="msg-erro-codigoseguranca"  class="alert alert-danger msg-error-formgroup"></div>
				</div>
				<div class="form-group">
					<label for="cpftitular">CPF do Titular <span class="aviso-label">( Apenas Números )</span></label>
					<input type="text" class="form-control" id="cpftitular" name="cpftitular" placeholder="xxx.xxx.xxx-xx" required autocomplete="false">
                    <div id="msg-erro-cpftitular"  class="alert alert-danger msg-error-formgroup"></div>
				</div>
				<div class="form-group">
					<label for="telefone">Telefone</label>
					<input type="text" class="form-control" id="telefone" name="telefone" placeholder="Telefone do Titular" required>
				</div>			
				<div class="form-group">
					<label for="parcelamento">Parcelamento</label>
					<select class="form-control" id="parcelamento" name="parcelamento" required readonly>
					</select>
					<img src="<?=URL_THEME?>loading2.gif" id="loading-parcelamento" style="display:none;float:right;margin-top:-30px;" class="loading2" />
                    <div id="msg-erro-parcelamento"  class="alert alert-danger msg-error-formgroup"></div>
				</div>
				<input type="hidden" class="form-control" id="tokencartao" name="tokencartao">
				<button type="button" class="btn btn-success" id="finalizar-cartaocredito">Pagar e Finalizar Pedido</button>
				<img src="<?=URL_THEME?>loading2.gif" class="loading-finalizar loading2" style="display:none;width:32px;"/>
                <div id="msg-erro-pedido"  class="alert alert-danger msg-error-formgroup"></div>
			</form>
		</div>
	</div>
	<div id="div-pagamento-boleto">
		<div id="retorno-pagamento-boleto"></div>
		<form>
			<div class="form-group">
				<label for="cpftiular">CPF</label>
				<input type="text" class="form-control" id="cpftiular" name="cpftiular" placeholder="CPF do Titular" required>
			</div>
			<div class="form-group">
				<label for="telefone">Telefone</label>
				<input type="text" class="form-control" id="telefone" name="telefone" placeholder="Telefone do Titular" required>
			</div>			
			<button type="button" class="btn btn-success" id="finalizar-boleto">Gerar Boleto e Finalizar Pedido</button>
			<img src="<?=URL_THEME?>loading2.gif" class="loading-finalizar loading2" />
		</form>
	</div>
</div>
<script type="text/javascript" src="<?=URL_LOJA?>pagseguroerros.js"></script>
<script language="JavaScript" type="text/javascript">
	$(document).ready(function(){
		$("#btn-checkout-pagamento").removeClass("btn-default");
		$("#btn-checkout-pagamento").addClass("btn-warning");
	});
	$("#btns-metodo-pagamento").show();
	var usuario = {
		nome:"<?=utf8charset($linhaUsuario["nome"],UTF8CHARSET)?>",
		cpf:"<?=$documentoIdentificacao?>",
		telefone:"<?=$telefoneusuario?>",
		logradouro:"<?=utf8charset($linhaEndereco["logradouro"],UTF8CHARSET)?>",
		numero:"<?=$linhaEndereco["numero"]?>",
		complemento:"<?=utf8charset($linhaEndereco["complemento"],UTF8CHARSET)?>",
		bairro:"<?=utf8charset($linhaEndereco["bairro"],UTF8CHARSET)?>",
		cep:"<?=$linhaEndereco["cep"]?>",
		cidade:"<?=utf8charset($linhaCidade["nome"],UTF8CHARSET)?>",
		uf:"<?=$linhaCidade["uf"]?>"
	}
	setaDadosUsuario();	
	PagSeguroDirectPayment.setSessionId('<?=$sessionID?>');
	var identificador = PagSeguroDirectPayment.getSenderHash();

	PagSeguroDirectPayment.getPaymentMethods({
		amount:<?=$valortotal?>,
		success:function(response){
			//meios de pagamento disponíveis
		},
		error:function(response){
			//tratamento do erro
		},
		complete:function(response){
			//tratamento comum para todas chamadas
			if (!response.error){				
				for(p in response.paymentMethods){
					if (response.paymentMethods[p].name == "BOLETO"){
						
					}
					if (response.paymentMethods[p].name == "CREDIT_CARD"){
						for (c in response.paymentMethods.CREDIT_CARD.options){
							var bandeira = response.paymentMethods.CREDIT_CARD.options[c];
							$("#bandeira").append("<option value='"+bandeira.code+"'>"+bandeira.displayName+"</option>");
						}						
					}
				}
				// Seta VISA como cartão padrão
				$("#bandeira").val(101);
			}
		}
	});

	$("#div-pagamento-cartaocredito #cpftitular,#div-pagamento-boleto #cpftitular").mask("999.999.999-99");
	$("#div-pagamento-cartaocredito #telefone,#div-pagamento-boleto #telefone").mask("(99) 99999-9999");

	$('#numerocartao').payment('formatCardNumber');
	$('#datavencimento').payment('formatCardExpiry');
	$('#codigoseguranca').payment('formatCardCVC');

	$("#numerocartao").blur(function(){
		if ($(this).val() == "") {
            $(this).parent().removeClass("has-error");
            $(this).css("background-color","#FFFFFF");
            $("#msg-erro-numerocartao").hide();
            $("#parcelamento").attr("readonly",true);
        }else {
            if (!$.payment.validateCardNumber(this.value)) {
                $(this).parent().addClass("has-error");
                $(this).css("background-color", "#ffe6e6");
                $("#msg-erro-numerocartao").html("Número do Cartão de Crédito é Inválido !");
                $("#msg-erro-numerocartao").show();
                return false;
            } else {
                $(this).parent().removeClass("has-error");
                $(this).css("background-color", "#FFFFFF");
                $("#msg-erro-numerocartao").hide();
            }
        }
        loaderParcelamento();
        var valor = this.value.replace(" ","");
        if (valor.length >= 6){
            var bin = valor.substring(0,6);
            PagSeguroDirectPayment.getBrand({
                cardBin:bin,
                success:function(response){

                },
                error:function(response){
                    //tratamento do erro
                    //bootbox.alert(response.error);
                    console.log(response.error);
                },
                complete:function(response) {
                    if (!response.error) {
                        if (response.brand.config.hasCvv) {
                            $("#codigoseguranca").removeAttr("readonly");
                            $("#codigoseguranca").attr("required", "required");
                        } else {
                            $("#codigoseguranca").attr("readonly", "readonly");
                            $("#codigoseguranca").removeAttr("required");
                        }
                        if (response.brand.config.hasDueDate) {
                            $("#datavencimento").removeAttr("readonly");
                            $("#datavencimento").attr("required", "required");
                        } else {
                            $("#datavencimento").attr("readonly", "readonly");
                            $("#datavencimento").removeAttr("required");
                        }
                        if (response.brand.config.hasPassword) {
                            $("#senha").removeAttr("readonly");
                            $("#senha").attr("required", "required");
                            $("#senha").parents(".form-group").show();
                        } else {
                            $("#senha").attr("readonly", "readonly");
                            $("#senha").removeAttr("required");
                            $("#senha").parents(".form-group").hide();
                        }
                        $("#bandeiracartao").val(response.brand.name);
                        parcelamento();
                    } else {
                        $("#numerocartao").parent().addClass("has-error");
                        $("#numerocartao").css("background-color", "#ffe6e6");
                        $("#parcelamento").html("");
                        $("#parcelamento").attr("readonly",true);
                    }
                }
            });
        }
	});
	function tokenCartao(){
		if ($("#datavencimento").val() == "" || $("#numerocartao").val() == "" || $("#codigoseguranca").val() == "") return false;

		var dtVenc = $("#datavencimento").val().split("/");
		var cartaonumero = $("#numerocartao").val();

		//parâmetro opcional para qualquer chamada
		var tokencartretorno = PagSeguroDirectPayment.createCardToken({
            cardNumber: replaceAll(cartaonumero," ",""),
            brand: $("#bandeiracartao").val(),
            cvv:$("#codigoseguranca").val(),
            expirationMonth:replaceAll(dtVenc[0]," ",""),
            expirationYear:replaceAll(dtVenc[1]," ",""),
            success:function(response){
                //token gerado, esse deve ser usado na chamada da API do Checkout Transparente
                $("#tokencartao").val(response.card.token);
                finalizarPedidoCartao();
            },
            error:function(response){
                //tratamento do erro
                if (response.error){
                    for(e in response.errors){
                        $("#msg-erro-pedido").html(e + " - " + errospagseguro[e]);
                    }
                    $("#msg-erro-pedido").show();
                }
            },
            complete:function(response){
                //tratamento comum para todas chamadas
            }
        });
	}

	function parcelamento(){
		PagSeguroDirectPayment.getInstallments({
			amount:<?=$valortotal?>,
			brand:$("#bandeiracartao").val(),
			success:function(response){
				//opções de parcelamento disponível
                $("#msg-erro-parcelamento").hide();
			},
			error:function(response){
				//tratamento do erro
                $("#parcelamento").html("");
                $("#parcelamento").attr("readonly",true);
                $("#msg-erro-parcelamento").html(response.error);
                $("#msg-erro-parcelamento").show();
			},
			complete:function(response){
				$("#parcelamento").html("");
				for (p in response.installments){
					for (i in response.installments[p]){
						var item = response.installments[p][i];
						var valoritem = item.installmentAmount;
						var valortotalitem = item.totalAmount;
						$("#parcelamento").append('<option value="' + item.quantity + '^' + valoritem.toFixed(2) + '">'+(item.quantity<10?"0":"") + item.quantity + ' x ' + valoritem.toLocaleString("pt-BR",{ style: "currency",currency: "BRL" }) + ' = ' + valortotalitem.toLocaleString("pt-BR",{ style: "currency",currency: "BRL" }) + '</option>');
					}
				}
				$("#parcelamento").css("width","100%");
				$("#loading-parcelamento").hide();
				$("#parcelamento").removeAttr("readonly");
                $("#msg-erro-parcelamento").hide();
				//tratamento comum para todas chamadas
			}
		});
	}
	$("#finalizar-cartaocredito").click(function(){
		var erro = "";
		$("#div-pagamento-cartaocredito .form-control[required]").each(function(){
			if ($(this).val() == "" || $(this).parent().hasClass("has-error")){
				erro = 1;
				$(this).parent().addClass("has-error");
				$(this).css("background-color","#ffe6e6");
				$(this).focus();
				return false;
			}
		});
		if (erro == ""){
			tokenCartao();
		}
	});
	function finalizarPedidoCartao(){
		$("#div-pagamento-cartaocredito .loading-finalizar").show();
		var cpf = $("#div-pagamento-cartaocredito #cpftitular").val();
		var parcelamento = $("#parcelamento").val();
		var titularcartao = $("#titularcartao").val();
		var telefone = $("#div-pagamento-cartaocredito #telefone").val();
        var errospagseguroescopo = errospagseguro;
		$.ajax({
			type:"POST",
			url:"<?=URL_LOJA?>index.php?controller=pagamento",
			data:{
				op:"pagar_com_cartaocredito",
				cpf:cpf,
				hash:identificador,
				token:$("#tokencartao").val(),
				qtde:parcelamento.split("^")[0],
				valor:parcelamento.split("^")[1],
				titular:titularcartao,
				soutitular:$("input[type=radio]:checked").val(),
				telefone:telefone
			},
			error:function(response){
				$("#div-pagamento-cartaocredito .pagamento-cartaocredito").hide(200);
				$("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").hide(100);
				$("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").val("0,00");
				$("#retorno-pagamento-cartao").html("<div class=\'alert alert-danger\' role=\'alert\'><b>Erro ao Finalizar Pedido </b> Pedimos desculpas pelo incoveniente, favor entrar em contato conosco ou tentar comprar mais tarde.</div>");
			},
			complete:function(retorno){
				try{
					var retFin = JSON.parse(retorno.responseText);
					var status = parseInt(retFin[0].status);
                    $("#retorno-pagamento-cartao").html(retFin[0].msg);
					if (status == 1 || status == 2 || status == 3){
						carrinho.esvaziar();
						$("#div-pagamento-cartaocredito .pagamento-cartaocredito").hide(200);
						$("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").hide(100);
						$("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").val("0,00");
						$("#etapas-checkout").hide();
						$("#btns-metodo-pagamento").hide();
						$(".btn-etapa").hide();
					}else{
                        $("#div-pagamento-cartaocredito .pagamento-cartaocredito").hide(200);
                        $("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").hide(100);
                        $("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").val("0,00");
						$("#btn-checkout-pagamento").addClass("btn-danger");
                        $("#lista-erro-pagseguro li").each(function(){
                            var codigoerro = parseInt($(this).find(".codigo-erro-pagseguro").html());
                            $(this).find(".msg-erro-pagseguro").html(errospagseguroescopo[codigoerro]);
                        });
					}
				}catch(e){
					$("#div-pagamento-cartaocredito .pagamento-cartaocredito").hide(200);
					$("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").hide(100);
					$("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").val("0,00");
					$("#retorno-pagamento-cartao").html("<div class=\'alert alert-danger\' role=\'alert\'><b>Erro ao Finalizar Pedido </b> Pedimos desculpas pelo incoveniente, favor entrar em contato conosco ou tentar comprar mais tarde.</div>");
                    $("#btn-checkout-pagamento").addClass("btn-danger");
                    debugger;
				}
			}
		});
	}
	$("#soutitularcartao1").click(function(){
		setaDadosUsuario();
	});
	$("#soutitularcartao2").click(function(){
		$("#titularcartao").val("");
		$("#div-pagamento-cartaocredito #cpftitular").val("");
		$("#div-pagamento-cartaocredito #telefone").val("");
		$(".form-control").parent().removeClass("has-error");
		$(".form-control").css("background-color","#FFFFFF");

		if ($("#titularcartao").val() == ''){
		    $("#parcelamento").html("");
            $("#parcelamento").attr("readonly",true);
        }
	});
	function setaDadosUsuario(){
		$("#div-pagamento-cartaocredito #titularcartao,#div-pagamento-boleto #titularcartao").val(usuario.nome);
		$("#div-pagamento-cartaocredito #cpftitular,#div-pagamento-boleto #cpftitular").val(usuario.cpf);
		$("#div-pagamento-cartaocredito #telefone,#div-pagamento-boleto #telefone").val(usuario.telefone);
	}
	$(".form-control[required]").blur(function(){
		if ($(this).val() != ""){
			if ($(this).attr("id") != "numerocartao" && $(this).attr("id") != "#datavencimento" && $(this).attr("id") != "#codigoseguranca"){
				$(this).parent().removeClass("has-error");
				$(this).css("background-color","#FFFFFF");
                $(this).parent().find(".msg-error-formgroup").hide();
			}
		}
	});
	$("#datavencimento").blur(function(){
		var validade = $(this).val();
		if (validade != '') {
            validade = validade.split("/");
            var mes =  validade[0].trim();
            var ano = validade[1].trim();
            if (mes.length != 2 || ano.length != 4){
                $("#datavencimento").parent().addClass("has-error");
                $("#datavencimento").css("background-color", "#ffe6e6");
                $("#msg-erro-datavencimento").html("Validade Incorreta ! Ex: 12/2030");
                $("#msg-erro-datavencimento").show();
                return false;
            }else{
                $("#msg-erro-datavencimento").hide();
                $("#msg-erro-datavencimento").html("");
                $("#datavencimento").parent().removeClass("has-error");
                $("#datavencimento").css("background-color","#FFFFFF");
            }
            if (!$.payment.validateCardExpiry(mes, ano)) {
                $(this).parent().addClass("has-error");
                $(this).css("background-color", "#ffe6e6");
                $("#msg-erro-datavencimento").html("Validade do Cartão de Crédito é Inválido !");
                $("#msg-erro-datavencimento").show();
                return false;
            } else {
                $(this).parent().removeClass("has-error");
                $(this).css("background-color", "#FFFFFF");
                $("#msg-erro-datavencimento").hide();
            }
        }else{
            $(this).parent().removeClass("has-error");
            $(this).css("background-color", "#FFFFFF");
            $("#msg-erro-datavencimento").hide();
        }
	});
	$("#codigoseguranca").blur(function(){
	    if ($(this).val() == ''){
            $(this).parent().removeClass("has-error");
            $(this).css("background-color", "#FFFFFF");
            $("#msg-erro-codigoseguranca").hide();
        }else {
            if (!$.payment.validateCardCVC($(this).val())) {
                $(this).parent().addClass("has-error");
                $(this).css("background-color", "#ffe6e6");
                $("#msg-erro-codigoseguranca").html("Código de Segurança do Cartão de Crédito é Inválido !");
                $("#msg-erro-codigoseguranca").show();
                return false;
            } else {
                $(this).parent().removeClass("has-error");
                $(this).css("background-color", "#FFFFFF");
                $("#msg-erro-codigoseguranca").hide();
            }
        }
	});
	$("#div-pagamento-cartaocredito #cpftitular").blur(function(){
		if (!validarCPF($(this).val())){
			$(this).parent().addClass("has-error");
			$(this).css("background-color","#ffe6e6");
            $("#div-pagamento-cartaocredito #msg-erro-cpftitular").html("Número do Cartão de Crédito é Inválido !");
            $("#div-pagamento-cartaocredito #msg-erro-cpftitular").show();
		}else{
			$(this).parent().removeClass("has-error");
			$(this).css("background-color","#FFFFFF");
            $("#div-pagamento-cartaocredito #msg-erro-cpftitular").hide();
		}
	});
	function loaderParcelamento(){
		$("#parcelamento").html("<option value=''>Carregando Parcelamento . . .</option>");
		$("#parcelamento").css("width","90%");
		$("#loading-parcelamento").show();
	}
	$("#btn-div-boleto").click(function(e){
	    e.preventDefault();
		e.stopPropagation();

		$("#div-pagamento-cartaocredito .pagamento-cartaocredito").hide();
		$("#div-pagamento-boleto").show();
		$("#btn-div-cartao").removeClass("active");
		$("#retorno-pagamento-cartao").hide();
		$("#retorno-pagamento-boleto").show();
	});
	$("#btn-div-cartao").click(function(e){
		e.preventDefault();
		e.stopPropagation();		
		$("#div-pagamento-cartaocredito .pagamento-cartaocredito").show();
		$("#div-pagamento-boleto").hide();
		$("#btn-div-boleto").removeClass("active");
		$("#retorno-pagamento-cartao").show();
		$("#retorno-pagamento-boleto").hide();
	});
	$("#finalizar-boleto").click(function(){		
		var erro = "";
		$("#div-pagamento-boleto .form-control[required]").each(function(){
			if ($(this).val() == "" || $(this).parent().hasClass("has-error")){
				erro = 1;
				$(this).parent().addClass("has-error");
				$(this).css("background-color","#ffe6e6");
				$(this).focus();
				return false;
			}
		});		
		if (erro == ""){			
			gerarBoleto();			
		}
	});
	function  gerarBoleto(){
		$("#div-pagamento-boleto .loading-finalizar").show();
		var cpf = $("#div-pagamento-boleto #cpftitular").val();
		var telefone = $("#div-pagamento-boleto #telefone").val();

		$.ajax({
			type:"POST",
			url:"<?=URL_LOJA?>index.php?controller=pagamento",
			data:{
				op:"pagar_com_boleto",
				cpf:cpf,
				hash:identificador,
				valor:<?=$valortotal?>,
				soutitular:"S",
				telefone:telefone
			},
			error:function(){
				$("#div-pagamento-boleto form").hide(200);
				$("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").hide(100);
				$("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").val("0,00");
				$("#retorno-pagamento-boleto").html("<div class=\'alert alert-danger\' role=\'alert\'><b>Erro ao Finalizar Pedido </b> Pedimos desculpas pelo incoveniente, favor entrar em contato conosco ou tentar comprar mais tarde.</div>");
			},
			complete:function(retorno){				
				try{
					var retFin = JSON.parse(retorno.responseText);
					var status = parseInt(retFin[0].status);
					if (status == 1){
						carrinho.esvaziar();
						$("#div-pagamento-boleto form").hide(200);
						$("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").hide(100);
						$("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").val("0,00");
						$("#etapas-checkout").hide();
						window.open(retFin[0].link,"_blank");
						$("#btns-metodo-pagamento").hide();
						$(".btn-etapa").hide();
					}else{
						$("#btn-checkout-pagamento").addClass("btn-danger");
					}
					$("#retorno-pagamento-boleto").html(retFin[0].msg);
				}catch(e){
					$("#div-pagamento-boleto form").hide(200);
					$("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").hide(100);
					$("#valortotalcompra-pagamento,#valorsubtotal-pagamento,#valorfrete-pagamento").val("0,00");
					$("#retorno-pagamento-boleto").html("<div class=\'alert alert-danger\' role=\'alert\'><b>Erro ao Finalizar Pedido </b> Pedimos desculpas pelo incoveniente, favor entrar em contato conosco ou tentar comprar mais tarde.</div>");					
				}
			}
		});		
	}
</script>