// Configuration Stimulus simplifiée
import { Application } from '@hotwired/stimulus';

// Import des contrôleurs Stimulus existants
import CsrfProtectionController from './controllers/csrf_protection_controller.js';
import HelloController from './controllers/hello_controller.js';

// Création de l'application Stimulus
const app = Application.start();

// Enregistrement des contrôleurs Stimulus
app.register('csrf-protection', CsrfProtectionController);
app.register('hello', HelloController);
