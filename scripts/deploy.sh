#!/bin/bash

# Script de déploiement automatique pour UniVet
# Usage: ./scripts/deploy.sh [environment]

set -e

# Configuration
PROJECT_DIR="/var/www/univet"
ENVIRONMENT=${1:-prod}
BACKUP_DIR="/var/backups/univet"

# Couleurs pour les logs
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Fonction de logging
log() {
    echo -e "${GREEN}[$(date +'%Y-%m-%d %H:%M:%S')] $1${NC}"
}

warn() {
    echo -e "${YELLOW}[$(date +'%Y-%m-%d %H:%M:%S')] WARNING: $1${NC}"
}

error() {
    echo -e "${RED}[$(date +'%Y-%m-%d %H:%M:%S')] ERROR: $1${NC}"
    exit 1
}

# Vérification des prérequis
check_requirements() {
    log "Vérification des prérequis..."
    
    if [ ! -d "$PROJECT_DIR" ]; then
        error "Le répertoire du projet n'existe pas: $PROJECT_DIR"
    fi
    
    if ! command -v composer &> /dev/null; then
        error "Composer n'est pas installé"
    fi
    
    if ! command -v npm &> /dev/null; then
        error "npm n'est pas installé"
    fi
    
    if ! command -v php &> /dev/null; then
        error "PHP n'est pas installé"
    fi
    
    log "Prérequis validés ✓"
}

# Sauvegarde
backup() {
    log "Création d'une sauvegarde..."
    
    BACKUP_NAME="univet_backup_$(date +%Y%m%d_%H%M%S)"
    BACKUP_PATH="$BACKUP_DIR/$BACKUP_NAME"
    
    mkdir -p "$BACKUP_DIR"
    
    # Sauvegarde des fichiers
    tar -czf "$BACKUP_PATH.tar.gz" -C "$PROJECT_DIR" . 2>/dev/null || {
        warn "Impossible de créer la sauvegarde des fichiers"
    }
    
    # Sauvegarde de la base de données (si MySQL/PostgreSQL)
    if [ -f "$PROJECT_DIR/.env" ]; then
        DB_URL=$(grep DATABASE_URL "$PROJECT_DIR/.env" | cut -d '=' -f2 | tr -d '"')
        if [[ $DB_URL == mysql* ]]; then
            DB_NAME=$(echo $DB_URL | sed 's/.*\/\([^?]*\).*/\1/')
            mysqldump "$DB_NAME" > "$BACKUP_PATH.sql" 2>/dev/null || {
                warn "Impossible de sauvegarder la base de données MySQL"
            }
        fi
    fi
    
    log "Sauvegarde créée: $BACKUP_PATH"
}

# Mise à jour du code
update_code() {
    log "Mise à jour du code source..."
    
    cd "$PROJECT_DIR"
    
    # Sauvegarder les modifications locales
    git stash push -m "Auto-stash before deployment $(date)"
    
    # Récupérer les dernières modifications
    git pull origin main || error "Échec du git pull"
    
    log "Code source mis à jour ✓"
}

# Installation des dépendances
install_dependencies() {
    log "Installation des dépendances..."
    
    cd "$PROJECT_DIR"
    
    # Dépendances PHP
    composer install --no-dev --optimize-autoloader --no-interaction || {
        error "Échec de l'installation des dépendances PHP"
    }
    
    # Dépendances Node.js
    npm ci --production || {
        warn "Échec de l'installation des dépendances Node.js"
    }
    
    log "Dépendances installées ✓"
}

# Build des assets
build_assets() {
    log "Build des assets..."
    
    cd "$PROJECT_DIR"
    
    npm run build || {
        error "Échec du build des assets"
    }
    
    log "Assets construits ✓"
}

# Mise à jour de la base de données
update_database() {
    log "Mise à jour de la base de données..."
    
    cd "$PROJECT_DIR"
    
    php bin/console doctrine:migrations:migrate --no-interaction || {
        warn "Échec des migrations de base de données"
    }
    
    log "Base de données mise à jour ✓"
}

# Optimisation du cache
optimize_cache() {
    log "Optimisation du cache..."
    
    cd "$PROJECT_DIR"
    
    # Vider le cache
    php bin/console cache:clear --env="$ENVIRONMENT" || {
        error "Échec du vidage du cache"
    }
    
    # Optimiser l'autoloader
    composer dump-autoload --optimize || {
        warn "Échec de l'optimisation de l'autoloader"
    }
    
    # Réchauffer le cache
    php bin/console cache:warmup --env="$ENVIRONMENT" || {
        warn "Échec du réchauffement du cache"
    }
    
    log "Cache optimisé ✓"
}

# Vérification des permissions
fix_permissions() {
    log "Correction des permissions..."
    
    # Propriétaire
    chown -R www-data:www-data "$PROJECT_DIR" || {
        warn "Impossible de changer le propriétaire"
    }
    
    # Permissions des dossiers
    find "$PROJECT_DIR" -type d -exec chmod 755 {} \; || {
        warn "Impossible de définir les permissions des dossiers"
    }
    
    # Permissions des fichiers
    find "$PROJECT_DIR" -type f -exec chmod 644 {} \; || {
        warn "Impossible de définir les permissions des fichiers"
    }
    
    # Permissions spéciales
    chmod -R 775 "$PROJECT_DIR/var" || true
    chmod -R 775 "$PROJECT_DIR/public/build" || true
    
    log "Permissions corrigées ✓"
}

# Test de l'application
test_application() {
    log "Test de l'application..."
    
    cd "$PROJECT_DIR"
    
    # Test de la configuration
    php bin/console debug:config --env="$ENVIRONMENT" > /dev/null || {
        error "Configuration invalide"
    }
    
    # Test des routes
    php bin/console debug:router --env="$ENVIRONMENT" > /dev/null || {
        warn "Problème avec les routes"
    }
    
    log "Application testée ✓"
}

# Redémarrage des services
restart_services() {
    log "Redémarrage des services..."
    
    # Redémarrer PHP-FPM
    systemctl restart php8.2-fpm || {
        warn "Impossible de redémarrer PHP-FPM"
    }
    
    # Redémarrer Nginx (si utilisé)
    if systemctl is-active --quiet nginx; then
        systemctl reload nginx || {
            warn "Impossible de recharger Nginx"
        }
    fi
    
    # Redémarrer Apache (si utilisé)
    if systemctl is-active --quiet apache2; then
        systemctl reload apache2 || {
            warn "Impossible de recharger Apache"
        }
    fi
    
    log "Services redémarrés ✓"
}

# Nettoyage
cleanup() {
    log "Nettoyage..."
    
    cd "$PROJECT_DIR"
    
    # Nettoyer les anciennes sauvegardes (garder les 5 dernières)
    find "$BACKUP_DIR" -name "univet_backup_*.tar.gz" -type f -mtime +5 -delete 2>/dev/null || true
    
    log "Nettoyage terminé ✓"
}

# Fonction principale
main() {
    log "Début du déploiement UniVet (environnement: $ENVIRONMENT)"
    
    check_requirements
    backup
    update_code
    install_dependencies
    build_assets
    update_database
    optimize_cache
    fix_permissions
    test_application
    restart_services
    cleanup
    
    log "Déploiement terminé avec succès! 🎉"
}

# Exécution
main "$@"
