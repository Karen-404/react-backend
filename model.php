<?php

// Capa de persistencia — lee y escribe las tareas en un archivo JSON.

class Model {

    private $filePath;

    public function __construct() {
        // El archivo JSON vive al lado de este .php
        $this->filePath = __DIR__ . "/tasks.json";
    }

    // Lee el JSON del disco y lo convierte en un array de PHP
    private function readTasks() {
        // Si el archivo no existe, creamos 5 tareas por defecto
        if (!file_exists($this->filePath)) {
            $defaults = [
                ["id" => 1, "text" => "Calificar Foro", "completed" => false],
                ["id" => 2, "text" => "Revisar Tareas", "completed" => false],
                ["id" => 3, "text" => "Escribir papers", "completed" => false],
                ["id" => 4, "text" => "Hacer oficios", "completed" => false],
                ["id" => 5, "text" => "Hacer Tareas", "completed" => false],
            ];
            // Las escribimos al disco y las devolvemos
            $this->writeTasks($defaults);
            return $defaults;
        }

        // Si existe, lo leemos y convertimos el JSON a array asociativo
        $json = file_get_contents($this->filePath);
        return json_decode($json, true);
    }

    // Toma un array de PHP, lo convierte a JSON y lo escribe al archivo
    private function writeTasks($tasks) {
        $json = json_encode($tasks);
        file_put_contents($this->filePath, $json);
    }

    // --- GET: devuelve todas las tareas ---
    public function getTasks() {
        return $this->readTasks();
    }

    // --- POST: agrega una tarea nueva ---
    public function addTask($text) {
        $tasks = $this->readTasks();

        $maxId = 0;
        foreach ($tasks as $t) {
            if ($t["id"] > $maxId) {
                $maxId = $t["id"];
            }
        }

        $nueva_tarea = [
            "id" => $maxId + 1,
            "text" => $text,
            "completed" => false,
        ];

        $tasks[] = $nueva_tarea;
        $this->writeTasks($tasks);

        return $nueva_tarea;
    }

    // --- DELETE: elimina una tarea por id 
    public function deleteTask($id) {
        $tasks = $this->readTasks();

        $filtered = array_values(array_filter($tasks, function ($t) use ($id) {
            return $t["id"] !== (int)$id;
        }));

        $this->writeTasks($filtered);
        return true;
    }
}
