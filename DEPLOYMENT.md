# Guide de Déploiement - UniVet

Ce guide vous accompagne dans le déploiement de votre application Symfony UniVet en production.

## 📋 Prérequis

- Serveur web (Apache ou Nginx)
- PHP 8.2 ou supérieur
- Composer
- Node.js et npm
- Base de données (MySQL, PostgreSQL ou SQLite)

## 🚀 Étapes de déploiement

### 1. Préparation du serveur

#### Installation des dépendances système
```bash
# Ubuntu/Debian
sudo apt update
sudo apt install nginx php8.2-fpm php8.2-cli php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip composer nodejs npm

# CentOS/RHEL
sudo yum install nginx php-fpm php-cli php-mysql php-xml php-mbstring php-curl php-zip composer nodejs npm
```

### 2. Configuration de l'application

#### Cloner le projet
```bash
git clone <votre-repo> /var/www/univet
cd /var/www/univet
```

#### Installer les dépendances
```bash
# Dépendances PHP
composer install --no-dev --optimize-autoloader

# Dépendances Node.js
npm install

# Build des assets
npm run build
```

#### Configuration des variables d'environnement
```bash
# Copier le fichier d'exemple
cp env.prod .env

# Éditer le fichier .env avec vos paramètres
nano .env
```

**Variables importantes à configurer :**
```env
APP_ENV=prod
APP_DEBUG=0
APP_SECRET=votre_secret_ultra_securise_ici
DATABASE_URL="mysql://user:password@localhost:3306/univet"
MAILER_DSN="smtp://user:password@smtp.example.com:587"
```

#### Configuration de la base de données
```bash
# Créer la base de données
php bin/console doctrine:database:create

# Exécuter les migrations
php bin/console doctrine:migrations:migrate --no-interaction

# Charger les fixtures (optionnel)
php bin/console doctrine:fixtures:load --no-interaction
```

#### Optimisation du cache
```bash
# Vider le cache
php bin/console cache:clear --env=prod

# Optimiser le cache
php bin/console cache:warmup --env=prod
```

### 3. Configuration du serveur web

#### Option A : Apache

1. **Activer les modules nécessaires :**
```bash
sudo a2enmod rewrite
sudo a2enmod headers
sudo a2enmod expires
sudo a2enmod deflate
```

2. **Créer un Virtual Host :**
```bash
sudo nano /etc/apache2/sites-available/univet.conf
```

```apache
<VirtualHost *:80>
    ServerName votre-domaine.com
    DocumentRoot /var/www/univet/public
    
    <Directory /var/www/univet/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/univet_error.log
    CustomLog ${APACHE_LOG_DIR}/univet_access.log combined
</VirtualHost>
```

3. **Activer le site :**
```bash
sudo a2ensite univet.conf
sudo systemctl reload apache2
```

#### Option B : Nginx

1. **Copier la configuration :**
```bash
sudo cp nginx.conf /etc/nginx/sites-available/univet
sudo ln -s /etc/nginx/sites-available/univet /etc/nginx/sites-enabled/
```

2. **Tester et recharger :**
```bash
sudo nginx -t
sudo systemctl reload nginx
```

### 4. Configuration des permissions

```bash
# Propriétaire des fichiers
sudo chown -R www-data:www-data /var/www/univet

# Permissions des dossiers
sudo find /var/www/univet -type d -exec chmod 755 {} \;

# Permissions des fichiers
sudo find /var/www/univet -type f -exec chmod 644 {} \;

# Permissions spéciales
sudo chmod -R 775 /var/www/univet/var
sudo chmod -R 775 /var/www/univet/public/build
```

### 5. Configuration SSL (Recommandé)

#### Avec Let's Encrypt (Certbot)
```bash
# Installation
sudo apt install certbot python3-certbot-nginx

# Génération du certificat
sudo certbot --nginx -d votre-domaine.com -d www.votre-domaine.com

# Renouvellement automatique
sudo crontab -e
# Ajouter : 0 12 * * * /usr/bin/certbot renew --quiet
```

### 6. Configuration du cron (si nécessaire)

```bash
# Éditer le crontab
sudo crontab -e

# Ajouter les tâches Symfony (exemple)
# */5 * * * * cd /var/www/univet && php bin/console messenger:consume async --time-limit=300
```

### 7. Monitoring et logs

#### Configuration des logs
```bash
# Vérifier les logs
sudo tail -f /var/log/nginx/univet_error.log
sudo tail -f /var/www/univet/var/log/prod.log
```

#### Monitoring de base
```bash
# Vérifier le statut des services
sudo systemctl status nginx
sudo systemctl status php8.2-fpm

# Vérifier l'espace disque
df -h
```

## 🔧 Commandes utiles

### Maintenance
```bash
# Vider le cache
php bin/console cache:clear --env=prod

# Optimiser l'autoloader
composer dump-autoload --optimize

# Mise à jour des assets
npm run build

# Vérifier la configuration
php bin/console debug:config
```

### Debugging
```bash
# Vérifier les routes
php bin/console debug:router

# Vérifier les services
php bin/console debug:container

# Vérifier la configuration de sécurité
php bin/console debug:config security
```

## 🚨 Sécurité

### Checklist de sécurité
- [ ] Variables d'environnement sécurisées
- [ ] HTTPS activé
- [ ] Headers de sécurité configurés
- [ ] Fichiers sensibles protégés
- [ ] Permissions correctes
- [ ] Logs de sécurité activés
- [ ] Sauvegarde de la base de données

### Sauvegarde
```bash
# Sauvegarde de la base de données
mysqldump -u user -p univet > backup_$(date +%Y%m%d).sql

# Sauvegarde des fichiers
tar -czf univet_backup_$(date +%Y%m%d).tar.gz /var/www/univet
```

## 📞 Support

En cas de problème :
1. Vérifiez les logs d'erreur
2. Testez la configuration : `php bin/console debug:config`
3. Vérifiez les permissions
4. Consultez la documentation Symfony

## 🔄 Mise à jour

```bash
# Mise à jour du code
git pull origin main

# Mise à jour des dépendances
composer install --no-dev --optimize-autoloader
npm install && npm run build

# Mise à jour de la base de données
php bin/console doctrine:migrations:migrate --no-interaction

# Vider le cache
php bin/console cache:clear --env=prod
```

---

**Note :** Adaptez ce guide selon votre environnement et vos besoins spécifiques.
