import './bootstrap.js';
import './styles/app.css';
import './react-init.ts';

// Import de Stimulus
import { Application } from '@hotwired/stimulus';

// Import des contrôleurs Stimulus existants
import CsrfProtectionController from './controllers/csrf_protection_controller.js';
import HelloController from './controllers/hello_controller.js';

// Création de l'application Stimulus
const application: Application = Application.start();

// Enregistrement des contrôleurs Stimulus
application.register('csrf-protection', CsrfProtectionController);
application.register('hello', HelloController);

console.log('Application Vite + React + Stimulus + Symfony chargée ! 🚀');