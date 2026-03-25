<?php
 
       if(empty($participantes)){
        echo"<p>Nenhum Participante encontrado</p>";
        echo "<a href ='View/Participante/cadastrarParticipante.php'>Cadastrar Participante</a>";
        return;
       }
echo "<div class='container'>";
       echo"<table class='tabela'>";
       echo "<tr class='primeiralinha'><th><a href ='View/Participante/cadastrarParticipante.php'>Cadastrar</a></th><th colspan='7' class='par'>PARTICIPANTES</th></tr>";
       echo "<tr> <th>ID</th> <th>Nome</th> <th>Email</th> <th>Telefone</th> <th>Ações</th> </tr>";

       foreach($participantes as $participante){
        $id = $participante['id'];
        echo "<tr>";
        echo "<td>{$id}</td>";
        echo "<td> {$participante['nome']}</td>";
        echo "<td> {$participante['email']}</td>";
        echo"<td> {$participante ['telefone']}</td>";
        echo "<td>
            <a href = 'View/Participante/editarParticipante.php?id={$id}'>Editar</a> | 
            <a href = 'View/Participante/deletarParticipante.php?id={$id}' onclick=\"return confirm('Tem certeza que deseja excluir este participante?')\">Deletar</a> 
            </td>";
        echo"</tr>";

       }
       echo"</table></br></br>";

echo"</div>";
?>