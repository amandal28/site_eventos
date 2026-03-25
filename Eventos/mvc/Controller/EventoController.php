<?php

require_once "C:/Turma2/xampp/htdocs/Eventos/mvc/Model/EventoModel.php";
require_once "C:/Turma2/xampp/htdocs/Eventos/mvc/Model/ParticipanteModel.php";


class EventoController{

    private $EventoModel;
    private $ParticipanteModel;

    public function __construct($pdo){
        $this->EventoModel = new EventoModel( $pdo);
        $this->ParticipanteModel = new ParticipanteModel($pdo);
    }

    public function listarEvento (){
        $eventos = $this->EventoModel->buscarTodos();
        include_once "C:/Turma2/xampp/htdocs/Eventos/mvc/View/Eventos/listarEvento.php";
        return;
    }
    public function cadastrarEvento ($nome, $descricao, $data, $horario , $local, $max_participante){
        return $this->EventoModel-> cadastrarEvento($nome,$descricao,$data, $horario, $local, $max_participante);
    }

    public function editarEvento ($nome,$descricao,$data,$horario,$local, $max_participante, $id){
        $this->EventoModel->editarEvento($nome,$descricao,$data,$horario,$local, $max_participante, $id);
    }   

    public function buscarEvento($id){
        return $this->EventoModel->buscarEvento($id); 
    }

    public function deletarEvento ($id){
        $evento = $this->EventoModel->deletarEvento($id); 
        return $evento;

    }

    public function inscrever($id_evento, $id_participante){

   
    if(!$this->ParticipanteModel->buscarPorId($id_participante)){
        return 'Participante não encontrado';
    }


    if($this->EventoModel->jaInscrito($id_evento, $id_participante)){
        return 'Participante já inscrito neste evento';
    }

    $total = $this->EventoModel->contarInscritos($id_evento);
    $evento = $this->EventoModel->buscarEvento($id_evento);

    if($total >= $evento['max_participante']){
        return 'Evento lotado';
    }

  
    $this->EventoModel->cadastrarTabelaAuxiliar($id_evento, $id_participante);

    return 'Inscrição realizada com sucesso';
}

}
