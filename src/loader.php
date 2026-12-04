<?php
/*
Este archivo tiene como fianalidad realizar la carga de todas las clases necesarias para
Ejecutar el proyecto
*/
/*cargamos controlador de vistas */
require_once("./src/FrontController.php");
/*Cargar utilidades */
require_once("./src/utils/SimpleLogger.php");
/*Cargando persistencia */
require_once("./src/persistence/MyConnection.php");

/*cargando entidades */
require_once("./src/persistence/entity/User.php");
require_once("./src/persistence/entity/Author.php");
require_once("./src/persistence/entity/Book.php");
require_once("./src/persistence/entity/Category.php");
require_once("./src/persistence/entity/Member.php");
require_once("./src/persistence/entity/Loan.php");

/* Cargando respositorios */
require_once("./src/persistence/repository/Repository.php");
require_once("./src/persistence/repository/RepositoryUser.php");
require_once("./src/persistence/repository/RepositoryAuthor.php");
require_once("./src/persistence/repository/RepositoryBook.php");
require_once("./src/persistence/repository/RepositoryCategory.php");
require_once("./src/persistence/repository/RepositoryMember.php");
require_once("./src/persistence/repository/RepositoryLoan.php");

/* Cargando Controladores */
require_once("./src/controller/Contoller.php");
require_once("./src/controller/ControllerUser.php");
require_once("./src/controller/ControllerAuthor.php");
require_once("./src/controller/ControllerBook.php");
require_once("./src/controller/ControllerCategory.php");
require_once("./src/controller/ControllerMember.php");
require_once("./src/controller/ControllerLoan.php");

/*
El segundo objetivo de este archivo es crear las Instancias de las clases que vamos a
estar ocupando
*/

/*
Cargando instancias de controladores de vista
*/
$frontController = new FrontController();
SimpleLogger::getInstance()->info("Se ha probado la conexión con exito",[]);

/*Cargar instancia de utilerias */
SimpleLogger::getInstance()->info("Se ha creado el logger con exito",[]);

/*cargar  la instacia de presistencia */
MyConnetion::getInstance()->connect();
SimpleLogger::getInstance()->info("Se ha probado la conexión con exito",[]);

?>