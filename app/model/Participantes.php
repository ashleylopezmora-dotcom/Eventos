<?php
namespace App\Eventos\Model;

use App\Eventos\Config\Connect\ConnectDB;

class Participantes extends ConnectDB {
    
    // Atributos de la clase
    private $id;
    private $cedula;
    private $nombre;
    private $email;
    private $estado;

 public function __construct() {
            parent::__construct();

            $this->conex = $this->getConnection();
        }

 public function getAllParticipantes() {
            $consult = $this->conex->prepare("SELECT * FROM participantes WHERE estado = 1");
            $consult->execute();
            $users = $consult->fetchAll();
            return $users;
        }

        public function addParticipantes (int $id, string $nombre, string $cedula, string $email, string $estado) {
            $this->id = $id;
            $this->nombre = $nombre;
            $this->cedula = $cedula;
            $this->email = $email;
            $this->estado = $estado;

            return $this->registerParticipantes();
        }

        private function registerParticipantes() {
            $query = "INSERT INTO participantes (id, nombre, cedula, email, estado) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->conex->prepare($query);

            // Vincular los parámetros
            $stmt->bindValue(1, $this->id);
            $stmt->bindValue(2, $this->nombre);
            $stmt->bindValue(3, $this->cedula);
            $stmt->bindValue(4, $this->email);
            $stmt->bindValue(5, $this->estado);
            $result = $stmt->execute();

            // Ejecutar la consulta
            if ($result) {
                return "<script>alert('Participante registrado exitosamente');</script>";
            } else {
                return "<script>alert('Registro Invalido, Intente nuevamente');</script>";
            }
        }

        public function getParticipanteById(int $id) {
            $stmt = $this->conex->prepare("SELECT * FROM participantes WHERE id = ?");
            $stmt->bindValue(1, $id);
            $stmt->execute();
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        }

        public function updateParticipante(int $id, string $nombre, string $cedula, string $email, string $estado) {
            $query = "UPDATE participantes SET nombre = ?, cedula = ?, email = ?, estado = ? WHERE id = ?";
            $stmt = $this->conex->prepare($query);
            $stmt->bindValue(1, $nombre);
            $stmt->bindValue(2, $cedula);
            $stmt->bindValue(3, $email);
            $stmt->bindValue(4, $estado);
            $stmt->bindValue(5, $id);
            
            $result = $stmt->execute();
            return $result ? "<script>alert('Participante actualizado exitosamente');</script>" : "<script>alert('Error al actualizar');</script>";
        }

        public function deleteParticipantes(int $id) {
            $this->id = $id;
            return $this->deleteParticipantesById();
        }

        private function deleteParticipantesById() {
            try {
                // Preparar la consulta SQL
                $query = "UPDATE `participantes` SET estado = 0 WHERE id = ?";
                $delete = $this->conex->prepare($query);

                // Vincular el parámetro
                $delete->bindValue(1, $this->id);
                // Ejecutar la consulta
                $delete->execute();
                
                return "Participante eliminado exitosamente";
            } catch (\PDOException $e) {
                return "Error al eliminar al participante: " . $e->getMessage();
            }
        }
    }

?>