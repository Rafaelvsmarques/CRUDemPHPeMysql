<?php
switch ($_REQUEST["acao"]) {
    case 'cadastrar':
        // Captura os dados do formulário
        $nome = $_POST["nome"];
        $email = $_POST["email"];
        $senha = md5($_POST["senha"], PASSWORD_DEFAULT);
        $data_nasc = $_POST["data_nasc"];

        include("config.php");

        
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, data_nasc) VALUES (?, ?, ?, ?)");

        
        $stmt->bind_param("ssss", $nome, $email, $senha, $data_nasc);

        // Executa o comando preparado (INSERT, UPDATE, DELETE, etc) e verifica se deu certo
       
        if ($stmt->execute()) {
            
            print "<script>alert('Usuário cadastrado com sucesso!');</script>";

            
            print "<script>location.href='?page=listar';</script>";
        } else {
            
            print "<script>alert('Erro ao cadastrar: " . $stmt->error . "');</script>";
        }

        break;

    case 'editar':
        $nome = $_POST["nome"];
        $email = $_POST["email"];
        $senha = md5($_POST["senha"], PASSWORD_DEFAULT);
        $data_nasc = $_POST["data_nasc"];

        

        $sql = "UPDATE usuarios SET 
        nome='{$nome}',
        email='{$email}',
        senha='{$senha}',
        data_nasc='{$data_nasc}'
                WHERE 

        id=" .$_REQUEST["id"];

        $res = $conn->query($sql);

        if ($res==true) {
            print "<script>alert('Usuário editado com sucesso!');</script>";
            print "<script>location.href='?page=listar';</script>";
        } else {
            print "<script>alert('Não foi possivel editar');</script>";
            print"<script>location.href='?page=listar';</script>";
        }

        break;

    
    case 'excluir':
       
        $sql = "DELETE FROM usuarios WHERE id=".$_REQUEST["id"];

        $res = $conn->query($sql);

          if ($res==true) {
            print "<script>alert('Usuário excluido com sucesso!');</script>";
            print "<script>location.href='?page=listar';</script>";
        } else {
            print "<script>alert('Não foi possivel excluir');</script>";
            print"<script>location.href='?page=listar';</script>";
        }

        break;

}
?>
