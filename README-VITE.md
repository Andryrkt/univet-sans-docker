# Configuration Vite + React + Stimulus + Symfony

Ce projet utilise Vite comme bundler pour React, Stimulus et Symfony.

## 🚀 Démarrage rapide

### 1. Installation des dépendances
```bash
npm install
composer install
```

### 2. Développement
```bash
# Terminal 1: Serveur Vite (développement)
npm run dev

# Terminal 2: Serveur Symfony
symfony server:start
```

### 3. Production
```bash
# Build des assets
npm run build

# Serveur Symfony en production
symfony server:start --no-tls
```

## 📁 Structure des fichiers

```
assets/
├── app.js                 # Point d'entrée principal
├── react-init.js          # Initialisation React
├── components/            # Composants React
│   └── HelloReact.jsx
├── controllers/           # Contrôleurs Stimulus
│   ├── csrf_protection_controller.js
│   └── hello_controller.js
└── styles/
    └── app.css           # Styles CSS

src/
├── Service/
│   └── ViteAssetService.php    # Service pour gérer les assets Vite
└── Twig/
    └── ViteExtension.php       # Extension Twig pour Vite

templates/
├── base.html.twig         # Template de base avec Vite
└── demo.html.twig         # Page de démo
```

## 🛠️ Utilisation

### Composants React
```html
<!-- Dans un template Twig -->
<div data-react="HelloReact"></div>
```

### Contrôleurs Stimulus
```html
<!-- Dans un template Twig -->
<div data-controller="hello">
    <input data-hello-target="name">
    <button data-action="click->hello#greet">Cliquer</button>
</div>
```

### Assets Vite
```twig
<!-- Dans un template Twig -->
<script type="module" src="{{ vite_asset('app.js') }}"></script>
```

## ⚙️ Configuration

- **vite.config.js** : Configuration Vite
- **src/Service/ViteAssetService.php** : Service Symfony pour Vite
- **src/Twig/ViteExtension.php** : Fonctions Twig pour Vite

## 🔧 Commandes utiles

```bash
# Développement
npm run dev              # Serveur Vite
npm run build            # Build production
npm run preview          # Aperçu build

# Symfony
symfony server:start     # Serveur Symfony
symfony console cache:clear  # Vider le cache
```

## 📝 Notes

- Le serveur Vite fonctionne sur le port 5173
- Les assets sont servis depuis `/build/` en production
- React et Stimulus coexistent dans la même application
- Hot Module Replacement (HMR) activé en développement
