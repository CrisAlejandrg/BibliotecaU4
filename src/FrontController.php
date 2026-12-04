<?php
class FrontController
{
    private $prefix;

    public function __construct()
    {
        $scriptDir = dirname($_SERVER["SCRIPT_NAME"] ?? "");
        $this->prefix = ($scriptDir === "/" || $scriptDir === "\\" || $scriptDir === ".")
            ? ""
            : rtrim(str_replace("\\", "/", $scriptDir), "/");
    }

    public function getRoute()
    {
        $path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH) ?? "/";
        $route = str_replace($this->prefix, "", $path);

        if ($route === "") {
            $route = "/";
        } elseif ($route !== "/") {
            $route = rtrim($route, "/");
        }

        switch ($route) {
            case "/metricas":
                require_once("./view/metricas.php");
                break;
            case "/inicio":
                require_once("./view/inicio.php");
                break;
            case "/noticias":
                require_once("./view/noticias.php");
                break;

            case "/author":
            case "/author/main":
                ControllerAuthor::getInstance()->main();
                break;
            case "/author/new":
                ControllerAuthor::getInstance()->new();
                break;
            case "/author/edit":
                ControllerAuthor::getInstance()->edit();
                break;
            case "/author/delete":
                ControllerAuthor::getInstance()->delete();
                break;

            case "/book":
            case "/book/main":
                ControllerBook::getInstance()->main();
                break;
            case "/book/new":
                ControllerBook::getInstance()->new();
                break;
            case "/book/edit":
                ControllerBook::getInstance()->edit();
                break;
            case "/book/delete":
                ControllerBook::getInstance()->delete();
                break;

            case "/user":
            case "/user/main":
                ControllerUser::getInstance()->main();
                break;
            case "/user/new":
                ControllerUser::getInstance()->new();
                break;
            case "/user/edit":
                ControllerUser::getInstance()->edit();
                break;
            case "/user/delete":
                ControllerUser::getInstance()->delete();
                break;
            case "/user/login":
                ControllerUser::getInstance()->login();
                break;
            case "/user/logout":
                ControllerUser::getInstance()->logout();
                break;

            case "/category":
            case "/category/main":
                ControllerCategory::getInstance()->main();
                break;
            case "/category/new":
                ControllerCategory::getInstance()->new();
                break;
            case "/category/edit":
                ControllerCategory::getInstance()->edit();
                break;
            case "/category/delete":
                ControllerCategory::getInstance()->delete();
                break;

            case "/member":
            case "/member/main":
                ControllerMember::getInstance()->main();
                break;
            case "/member/new":
                ControllerMember::getInstance()->new();
                break;
            case "/member/edit":
                ControllerMember::getInstance()->edit();
                break;
            case "/member/delete":
                ControllerMember::getInstance()->delete();
                break;

            case "/loan":
            case "/loan/main":
                ControllerLoan::getInstance()->main();
                break;
            case "/loan/new":
                ControllerLoan::getInstance()->new();
                break;
            case "/loan/edit":
                ControllerLoan::getInstance()->edit();
                break;
            case "/loan/delete":
                ControllerLoan::getInstance()->delete();
                break;

            default:
                require_once("./view/inicio.php");
        }
    }
}