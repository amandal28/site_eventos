<?php

class EventoModel{

    private  $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    
    public function buscarTodos(){
        $stmt = $this->pdo->query('SELECT * FROM eventos');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cadastrarEvento ($nome,$descricao,$data,$horario,$local, $max_participante){
        $sql = "INSERT INTO eventos (nome, descricao, data, horario, local, max_participante)
             VALUES (:nome, :descricao, :data, :horario, :local, :max_participante)";
        $stmt = $this ->pdo->prepare($sql);
        return $stmt->execute([
            ':nome'=> $nome,
            ':descricao'=> $descricao,
            ':data'=> $data,
            ':horario'=> $horario,
            ':local'=> $local,
            ':max_participante'=> $max_participante
            
        ]);
    }

    public function buscarEvento($id){
        $stmt = $this->pdo->query("SELECT * FROM eventos WHERE id = $id");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function editarEvento ($nome,$descricao,$data,$horario,$local, $max_participante, $id){
        $sql = "UPDATE eventos SET nome=?, descricao=?, data=?, horario=?, local=?, max_participante=? WHERE id=?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nome,$descricao,$data,$horario,$local, $max_participante, $id]);
    }

    
    public function deletarEvento ($id){
        $sql = "DELETE FROM eventos WHERE id = ?";
        $stmt = $this ->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function jaInscrito($id_evento, $id_participante){
    $sql = "SELECT * FROM inscricao  
            WHERE id_evento = :id_evento 
            AND id_participante = :id_participante";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        ':id_evento' => $id_evento,
        ':id_participante' => $id_participante
    ]);

    return $stmt->fetch(); // se tiver resultado = já inscrito
}

public function contarInscritos($id_evento){
    $sql = "SELECT COUNT(*) as total FROM inscricao WHERE id_evento = :id_evento";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([':id_evento' => $id_evento]);

    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    return $resultado['total'];
}

public function cadastrarTabelaAuxiliar($id_evento, $id_participante){
    $sql = "INSERT INTO inscricao (id_evento, id_participante) VALUES (:id_evento, :id_participante)";
    $stmt = $this ->pdo->prepare($sql);
    return $stmt->execute([
        ':id_evento'=> $id_evento,
        ':id_participante'=> $id_participante
    ]);


}
}