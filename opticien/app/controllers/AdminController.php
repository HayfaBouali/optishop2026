<?php
// app/controllers/AdminController.php
// Contrôleur d'administration pour la gestion de l'interface opticien

class AdminController extends Controller {
    
    /**
     * Affiche le tableau de bord d'administration (Réservé au rôle 'admin')
     */
    public function dashboard() {
        // Contrôle d'accès strict par rôle
        $this->requireRole('admin');
        
        $this->render('admin_dashboard', [
            'title' => 'Dashboard Administrateur'
        ]);
    }
}
