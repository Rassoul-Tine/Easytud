# Site WordPress Easytud

Site WordPress complet avec thème personnalisé pour la plateforme Easytud - Aide aux étudiants internationaux.

## 📋 Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx)
- WordPress 5.0 ou supérieur

## 🚀 Installation

### Option 1 : Installation depuis GitHub

1. Clonez le repository :
   ```bash
   git clone https://github.com/votre-username/easytud-wordpress.git
   cd easytud-wordpress
   ```

2. Téléchargez WordPress depuis [wordpress.org](https://wordpress.org/download/) et extrayez les fichiers dans le même répertoire

3. Copiez les fichiers de configuration :
   ```bash
   cp wp-config.example.php wp-config.php
   cp .htaccess.example .htaccess
   ```

4. Configurez `wp-config.php` avec vos informations de base de données

### Option 2 : Installation manuelle

1. Téléchargez la dernière version de WordPress depuis [wordpress.org](https://wordpress.org/download/) et extrayez les fichiers dans votre répertoire web

2. Copiez le dossier `wp-content/themes/easytud/` dans votre installation WordPress

### Configuration de la base de données

1. Créez une base de données MySQL pour votre site
2. Modifiez le fichier `wp-config.php` avec vos informations de base de données :
   ```php
   define('DB_NAME', 'votre_nom_de_base');
   define('DB_USER', 'votre_utilisateur');
   define('DB_PASSWORD', 'votre_mot_de_passe');
   define('DB_HOST', 'localhost');
   ```

3. Générez des clés de sécurité sur [https://api.wordpress.org/secret-key/1.1/salt/](https://api.wordpress.org/secret-key/1.1/salt/) et remplacez-les dans `wp-config.php`

### 3. Installation du thème

Le thème Easytud est déjà présent dans `wp-content/themes/easytud/`. 

1. Connectez-vous à l'administration WordPress
2. Allez dans **Apparence > Thèmes**
3. Activez le thème **Easytud**

### 4. Configuration initiale

1. **Menus** : Créez vos menus dans **Apparence > Menus**
   - Menu Principal (emplacement: primary)
   - Menu Footer (emplacement: footer)

2. **Widgets** : Configurez vos widgets dans **Apparence > Widgets**
   - Sidebar Principale
   - Footer 1, 2, 3

3. **Logo** : Ajoutez votre logo dans **Apparence > Personnaliser > Identité du site**

4. **Page d'accueil** : Définissez une page d'accueil statique ou utilisez la page d'accueil par défaut

## 📁 Structure des fichiers

```
.
├── .gitignore                 # Fichiers ignorés par Git
├── wp-config.example.php      # Exemple de configuration
├── .htaccess.example          # Exemple de configuration Apache
├── wp-content/
│   └── themes/
│       └── easytud/          # Thème Easytud
│           ├── style.css     # Styles principaux
│           ├── functions.php # Fonctions du thème
│           ├── header.php    # En-tête
│           ├── footer.php    # Pied de page
│           ├── index.php     # Template principal
│           ├── single.php    # Template article
│           ├── page.php      # Template page
│           ├── sidebar.php   # Sidebar
│           ├── front-page.php # Page d'accueil
│           └── js/
│               └── navigation.js # Script navigation mobile
└── README.md
```

> **Note** : Les fichiers `wp-config.php` et `.htaccess` ne sont pas inclus dans le repository pour des raisons de sécurité. Utilisez les fichiers `.example` comme modèles.

## 🎨 Fonctionnalités du thème

- ✅ Design moderne et responsive
- ✅ Navigation mobile
- ✅ Support des images à la une
- ✅ Zones de widgets (sidebar + footer)
- ✅ Support des menus personnalisés
- ✅ Support des logos personnalisés
- ✅ Optimisé pour le SEO
- ✅ Compatible avec les dernières versions de WordPress

## 📱 Responsive Design

Le thème est entièrement responsive et s'adapte à tous les écrans :
- Desktop (1200px+)
- Tablette (768px - 1199px)
- Mobile (< 768px)

## 🎯 Services Easytud

Le thème inclut des sections pour les services suivants :
- 🏠 Logement étudiant
- 🏦 Compte bancaire
- 📚 Inscriptions universitaires
- 💼 Job étudiant
- 🚗 Permis de conduire
- 📋 Visa et documents administratifs

## 🔧 Personnalisation

### Couleurs

Les couleurs peuvent être modifiées dans `style.css` via les variables CSS :

```css
:root {
    --primary-color: #2563eb;
    --secondary-color: #10b981;
    --accent-color: #f59e0b;
    /* ... */
}
```

### Ajout de fonctionnalités

Modifiez `functions.php` pour ajouter vos propres fonctionnalités.

## 📝 Support

Pour toute question ou problème, consultez la documentation WordPress ou contactez le support.

## 🔒 Sécurité

⚠️ **Important** : Ne commitez jamais vos fichiers `wp-config.php` et `.htaccess` sur GitHub. Ils contiennent des informations sensibles.

Les fichiers `.example` sont fournis comme modèles. Copiez-les et remplissez vos propres informations.

## 📦 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à :
1. Fork le projet
2. Créer une branche pour votre fonctionnalité (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 📄 Licence

Ce thème est sous licence GPL v2 ou ultérieure.

---

**Easytud** - Votre plateforme d'aide complète pour les étudiants internationaux en France.



