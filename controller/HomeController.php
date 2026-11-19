<?php
require_once __DIR__ . '/Controller.php';

class HomeController extends Controller {

    /**
     * Page d'accueil.
     * Passe par render() pour que la vue sache si un utilisateur est connecté.
     */
    public function index(): void {
        $this->render('index');
    }
}
