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
- Exemple : la carte d'un article est `template-parts/content-carte.php`. Elle sert dans la section Actualités de l'accueil et resservira sur la page de la catégorie « Nouvelles locales ».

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

Tout ce que le SPPCM doit pouvoir modifier lui-même passe par l'admin WordPress, avec **Advanced Custom Fields** (ACF). Deux cas :

- **Cas A, une liste d'éléments** (associés, infolettres, photos du héro) : un **type de contenu** + un **groupe de champs**. Chaque élément se saisit comme un article.
- **Cas B, les textes et images d'une section de l'accueil** (Conditions de travail, Qui nous représentons) : un **groupe de champs** accroché à la page d'accueil.

### Ce que chaque lot crée

| Lot | Élément | Cas | Clé du type ou titre du groupe | Champs : « Libellé du champ » `Nom du champ` : Type de champ |
|---|---|---|---|---|
| 1 | Nos associés (fait) | A | `associe` | « Logo » `associe_logo` : Image, « Lien du site » `associe_lien` : URL |
| 3 | Photos du héro | A | `diapositive` | « Photo » `diapositive_image` : Image |
| 3 | Conditions de travail | B | `Accueil · Conditions de travail` | « Texte » `conditions_texte` : Zone de texte, « Image » `conditions_image` : Image, « Page du bouton » `conditions_page` : Lien vers la page |
| 3 | Qui nous représentons | B | `Accueil · Qui nous représentons` | « Texte » `representons_texte` : Zone de texte, « Image » `representons_image` : Image, « Page du bouton » `representons_page` : Lien vers la page |
| 4 | Infolettres | A | `infolettre` | « Sujets » `infolettre_sujets` : Zone de texte (un sujet par ligne), « Lien Sway » `infolettre_lien` : URL |
| 4 | Actualités | aucun | Articles existants, catégorie « Nouvelles locales » (`nouvelles`) | Rien à créer dans ACF |
| 2 | Menu de l'en-tête | aucun | **Apparence > Menus** | Rien à créer dans ACF |

**Attention aux noms du site actuel :** son menu « Actualités » mène à la catégorie « Actualités », qui contient en fait d'anciennes infolettres (jusqu'en mai 2024). Les vraies nouvelles sont dans la catégorie **« Nouvelles locales »** : ce sont elles que le site actuel affiche sur sa page d'accueil. Dans la refonte : section Actualités = articles « Nouvelles locales », section Infolettres = type de contenu `infolettre`.

Règles : **un groupe de champs = un seul responsable**, et **chaque Nom du champ commence par le nom de l'élément** (`infolettre_…`, `conditions_…`).

### Une fois par personne

1. **Extensions** : activer **Advanced Custom Fields**, **Custom Post Type UI** et **Simple Custom Post Order**.
2. **Récupérer ce que les autres ont créé**, après chaque `git merge origin/main` :
   - **ACF > Types de publication** : onglet **Synchronisation disponible**, tout cocher, **Synchroniser**.
   - **ACF > Groupes de champs** : même chose.
3. **Pour le cas B seulement**, créer la page d'accueil :
   - **Pages > Ajouter une page** : titre `Accueil`, **Publier**.
   - **Réglages > Lecture** : *La page d'accueil affiche* → **Une page statique**, *Page d'accueil* → **Accueil**, **Enregistrer les modifications**.

Les types de contenu se créent dans **ACF**, pas dans Custom Post Type UI : seul ACF les écrit dans `acf-json/`, donc sur Git.

### Cas A : une liste d'éléments

**1. Créer le type de contenu**

1. **ACF > Types de publication > + Ajouter**.
2. **Libellé au pluriel** et **Libellé au singulier** (ex. `Infolettres`, `Infolettre`).
3. Cliquer ailleurs : la **Clé du type de publication** se remplit seule. Vérifier qu'elle correspond au tableau (sans accent, sans majuscule).
4. Tout en bas, activer **Configuration avancée**.
5. **Réglages avancés**, onglet **Général**, section **Prend en charge** : décocher **Éditeur** et **Image mise en avant**. Garder **Titre** et **Champs personnalisés**.
6. Seulement si un bouton doit mener à la liste complète (ex. « Infolettres précédentes ») : onglet **URL**, activer **Archive**.
7. **Enregistrer les modifications** (en haut).

**2. Créer le groupe de champs**

1. Dans le message vert : **Ajouter des champs**. Le groupe est déjà relié au type.
2. Titre du groupe : le libellé au singulier (ex. `Infolettre`).
3. Créer les champs, **un champ par information du tableau**. Un champ vide est déjà ouvert à l'écran. Son formulaire a des onglets en haut : **Général**, **Validation**, **Présentation**. Pour chaque champ :
   1. Onglet **Général** :
      - **Type de champ** : le type écrit dans le tableau (après les deux-points).
      - **Libellé du champ** : le nom entre « » dans le tableau. C'est ce que le SPPCM lira dans l'admin.
      - **Nom du champ** : ACF le remplit tout seul à partir du libellé (ex. `sujets`). **Le remplacer** par le nom du tableau (ex. `infolettre_sujets`) : c'est ce nom que le code PHP utilise.
      - Si le champ est une **Image** : **Format de retour** → **Tableau de l'image** (déjà choisi par défaut).
   2. Onglet **Validation** : activer **Obligatoire**. Le SPPCM ne pourra pas publier sans remplir ce champ.
   3. Seulement pour une **Zone de texte** où chaque ligne est un élément (les sujets d'une infolettre) : onglet **Présentation**, **Nouvelles lignes** → **Aucun formatage**. Sinon, ACF ajoute des balises dans le texte et le code ne peut plus le couper en lignes.
   4. En bas du champ : **Fermer et Ajouter un Champ** pour ouvrir le champ suivant. Après le dernier champ, cliquer plutôt **Fermer le champ**.

   Exemple, la ligne Infolettres du tableau donne deux champs :

   | | Champ 1 | Champ 2 |
   |---|---|---|
   | Type de champ | Zone de texte | URL |
   | Libellé du champ | Sujets | Lien Sway |
   | Nom du champ | `infolettre_sujets` | `infolettre_lien` |
   | Validation | Obligatoire | Obligatoire |
   | Présentation | Nouvelles lignes : Aucun formatage | rien à changer |
4. **Règles de localisation** : vérifier « Type de publication **est égal à** {votre type} ».
5. **Enregistrer les modifications**.
6. Vérifier que deux fichiers sont apparus dans `acf-json/`.

**3. Choisir l'ordre**

- Ordre choisi à la main (associés, photos du héro) : **Réglages > SCPOrder**, cocher le type, enregistrer. Ensuite, dans la liste, glisser la poignée ⠿ à gauche du titre.
- Ordre par date (infolettres) : rien à faire. On règle la date dans la boîte **Publier** de chaque élément (**Modifier** à côté de « Publier tout de suite »).

**4. Saisir les éléments**

1. Dans le menu de gauche : **{Pluriel} > Ajouter {Singulier}** (ex. **Associés > Ajouter Associé**).
2. **Titre**, puis chaque champ. Pour une image : **Ajouter image**, choisir dans la médiathèque ou téléverser, **Sélectionner**.
3. **Publier**.

**5. Afficher dans le gabarit de la section**

```php
<?php
$requete = new WP_Query( [
    'post_type'      => 'infolettre', // La clé du type.
    'posts_per_page' => -1,           // -1 = tous ; 1 = seulement le plus récent.
    'orderby'        => 'menu_order', // Ordre glissé dans l'admin. Retirer ces 2 lignes pour l'ordre par date.
    'order'          => 'ASC',
    'no_found_rows'  => true,
] );

while ( $requete->have_posts() ) :
    $requete->the_post();
    $champs = get_fields(); // Tous les champs de l'élément : $champs['infolettre_lien'], etc.
    // HTML de l'élément ici.
endwhile;
wp_reset_postdata();
```

Exemple complet : `template-parts/accueil/associes.php`.

### Cas B : une section de l'accueil

**1. Créer le groupe de champs**

1. **ACF > Groupes de champs > + Ajouter**.
2. Titre du groupe : celui du tableau (ex. `Accueil · Conditions de travail`).
3. Ajouter les champs du tableau, comme à l'étape 2 du cas A.
4. **Règles de localisation** : **Type de page** / **est égal à** / **Page d'accueil**.
5. **Enregistrer les modifications**, puis vérifier le nouveau fichier dans `acf-json/`.

**2. Remplir les champs**

1. **Pages > Toutes les pages** : ouvrir **Accueil**.
2. Les champs du groupe apparaissent sous la zone de contenu : les remplir.
3. **Mettre à jour**.

**3. Afficher dans le gabarit de la section**

```php
<?php
$champs = get_fields( get_option( 'page_on_front' ) ); // Les champs de la page Accueil.
?>
<p><?php echo esc_html( $champs['conditions_texte'] ?? '' ); ?></p>
<?php echo wp_get_attachment_image( $champs['conditions_image']['ID'] ?? 0, 'large' ); ?>
<a class="bouton" href="<?php echo esc_url( $champs['conditions_page'] ?? '' ); ?>">Voir la page</a>
```

### Utile pour l'affichage

- **Texte** : `esc_html( $champs['…'] )`. **Adresse** : `esc_url( $champs['…'] )`.
- **Image** : `wp_get_attachment_image( $champs['…_image']['ID'], 'medium' )` écrit la balise `img` complète.
- **Zone de texte, une ligne = un élément** : `explode( "\n", $champs['…'] )`, puis une boucle `foreach`.
- **Date de publication** : `get_the_date( 'j F Y' )` (ex. 13 mai 2026).
- **Lien vers la liste complète** (Archive activée) : `get_post_type_archive_link( 'infolettre' )`. S'il mène à une page introuvable : **Réglages > Permaliens > Enregistrer les modifications**, une seule fois.

Les éléments saisis (textes, images) restent dans la base de données de chacun : ils suivent la règle de la base de données plus bas.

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
    'category_name'  => 'nouvelles', // Catégorie « Nouvelles locales » (voir « Contenu géré avec ACF »).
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
