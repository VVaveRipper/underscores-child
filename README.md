# Thème SPPCM (thème enfant d'Underscores)

Refonte du site du Syndicat des professeures et professeurs du Collège Maisonneuve.

## Démarrer

1. Le dépôt doit être cloné dans `wp-content/themes/` de votre WordPress local (MAMP), sous le nom `underscores-child`.
2. Dans WordPress : **Apparence > Thèmes**, activer « SPPCM (Underscores Child) ».
3. Dans le dossier du thème : `npm install` (une seule fois), puis `npm run watch` pendant tout le travail.
4. Ouvrir le site local : chaque enregistrement d'un `.scss` doit afficher « Compiled sass/main.scss to css/main.css » dans le terminal. Une ligne rouge = erreur : rien n'est mis à jour tant qu'elle n'est pas corrigée.

## Où se trouve quoi

```
front-page.php              Page d'accueil : appelle les sections dans l'ordre
header.php / footer.php     En-tête et pied de page (copiés du thème parent, à modifier)
template-parts/accueil/     Un gabarit PHP par section de l'accueil (appelés par front-page.php)
template-parts/content*.php Contenu WordPress des autres pages, dans la Boucle (thème parent, voir plus bas)
sass/settings/              Variables : couleurs, typographie, mise en page, points de rupture
sass/base/                  Styles globaux (police, couleurs, titres)
sass/composants/            Éléments réutilisés partout (boutons, cartes)
sass/accueil/               Un partiel Sass par section, même nom que son gabarit PHP
js/                         Composants JavaScript (une classe par composant)
acf-json/                   Types de contenu et groupes de champs ACF (écrits par ACF, ne pas modifier à la main)
css/main.css                Fichier COMPILÉ : ne jamais le modifier à la main
```

Astuce : **Cmd+P** (Mac) ou **Ctrl+P** (Windows) dans VS Code, puis le nom de la section : son gabarit PHP et son partiel Sass apparaissent ensemble.

## Modèles partiels du thème parent (`template-parts/content*.php`)

Le thème parent Underscores affiche le contenu WordPress des autres pages avec quatre modèles partiels, appelés dans la Boucle :

| Fichier | Appelé par | Affiche |
|---|---|---|
| `content.php` | `index.php`, `archive.php`, `single.php` | Un article (dans une liste ou sur sa propre page) |
| `content-page.php` | `page.php` | Une page |
| `content-search.php` | `search.php` | Un résultat de recherche |
| `content-none.php` | `index.php`, `archive.php`, `search.php` | Le message « aucun résultat » |

- Ils fonctionnent déjà par héritage : **on ne les copie dans le thème enfant (`template-parts/`, même nom) qu'au moment de les modifier**. La copie remplace alors celle du parent.
- Un nouveau modèle partiel suit la même convention de nom : `template-parts/content-{nom}.php`, appelé avec `get_template_part( 'template-parts/content', '{nom}' )`.
- Exemple : la carte d'un article est `template-parts/content-carte.php`. Elle sert dans la section Actualités de l'accueil et resservira sur la page de la catégorie Actualités.

## Méthode pour intégrer une section

1. **Se mettre à jour** : `git fetch` puis `git merge origin/main` sur sa branche, `npm run watch` lancé.
2. **Lire la maquette** (Figma) : découper la section en éléments (titre, texte, image, liste, bouton) et repérer les valeurs utilisées (couleurs, tailles, espacements).
3. **Écrire le HTML dans le gabarit PHP** de la section (`template-parts/accueil/…php`) : balises sémantiques (`section`, `h2`, `p`, `ul`/`li`, `a`, `img`), classes BEM. Texte écrit directement dans le gabarit au début.
4. **Rendre dynamique si nécessaire** :
   - contenu que le SPPCM doit pouvoir modifier (ex. associés) : un type de contenu et des champs ACF (voir « Contenu géré avec ACF ») ;
   - contenu WordPress (ex. actualités) : une requête `WP_Query` et la boucle WordPress (voir plus bas).
5. **Styler en mobile d'abord** dans le partiel Sass de la section, puis la tablette et le desktop dans les media queries (`rupture.$tablette`, `rupture.$desktop`).
6. **Ajouter le JavaScript si besoin** : une classe dans `js/`, l'attribut `data-js-component="NomDeLaClasse"` sur l'élément HTML, et une entrée dans `js/classMapping.js` (`main.js` n'a jamais besoin d'être modifié).
7. **Vérifier** : les trois largeurs (outil responsive du navigateur), la console sans erreur, un seul `h1` par page, un `alt` sur chaque image, la navigation au clavier.
8. **Livrer** : petits commits clairs sur sa branche, `git push`, pull request vers `main`, **relecture par un coéquipier avant la fusion**, puis prévenir l'équipe.

## Contenu géré avec ACF

Extensions à installer et activer : **Advanced Custom Fields**, **Custom Post Type UI**, **Simple Custom Post Order**. Les types de contenu se créent dans **ACF** (pas dans CPT UI) : seul ACF les enregistre dans `acf-json/`, donc sur Git ; CPT UI les garde dans la base de données de chacun.

**Récupérer la structure des autres** (après chaque `git merge origin/main` qui touche `acf-json/`) : **ACF > Groupes de champs**, puis l'onglet **« Synchronisation disponible »** : tout cocher, **Synchroniser**. Même chose dans **ACF > Types de publication**.

**Créer un nouveau type de contenu** (exemple : « Associés ») :

1. **ACF > Types de publication > Ajouter** : libellé au pluriel (`Associés`), au singulier (`Associé`) ; la clé (`associe`) se remplit seule. **Configuration avancée** : dans « Prend en charge », ne garder que **Titre** et **Champs personnalisés**. Enregistrer.
2. Dans le message vert, **Ajouter des champs** : le groupe est déjà lié au type (règle « Type de publication est égal à Associé »). Titre du groupe : `Associé`.
3. Un champ par information, avec un **nom préfixé par le type** pour éviter les doublons : `associe_logo` (Image, format de retour « Tableau de l'image »), `associe_lien` (URL). Onglet **Validation** : Obligatoire. Enregistrer.
4. ACF écrit un fichier `.json` dans `acf-json/` à chaque enregistrement : **ce fichier part sur Git avec le reste**. Un seul propriétaire par groupe de champs (deux personnes sur le même JSON = conflit).
5. **Réglages > SCPOrder** : cocher le nouveau type, enregistrer. L'ordre se règle en glissant la poignée ⠿ dans la liste.
6. **Afficher** : `WP_Query` sur le type, puis `get_fields()` dans la boucle. Exemple complet : `template-parts/accueil/associes.php`.

Les entrées elles-mêmes (les 4 associés, leurs logos) sont dans la base de données : elles suivent la règle de la base plus bas.

## Règles de code

- **Classes CSS en BEM** (kebab-case) : `accueil-associes` (bloc), `accueil-associes__titre` (élément), `bouton--plein` (variante).
- **Fichiers et dossiers en kebab-case**, code et commentaires en français.
- **Jamais de valeur codée en dur** pour une couleur, une taille ou un espacement : toujours une variable (`var(--couleur-accent)`, `var(--espace-24)`). Une valeur manque ? En parler à l'équipe avant de l'ajouter dans `sass/settings/`.
- **Variables CSS (`--…`)** : lues par le navigateur, accessibles partout sans import. **Variables Sass (`$…`)** : seulement pour les points de rupture (le CSS ne lit pas les variables dans une media query).
- **Toujours échapper ce qu'on affiche** en PHP : `esc_html()` pour du texte, `esc_url()` pour une adresse.
- **Images du thème** dans `images/`, appelées avec `get_stylesheet_directory_uri() . '/images/…'`.

## Fonctions WordPress utiles

| Fonction | Rôle |
|---|---|
| `get_header()`, `get_footer()` | Insère l'en-tête, le pied de page |
| `get_template_part( 'chemin' )` | Insère un gabarit de section |
| `new WP_Query( [...] )` | Demande des articles à la base (catégorie, nombre…) |
| `the_title()`, `the_permalink()` | Titre et adresse de l'article en cours |
| `get_the_date()`, `the_excerpt()` | Date et résumé de l'article en cours |
| `the_post_thumbnail( 'medium' )` | Image mise en avant de l'article |
| `wp_reset_postdata()` | À appeler après une boucle `WP_Query` |
| `get_fields()` | Tous les champs ACF de l'article en cours (tableau) |
| `wp_get_attachment_image( $id, 'medium' )` | Balise `img` complète (srcset, largeur, hauteur) |
| `home_url( '/contact/' )` | Adresse d'une page du site |

Exemple de boucle (derniers articles d'une catégorie) :

```php
<?php
$requete_actualites = new WP_Query( [
    'category_name'  => 'actualite',
    'posts_per_page' => 4,
] );

if ( $requete_actualites->have_posts() ) : ?>
    <ul class="accueil-actualites__liste">
        <?php while ( $requete_actualites->have_posts() ) : $requete_actualites->the_post(); ?>
            <?php get_template_part( 'template-parts/content', 'carte' ); ?>
        <?php endwhile; ?>
    </ul>
    <?php wp_reset_postdata();
endif; ?>
```

Et la carte d'un article, dans `template-parts/content-carte.php` :

```php
<li class="carte">
    <a class="carte__lien" href="<?php the_permalink(); ?>">
        <?php the_post_thumbnail( 'medium', [ 'class' => 'carte__image' ] ); ?>
        <h3 class="carte__titre"><?php the_title(); ?></h3>
        <p class="carte__date"><?php echo esc_html( get_the_date() ); ?></p>
    </a>
</li>
```

## Règles d'équipe

- Chacun travaille sur sa branche ; personne ne commite directement sur `main`.
- Toute fusion passe par une pull request relue par une autre personne.
- Chacun ne modifie que les fichiers de son lot ; un fichier partagé à changer = en parler d'abord.
- Conflit sur `css/main.css` : ne pas le résoudre à la main, recompiler puis commiter.
- La base de données (contenu, menus, réglages) n'est pas dans git : une seule personne fait les changements officiels et partage un export UpdraftPlus, en privé. Jamais d'export ni de fichier `.sql` dans le dépôt.

## Répartition de la page d'accueil

| Lot | Fichiers | Responsable |
|---|---|---|
| 1. Fondation et bas de page | `front-page.php`, `sass/base/`, `_boutons.scss`, `associes.php`, `footer.php`, `_footer.scss` | |
| 2. En-tête et navigation | `header.php`, `_header.scss`, `js/Navigation.js` | |
| 3. Héro et sections vitrines | `hero.php`, `conditions-travail.php`, `qui-nous-representons.php` et leurs `.scss` | |
| 4. Contenu dynamique | `actualites.php`, `infolettres.php`, leurs `.scss`, `_cartes.scss`, `js/Carrousel.js` | |
