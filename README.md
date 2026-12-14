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
docs/captures-acf/          Captures d'écran des étapes ACF de ce README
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
- Exemple : la carte d'un article est `template-parts/content-carte.php`. Elle sert dans la section Actualités de l'accueil et resservira sur la page de la catégorie « Actualités » (slug `nouvelles`).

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
| 4 | Actualités | aucun | Articles existants, catégorie « Actualités » (`nouvelles`) | Rien à créer dans ACF |
| 2 | Menu de l'en-tête | aucun | **Apparence > Menus** | Rien à créer dans ACF |

**Noms des catégories :** les vraies nouvelles (FNEEQ importées par Feedzy et SPPCM) sont dans la catégorie **« Actualités »**, slug `nouvelles` (elle s'appelait « Nouvelles locales » sur le site actuel). L'ancienne catégorie « Actualités », qui contenait d'anciennes infolettres jusqu'en mai 2024, s'appelle maintenant « Anciennes infolettres », slug `actualite`. Le code utilise toujours les slugs, jamais les noms. Dans la refonte : section Actualités = catégorie `nouvelles`, section Infolettres = type de contenu `infolettre`.

Règles : **un groupe de champs = un seul responsable**, et **chaque Nom du champ commence par le nom de l'élément** (`infolettre_…`, `conditions_…`).

Les captures d'écran ci-dessous prennent l'infolettre comme exemple : remplacez les noms par ceux de votre ligne du tableau. Sur chaque capture, les pastilles rouges correspondent aux chiffres entre parenthèses dans les étapes, par exemple (2). En vert : ce qu'on garde tel quel.

### Une fois par personne

**1. Vérifier le dossier `acf-json/`** (rien à créer)

Le dossier existe déjà dans le dépôt : il arrive chez vous avec `git merge origin/main`. ACF y écrit tout seul un fichier `.json` chaque fois qu'on clique **Enregistrer les modifications** sur un type ou un groupe de champs. Si le dossier manque, ACF n'écrit rien et n'affiche aucune erreur.

1. Dans VS Code (ou le Finder), ouvrir le dossier du thème `underscores-child`.
2. Vérifier qu'il contient un dossier `acf-json/` avec au moins le fichier `index.php`.
3. S'il manque : sur votre branche, `git fetch` puis `git merge origin/main`. Ne pas le créer ailleurs ni sous un autre nom.
4. Ne jamais créer ni modifier les fichiers `.json` à la main : seul ACF les écrit.

**2. Activer les extensions**

1. Menu de gauche : **Extensions** > **Extensions installées**.
2. Cliquer **Activer** sous **Advanced Custom Fields**, **Custom Post Type UI** et **Simple Custom Post Order**.

**3. Récupérer ce que les autres ont créé** (après chaque `git merge origin/main`)

1. Menu de gauche : **ACF** > **Types de publication**.
2. Au-dessus de la liste, cliquer le lien **Synchronisation disponible**. Il apparaît seulement quand un coéquipier a ajouté ou modifié un type.
3. Sur chaque ligne de la liste, cliquer **Synchroniser**.
4. Refaire la même chose dans **ACF** > **Groupes de champs**.

**4. Page d'accueil statique** (seulement pour le cas B)

1. Menu de gauche : **Pages** > **Ajouter une page**. Titre : `Accueil`. Cliquer **Publier**.
2. Menu de gauche : **Réglages** > **Lecture** (1).
3. À « La page d'accueil affiche », cocher **Une page statique** (2).
4. Dans le menu **Page d'accueil**, choisir **Accueil** (3).
5. Cliquer **Enregistrer les modifications** en bas de la page (4).

![Réglages de lecture : page d'accueil statique](docs/captures-acf/01-reglages-lecture.png)

Les types de contenu se créent dans **ACF**, jamais dans Custom Post Type UI : seul ACF écrit les fichiers dans `acf-json/`, donc sur GitHub.

### Cas A : une liste d'éléments

**1. Créer le type de publication**

1. Menu de gauche : **ACF** > **Types de publication** (1).
2. En haut, à côté du titre de la page, cliquer **+ Ajouter** (2).

![Liste des types de publication ACF](docs/captures-acf/02-acf-types-de-publication.png)

3. Case **Libellé au pluriel** : le nom au pluriel, avec majuscule (ex. `Infolettres`) (1).
4. Case **Libellé au singulier** : le nom au singulier (ex. `Infolettre`) (2).
5. Cliquer dans la case suivante : la case **Clé du type de publication** se remplit toute seule (3). Elle doit être identique à la clé du tableau plus haut : minuscules, sans accent (ex. `infolettre`). Si elle est différente, la corriger à la main.
6. Ne pas cliquer **Enregistrer les modifications** tout de suite (4) : il reste les étapes 7 à 12.

![Libellés et clé du type de publication](docs/captures-acf/03-type-libelles.png)

7. Descendre en bas de la boîte et activer le bouton **Configuration avancée** (1). Une deuxième boîte, **Réglages avancés**, apparaît dessous.
8. Dans **Réglages avancés**, rester sur l'onglet **Général** (2).
9. Section **Prend en charge** : décocher **Éditeur** et **Image mise en avant** (3).
10. Laisser cochés **Titre** et **Champs personnalisés** (4, en vert).

![Configuration avancée et Prend en charge](docs/captures-acf/04-type-reglages-avances.png)

11. Seulement si un bouton doit mener à la liste complète (ex. « Voir plus » des infolettres) : cliquer l'onglet **URL** (1), descendre et activer **Archive** (2).
12. Cliquer **Enregistrer les modifications**, en haut à droite (3).

![Onglet URL : activer Archive](docs/captures-acf/05-type-archive.png)

**2. Créer le groupe de champs**

1. Après l'enregistrement du type, un message vert s'affiche en haut : cliquer **Ajouter des champs**. Le groupe est alors déjà relié au type.
   Si le message a disparu : menu de gauche **ACF** > **Groupes de champs**, puis **+ Ajouter**.
2. Case à côté de « Ajouter un groupe de champs » : le titre du groupe, au singulier (ex. `Infolettre`) (1).
3. Un premier champ est déjà ouvert, sur l'onglet **Général** (2). Pour chaque champ du tableau :
   - Menu **Type de champ** (3) : le type écrit dans le tableau, après les deux-points (ex. **Zone de texte**). Le bouton **Parcourir les champs** montre tous les types avec une image.
   - Case **Libellé du champ** (4) : le nom entre « » dans le tableau (ex. `Sujets`). C'est ce que le SPPCM lira dans l'admin.
   - Case **Nom du champ** (5) : ACF la remplit tout seul à partir du libellé (ex. `sujets`). **Effacer et écrire le nom du tableau** (ex. `infolettre_sujets`) : c'est ce nom que le code PHP utilise.
   - Si le champ est une **Image** : menu **Format de retour** → **Tableau de l'image** (déjà choisi par défaut).

![Onglet Général d'un champ : type, libellé et nom](docs/captures-acf/06-champ-general.png)

4. Cliquer l'onglet **Validation** (1), puis activer **Obligatoire** (2). Le SPPCM ne pourra pas publier sans remplir ce champ.
5. En bas du champ :
   - **Fermer et Ajouter un Champ** (4) pour passer au champ suivant ;
   - **Fermer le champ** (3) après le dernier champ.

![Onglet Validation : Obligatoire](docs/captures-acf/07-champ-validation.png)

6. Seulement pour une **Zone de texte** où chaque ligne est un élément (les sujets d'une infolettre) : cliquer l'onglet **Présentation** (1). Le menu **Nouvelles lignes** (2) doit afficher **Aucun formatage**. C'est déjà le choix par défaut : vérifier seulement, ne rien changer.
   - Pourquoi : le code coupe le texte à chaque retour de ligne pour faire un élément de liste par ligne. Les deux autres choix du menu (« Ajouter automatiquement des paragraphes » et « Ajouter automatiquement `<br>` ») ajoutent des balises HTML dans le texte, et ces balises s'afficheraient à l'écran.

![Onglet Présentation : Nouvelles lignes = Aucun formatage](docs/captures-acf/08-champ-presentation.png)

Exemple : la ligne Infolettres du tableau donne deux champs.

| | Champ 1 | Champ 2 |
|---|---|---|
| Type de champ | Zone de texte | URL |
| Libellé du champ | Sujets | Lien Sway |
| Nom du champ | `infolettre_sujets` | `infolettre_lien` |
| Onglet Validation | Obligatoire | Obligatoire |
| Onglet Présentation | Nouvelles lignes : Aucun formatage | rien à changer |

7. Sous les champs, boîte **Réglages**, onglet **Règles de localisation** : la règle doit dire « **Type de publication** / **est égal à** / *votre type* ». Elle est déjà remplie si vous êtes passé par **Ajouter des champs** (étape 1). La capture de l'étape 3 (Vérifier) montre le résultat avec le groupe Associé.
8. Cliquer **Enregistrer les modifications**, en haut à droite.

**3. Vérifier**

1. Menu de gauche : **ACF** > **Types de publication**. Dans la liste, la colonne **JSON Local** doit afficher **Enregistré** à côté de votre type (3 sur la première capture). Même vérification dans **ACF** > **Groupes de champs**.
   - Si elle n'affiche pas **Enregistré** : vérifier d'abord que le dossier `acf-json/` existe (étape 1 de « Une fois par personne »), puis ouvrir le type (ou le groupe) et cliquer **Enregistrer les modifications** une fois, même sans rien changer. ACF écrit le fichier seulement au moment où on enregistre.
2. **Clé du type** : cliquer le nom du type dans la liste. La case **Clé du type de publication** doit être identique à la clé du tableau.
3. **Noms des champs** : menu **ACF** > **Groupes de champs**, cliquer le nom du groupe. Dans la liste des champs, la colonne **Nom** (1) doit afficher exactement les noms du tableau. La règle de localisation est en dessous (2).
   - Un nom est différent : cliquer le champ pour l'ouvrir, onglet **Général**, corriger la case **Nom du champ**, puis **Enregistrer les modifications**.

![Vérifier les noms des champs et la règle de localisation (groupe Associé)](docs/captures-acf/09-verifier-noms.png)

4. **GitHub Desktop**, sur votre branche : deux nouveaux fichiers dans `acf-json/`, un qui commence par `post_type_` (le type) et un par `group_` (les champs). Les commiter avec votre gabarit PHP.

**4. Choisir l'ordre**

- **Ordre choisi à la main** (associés, photos du héro) :
  1. Menu de gauche : **Réglages** > **SCPOrder** (1).
  2. Section **Sortable Post Types**, ligne **Enable sorting for** : cocher votre type (2).
  3. Descendre en bas de la page et cliquer **Save Changes**.

  ![Réglages de Simple Custom Post Order](docs/captures-acf/10-scporder.png)

  4. Dans la liste des éléments, passer la souris sur une ligne : une poignée ⠿ apparaît à gauche du titre (1). La glisser vers le haut ou le bas.

  ![Poignée pour glisser un élément](docs/captures-acf/11-ordre-poignee.png)

- **Ordre par date** (infolettres) : rien à régler. La date se choisit en saisissant l'élément (étape 5, chiffre 4).

**5. Saisir les éléments**

1. Menu de gauche : **{Pluriel}** > **Ajouter {Singulier}** (1) (ex. **Associés** > **Ajouter Associé**).
2. Case **Saisissez le titre** (2) : le nom de l'élément.
3. Remplir chaque champ de la boîte (3). Pour une image : **Ajouter image**, choisir dans la médiathèque ou téléverser, puis **Sélectionner**.
4. Pour changer la date (infolettres) : boîte **Publier**, cliquer **Modifier** à côté de « Publier tout de suite » (4).
5. Cliquer **Publier** (5).

![Saisir un élément](docs/captures-acf/12-saisir-element.png)

**6. Si un bouton mène à la liste complète** (Archive activée à l'étape 1)

1. Menu de gauche : **Réglages** > **Permaliens** (1).
2. Sans rien changer, descendre et cliquer **Enregistrer les modifications** (2). Une seule fois : c'est ce qui crée l'adresse de la page de liste.

![Réglages des permaliens](docs/captures-acf/13-permaliens.png)

**7. Afficher dans le gabarit de la section**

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

Faire d'abord l'étape 4 de « Une fois par personne » (page d'accueil statique).

**1. Créer le groupe de champs**

1. Menu de gauche : **ACF** > **Groupes de champs**, puis **+ Ajouter**.
2. Titre du groupe : celui du tableau (ex. `Accueil · Conditions de travail`).
3. Créer les champs comme à l'étape 2 du cas A (Type de champ, Libellé, Nom, Obligatoire).
4. Sous les champs, boîte **Réglages**, onglet **Règles de localisation** (1). Choisir dans les trois menus (2) :
   - premier menu : **Type de page** ;
   - deuxième menu : **est égal à** ;
   - troisième menu : **Page d'accueil**.
5. Cliquer **Enregistrer les modifications** (3), puis faire les vérifications de l'étape 3 du cas A.

![Règle de localisation : page d'accueil](docs/captures-acf/14-localisation-page-accueil.png)

**2. Remplir les champs**

1. Menu de gauche : **Pages** > **Toutes les pages**, cliquer **Accueil**.
2. Les champs du groupe apparaissent sous la zone de contenu : les remplir.
3. Cliquer **Mettre à jour**.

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
    'category_name'  => 'nouvelles', // Catégorie « Actualités », slug nouvelles (voir « Contenu géré avec ACF »).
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
