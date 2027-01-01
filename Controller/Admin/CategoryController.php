<?php
require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";
require_once __DIR__ . "/../../Model/Admin/CategoryModel.php";

class CategoryController {
    private $categoryModel;
    private $allowedStatuses = ["Active", "Inactive"];

    public function __construct() {
        $this->categoryModel = new CategoryModel();
    }

    public function index() {
        return $this->categoryModel->getAllCategories();
    }

    public function getCategory($categoryId) {
        return $this->categoryModel->getCategoryById($categoryId);
    }

    public function handlePost() {
        postOnly();
        $action = (isset($_POST["action"]) && is_string($_POST["action"]) ? trim($_POST["action"]) : "");

        if ($action === "save") {
            $categoryId = ((int) ($_POST["category_id"] ?? 0) > 0 ? (int) ($_POST["category_id"] ?? 0) : 0);
            $name = (isset($_POST["category_name"]) && is_string($_POST["category_name"]) ? trim($_POST["category_name"]) : "");
            $description = (isset($_POST["description"]) && is_string($_POST["description"]) ? trim($_POST["description"]) : "");
            $status = (isset($_POST["category_status"]) && is_string($_POST["category_status"]) ? trim($_POST["category_status"]) : "");

            if ($name === "" || strlen($name) > 100) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Enter a valid category name (max 100 characters)."];
                header("Location: ../../View/Admin/manage_categories.php"); exit;
            }
            if (!in_array($status, $this->allowedStatuses, true)) { $status = "Active"; }
            if ($this->categoryModel->nameExists($name, $categoryId)) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "A category with that name already exists."];
                header("Location: ../../View/Admin/manage_categories.php"); exit;
            }

            if ($categoryId > 0) {
                $ok = $this->categoryModel->updateCategory($categoryId, $name, $description, $status);
                $_SESSION["flash_messages"][] = ["type" => $ok ? "success" : "error", "message" => $ok ? "Category updated successfully." : "Could not update category."];
            } else {
                $ok = $this->categoryModel->createCategory($name, $description, $status);
                $_SESSION["flash_messages"][] = ["type" => $ok ? "success" : "error", "message" => $ok ? "Category created successfully." : "Could not create category."];
            }
            header("Location: ../../View/Admin/manage_categories.php"); exit;
        }

        if ($action === "delete") {
            $categoryId = ((int) ($_POST["category_id"] ?? 0) > 0 ? (int) ($_POST["category_id"] ?? 0) : 0);
            if ($categoryId === 0) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Invalid category ID."];
            } else {
                $res = $this->categoryModel->deleteCategory($categoryId);
                $_SESSION["flash_messages"][] = $res === "deleted"
                    ? ["type" => "success", "message" => "Category deleted successfully."]
                    : ["type" => "error", "message" => "Cannot delete this category because products belong to it."];
            }
            header("Location: ../../View/Admin/manage_categories.php"); exit;
        }
    }
}
