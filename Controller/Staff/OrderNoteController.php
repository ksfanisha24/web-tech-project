<?php
require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";
require_once __DIR__ . "/../../Model/Staff/OrderNoteModel.php";

class OrderNoteController {
    private $noteModel;

    public function __construct() {
        $this->noteModel = new OrderNoteModel();
    }

    public function index($orderIdFilter = 0) {
        return [
            "orders" => $this->noteModel->getAllOrdersShort(),
            "notes" => $this->noteModel->getAllNotes($orderIdFilter)
        ];
    }

    public function handlePost($staffId) {
        postOnly();
        $action = (isset($_POST["action"]) && is_string($_POST["action"]) ? trim($_POST["action"]) : "");

        if ($action === "add") {
            $orderId = ((int) ($_POST["order_id"] ?? 0) > 0 ? (int) ($_POST["order_id"] ?? 0) : 0);
            $noteText = (isset($_POST["note_text"]) && is_string($_POST["note_text"]) ? trim($_POST["note_text"]) : "");

            if ($orderId === 0 || $noteText === "") {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Please select an order and enter a note."];
            } elseif ($this->noteModel->addNote($orderId, $staffId, $noteText)) {
                $_SESSION["flash_messages"][] = ["type" => "success", "message" => "Processing note added."];
            } else {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Could not save processing note."];
            }
            header("Location: ../../View/Staff/processing_notes.php" . ($orderId > 0 ? "?order_id=" . $orderId : "")); exit;
        }

        if ($action === "delete") {
            $noteId = ((int) ($_POST["note_id"] ?? 0) > 0 ? (int) ($_POST["note_id"] ?? 0) : 0);
            if ($noteId > 0 && $this->noteModel->deleteNote($noteId)) {
                $_SESSION["flash_messages"][] = ["type" => "success", "message" => "Processing note deleted."];
            } else {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Could not delete processing note."];
            }
            header("Location: ../../View/Staff/processing_notes.php"); exit;
        }
    }
}
