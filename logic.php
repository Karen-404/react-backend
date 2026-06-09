<?php

require_once "model.php";

// Capa de lógica de negocio.
// Por ahora es un pasamanos: recibe el pedido y se lo pasa al Model.
class Logic {

    private $repository;

    public function __construct() {
        $this->repository = new Model();
    }

    // GET: pide la lista al Model y la devuelve tal cual
    public function listTasks() {
        return $this->repository->getTasks();
    }

    // POST: pasa el texto a Model para que lo guarde y devuelve la tarea creada
    public function addTask($text) {
        return $this->repository->addTask($text);
    }

    // DELETE: pasa el id a Model para que lo borre del JSON
    public function deleteTask($id) {
        return $this->repository->deleteTask($id);
    }
}
