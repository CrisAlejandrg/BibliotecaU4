<?php
//interconectar la vista con el repositorio
//logica de negocio
abstract class Controller
{
    protected ?Repository $repository = null;

    public function getRepository(): Repository
    {
        return $this->repository;
    }

    protected abstract function validate(object $object): bool;

    public function save($object): bool
    {
        try {
            if ($this->validate($object)) {
                return $this->repository->save($object);
            }
            return false;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error(
                "Se ha generado un error al procesar la funcion save",
                ["error" => $ex->getMessage(), "clase" => get_class($this)]
            );
            throw $ex;
        }
    }

    protected function redirect(string $path): void
    {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $url = $base . '/' . ltrim($path, '/');

        if (!headers_sent()) {
            header("Location: " . $url);
        } else {
            echo '<script>window.location.href = ' . json_encode($url) . ';</script>';
        }
        exit;
    }

    protected function requireAuth(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION["login"]) || (int)$_SESSION["login"] !== 1) {
            $this->redirect("user/login");
        }
    }
}
?>