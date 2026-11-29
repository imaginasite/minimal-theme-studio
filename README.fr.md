# Minimal Theme Studio — Documentation en français




## Commandes et catalogue de l’inspecteur — 0.80.54

Le champ **Modifier par une commande** utilise un catalogue ciblé sur le composant, son style et ses parties. L’IA reçoit les libellés de l’interface, les valeurs actuelles, les unités, les limites et la portée des contrôles. Les polices, couleurs, ombres et identifiants de médias disponibles sont fournis. Les valeurs partagées, notamment le bouton d’envoi d’un formulaire, sont identifiées. Le modèle utilise un seul format : `edits: [{part, state, values: {controlId: value}}]` ; le plugin traduit les réglages vers les champs du projet. Les anciens appels natifs restent compatibles côté serveur.

Les commandes exactes sont appliquées sans appel au fournisseur IA. Exemples :

- `rang 7`, `rang personnalisé`, `lié à l’échelle` : rang du titre/paragraphe sélectionné ; une variante garde son propre rang. Les autres titres et le mode responsive sont préservés.
- `font weight 400 italic #456577`, `taille 33px`, `interligne 1,5` : réglages typographiques de référence.
- `avant 2u ; après 24px` : mêmes champs Avant/Après que l’inspecteur. Le contexte détermine si le rythme partagé ou la marge locale doit changer. `u` désigne l’unité de grille. `retire après` laisse de nouveau la valeur locale vide.
- `retrait 24px ; puces flèches`, `numérotation lower-roman` : listes UL et OL indépendantes.
- `indicateur 3px`, `sans indicateur`, `barre alignement centre` : les deux premières commandes sélectionnent l’onglet actif ; la dernière cible la barre.
- `outline 3px #999` : contour de focus de la partie compatible sélectionnée.
- `ratio 16/9`, `object-fit contain`, `conteneur table-layout fixed` : image et tableau.
- `ombre naturelle`, `border-left 3px`, `padding déliés`, `padding-unit px` : effets, géométrie et unités. Les conversions conservent les dimensions déjà définies ; les modifications partielles conservent les autres côtés.

Les formulations libres utilisent le même catalogue et le même validateur. Les commandes restent limitées au composant et au style sélectionnés, avec les parties/états explicitement demandés. Les réglages globaux, la création d’un style et la palette restent dans l’assistant général. Les changements sont appliqués ensemble ; une valeur invalide refuse toute la commande. **Annuler / Rétablir** conserve une seule étape par commande. Une réponse devenue obsolète après une modification ou un changement de sélection est ignorée ; un simple rafraîchissement des mesures de l’aperçu ne provoque plus de rejet.

Les assistants connectés disposent aussi de **get-inspector-controls**, qui renvoie ce catalogue et un exemple prêt à envoyer. **preview-changes** et **update-project** acceptent `command: {selection: {type, style, part, state}, edits: [{part, state, values}]}` avec le `project_id` et la `revision` courants. Ce format ne se mélange pas avec `changes`, `theme`, `studio` ou `chart`. Les autorisations, la prévisualisation sans sauvegarde et la protection des révisions restent les mêmes. Aucun thème actif n’est installé ou activé par ces outils.

## Article et espacements — 0.80.53

Dans **Typographie**, les petites flèches **↑ / ↓** du bloc sélectionné déplacent ce bloc avant ou après son voisin. Une liste reste entière ; la citation et sa signature se déplacent ensemble. Les flèches fonctionnent même si la grille est masquée. L’ordre est enregistré par projet et utilise l’historique **Annuler / Rétablir** existant. La référence H1–H6 reste fixe et les nouveaux styles restent ajoutés tout en bas, dans Exemples supplémentaires. L’ordre de l’article n’affecte aucun fichier du thème exporté.

L’inspecteur utilise un seul panneau **Espacements** pour les textes par défaut, leurs variantes et les composants. Les champs **Avant / Après** précèdent les marges détaillées et le padding. Leur contexte indique la relation réellement observée : par exemple **H2 → paragraphe · rythme partagé** pour deux textes par défaut, ou **Ce style** pour une variante. Les espaces au début ou à la fin d’un contenant et les parties internes d’un composant sont identifiés séparément. Les champs locaux vides laissent la cascade s’appliquer ; une valeur zéro reste explicite. Les autres côtés et l’unité de marge sont conservés.

Les poignées suivent le même ciblage : une variante modifie sa propre marge, jamais les relations générales. Lorsqu’un composant sépare deux textes, la poignée ne traite plus ce contexte comme une fin de contenu. L’export transmet correctement les marges locales entre les blocs voisins et conserve l’adaptation fluide choisie. Le sélecteur **Style** existant permet toujours d’essayer une variante directement dans l’article ou la Page d’exemple.

## Typographie en situation — 0.80.52

La grille est **désactivée au départ** dans Page d’exemple, Couleurs et Composants. Elle est **activée au départ dans Typographie**. Le bouton Grille reste disponible dans chaque vue ; le Studio conserve le choix de chaque vue pendant la session d’édition. Les guides accompagnent la lecture sans modifier la disposition des blocs.

La vue Typographie commence par un **article** : H1, introduction, H2 et paragraphes, listes à puces et numérotées, H3, citation, code préformaté et légende. Les textes et composants se suivent dans le flux du thème ; aucune étiquette intermédiaire ni case de démonstration ne les sépare. Ils utilisent les mêmes polices, tailles et espacements que les réglages du projet.

La **Hiérarchie des titres** vient ensuite sous forme d’une référence H1–H6 plus compacte. Les styles par défaut sont communs à l’article et à la référence. Les niveaux H4–H6 restent sélectionnables et leurs tailles de référence restent modifiables dans l’inspecteur.

Les **Exemples supplémentaires** restent tout en bas, après l’article et la hiérarchie. Un nouveau style de texte ou de liste reçoit son exemple à la suite des précédents ; un style de composant est ajouté à la fin de sa vue. Le défilement vers le nouvel exemple reste automatique et fluide lorsque les préférences de mouvement du navigateur le permettent. Créer un style depuis un exemple fixe conserve le style de cet exemple initial. Les couleurs continuent d’être ajoutées dans le nuancier.

Cette organisation appartient au Studio : le format enregistré des projets et le thème exporté conservent leurs styles et leur fonctionnement.


## Images exportées par projet — 0.80.51

L’export du thème inclut uniquement les fichiers nécessaires aux **styles du projet exporté** : image de fond du site, icônes et décorations, puces personnalisées et séparateurs utilisant leur mode Image. Une variante exportable conserve ses images même si son exemple a été retiré de la grille. Les fichiers sont copiés une seule fois à partir de leur contenu, avec des chemins locaux au thème ; aucune miniature WordPress ni aucun média non référencé n’est ajouté.

Les illustrations intégrées aux chartes et l’**Image de démonstration** choisie pour le composant Image servent exclusivement à l’aperçu du Studio. Elles ne sont plus copiées dans assets/images ni intégrées en base64 au HTML exporté. Leur sélection reste enregistrée dans le projet et l’interface indique « Aperçu uniquement ». Si la même image est explicitement affectée à un style décoratif, elle est alors exportée pour cet usage.

La composition **Image et texte** reste disponible avec un bloc Image natif vide à compléter dans Gutenberg. Le modèle Typographie utilise le même principe pour un exemple Image ajouté à la grille. La composition automatique Image de charte est retirée. Les huit autres compositions courantes restent disponibles : neuf compositions au total, sans illustration imposée.

La miniature du thème choisie explicitement dans Informations reste exportée séparément sous screenshot.png ou screenshot.jpg. Les autres médias de la médiathèque et des autres projets ne sont jamais collectés automatiquement. Retirer la référence d’un style ou désactiver son mode Image retire également son fichier de l’export suivant, sauf s’il est encore utilisé par un autre style du même projet.


## Commandes dans l’inspecteur — 0.80.50

Le champ **Modifier par une commande** reste ouvert sous le choix du style dans **Élément**, avant les parties, états et propriétés. Valider avec **Entrée** ou la flèche ; **Maj + Entrée** ajoute une ligne. Le résultat met à jour les mêmes champs, l’aperçu, le projet et l’export. Chaque commande est une seule étape de l’historique **Annuler / Rétablir** déjà présent. Les réglages manuels restent accessibles.

- `font weight 400 italic #456577` : graisse, italique et couleur du texte sélectionné.
- `font-size 33px` : taille de référence, qui conserve le mode responsive du thème. Sur un H1–H6 ou un paragraphe par défaut, elle détache seulement le rang de l’échelle.
- `placeholder italic` : placeholder du formulaire, même si une autre partie est sélectionnée.
- `border #999` : couleur des bordures existantes du formulaire lorsque ses champs sont sélectionnés, sans ajouter de bordures ni changer leurs épaisseurs, rayons ou styles. Une partie explicitement nommée reste ciblée.
- `bouton d’envoi color contrast` : couleur du texte du bouton d’envoi.
- `onglet actif background accent 1` : fond de l’onglet actif dans le style sélectionné.
- `padding 8px 16px`, `border 1px dashed #999`, `font-family "DM Sans"`, `retire la couleur` : autres raccourcis directs ; plusieurs déclarations peuvent être séparées par `;`.

Les raccourcis entièrement reconnus ne sollicitent pas l’IA. Une formulation libre utilise le fournisseur et le modèle déjà enregistrés dans les réglages IA, puis applique directement une réponse structurée validée. Seuls les réglages du composant, les polices disponibles et les références du nuancier sont transmis. Une formulation ambiguë ou non prise en charge affiche une précision sans modification. Aucun appel n’est fait à chaque frappe.

La partie et l’état nommés dans la commande priment sur la sélection ; sinon celle-ci est conservée. Après une modification explicite d’une partie, l’inspecteur montre cette partie et cet état. Les propriétés omises restent intactes, une suppression explicite remet un champ local à vide. Les styles demeurent partagés comme dans les réglages manuels : le bouton d’envoi utilise le style de bouton par défaut et les légendes leur style commun. Les variantes existantes restent isolées. Une réponse arrivant après un changement de sélection ou de réglages n’écrase pas les modifications plus récentes.


## Cohérence de l’interface — 0.80.49

**Général → Mise en page** réunit désormais le profil responsive du thème, les largeurs, la typographie fluide, le suivi des espacements, la liaison contenu/textes et les **Réglages avancés** communs. Ces derniers contiennent les bornes d’écran, les coefficients de départ et d’arrivée et **Forcer les typos fluides dans WordPress**. Un coefficient lié est saisi une seule fois ; les coefficients du contenu et des textes redeviennent indépendants lorsqu’on les délie. Les valeurs enregistrées, y compris un plafond personnalisé de 117,5 %, sont conservées.

**Typographie** contient les polices, l’échelle, la hiérarchie, les cinq tailles disponibles dans Gutenberg et les espacements entre les textes. La vue Typographie conserve les titres isolés, les paragraphes et leur rythme. Les champs de taille d’un élément indiquent **Taille de référence (px)** et affichent en dessous sa taille effective dans l’aperçu. Une taille personnalisée suit toujours le mode responsive choisi.

Les variantes d’onglets disposent des mêmes réglages d’alignement, retour à la ligne et espacement que le style par défaut. Les variantes d’accordéons conservent les espacements du conteneur et des éléments. Ces commandes modifient la variante sélectionnée. La copie d’un accordéon exclut désormais l’indicateur d’onglet qui pouvait faire échouer sa validation à l’enregistrement.

Les messages de confirmation, d’erreur et d’avertissement s’affichent en notification sans déplacer la zone de travail. Le statut et les actions restent dans l’en-tête ; leur infobulle précise que l’export utilise les réglages affichés sans enregistrer le projet.

À l’entrée dans **Couleurs**, le panneau général ouvre la palette et ses attributions. Cliquer ensuite sur un exemple conserve l’accès à son inspecteur. Seules les pastilles du nuancier ouvrent leur sélecteur depuis la planche.

La couleur, l’image et le dégradé de fond sont réunis dans **Arrière-plan du site**. La commande de couleur a été retirée des attributions pour éviter le doublon ; elle utilise toujours la même référence au nuancier, avec sa pastille et la possibilité d’un champ vide.

**Retirer l’exemple** supprime seulement l’exemple de la grille. **Supprimer ce style** supprime la variante réutilisable. Les titres des panneaux sont harmonisés en français ; les propriétés CSS conservent leurs noms. Le format des projets, les schémas IA, les calculs et l’autonomie du thème restent conservés.


## Interface simplifiée — 0.80.48

Les quatre vues Page d’exemple, Typographie, Couleurs et Composants sont conservées, ainsi que leurs exemples supplémentaires, ajouts, suppressions et déplacements automatiques.

- **Général** : charte, Couleurs et ombres (palette puis attributions), Arrière-plan du site, Mise en page, Grille et unité, Transitions et animations, Options WordPress à l’export. Les panneaux secondaires restent repliés au départ. La couleur du fond reste dans les attributions ; image et dégradé restent dans Arrière-plan du site, sans commande de couleur en double.
- **Typographie** : polices par défaut, échelle et hiérarchie, Fluidité et rythme, espaces entre les blocs. Les choix stable/titres/tous les textes et le suivi des espacements se trouvent maintenant ici. **Fluidité et rythme → Réglages avancés** réunit les bornes d’écran, les coefficients de progression, l’option Forcer les typos fluides dans WordPress et les cinq tailles disponibles dans Gutenberg. Le plafond du contenu reste près de ses largeurs ; lorsqu’il est lié aux textes, les coefficients communs restent synchronisés. Un lien depuis Mise en page ouvre directement les réglages avancés, même si leurs panneaux étaient fermés.
- **Élément** : nom et sélecteurs compacts P/H1–H6 ou UL/OL, style et actions, puis partie et état si applicables, enfin propriétés. Un style d’onglets ou d’accordéon englobe toutes les parties ; changer de style ramène à l’état Normal. Les variantes restent proposées aux familles qui les prennent déjà en charge. La création d’un style conserve l’ajout et le défilement vers son exemple.
- Les couleurs locales vides montrent une pastille de la couleur effective et une infobulle, sans remplir le champ ni écrire de valeur locale. Les champs numériques vides peuvent montrer leur valeur de référence en indication discrète. La transparence est conservée. Saisir une valeur crée une exception ; effacer cette valeur rétablit la cascade habituelle.

L’aperçu de mise en page s’affiche seulement dans Général ; il ne masque plus la planche lors du passage aux réglages de typographie ou d’élément. Les tailles des titres, y compris H3, restent éditables en mode fluide : une saisie directe personnalise leur référence sans désactiver la fluidité.

Le format des projets et les paramètres IA ne changent pas. Le thème reste autonome. L’audit de l’export conserve les propriétés structurées natives de theme.json et la cascade Gutenberg ; il retire une génération redondante d’effets de liste et regroupe leur marqueur dans la même règle. Aucun nouveau moteur de transformation CSS n’est ajouté. Le CSS complémentaire reste dans le champ CSS additionnel natif introduit en 0.80.47.


## CSS additionnel, champs et placeholders — 0.80.47

Les propriétés prises en charge nativement restent dans les réglages structurés de `theme.json` : palette, typographie, couleurs et styles de blocs. Les compléments de rythme, composants, formulaires, transitions et ancres sont regroupés sous sa propriété `styles.css`, avec des sections nommées et déduplication des règles identiques. WordPress affiche cette base dans **Apparence → Éditeur → Styles → menu ⋮ → CSS additionnel**. Les fichiers `assets/components.css`, `assets/forms.css`, `assets/rhythm.css` et `assets/transitions.css` ne sont plus exportés ni chargés. Le fichier style.css obligatoire conserve les métadonnées du thème.

La partie **Placeholder** du Formulaire est distincte des Aides. Sans personnalisation du placeholder, aucune règle ::placeholder n’est générée : la couleur et l’opacité natives du navigateur restent en place. Le réglage des aides ne force plus la couleur du placeholder. Une couleur, une police ou du CSS explicitement attribués au placeholder sont exportés sans ajouter opacity:1. Les styles des champs, leurs états lecture seule/désactivé/invalide et leur focus restent exportés.

**Général → Transitions et animations → Défilement fluide**, activé par défaut, ajoute scroll-behavior:smooth uniquement si prefers-reduced-motion vaut no-preference. Aucun script n’est nécessaire pour les ancres. Les animations des composants conservent leur script optionnel ; les transitions restent du CSS. Le contrat IA expose motion.smoothScroll et la cible form-placeholder.

Les chemins des images décoratives restent portables dans le CSS, avec résolution vers les fichiers du thème sur le site de destination. Les styles sont disponibles dans le site et dans l’éditeur, sans dépendance au plugin.

**Mise à jour d’un thème déjà personnalisé :** le CSS additionnel utilisateur enregistré dans WordPress remplace la valeur de base fournie par le thème. Sauvegarder ce CSS avant la mise à jour et le fusionner avec la nouvelle base, plutôt que de le supprimer. L’export ne réécrit pas automatiquement les personnalisations stockées dans WordPress. Les modifications faites dans WordPress ne sont pas réimportées dans le projet Studio.


## En-tête et pied de page exportés — 0.80.46

Le thème contient `parts/header.html` et `parts/footer.html`, déclarés dans `theme.json` avec les zones En-tête et Pied de page. Les modèles Index, Article, Page et Typographie les appellent autour de leur contenu principal. Le titre du site n’est plus répété à l’intérieur des modèles Index/Article/Page.

L’en-tête propose les blocs natifs Logo du site, Titre du site et Navigation. La navigation affiche initialement la liste des pages publiées et dispose du menu mobile natif ; elle peut être remplacée par un menu personnalisé dans WordPress. Le pied de page contient le titre et le slogan du site. Les titres du site sont des paragraphes, sans ajouter de H1. Aucun nom de démonstration, lien externe ou identifiant de menu provenant d’un autre site n’est exporté.

Ces parties utilisent les largeurs, préréglages d’espacement et styles du thème. Elles restent éditables dans **Apparence → Éditeur → Compositions → Parties de modèle**, sans dépendre du plugin. Les personnalisations enregistrées dans WordPress priment sur les fichiers du thème. Réexporter le thème après mise à jour du plugin pour obtenir ces nouveaux fichiers.


## Tailles personnalisées fluides dans Gutenberg — 0.80.45

**Général → Mise en page → Réglages avancés → Forcer les typos fluides dans WordPress** est activé par défaut. Il agit uniquement lorsque les textes sont fluides. Le mode Titres fluides limite l’adaptation aux titres ; Tous les textes fluides l’applique aux autres blocs typographiques également. Désactiver cette option conserve le comportement natif des tailles personnalisées et les tailles déjà fluides du thème.

Les tailles numériques en px/rem saisies dans les réglages typographiques standard des blocs servent de références. Par défaut, 14 px reste à 14 px jusqu’à 400 px de fenêtre, atteint 14,875 px à 1 200 px puis 15,75 px à 2 000 px, sans continuer à grandir ensuite. Les bornes et pourcentages personnalisés du projet sont utilisés s’ils diffèrent. Les références restent enregistrées telles quelles : le rendu seul reçoit le clamp. Les expressions calc/clamp/var existantes, les unités naturellement relatives et Fit text restent indépendants.

Les nouveaux préréglages numériques ajoutés dans WordPress suivent aussi cette progression. Les cinq préréglages calculés du thème sont conservés sans second calcul. Les tailles numériques des styles globaux sont adaptées au rendu. Le thème inclut `inc/fluid-typography.php` et `assets/editor-fluid-typography.js` uniquement lorsque la fonction est active avec une typographie fluide ; `functions.php` les charge. Le script concerne uniquement l’éditeur. Aucun JavaScript de redimensionnement n’est ajouté côté visiteurs et le thème n’a aucune dépendance au plugin.

Les paramètres sont exportés sous `settings.custom.studioFluidTypography` dans theme.json. Le contrat IA expose `adaptation.forceWordPressTypography` (booléen) dans les propositions brutes et `studio.adaptation.forceWordPressTypography` dans les propositions natives. Changer de profil conserve ce choix. Les anciens projets reçoivent la valeur activée par défaut à la lecture ; leur thème déjà installé reste inchangé tant qu’il n’est pas réexporté.


## Palette et attributions

Dans **Général → Couleurs et ombres**, toutes les couleurs sont présentées ensemble directement sous le titre, sans séparation principale/secondaire. Chaque couleur possède un seul point d’édition. **Ajouter une couleur** ne lui attribue aucun usage automatiquement.

Le panneau **Attributions des couleurs** vient après le nuancier. Les listes affichent une pastille à gauche du nom, dans le champ sélectionné et dans les options. Le clavier permet de les ouvrir, parcourir, choisir ou fermer. Les valeurs vides restent vides et les anciennes couleurs directes restent sélectionnables. Transparence, usages, sauvegarde et export sont conservés. Les ombres restent en dessous ; image et dégradé restent dans **Arrière-plan du site**.

## Paramètres accessibles aux IA

Les dix Abilities exposent les réglages persistants de conception : typographie, rythme, adaptation, dimensions, couleurs et attributions, arrière-plan, animations, options Gutenberg, métadonnées du thème, styles détaillés, variantes et exemples. Les schémas précisent les propriétés, types, choix, limites, unités et collections. La validation du modèle garde la priorité pour les contraintes entre paramètres et les propriétés propres aux composants et états.

`minimal-theme-studio/get-parameter-schema` reçoit `project_id` et un chemin, par exemple `design.styles.list.normal.indent`, et retourne son schéma et sa valeur courante. Le parcours conseillé est de lire le projet et sa révision, découvrir les paramètres utiles, prévisualiser, puis enregistrer le brouillon.

Le chat reçoit le même contrat : `theme` + `studio` pour les fragments natifs pris en charge, ou `changes` pour les autres réglages. Les formats ne se mélangent pas. Les longueurs brutes suivent les unités du Studio ; les objets sont fusionnés, les listes fournies sont remplacées entièrement. `studio.createStyles` conserve le parcours d’ajout sûr des styles nommés et de leurs exemples. Les sélections de texte par indice sont fusionnées sans effacer les autres exemples.

Les paramètres temporaires de l’interface (zoom, sélection, onglet, position des repères), les identifiants des fournisseurs IA et l’activation du thème ne font pas partie des réglages de conception exposés. Le chat utilise uniquement des identifiants de médias déjà connus du projet. Aucun appel IA payant n’est nécessaire aux tests automatisés.

## Styles par défaut communs

Le panneau **Général → Couleurs et ombres → Attributions des couleurs** définit la couleur du texte, celle des titres si nécessaire, les liens et leur survol, les boutons, les surfaces secondaires, les fonds des champs et panneaux, les bordures, le focus clavier et les états succès/erreur/avertissement. Les valeurs sont liées au nuancier ou peuvent utiliser une couleur personnalisée avec opacité. Le fond principal figure dans ces mêmes attributions.

Un champ sans valeur reste visuellement vide. Les textes et titres sans couleur propre suivent leur parent ; ils peuvent donc suivre un groupe coloré dans Gutenberg. Les fonds et bordures gardent leur comportement CSS propre : aucune couleur de fond ni bordure n’est ajoutée automatiquement à tous les blocs. Les composants qui en possèdent utilisent les rôles communs. Effacer une couleur locale retire son exception, sans écrire une copie de la couleur générale. Effacer le fond du site retire sa couleur explicite ; les anciens projets conservent leur fond Base lors de la migration.

L’export place les styles globaux et natifs dans `theme.json`, ainsi que les références aux couleurs partagées. Les rôles de surface, champs, bordure, focus et états sont également disponibles sous `settings.custom.studioDefaults` (variables `--wp--custom--studio-defaults--…`). Les paragraphes ne répètent plus les propriétés typographiques identiques à celles de la racine. Les choix de l’éditeur de site, des groupes, des blocs et des styles supplémentaires peuvent prendre le dessus. Le CSS complémentaire ne répète plus les styles normaux natifs des liens et boutons, afin de respecter la priorité des réglages Gutenberg.

Les projets existants sont migrés en détachant les couleurs automatiques qui correspondent à leur charte ; les couleurs différentes restent explicites. Les styles nommés existants sont conservés. Le contrat IA/Abilities expose `studio.globalStyles`, et une couleur de texte native à la racine est traitée comme une couleur globale.


## Retirer les exemples de composants

En vue Composants, chaque exemple ajouté à la grille dispose du lien « × Supprimer » à droite de son libellé, comme les exemples de texte. Ce lien retire uniquement cet exemple : le style reste disponible et exporté. Les exemples fixes ne proposent pas cette action. Annuler permet de rétablir un exemple retiré.


## Création de styles par l’assistant

L’assistant peut créer des styles nommés de boutons, listes UL/OL, séparateurs, paragraphes, titres H1–H6, onglets et accordéons, puis définir leurs propriétés et états dans une même proposition. Les styles existants restent présents. Les styles d’onglets et d’accordéons couvrent le composant entier ; leurs parties peuvent recevoir des réglages distincts. Chaque création ajoute un exemple en bas de la vue correspondante ; Prévisualiser et Appliquer affichent cette vue et rejoignent le nouvel exemple.

Le protocole partagé du chat et des Abilities expose `studio.createStyles` : une liste de `{type, slug, name}`, suivie de `studio.elements` pour les propriétés. Les titres utilisent les cibles `heading--slug` et conservent leur niveau H1–H6 ; les autres utilisent `type--slug`. Les créations sont ajoutées avant de résoudre les cibles dans la même proposition. Les doublons, propriétés non prises en charge, polices indisponibles et limites dépassées sont refusés avant toute application. La génération ne sauvegarde pas le projet et n’active aucun thème. Les définitions, propriétés, exemples et états sont inclus dans l’export autonome.


## Saisie directe des tailles de texte

En vue Typographie, les champs font-size de P et H1–H6 restent modifiables même lorsque le texte est lié à un rang de l’échelle. Une taille saisie directement devient personnalisée pour cet élément ; elle ne change pas l’échelle ni les autres titres. La taille affichée est la valeur de référence : le profil fluide continue de s’appliquer. Choisir de nouveau un rang rétablit le lien à l’échelle.


## Arrière-plan du site

Le panneau **Général → Arrière-plan du site** propose une couleur liée au nuancier (Base par défaut, ou transparent), une image de la médiathèque et un dégradé linéaire ou radial. L’image dispose de réglages Couvrir/Contenir/Taille d’origine, de neuf positions, de répétition et de défilement normal ou fixe. Le dégradé est placé au-dessus de l’image : ses couleurs peuvent être transparentes.

Le projet conserve ces réglages ; l’aperçu et le thème autonome les appliquent. L’export copie l’image dans `assets/images/` et utilise une référence locale `file:./` dans les styles racine de `theme.json`, sans dépendance à la médiathèque source. La couleur conserve sa référence au nuancier. La combinaison image + dégradé utilise le support natif de WordPress 7.1 ; dans ce cas le thème déclare cette version minimale et son schéma correspondant. Couleur, image seule et dégradé seul restent compatibles avec la version minimale habituelle du thème.


## Listes UL et OL

Dans Typographie, sélectionnez une liste puis choisissez **UL** ou **OL** en haut du panneau Élément. Les réglages, la sélection de style et les variantes sont indépendants. UL propose les puces et images de puce ; OL propose les chiffres, lettres et chiffres romains. La création d’un style OL ajoute son exemple en bas de la vue Typographie.

Les sélecteurs exportés ciblent respectivement `ul.wp-block-list` et `ol.wp-block-list`. Aucun style de puce UL ne s’applique aux listes numérotées, même si Gutenberg conserve la classe d’une variante après un changement de type. Les formats natifs OL, le numéro de départ et l’ordre inversé restent disponibles. Les noms de variantes dans Gutenberg portent UL ou OL. Réexportez/réinstallez le thème pour mettre à jour ses feuilles de style existantes.


## Compositions et animations

Le dossier `patterns/` contient des compositions natives : introduction avec bouton, trois services, appel à l’action, témoignage, tableau des offres, coordonnées, FAQ et présentation en onglets. Les compositions Image et Image/texte sont également fournies lorsqu’une image de charte est disponible. Elles apparaissent dans les compositions de Gutenberg après installation du thème et utilisent ses polices, couleurs et espacements. Aucun contenu n’est ajouté automatiquement aux pages. Les liens et coordonnées sont des exemples à adapter. Les FAQ/onglets sont masqués dans l’inserteur si les blocs natifs correspondants sont absents (WordPress 6.9/7.1 respectivement).

Dans Général → Transitions et animations, deux options indépendantes sont désactivées par défaut :

- **Transitions CSS** : couleurs, fonds, bordures, ombres et autres états des liens, boutons et champs ; éclaircissement discret au survol des images. Exporte `assets/transitions.css`.
- **Animations JavaScript** : ouverture/fermeture des accordéons et apparition du panneau d’onglet sélectionné. Exporte `assets/motion.js`, chargé en pied de page sans bibliothèque tierce. Le comportement, les états et le clavier restent gérés par les blocs natifs.

Les effets sont visibles dans le Studio et respectent la préférence de réduction des mouvements. Ils restent autonomes une fois le thème exporté ou installé. La désactivation d’une option retire son fichier et son chargement du prochain export.


La Page d’exemple conserve une structure commune simplifiée : introduction avec image, trois cartes, contenu avec liste et citation, tableau, FAQ et formulaire. Ses textes et sa première image suivent la charte choisie (Point de départ, Maison des Tilleuls, Atelier Rivage ou Le web en commun). Les titres et paragraphes se suivent dans les flux natifs du thème ; les sections utilisent les espacements de sa palette, sans doubles paddings. Les comparaisons H1–H6 restent dans la vue Titres. Les identifiants des textes conservés restent stables ; ceux des textes retirés restent réservés pour préserver les projets. Le formulaire utilise le composant HTML du Studio, sans service d’envoi. Cette composition de prévisualisation n’est pas ajoutée à l’export du thème.

Les vues Titres, Couleurs et Composants partagent la largeur du contenu. Dans la Page d’exemple, la navigation et le pied de page occupent toute la largeur ; le contenu rédactionnel, le tableau et les accordéons restent en largeur du contenu ; l’introduction, les trois cartes et le formulaire utilisent la grande largeur. Ces largeurs suivent les réglages du projet et gardent les marges intérieures sur les petits écrans.

## Actions depuis la liste — 0.80.8

Exporter ZIP et Installer utilisent la dernière version enregistrée du projet, relue au clic. Les modifications non enregistrées du formulaire Informations ne sont pas incluses. Un thème existant nécessite confirmation avant remplacement ; aucune activation automatique. Les actions de l’éditeur restent disponibles pour les réglages affichés.

## Image du thème — 0.80.7

Dans Informations, choisir ou téléverser une image PNG/JPG depuis la médiathèque (1200 × 900 px recommandés), la remplacer ou la retirer puis enregistrer. Une vignette carrée de 40 px apparaît à gauche du projet sans augmenter sa hauteur. Le fichier complet est inclus à la racine du thème en screenshot.png ou screenshot.jpg ; le recadrage carré concerne uniquement la liste. Les limites existantes des images et du téléversement WordPress restent applicables.

## Informations du thème — 0.80.6

Le lien Informations de chaque projet ouvre un formulaire : description, auteur et son site, version du thème, site du thème, licence et URL. Enregistrer conserve les champs avec le projet et les reprend dans style.css à l’export ou à l’installation. Annuler abandonne la saisie. Le nom reste géré par Renommer ; Text Domain et exigences techniques restent automatiques.

## Projets et réglages — 0.80.4

Liste des projets au format WordPress : ajout près du titre, lien Réglages près du nom du plugin, titres cliquables et actions Renommer / Supprimer. Réglages directement visibles, sans accordéons ni carte blanche, avec libellés et champs alignés.

## Séparateurs et export — 0.80.3

La largeur choisie pour un séparateur reste identique dans le Studio, Gutenberg et le site publié : elle ne peut plus être ramenée à 100 px par le style natif WordPress. Les images utilisent par défaut « Étirer sur toute la largeur ». Les choix explicites « Contenir » ou « Répéter horizontalement » restent conservés. Pour corriger un thème déjà exporté ou installé, réexportez le projet puis remplacez le thème. Les personnalisations enregistrées dans Gutenberg restent prioritaires ; remplacer les fichiers du thème ne les supprime pas.

## Réinitialisations — 0.79.1

Les boutons de remise à zéro ont une présentation secondaire commune et sont désactivés lorsque les valeurs correspondent à leur référence. Réinitialiser cet élément restaure le niveau natif sélectionné aux valeurs de la charte, en conservant l’échelle et la hiérarchie actuelles, les polices globales, les autres éléments et variantes. Les espacements propres au niveau reviennent aux recommandations. Revenir au rythme recommandé compare les espacements réels plutôt que le seul indicateur personnalisé ; Rétablir la hiérarchie reste visible et désactivé tant que les rangs sont conformes. Les icônes de remise à zéro par propriété conservent leur comportement conditionnel.

## Général — 0.78.0

Ordre : Charte visuelle, Grille, Couleurs et ombres, Mise en page, Options WordPress à l’export. La liaison contenu/typographie est unique ; lorsqu’elle est active, les pourcentages communs de départ et d’arrivée remplacent les champs en double. Le bloc Largeurs fluides offre un sélecteur unique : désactivées, contenu et grande largeur, contenu uniquement, grande largeur uniquement. Avancé ne répète plus ces commandes. Les deux plafonds ont des champs compacts et des libellés homogènes. Les explications longues et panneaux d’aide redondants sont retirés. Les données de projet, calculs et exports restent inchangés.

## Réglages du plugin — 0.77.1

L’écran **Réglages → Minimal Theme Studio**, réservé aux administrateurs disposant de manage_options, regroupe fournisseur/modèle préférés, budget de réponse et délai, catalogue et test minimal, Abilities/MCP et informations techniques. Les préférences sont enregistrées dans une option du site, sans clé API et sans inclusion dans les projets ou les exports. Les connecteurs WordPress conservent leurs clés et leur configuration.

La liste des projets et le chat proposent un lien vers cet écran. Le lien du chat ouvre un nouvel onglet pour préserver le travail ; après modification, recharger Studio pour charger les nouvelles préférences. L’onglet Général ne contient plus Connexion IA ni Limites du Studio ; ses options WordPress à l’export restent dans le thème. Aucun test ou appel de génération n’est lancé automatiquement lors de l’ouverture des réglages.


## Diagnostic IA — 0.75.1

Le chat distingue désormais les erreurs reconnues du fournisseur (quota, authentification, réseau, certificats, délai, modèle, contexte ou budget) et fournit un diagnostic partageable sans corps brut ni clé. Les paramètres repliables permettent de choisir explicitement un budget plus élevé et un délai de 60 ou 90 secondes. Les valeurs par défaut restent inchangées, aucune relance n’est automatique. Cela facilite le diagnostic ; cela ne garantit pas le fonctionnement d’un connecteur dont la configuration ou le réseau échoue. Guide : [CHAT.md](CHAT.md).

## Protocole de design pour les IA — 0.75.0

Traduction de fragments WordPress (`theme`) vers les réglages du Studio, avec une section `studio` pour grille, rangs, rythme et responsive. Catalogue des propriétés, états et unités issu du même tableau que le traducteur ; erreurs avec chemin précis et refus des fonctions non prises en charge. Ce n’est pas un importeur complet de theme.json.

Deux Abilities de découverte s’ajoutent aux sept existantes : get-design-overview et get-element-schema. preview-changes/update-project acceptent le nouveau format ; le format historique reste compatible. Le chat reçoit un contexte ciblé et des exemples, et propose des changements natifs sans devoir apprendre tout le modèle interne. Les validations et exports existants restent utilisés. Guide : [DESIGN-PROTOCOL.md](DESIGN-PROTOCOL.md).


## Chat de conception — 0.74.0

Nouvel onglet IA avec consignes, historique de session, image de référence issue de la médiathèque, découverte des fournisseurs WordPress configurés et choix automatique ou explicite. Le fournisseur et le modèle utilisés sont affichés. Les modèles incompatibles avec les images sont refusés.

Les réponses sont validées par le moteur de proposition existant. Prévisualisation temporaire sans modification, application au brouillon en une étape annulable, puis enregistrement manuel. Les propositions obsolètes sont bloquées. Les références ne sont pas exportées comme assets. Ni MCP Adapter, ni l’exposition des Abilities ne sont nécessaires pour le chat local. Guide : [CHAT.md](CHAT.md).


## Abilities et connexion IA — 0.73.0

Sept Abilities natives, facultatives et désactivées par défaut : lecture du catalogue/projets, création, duplication, proposition validée et mise à jour atomique du projet par révision. Panneau Général → Connexion IA avec interrupteur réservé à l’administrateur, état de l’API et du MCP Adapter, adresse du serveur par défaut et catalogue des actions.

Mêmes modèles et validations que le Studio, avec calcul des tailles liées et rythme, facteurs responsive synchronisés, limites et isolation par compte/site. Installation et activation restent manuelles. MCP Adapter et l’authentification du client sont configurés séparément. Guide, unités et exemples : [AI.md](AI.md).



## Fiabilité et performances — 0.72.0

Suppression protégée par révision et comparaison atomique du contenu. Les écritures de projets sont sérialisées par compte et site ; un conflit ne supprime pas le travail plus récent. Limite de 50 projets pour créer/dupliquer, sans retirer les anciens projets au-dessus de la limite. La liste lit des résumés légers, pas les projets complets.

En multisite, chaque site dispose de ses projets. Les anciens projets sans site d’origine sont conservés dans leur stockage historique et copiés uniquement sur le site principal du réseau. Aucun média n’est réaffecté automatiquement. Sur un site simple, les identifiants et données existants sont conservés.

L’aperçu réutilise en mémoire les assets déjà reçus (64 entrées, 24 Mo maximum). Les réponses suivantes ne retransmettent pas les mêmes données base64 ; aucun endpoint public, fichier de cache ou changement des assets exportés. Le HTML/CSS reste régénéré côté serveur pour la cohérence. Le doublon de CSS du rythme des composants est supprimé.

L’interface rappelle qu’exporter ou installer n’enregistre pas le projet. L’enregistrement reste manuel ; l’avertissement de fermeture et l’historique sont conservés.

Atelier visuel de typographie, proportions et rythme vertical pour générer un thème blocs autonome. Interface JavaScript sans compilation, utilisant les composants fournis par WordPress.

## Liaison de lecture fluide — 0.71.0

Le profil Lecture fluide active la liaison des pourcentages du contenu et de la typographie. Modifier leur départ ou leur plafond met les deux à jour dans la même opération. Le profil conserve le libellé Lecture fluide lorsque ses bornes ou pourcentages liés sont ajustés, tant que son comportement reste identique. Les autres profils conservent leurs règles de personnalisation.

Une chaîne est proposée près du plafond du contenu et dans Typographie et rythme lorsque les deux adaptations sont actives. Délier conserve exactement les valeurs et affiche Personnalisé · base Lecture fluide. Les deux progressions peuvent ensuite diverger. Relier copie les pourcentages actuels des textes vers le contenu ; l’infobulle précise ce choix. Désactiver une adaptation du contenu ou des textes désactive aussi leur liaison. Les espacements conservent leur réglage Suivent la typographie / Stables.

Le booléen adaptation.linkContentTypography est enregistré avec le projet et l’historique. La validation refuse un indicateur lié avec des échelles contradictoires. Les anciens projets Lecture fluide dont les deux progressions concordent sont liés sans modifier les valeurs ; ceux dont les plafonds diffèrent restent indépendants. Une déliaison explicite reste déliée même si les valeurs sont identiques. Le thème exporté conserve des variables CSS bornées et autonomes, sans script de liaison public.

## Départ et plafonds explicites — 0.70.0

Dimensions du site présente d’abord la largeur du contenu et la grande largeur en rem, avec équivalents en pixels. En mode fluide, ce sont les références de départ ; Contenu jusqu’à (%) et Grande largeur jusqu’à (rem) indiquent les plafonds d’arrivée. L’interrupteur Largeurs fluides active/désactive les deux ensemble. Les choix indépendants restent accessibles dans Avancé et leur état fixe/fluide est indiqué. Une grande largeur fixe reprend son plafond d’arrivée.

Typographie et rythme garde son choix stable/titres/tous les textes et son plafond indépendant Textes jusqu’à (%). L’exemple de 16 px affiche les tailles aux deux bornes. Les tailles restent au niveau de départ en dessous de la première fenêtre et au plafond au-delà de la seconde. Les fenêtres et les pourcentages de départ sont dans Avancé, replié par défaut. Les largeurs restent limitées par les conteneurs et paddings natifs.

Les pourcentages du contenu sont stockés séparément (`adaptation.contentMinScale` et `contentMaxScale`), validés et utilisés à l’identique dans les variables CSS exportées et le calcul de l’aperçu. Pour un ancien projet sans ces champs, ils reprennent les anciens minScale/maxScale pour conserver le rendu. Changer ensuite le plafond du contenu ne modifie plus la typographie ni le rythme. Les valeurs et options existantes sont conservées ; aucune dépendance au plugin dans le thème exporté.

## Largeurs sans pourcentage caché — 0.69.0

La grande largeur fluide n’utilise plus 92vw. Son maximum progresse de la borne basse à la borne haute entre les deux fenêtres de l’Adaptation commune. Les pourcentages d’échelle ne s’appliquent pas à cette largeur : seuls les réglages explicites de largeur et de fenêtre interviennent. La formule CSS clamp() utilise un coefficient vw calculé à partir de ces bornes, sans pourcentage arbitraire supplémentaire. En mode fixe, wideSize reste le maximum en rem.

La largeur réellement occupée reste limitée par le conteneur natif WordPress et ses paddings. Les paddings du site ne sont plus plafonnés à 5vw : les préréglages de grille et les valeurs par côté sont respectés, y compris zéro. Ils restent des styles natifs modifiables dans Gutenberg. Les anciennes valeurs de largeur, le choix fixe/fluide, les bornes et les espacements sont conservés ; les anciens projets bénéficient du nouveau calcul à leur prochaine prévisualisation ou export.

## Adaptation plus lisible — 0.68.0

Le panneau Adaptation présente le profil, les dimensions du site, la typographie et le rythme, puis l’Adaptation commune. Les champs, valeurs, profils et calculs exportés sont conservés. Les choix du contenu sont renommés Fixe / Fluide ; une plage de maxima en pixels suit les échelles communes et un bouton ouvre directement leurs quatre réglages. Le bloc commun indique les cibles réellement actives. Il reste disponible même si aucune cible ne l’utilise.

La grande largeur conserve son maximum, son interrupteur fluide et sa borne basse, présentés séparément avec le calcul 92 % de la fenêtre. La borne basse n’est pas un min-width forcé sur mobile. Une indication rappelle l’alignement Pleine largeur de Gutenberg. Bords, gouttière et références de grille restent inchangés. Les aides longues sont repliées dans Détails des dimensions et Comprendre ces réglages. Les informations en pixels utilisent la référence 1 rem = 16 px, pas une mesure de l’écran courant.

## Dimensions en pixels — 0.67.0

Les champs de largeur du contenu et de grande largeur minimale/maximale affichent leur équivalent de référence en pixels sous leur libellé, en petit et gris. Le calcul suit l’unité de grille et les valeurs enregistrées ; l’infobulle rappelle 1 rem = 16 px. Les champs restent éditables en rem et l’export conserve ses unités et règles adaptatives.

## Couleurs de navigation — 0.66.0

Les liens du menu ont une couleur normale indépendante des liens généraux. Les sélecteurs de navigation conservent la priorité nécessaire face aux règles natives de WordPress, dans l’aperçu et les feuilles exportées. Les états survol, focus et actif prennent le relais ; les liens des sous-menus héritent de leur panneau et ceux du menu mobile de sa couleur. Aucune déclaration !important n’est ajoutée. La couleur normale est également déclarée sur le bloc natif core/navigation pour son héritage. Effacer une valeur conserve le fonctionnement existant de la cascade.

## Navigation et couleurs — 0.65.0

La barre rassemble Grille et l’unité, puis les contrôles de largeur à droite. L’aimantation reste accessible dans les options de grille. **Adapter l’aperçu** ajuste uniquement le zoom à l’espace disponible ; désactivez-le pour afficher à 100 %. Ces réglages ne changent pas l’export.

Les quatre boutons Page d’exemple, Titres, Couleurs et Composants fonctionnent comme un choix exclusif, avec navigation au clavier. Les titres du menu d’ajout sont libellés Titre niveau 1 à 6. Le bouton Ajouter à la grille est désactivé sur la page composée. Dans Couleurs, les boutons haut et bas ouvrent une popup de création : nom et couleur restent temporaires jusqu’à confirmation. Annuler ne modifie pas le projet ; l’ajout confirmé est annulable. La limite reste de 24 couleurs.

Les grands nuanciers de la vue Couleurs sont rectangulaires ; les petites pastilles de réglage restent rondes.

## Icônes Gutenberg — 0.64.0

Une sélection des SVG officiels `@wordpress/icons` identifie les choix des menus d’ajout (P, H1–H6, listes, boutons, onglets, accordéons, médias, formulaires…), les sept sélecteurs typographiques, la cible de l’inspecteur et les champs de largeur de contenu et de grande largeur. Les textes, infobulles et noms accessibles restent présents. Les options des listes déroulantes HTML natives restent textuelles.

Les SVG et leur rendu React sont locaux, sans CDN ni police d’icônes. Ils sont réservés à l’interface du plugin ; le thème exporté ne les charge pas. Les icônes de liaison et de réinitialisation choisies précédemment restent inchangées. Les sources et la licence GPL-2.0-or-later sont conservées dans `assets/icons/gutenberg/` avec le commit d’origine.

## Ajouts à la planche typographique — 0.63.0

**+ Ajouter à la grille** est proposé en haut et en bas des vues Hiérarchie des titres et Composants. Le menu de Hiérarchie propose H1–H6 et Paragraphe ; celui de Composants garde son catalogue. Une infobulle indique la nature des ajouts. Depuis la version 0.65, Page d’exemple présente un bouton désactivé et Couleurs un ajout de couleur.

La planche Hiérarchie conserve ses sept références Par défaut, puis les exemples supplémentaires, puis la démonstration titre + paragraphe et les caractères. Les exemples supplémentaires possèdent un libellé de type et de variante. On peut y choisir une variante existante, en créer une et supprimer l’exemple sans supprimer sa définition de style. La création d’une variante de texte prépare également un exemple de comparaison. Créer une variante depuis un exemple supplémentaire conserve celui d’origine et crée une nouvelle comparaison. La page composée garde la sélection de style sur son exemple.

Les références isolées restent visibles au style par défaut : choisir une variante depuis une référence sélectionne ou ajoute son exemple de comparaison. Les anciennes affectations sur ces références sont transférées dans des exemples supplémentaires. Le format de projet passe à 16 ; les exemples sont enregistrés avec le projet, duplicables avec lui et inclus dans Annuler/Rétablir. La limite est de 40 ajouts, avec des identifiants stables et une validation du type et des affectations. Les ajouts n’entrent dans aucun modèle ni composition exportée ; les styles restent exportés normalement.

## Variantes de titres par niveau — 0.62.0

Chaque variante de titre appartient désormais à un seul niveau H1–H6. Créer **card** depuis H3 l’ajoute uniquement au catalogue H3. L’exemple sélectionné reçoit cette variante ; les autres H3 gardent Par défaut tant qu’on ne la choisit pas pour eux. Modifier une variante partagée met à jour les seuls exemples qui la portent. Les variantes de niveaux différents peuvent avoir le même nom et restent indépendantes.

L’héritage, la réinitialisation et l’application des chartes utilisent le niveau associé. Les sélecteurs CSS ciblent par exemple `h3.wp-block-heading.is-style-…`, y compris pour le CSS personnalisé. Dans theme.json, la variante native comporte du CSS limité au niveau ; elle ne définit plus de propriétés communes à tous les titres. Les feuilles complémentaires gardent cette portée et restent chargées dans le site et l’éditeur.

Le thème exporté inclut un petit script réservé à Gutenberg lorsqu’il contient des variantes de titres. Il filtre leurs choix selon le niveau du titre sélectionné, sans modifier les classes enregistrées ni les styles tiers. Les libellés enregistrés précisent le niveau. Aucun script supplémentaire n’est chargé sur le site public.

Les anciens projets sont migrés au format 15. Une ancienne variante affectée à plusieurs niveaux devient une copie indépendante par niveau utilisé, avec les valeurs et affectations conservées. Une ancienne définition sans affectation est conservée sous forme de copies indépendantes pour les six niveaux. Le plafond reste de 16 variantes par niveau ; les budgets de taille et de CSS restent contrôlés. La suppression revient à Par défaut pour les exemples concernés et reste annulable.

## Couleurs en situation — 0.61.0

Le sélecteur de vue comporte **Couleurs**, à côté de Page composée, Hiérarchie des titres et Composants. La planche présente la palette réelle (noms, codes et usages conseillés), les textes et fonds, deux surfaces avec bordures, les actions plein/Outline, les états Normal/Survol/Focus, les messages de succès/erreur avec icône et texte, et un formulaire avec un exemple d’erreur. Les quatre chartes utilisent ces mêmes cas, avec leurs propres palettes et styles.

Cliquer une pastille ou une surface illustrative ouvre la couleur correspondante dans Général. Cliquer un titre, un paragraphe ou un composant ouvre ses réglages habituels dans Élément. Les styles des boutons, liens et champs sont ceux du projet ; leurs références de couleur sont indiquées. Les indications d’usage restent des conseils, indépendants des noms/slugs WordPress. Renommer ou modifier une pastille garde son identifiant. Les couleurs optionnelles supprimées ont un remplacement sûr dans les illustrations.

La page composée comporte maintenant une accroche en Accent, un texte secondaire en Accent 3, le groupe image/texte sur Accent 2, les cartes sur Accent 5 et deux messages illustratifs près du formulaire. Les panneaux utilisent les préréglages d’espacement de la grille et de vrais groupes de démonstration. Les styles des composants restent partagés ; les surfaces illustratives ne constituent pas un nouvel éditeur de blocs ni des réglages de mise en page. Le survol du bouton plein d’Interface utilise désormais Accent 6 lors de l’application de cette charte.

Les références et styles du thème sont exportés comme auparavant ; la composition fixe de la planche Couleurs et ses annotations ne sont pas exportées. Les messages sont des démonstrations, sans envoi de formulaire. Les nouveaux exemples textuels disposent de leurs propres identifiants, conservant les anciennes affectations de styles.

## Repères des prévisualisations — 0.60.0

La vue **Hiérarchie des titres** distingue désormais les titres H1–H6 seuls, un paragraphe seul, la démonstration de rythme titres + paragraphes conservée, un séparateur éditable, puis les caractères et chiffres. Des libellés discrets et des filets séparent les parties. Les nouveaux exemples isolés possèdent leurs propres identifiants de sélection, sans modifier les anciennes affectations de styles. Ils permettent de régler la typographie ; les poignées d’espacement restent dans la démonstration de rythme.

Dans **Composants**, chaque ajout possède un libellé permanent avec le type et le nom du style. Les états Normal, Survol et Focus restent visibles pour boutons et liens. Les repères sont placés hors des boîtes éditées et utilisent une typographie d’interface indépendante, pour distinguer les espaces de présentation des espacements du thème.

La **Page composée** garde son rendu sans libellés. Aucun filet, libellé ou nouvelle composition de démonstration n’est exporté dans le ZIP du thème. Tous les contrôles et exemples restent raccordés aux données existantes.

## Charte Interface et palettes — 0.59.0

**Interface** remplace le nom Atelier (identifiant interne `atelier` conservé). La charte verte adopte DM Sans, un texte de référence à 18 px / interligne demandé 1,6, des titres denses et une hiérarchie Contrastée : H1 ≈ 54,93 px, H2 ≈ 43,95 px, H3 ≈ 28,13 px. Les tailles restent liées à l’échelle. Les interlignes effectifs sont aimantés si l’aimantation est activée.

Le rythme recommandé distingue les titres et leur texte des changements de groupe. À unité 8 px, les distances sont calculées sur la grille : paragraphes ≈ 24 px ; avant H2 ≈ 56 px ; après H2 ≈ 16 px ; citations 64 px. Les groupes et colonnes reprennent la respiration du H2 sans changer la gouttière interne. Changer de grille recalcule le rythme recommandé ; les espacements personnalisés restent conservés. Les anciennes données Atelier ne sont pas automatiquement remplacées : appliquer Interface depuis le sélecteur pour obtenir ces réglages.

Les quatre chartes proposent dix couleurs : `base`, `contrast`, `accent`, `accent-2` à `accent-8`. Les identifiants et noms sont partagés entre les chartes ; les valeurs diffèrent. Accent 5 ajoute une surface soutenue, Accent 6 un accent sombre, Accent 7 un vert de succès et Accent 8 une couleur d’erreur utilisée par les formulaires. Ces noms sont des conventions : les autres thèmes doivent employer les mêmes slugs pour reprendre les références.

Dans chaque pastille, les accents sont supprimables. Leurs références actuelles deviennent des couleurs personnalisées de même valeur pour préserver le rendu ; Base et Contrast restent les références obligatoires du fond et du texte. L’historique permet d’annuler la suppression. Les graisses 800 et 900 sont désormais disponibles pour les polices compatibles.

## Navigation, pagination et page composée — 0.58.0

Les exemples de **Navigation** et **Pagination** préparent les styles des blocs natifs de WordPress. Ils sont sélectionnables dans la page composée et ajoutables dans Composants. Aucune nouvelle famille de blocs Gutenberg n’est enregistrée ; le Studio ne crée aucun menu partagé ni requête d’articles. Les vrais liens, menus et boucles se construisent ensuite dans Gutenberg.

Navigation distingue **Liens du menu**, **Sous-menu**, **Menu mobile** et **Conteneur**. Les liens ont des états Normal, Survol, Actif et Focus. Les panneaux disposent des contrôles contextuels existants : couleurs, typographie, espacements, bordures, effets et CSS. Choisir Menu mobile affiche le panneau natif dans le cadre de démonstration ; son positionnement local reste limité à l’aperçu. Les clics sur les liens d’exemple ne quittent pas le Studio.

Pagination distingue **Liens et numéros**, **Page courante** et **Conteneur**. Les styles s’appliquent aux paginations natives d’articles et de commentaires. L’exemple est statique, pour comparer les états ; il ne construit aucune requête ni pagination de contenu.

L’export déclare les styles natifs dans theme.json et les sélecteurs complémentaires dans assets/components.css, déjà partagée avec l’éditeur. Les espaces utilisent les cinq références de grille, ou une longueur relative pour un multiple personnalisé. Les chartes réinitialisent les nouveaux styles ; les anciens projets restent conservés, avec les références natives de base tant que ces réglages ne sont pas renseignés. Annuler/Rétablir et l’icône de réinitialisation restent disponibles.

Le tableau est retiré de la page composée, avec son texte de présentation. Il reste disponible dans **Composants**, avec ses réglages, ses styles et son export. Les identifiants d’exemples de texte existants ne sont pas réattribués.

## Annuler et rétablir — 0.57.0

L’en-tête propose **Annuler** et **Rétablir**. Les raccourcis **Ctrl/Cmd+Z**, **Ctrl/Cmd+Maj+Z** et **Ctrl+Y** fonctionnent aussi lorsque le focus est dans l’aperçu. À l’intérieur d’un champ de saisie, l’annulation native du navigateur reste disponible ; les boutons d’en-tête agissent sur les modifications validées du projet.

L’historique couvre le nom, les réglages généraux, la typographie, les couleurs et effets, les chartes, les styles et les ajouts/suppressions d’exemples. Les affectations temporaires de variantes dans la page composée sont restaurées avec les définitions correspondantes. Un glissement est regroupé ; les mises à jour liées d’une même action et la saisie de texte pendant une session de focus sont regroupées également. Une nouvelle modification après annulation supprime la branche Rétablir.

L’historique reste en mémoire pendant l’ouverture du projet : jusqu’à **50 étapes**, avec un budget de **16 Mio** pour les instantanés. L’enregistrement ne l’efface pas et le statut non enregistré reflète le résultat d’une annulation. Quitter le projet ou recharger la page le réinitialise. Les préférences d’aperçu, le défilement et la navigation ne créent pas d’étapes. Les opérations sur la liste des projets, les fichiers de médias/polices installés et l’installation/activation d’un thème ne sont pas annulés. Aucun historique n’est ajouté au JSON du thème ni stocké en base.

## Disposition de l’interligne — 0.56.0

L’indication Référence / Aperçu est placée sous le contrôle line-height, à l’extérieur du conteneur horizontal du champ. Elle conserve la largeur du champ et revient à la ligne dans sa propre colonne. Le composant partagé corrige aussi les variantes de texte et les autres composants qui affichent cette aide. Aucun changement de valeur ni d’export.

## Disponibilité de la réinitialisation — 0.55.0

L’icône Réinitialiser reste visible à 25 % d’opacité et désactivée tant que les propriétés visées correspondent à la référence de charte. Une modification ou un effacement la rend active et pleinement visible. Rétablir la référence la désactive de nouveau. La comparaison couvre les champs, couleurs et groupes, respecte les valeurs non définies et ignore les écarts inférieurs à la précision enregistrée. Elle réutilise la restauration existante, sans nouveau stockage ni changement d’export.

## Valeurs non définies — 0.54.0

Les listes de propriétés affichent **Défaut** pour une valeur non renseignée. Les champs numériques restent blancs, sans placeholder. Ce libellé est uniquement une indication d’interface : il n’écrit aucune valeur CSS initial/inherit et ne modifie pas l’export.

## Icône de réinitialisation — 0.53.0

Le bouton utilise le tracé du fichier back.svg fourni, avec la couleur d’accent de WordPress. Le tracé rempli remplace l’ancien tracé ouvert, qui pouvait être rempli par les styles des composants WordPress. Dimensions 16 × 16 px, infobulle Réinitialiser et libellé accessible conservés. Le SVG source figure dans assets/icons/back.svg.

## Effacer ou réinitialiser une valeur — 0.52.0

L’icône de retour, avec l’infobulle **Réinitialiser**, rétablit uniquement la propriété ou le groupe visé à partir de la charte du projet. Par exemple, Atelier rétablit pour H3 une graisse de 600, un espacement de lettres de −0,5 px et aucune décoration. La référence est fournie par la définition de charte, indépendamment des modifications enregistrées dans le projet. Les couleurs réutilisables restent des références à la palette ; une couleur supprimée de la palette peut être rétablie sous sa valeur hexadécimale d’origine.

Les champs sont directement éditables. Effacer un nombre puis valider, ou choisir l’option vide d’une liste, retire la déclaration explicite (valeur nulle dans le projet, omise à l’export). Le champ reste blanc ; aucun placeholder « initial » ni résultat calculé ne le remplace. La cascade CSS détermine alors le rendu. Les anciennes actions Hériter et Edit des champs partagés sont remplacées par cette séparation. Les couleurs disposent de l’action **Effacer la valeur** dans leur sélecteur.

Une variante de texte se réinitialise à la référence du niveau ou du paragraphe correspondant ; son rang suit l’échelle courante, sans réinitialiser l’échelle, la grille, les autres variantes ou les autres propriétés. Sans charte, la réinitialisation retire la personnalisation pour reprendre les références de base du Studio. Aucune modification des données existantes n’est effectuée à l’ouverture du projet.

## Saisie, rangs et signature des citations — 0.51.0

Les champs numériques partagés autorisent les saisies intermédiaires (champ vide, décimale, etc.). La sortie du champ ou Entrée valide ; Échap annule ; une valeur hors limites rétablit la précédente. L’aperçu se met à jour après validation. Typographie, espacements, bordures, ombres et dimensions d’image utilisent ce comportement. Les autres champs qui disposaient déjà d’une saisie différée la conservent.

Les valeurs affichées sont limitées à deux décimales, sans arrondir les données enregistrées par simple focus/sortie du champ. Depuis la version 0.52, vider un champ supprime sa déclaration et l’icône de retour rétablit la référence de charte. Pour les variantes de texte, la référence d’interligne utilise les dimensions du thème, sans mesurer à nouveau le rapport dans le viewport fluide. Une indication distingue la hauteur de référence et la hauteur effective de l’aperçu.

Les variantes de paragraphes et titres proposent d’abord un rang dans l’échelle. Le rang suit les changements de l’échelle générale, avec une limite de 96 px de référence conforme aux variantes ; choisir une taille manuelle détache uniquement la variante. L’export résout le rang en propriétés natives, sans exporter une propriété sizeRank non reconnue par WordPress.

Les citations proposent **Texte / Signature** dans Partie à modifier. Cliquer sur la signature la sélectionne directement. Police, taille, interligne, couleurs, espacements et effets sont indépendants de ceux du texte. Le sélecteur natif `blockquote.wp-block-quote > cite` est inclus dans la feuille de styles du thème, également chargée dans l’éditeur. Aucun nouvel éditeur de contenu n’est ajouté.

## Variantes et exemples indépendants — 0.50.0

Chaque titre et paragraphe de démonstration possède un identifiant stable. Choisir ou créer une variante l’affecte seulement à l’exemple sélectionné. Un autre exemple peut conserver Par défaut ou recevoir volontairement cette même variante. Modifier une variante met à jour uniquement les exemples qui l’utilisent. Les anciennes affectations restent valides.

La typographie d’une variante utilise ses propres propriétés, sans modifier la police, la taille ou l’interligne du niveau de base. Ses marges se règlent dans Espacements ; le rythme général du niveau reste dans Typographie. Les variantes sont toujours exportées sous forme de styles de blocs WordPress réutilisables. Les affectations de la page composée et des caractères restent des exemples d’aperçu.

## Position de l’aperçu pendant l’édition — 0.49.0

Une modification dans l’inspecteur conserve le défilement courant de l’aperçu. La restauration d’une position mémorisée intervient uniquement lorsqu’on passe d’une vue à l’autre, et non à chaque rechargement du document isolé. Le choix d’une autre page d’essai conserve son retour explicite en haut. Le projet et l’export ne changent pas.

## Réinitialisation complète lors du choix d’une charte — 0.48.0

L’application ou la réapplication d’une charte remet tous les réglages visuels des éléments, parties, variantes et états à ses valeurs de départ : typographie, hiérarchie et rythme, couleurs, côtés de marges et padding, bordures, rayons, ombres et CSS personnalisé. Les anciennes références d’images et d’icônes sont retirées des styles ; l’image locale de la nouvelle charte redevient disponible par défaut. Cela ne supprime aucun média de la bibliothèque WordPress.

Les variantes ajoutées conservent leurs noms et restent assignées aux exemples de composants existants. Leurs propriétés repartent du style de base de la nouvelle charte. Les marqueurs des variantes de listes reviennent au marqueur par défaut de cette charte (actuellement `disc`), au lieu de conserver l’ancienne puce ou une image. Les ombres globales retrouvent les cinq préréglages par défaut, et les affectations de variantes aux exemples de titres et paragraphes sont retirées. Les variantes textuelles elles-mêmes restent disponibles, avec leurs nouvelles valeurs.

La grille (unité et aimantation), les dimensions du site, le profil responsive, les options Gutenberg, le nom du projet et la liste des exemples ajoutés sont conservés. Il s’agit de paramètres indépendants de la charte ; les espacements et tailles recommandés sont recalculés dans ce cadre. Les états, panneaux ouverts et affectations temporaires des exemples de démonstration reviennent à leur présentation par défaut.

**Annuler l’application** restaure les réglages antérieurs, y compris les images, les puces, les ombres et les affectations des textes. Les modifications ultérieures de ces références invalident cette annulation, comme les autres modifications visuelles. Le statut « personnalisée » suit désormais ces réglages également. Les projets avec des ombres et affectations par défaut conservent leur signature antérieure.

Vérification : 60 contrôles réinitialisent un projet dont chaque élément, partie, variante et état a été modifié, pour chacune des quatre chartes, avec comparaison à une application neuve et réapplication idempotente. Un parcours d’interface vérifie ensuite application, état propre, annulation et sauvegarde avec restauration exacte des styles antérieurs.

## Rythme des composants et colonnes contenues — 0.47.0

Les sections image/texte et les trois cartes utilisent de vrais blocs natifs `core/columns` et `core/column`. Elles restent par défaut dans la largeur de contenu du thème, avec sa gouttière native. Elles suivent l’adaptation de cette largeur et s’empilent sur mobile. La page ne force plus l’alignement grande largeur.

Les conteneurs artificiels des exemples sont retirés de la page composée : les listes, citations, tableaux, figures et formulaires sont leurs véritables blocs de flux. Les espaces fixes de section, les corrections de margin et les `!important` d’espacement de ces exemples sont supprimés. Les comparaisons de l’atelier conservent leur organisation indépendante.

Le rythme partagé utilise les cinq références natives issues de la grille. Bases par défaut :

| Enchaînement | Base |
| --- | --- |
| Paragraphe → liste | 1 unité |
| Paragraphe → image, tableau, code ou séparateur | 2 unités |
| Titre → composant | Même espace que titre → paragraphe à ce niveau |
| Composant → paragraphe | 2 unités, 4 après une citation |
| Composant → titre | Espace d’ouverture du niveau de titre, avec au moins l’air requis par le composant |
| Composant → composant | Gouttière du site, sans addition des marges |
| Citation | Au moins 4 unités avant/après, sauf personnalisation |

À 8 px, les citations disposent de 32 px ; à 5 px, de 20 px. Un premier bloc de flux n’ajoute pas d’espace avant par défaut. Les relations s’appliquent entre voisins du même conteneur ; elles n’imposent pas des marges aux cellules, aux paragraphes internes de citation ni aux champs de formulaire.

Le bloc suivant porte l’intervalle. Les valeurs Avant/Après des composants sont des bases contextuelles ; saisir des marges physiques dans l’inspecteur les remplace, y compris zéro ou une unité différente de la grille. Les personnalisations avancées sont également conservées. Les anciennes bases de citation 2/3 unités sont ramenées à 4 ; les côtés personnalisés restent prioritaires.

Les règles sont exportées dans les styles du JSON et dans `assets/rhythm.css`, avec des références de préréglages et des variables de transition. Les propriétés natives de marge consomment ces variables pour garder le même résultat dans WordPress. Les sélecteurs conservent une spécificité modérée : les changements de marges des styles globaux Gutenberg peuvent prendre le dessus. Vérifications effectuées dans un thème exporté avec unités 8/5, marges explicites zéro, puis marges Gutenberg de 7/11 px ; vérification des vues et des variantes dans l’interface.

## Contextes et images des chartes — 0.46.0

Chaque charte dispose d’un jeu de textes indépendant dans `includes/contexts/<charte>.json` :

| Charte | Contexte | Image locale |
| --- | --- | --- |
| Standard | Point de départ, studio numérique | Bureau sobre, ordinateur et carnet |
| Classique premium | Maison des Tilleuls, maison d’hôtes | Coin de lecture, bois ancien, ivoire et bordeaux |
| Atelier | Atelier Rivage, céramique artisanale | Pièces en grès et émaux vert pétrole |
| Éditorial contemporain | Le web en commun, publication autour de WordPress | Composition de papier et modules bleus |

La page composée, la hiérarchie et les exemples de composants reprennent les titres, paragraphes, légendes, libellés de boutons, listes, citations, tableaux et messages du contexte. Les données du projet, les largeurs et les choix d’adaptation restent indépendants de ces textes fixes. Aucun éditeur de contenu n’est ajouté.

**Éditorial contemporain** part désormais d’Inter **16 px / 24 px** à la référence, avec EB Garamond Regular pour les titres, la même échelle 1,25 et des légendes de 14 px. Inter conserve son fichier variable (100–900). Les tailles de titres et le rythme recommandé suivent la nouvelle base. Un profil fluide continue à faire varier les valeurs rendues selon l’écran. Les projets existants ne sont pas réinitialisés : pour adopter ces valeurs, réappliquer la charte depuis son sélecteur (confirmation habituelle).

Les images générées sont locales et optimisées en WebP 1200 × 800 dans `assets/chart-images/<charte>.webp`. À l’export, seule l’image de la charte choisie est incluse sous `assets/images/chart-<charte>.webp`. Une composition native **Image — <contexte>** dans `patterns/charte-image.php` permet de l’insérer depuis Gutenberg ; elle utilise `get_theme_file_uri()`, sans dépendance au plugin ni URL du site d’origine. La composition complète de la page de démonstration reste exclue de l’export.

Une image choisie dans la médiathèque pour l’élément Image reste prioritaire. Dans ce cas, l’image de charte inutilisée et sa composition ne sont pas ajoutées au ZIP. Les budgets d’assets existants s’appliquent aussi aux images de charte. Les descriptions alternatives sont renseignées, et les légendes suivent les styles de légende du thème. Les contextes sans charte conservent leur illustration générique.

Les consignes de génération et la provenance des quatre visuels sont documentées dans `assets/chart-images/README.md`.

## Un sélecteur de vue et un inspecteur commun — 0.45.0

Les onglets Page de démonstration / Atelier et le sélecteur Textes d’essai sont remplacés par **Vue**, avec trois choix : **Page composée**, **Hiérarchie des titres**, **Composants**. Le texte personnalisé est retiré. La hiérarchie montre H1–H6 et les paragraphes, puis un séparateur éditable, des sous-titres et des paragraphes d’alphabets, accents, chiffres et ponctuation. Les styles typographiques restent ceux du thème, sélectionnables au clic. Les caractères ne constituent plus une vue séparée.

La vue **Composants** propose **+ Ajouter à la grille** en haut, à côté du sélecteur, et en bas de la planche. Les deux boutons ont les mêmes choix et les mêmes limites. Les exemples ajoutés précédemment sont conservés, ainsi que leur suppression. Ils restent les seuls exemples ajoutables ou supprimables : les autres compositions sont fixes.

### Styles de section et de carte

Dans **Composants → Ajouter à la grille**, choisissez **Section** ou **Carte**. L’exemple apparaît en bas de la planche et le Studio défile jusqu’à lui. Sous le titre de l’inspecteur, utilisez **+ Ajouter un style**, nommez-le, puis choisissez la partie à modifier parmi **Conteneur**, **Titres**, **Texte**, **Liens** et **Boutons**. Un champ vide suit les styles du thème et du conteneur parent. Le conteneur accepte notamment les couleurs, les bordures, les arrondis, les ombres, les marges, le padding et l’intervalle entre blocs. Le retrait d’un exemple laisse son style disponible. La suppression d’un style remet ses exemples sur **Par défaut**. Ces opérations suivent l’historique Annuler/Rétablir.

Après export, sélectionnez un bloc **Groupe** dans Gutenberg et choisissez le style nommé sous **Styles**. Les deux familles ont des identifiants distincts dans les fichiers `styles/*.json` et suivent les références du projet. La carte peut conserver ses couleurs et ses réglages à l’intérieur d’une section sombre. Les réglages locaux d’un bloc dans Gutenberg gardent la priorité. Dans le modèle Typographie exporté, l’image de démonstration de la carte devient un bloc Image vide.

L’inspecteur permet maintenant les mêmes choix et la même gestion des styles dans toutes les vues : création et suppression des variantes disponibles, modification des propriétés et sélection des états. Le renvoi vers l’atelier disparaît. Choisir une variante pour un exemple de la page ou de la hiérarchie est une affectation temporaire d’aperçu. Les propriétés et les définitions de variantes sont partagées avec le projet et exportées ; aucun exemple fixe supplémentaire ni affectation temporaire n’est enregistré dans la liste des composants. Le survol/focus demandé s’affiche sur l’exemple de la page ; les comparaisons côte à côte restent réservées aux composants.

Le format du projet et le générateur du thème sont conservés. Cette organisation ne permet ni de réécrire les contenus ni de construire une page.

## Fond continu et textes d’essai — 0.44.0

Le fond autour du cadre de simulation suit la couleur de fond réellement calculée dans l’aperçu, avec du blanc en l’absence de couleur. Le pourtour gris et l’ombre du cadre sont retirés ; les contrôles de l’administration gardent leurs surfaces habituelles.

**Textes d’essai** est limité à quatre choix : **Page composée**, **Hiérarchie · titres et paragraphes**, **Caractères et chiffres**, **Texte personnalisé**. Seule Page composée affiche les images, colonnes, liens et composants de démonstration. Les trois autres affichent uniquement les titres H1–H6 et les paragraphes de comparaison, sans image, formulaire, tableau ni composants. Les guides de colonnes y sont masqués. Le passage à un autre texte revient en haut et sélectionne un texte, sans changer les styles du projet. L’atelier reste indépendant.

## Page de démonstration et atelier — 0.43.0

Deux onglets au-dessus de l’aperçu utilisent le même projet et le même inspecteur. **Page de démonstration** présente une composition fixe : introduction H1/H2 et paragraphes, image avec légende à gauche et H3/texte à droite, séparateur, lien intégré, liste, citation, lien « Lire la suite », trois colonnes de contenus inégaux avec boutons, tableau centré, second séparateur et formulaire court. Les tailles, couleurs, interlignes et espacements utilisent les styles partagés. Les marges de page, largeurs et gouttières suivent les références du projet. Les colonnes se superposent à 781 px et moins ; les tableaux peuvent défiler horizontalement.

Un clic sur un texte, un lien, une image, un bouton, une liste, une citation, un séparateur, un tableau ou une partie du formulaire ouvre les réglages correspondants. Modifier un style change tous les exemples qui le référencent. Les variantes présentées sont choisies parmi celles qui existent déjà (première variante de bouton ; séparateur « dots » si disponible, sinon première variante). Aucun style supplémentaire n’est créé pour composer la page. Le lien d’inspecteur **Variantes dans l’atelier** donne accès à leur travail isolé. Les états comparés et la suppression des exemples ne figurent pas dans cette page.

**Atelier de composants** est vide pour un nouveau projet. Les composants déjà ajoutés aux projets précédents sont conservés. **+ Ajouter à la grille** reste disponible ici, avec les styles, variantes et états normal/survol/focus. La sélection et la position de défilement de chaque vue sont conservées lors du passage à l’autre ; les vues et les textes d’essai ne sont pas enregistrés dans les données du thème.

Les repères **Rythme** et **Colonnes** sont indépendants. Colonnes montre les limites du contenu, les colonnes et leurs gouttières ; le rythme conserve les poignées accessibles au clavier. Le sélecteur **Textes d’essai** donne accès à **Hiérarchie complète · H1–H6**, pour comparer les niveaux en dehors de la page composée.

La composition reste propre au Studio : ni déplacement, ni ajout de sections, ni constructeur de page. Le thème exporté garde ses fichiers et modèles habituels, ses styles et ses assets ; aucune classe de démonstration ni CSS de ces compositions n’est ajoutée à l’export. La création des mises en page reste le rôle de Gutenberg.

## Grille plus discrète — 0.42.0

Quadrillage cyan allégé, lignes verticales plus discrètes et fonds des blocs moins opaques. Seul l’élément sélectionné conserve son contour. Les poignées d’espacement apparaissent sur la sélection, au survol du bloc ou de la poignée, et au focus clavier. Elles affichent les multiples de l’unité (ex. 1,5×) ; l’infobulle indique les pixels de référence et les pixels rendus après adaptation.

L’origine du quadrillage suit le premier bloc et son calage optique. Les marges latérales de la planche utilisent les dimensions du site configurées, sans dépendre du thème actif ni cumuler deux paddings. Ces repères et corrections de rendu restent propres à l’aperçu : les réglages du projet et le thème exporté ne sont pas modifiés.

## En-tête et options Gutenberg — 0.41.0

Le nom du thème se modifie via **Éditer** dans l’en-tête (Entrée pour valider, Échap pour annuler), puis **Enregistrer** pour sauvegarder le projet. Le champ est retiré de Général et l’état d’enregistrement reste visible dans l’en-tête. La liste des projets propose aussi **Renommer**, qui enregistre immédiatement le nouveau nom sans ouvrir le projet. Cette action préserve les autres réglages et refuse les révisions concurrentes.

**Exporter .zip** est affiché sans icône. **Installer le thème** conserve la flèche vers le bas.

Les options de palettes sont nommées **Afficher les … WordPress par défaut** : leur état écrit les booléens `settings.color.defaultPalette`, `defaultGradients` et `defaultDuotone` dans `theme.json`. Désactivées, elles masquent les choix natifs dans Gutenberg. WordPress conserve les variables CSS natives pour les contenus existants ; ces interrupteurs ne sont pas un outil de suppression des CSS WordPress. La palette du thème reste exportée. Aucun tableau de préréglages `gradients` ou `duotone` personnalisé n’est généré par le Studio. Les options **Autoriser les … personnalisés** permettent la saisie dans Gutenberg, sans créer de préréglages dans le Studio. Les valeurs enregistrées dans les projets existants sont conservées.

## Installation sur le site — 0.40.0

L’en-tête propose **Installer le thème** (flèche vers le bas) et **Exporter .zip** (sans icône depuis 0.41.0). Les deux actions utilisent les réglages affichés, même non enregistrés ; elles ne sauvegardent pas automatiquement le projet.

**Installer le thème** génère le même package que l’export ZIP et l’installe avec `Theme_Upgrader`, sans modifier le thème actif. Après réussite, la fenêtre propose **Activer le thème** puis **Ouvrir l’éditeur** lorsqu’il est actif ; **Voir les thèmes** ouvre le gestionnaire natif. Fermer la fenêtre laisse le thème installé sans activation.

Si le dossier existe, une fenêtre identifie le thème et exige une case de confirmation avant remplacement. Elle signale si le thème est actif ou utilisé comme parent du thème actif. Les fichiers sont remplacés, mais les styles et modèles enregistrés dans Gutenberg restent en base et peuvent conserver la priorité. Le Studio vérifie à nouveau le projet et les fichiers avant écriture : une modification entre la vérification et la confirmation impose de recommencer. Une installation simultanée du même thème est verrouillée. Le remplacement utilise la sauvegarde temporaire et la restauration natives WordPress en cas d’échec ; ce mécanisme de secours n’est pas un historique permanent.

L’installation exige `install_themes` et `edit_theme_options`, le remplacement exige aussi `update_themes`, et l’activation exige `switch_themes`. Les demandes et reçus temporaires sont liés au compte et au site. Aucun chemin de fichier, ZIP externe ou URL de package fourni par le navigateur n’est accepté. Les liens symboliques et les dossiers qui ne sont pas des thèmes valides ne sont pas remplacés ; la vérification d’un thème existant est plafonnée à 2 000 fichiers et 64 Mo.

L’installation directe nécessite les droits d’écriture natifs WordPress sans saisie FTP/SSH. Sinon, le message invite à exporter puis installer le ZIP avec le gestionnaire WordPress. Sur un multisite, les autorisations réseau restent respectées : un thème installé n’est pas autorisé automatiquement sur le réseau. Les fonctions d’export et les réglages existants sont conservés ; le format de projet reste 14.

## Sécurité, budgets et édition Gutenberg — 0.39.0

Le calage optique du premier H1 reste uniquement dans l’aperçu du Studio. Aucun script de déplacement, span optique ou réglage d’alignement sur la grille n’est exporté. Le H1 du site respecte les paddings et la mise en page définis dans Gutenberg.

Les propriétés natives restent dans `theme.json`. Les déclarations CSS avancées compatibles (couleur, taille, interligne, letter-spacing, côtés, etc.) y sont aussi reportées pour rester effectives sans bloquer une personnalisation ultérieure dans Gutenberg. Les compléments sont exportés dans le JSON et dans `assets/components.css`, `assets/forms.css` et `assets/rhythm.css`, déclarés avec `add_editor_style()` et chargés par `functions.php`. Les sélecteurs utilisent une spécificité modérée, et les feuilles sont placées avant les styles globaux WordPress, y compris lorsque les blocs les enfilent avant `wp_head`. Les changements de taille, couleur, padding et marges faits dans les styles globaux ou sur les blocs peuvent ainsi prendre le dessus. Le survol des variantes conserve sa priorité sur leur état normal ; le CSS avancé explicitement marqué `!important` reste prioritaire par choix du développeur.

Le CSS avancé n’accepte que des déclarations et des fonctions locales connues : calculs, variables, couleurs, dégradés, transformations, filtres, etc. Les URL, imports, échappements et fonctions de chargement telles que `image-set()` sont refusés côté interface et serveur. La médiathèque WordPress reste le point d’entrée des images ; les SVG acceptés restent disponibles et ne sont pas réécrits. Leur assainissement reste celui de WordPress et du plugin d’import utilisé, par exemple Safe SVG. Les extensions exécutables ne peuvent plus entrer dans les assets exportés, même si une pièce jointe est mal déclarée comme image.

Les limites protègent le travail de conception ; elles ne sont pas installées dans le thème et ne limitent pas les futurs contenus du site :

| Ressource | Limite |
| --- | --- |
| Projet et corps des requêtes Studio | 1 Mo |
| CSS avancé | 10 Ko par champ, 64 Ko au total |
| Images | 32 images distinctes ; 8 Mo par fichier et au total |
| SVG | 1 Mo par fichier, inclus dans le budget images |
| Images de l’aperçu | 3 Mo et environ 4 mégapixels par image ; 4 Mo au total |
| Polices | 12 familles ; 24 variantes par famille ; 4 Mo par fichier et 8 Mo au total |
| HTML de prévisualisation | 20 Mo |

L’aperçu préfère les dérivés `large`, `medium_large` ou `medium` existants dans WordPress ; le fichier original reste celui de l’export. Une limite dépassée retourne un message explicite, sans supprimer le média ni modifier les limites de téléversement WordPress. Les miniatures de l’inspecteur utilisent également les tailles WordPress disponibles. Les mises à jour de l’aperçu sont temporisées à 250 ms et les requêtes périmées sont annulées côté navigateur.

Les projets existants conservent leurs données et leurs fonctions ; le format reste 14. Les valeurs qui dépassent désormais les budgets ou contiennent du CSS interdit doivent être réduites avant prévisualisation ou export.

## Polices héritées et options WordPress — 0.38.0

**Typographie → Polices par défaut** contient la police du thème puis la police des titres. Le choix **Police du thème** pour les titres est un héritage réel : changer la famille du thème met aussi à jour ces titres. Chaque H1–H6 peut choisir une autre famille dans **Élément**. Priorité : famille individuelle → famille commune des titres → famille du thème. La police commune des titres est installée et embarquée même si elle n’est utilisée nulle part ailleurs. La taille personnalisée reste fluide quand l’adaptation générale l’est.

Les familles fournies et les familles importées depuis la bibliothèque WordPress conservent une famille générique de secours : par exemple `"Poppins", sans-serif` ou `"EB Garamond", serif`. Une pile déjà complète est conservée ; une famille importée sans secours reçoit `sans-serif`, ou le générique de la famille Studio correspondante si elle est reconnue. Les déclarations `@font-face` gardent leur nom de famille seul, conformément à CSS.

**Général → Options WordPress à l’export**, en bas de l’inspecteur, regroupe treize interrupteurs :

| Groupe | Options |
| --- | --- |
| Palettes WordPress | Couleurs pleines, dégradés, duotones du core |
| Outils de l’éditeur | Root padding aware alignments, outils d’apparence étendus, couleurs/dégradés/duotones personnalisés, tailles de texte et espacements personnalisés, margin, padding, block-gap |

Les interrupteurs activent les préréglages et contrôles disponibles dans Gutenberg ; les styles, couleurs et dimensions conçus dans le Studio restent exportés. Les cinq tailles de police et les cinq espacements Studio sont conservés : les palettes natives de tailles restent désactivées pour éviter des doublons. Les réglages d’adaptation du Studio restent prioritaires sur la typographie fluide native.

Tout est activé dans les nouveaux projets. Les projets précédents gardent leurs options : palette de couleurs WordPress et outils d’apparence étendus désactivés, autres options activées. Le format de projet passe à 14. Si les six anciens titres avaient tous la même police explicite, celle-ci devient leur famille commune sans changement visuel ; les exceptions mélangées sont conservées. La migration est unique et conserve l’état des chartes non modifiées.

**Élément** rassemble toujours les contrôles de la cible : famille, rang, taille/interligne uniques, graisse, letter-spacing, décoration, espaces, couleurs, effets et variantes. Les clics sur le texte ouvrent cet onglet. **Typographie** garde aussi l’échelle et le rythme communs. Le panneau Espaces entre les blocs utilise la présentation d’un panneau principal.

Dans l’aperçu, sélectionner un nouvel onglet ou titre d’accordéon affiche son état **Normal**, sans l’activer. Un second clic sur la même cible active l’onglet ou ouvre l’accordéon ; les boutons Actif/Ouvert du panneau restent disponibles. Un troisième clic ferme l’accordéon. Ces états de démonstration ne modifient pas le projet ni le thème exporté. La commande de liaison des côtés utilise une chaîne séparée barrée quand les valeurs sont indépendantes.

## Éditorial contemporain — 0.35.0

La charte utilise désormais EB Garamond Regular pour les titres et citations, avec Inter pour le texte. La graisse 300 (Light) est disponible dans les contrôles typographiques, en complément des graisses existantes. Les polices officielles et leurs licences sont incluses localement ; EB Garamond est installé dans la bibliothèque native à l’application de la charte ou à l’enregistrement d’un projet qui l’utilise.

Les projets existants conservent leurs polices. Réappliquer **Éditorial contemporain** pour adopter la nouvelle paire ; cela réapplique aussi les autres fondations visuelles de la charte. Instrument Serif reste disponible pour les projets qui l’utilisent déjà.

## Hiérarchies de titres — 0.34.0

Dans **Typographie → Échelle et hiérarchie**, **Hiérarchie des titres** répartit les rangs, indépendamment du **Rapport de l’échelle** et de la taille de référence :

| Profil | H1 | H2 | H3 | H4 | H5 | H6 |
| --- | --- | --- | --- | --- | --- | --- |
| Régulière | 5 | 4 | 3 | 2 | 1 | 0 |
| Éditoriale | 5 | 2 | 1 | 0 | 0 | 0 |
| Compacte | 3 | 2 | 1 | 0 | 0 | 0 |

Avec une référence de 20 px et un rapport 1,2, Éditoriale donne H1 ≈ 49,77 px, H2 ≈ 28,8 px et H3 ≈ 24 px. H4–H6 sont à 20 px et restent différenciables par leurs autres styles. Cette répartition s’inspire du contraste entre grand titre et sous-titres discrets ; elle ne reproduit pas exactement Smashing Magazine.

Changer de profil redéfinit les tailles H1–H6 et les relie à l’échelle. Les familles, graisses, interlignes, référence, rapport, grille, dimensions, adaptation et autres styles restent en place. Le rythme recommandé se recalcule ; les espacements personnalisés sont conservés. L’aide repliable explique cette portée avant utilisation.

Chaque rang et taille reste modifiable dans **Élément**. Le profil affiche « personnalisée » quand un titre s’écarte de ses rangs ou utilise une taille indépendante. Changer ensuite la référence ou le rapport conserve les tailles indépendantes. La réinitialisation d’un niveau retrouve le rang de son profil actuel. **Rétablir la hiérarchie** réapplique les rangs à tous les titres quand le profil a été personnalisé.

Les cinq préréglages Gutenberg conservent leurs slugs `small`, `medium`, `large`, `x-large`, `xx-large`. Les trois grands reprennent les rangs H3, H2 et H1 du profil choisi ; les exceptions locales ne redéfinissent pas ces préréglages communs. L’export en rem conserve les profils fluides et le comportement Mixte des petits titres.

Les projets précédents gardent leurs rangs, tailles et styles, avec le profil de référence Régulière ; aucune répartition n’est appliquée automatiquement. La signature des chartes enregistrées reste compatible. Réappliquer la charte Éditorial contemporain utilise maintenant la hiérarchie Éditoriale ; les autres chartes retrouvent Régulière. L’annulation d’une charte restaure aussi la hiérarchie précédente.

## Textes d’essai — 0.33.0

Le sélecteur **Textes d’essai**, sous les outils de l’aperçu, propose **Hiérarchie** (planche initiale), **Lecture** (paragraphes de longueurs variées et titres plus longs), **Caractères & chiffres** (alphabets, accents, glyphes ambigus, prix, ponctuation, gras et italique) et **Texte libre** (une phrase commune aux titres et un paragraphe à saisir).

Les échantillons utilisent les véritables styles, familles, variantes, tailles, interlignes et espacements du projet. Cliquer sur un texte conserve la sélection de l’élément et les poignées d’espacement. Le choix et le texte libre restent présents pendant les modifications et les régénérations de l’aperçu. Ils ne changent pas l’état enregistré du projet, ne sont pas conservés après fermeture et ne sont pas exportés. Le modèle Typographie conserve la planche initiale.

Les quatre nouvelles familles Work Sans, Poppins, Open Sans et Outfit sont disponibles dans les sélecteurs globaux et par élément. L’enregistrement d’un projet installe les familles Studio utilisées dans la bibliothèque native WordPress. Seules les familles utilisées sont intégrées dans le ZIP du thème, avec leurs variantes et licences.

## Polices et chartes

Quatre chartes : **Standard** (Arial), **Classique premium** (Libre Baskerville / Source Sans 3, ivoire et bordeaux), **Atelier** (DM Sans, blanc minéral et vert pétrole) et **Éditorial contemporain** (EB Garamond / Inter, blanc papier et bleu).

Dix familles libres sont fournies localement dans leurs fichiers TTF officiels : Libre Baskerville, Source Sans 3, DM Sans, Instrument Serif, EB Garamond, Inter, Work Sans, Poppins, Open Sans et Outfit. Instrument Serif est statique à 400 ; Poppins possède neuf graisses statiques droites et italiques. Les autres familles sont variables. Outfit est fourni uniquement en droit, conformément aux variantes disponibles dans sa distribution. Aucun appel à Google Fonts. Les cartes de chartes utilisent les mêmes familles que la planche. À l’application d’une charte ou à l’enregistrement d’un projet, les familles Studio utilisées sont installées dans la bibliothèque native WordPress via les contrôleurs officiels, sans remplacer les familles déjà installées. Consulter Apparence → Polices (ou Styles → Typographie → Gérer les polices selon WordPress).

Les projets existants conservent leurs réglages. Réappliquer Classique premium pour remplacer l’ancienne paire Georgia / Arial ; l’application remplace les personnalisations visuelles comme auparavant. Les polices Studio restent sélectionnables individuellement.

L’export copie uniquement les familles utilisées (y compris dans les variantes), leurs variantes droites et italiques, et leurs licences OFL dans `assets/fonts/`. Les familles sont déclarées par `settings.typography.fontFamilies[].fontFace` dans `theme.json` : elles deviennent des polices du thème dans les sélecteurs et la bibliothèque WordPress, même lorsque le plugin est désactivé. Le thème ne dépend ni des fichiers du plugin ni de la bibliothèque du site d’origine.

Les polices conservent leur licence SIL OFL 1.1 ; le code du plugin reste sous GPL. Voir `assets/fonts/README.md` et les fichiers `OFL.txt`.

## Éditorial contemporain

EB Garamond Regular (400) pour H1–H6 et les citations ; Inter pour les paragraphes, formulaires, boutons et libellés des onglets/accordéons. Inter est proposé en Light (300), Regular (400), Semi Bold (600) et Bold (700) ; les légendes et aides sont en Light, les contrôles en Semi Bold et le texte courant en Regular. La graisse Bold sert aux accents en gras et reste sélectionnable. La famille Inter variable complète est conservée pour les autres projets. Palette papier #fffefa, encre #20282f, bleu #244dcc, surfaces #f0f2f5, texte secondaire #626c76 et bordures #d1d7de. Boutons plein/outline à angles droits, panneaux sobres et bordures fines.

Référence 18 px, échelle 1,25, interligne demandé 1,6 pour le texte et 1,12 pour les titres, puis calage par la grille. H1 vaut environ 54,93 px à l’échelle de référence. Les profils d’adaptation et les dimensions du projet restent conservés : la charte suit le choix responsive existant. Aucun nouveau type de contenu ni modèle de mise en page n’est ajouté.

## Installation et mise à jour

Dans **Extensions → Ajouter une extension → Téléverser une extension**, choisissez `minimal-theme-studio-<version>.zip`. Si une version est déjà installée, choisissez **Remplacer la version actuelle par celle téléversée**. Ouvrez ensuite **Apparence → Theme Studio**.

Prérequis : WordPress 6.6 minimum, PHP 7.4 minimum, extension PHP ZipArchive pour exporter. Vérifié sur WordPress 7.1.4 et PHP 8.4.27. Les nouveaux onglets natifs nécessitent WordPress 7.1 ; les accordéons nécessitent WordPress 6.9. Le menu indique les éléments indisponibles sur les versions antérieures. Le thème exporté déclare automatiquement la version minimale requise par les exemples ajoutés.

Le nom, les polices, tailles et échelles des brouillons existants sont conservés. Les anciens profils d’espacement restés entièrement aux valeurs fixes initiales adoptent le nouveau rythme recommandé. Les profils qui correspondent déjà aux recommandations restent liés. Les autres espacements sont conservés en mode personnalisé, y compris les exceptions héritées.

## Charte Classique premium

La sélection de charte propose **Standard**, **Classique premium**, **Atelier** et **Éditorial contemporain**, avec quatre cartes comparables. Chaque aperçu reprend les véritables familles, couleurs et caractères de la charte. Cliquer sur une carte prépare le choix ; le projet ne change qu’après **Appliquer la charte…**. L’annulation et le statut personnalisé fonctionnent pour les quatre chartes.

**Classique premium** associe Libre Baskerville pour les titres, citations et intitulés d’onglets/accordéons, et Source Sans 3 pour le texte courant. Les fichiers officiels sont inclus localement, sans téléchargement externe. Les titres sont réguliers, avec un espacement de caractères de −0,3 px ; les boutons sont plus généreux et leurs rayons ramenés à 2 px.

La référence passe à **17 px**, avec une échelle **1,25** et un interligne demandé de 1,6 pour le texte. Les hauteurs de ligne et espacements recommandés suivent la grille conservée. Les listes, panneaux, tableaux et champs reprennent la hauteur de ligne effective du texte courant. Les cinq préréglages de polices et cinq espacements restent les mêmes références partagées.

Palette : ivoire #faf7f0, encre brune #28221f, bordeaux #702e3b, pierre claire #f1e9dd, taupe #6f6258 et bronze discret #c8b89f. Boutons plein et outline, liens/focus bordeaux, panneaux chaleureux et bordures sobres sont définis pour tous les éléments existants. Les ombres restent désactivées par défaut.

Comme Standard, cette charte conserve le nom, la planche, les médias, les variantes nommées, l’unité/aimantation, les largeurs et le profil d’adaptation. Les variantes de titres reçoivent aussi le poids régulier de la charte. Les nouveaux projets continuent de démarrer avec Standard ; aucun projet n’est basculé automatiquement vers Premium.

La prévisualisation n’impose plus de fond blanc : elle affiche la couleur réelle du thème, notamment l’ivoire de cette charte. L’export est autonome et modifiable ensuite dans Gutenberg.

## Nouveautés 0.29.0 : charte Standard

**Général → Charte visuelle**, juste sous le nom du projet, propose une première charte complète **Standard**. Une fenêtre montre la typographie, les couleurs, les boutons et des exemples d’onglets/accordéons. **Annuler** ferme sans modifier ; **Appliquer la charte Standard** prépare l’ensemble des styles, sans enregistrer automatiquement le projet.

La charte utilise **Arial, Helvetica, sans-serif**, sans installation ni téléchargement de police. La référence est de **16 px**, avec un interligne de 1,5 pour le texte courant et une échelle de **1,2** pour les titres liés. Les titres sont gras. Les interlignes et le rythme suivent les réglages de grille existants ; le rythme recommandé est réappliqué.

Palette de six couleurs réutilisables : Base blanc #ffffff, Contrast #212529, Accent bleu #0d6efd, Accent 2 fond clair #f8f9fa, Accent 3 gris des boutons #6c757d, Accent 4 gris des bordures #dee2e6. Le sixième gris permet de distinguer fond, bouton et bordure sans figer ces couleurs dans chaque composant. Les états de survol utilisent les références de la palette ; le rouge d’erreur reste une couleur sémantique personnalisable.

Les styles couvrent titres, paragraphes, liens, boutons plein et outline, listes et puces, citations, code/préformaté, légendes, séparateurs, images/figures, tableaux, champs, labels, aides, groupes, erreurs, onglets et accordéons. Les barres d’onglets, conteneurs/panneaux et items d’accordéons ont leurs propres fonds, bordures et espaces. Les boutons sont gris, les rayons discrets et les ombres désactivées par défaut. Le code conserve une police monospace.

Les états normal, survol et actif/ouvert sont définis. Le focus est visible, lié au bleu d’accent, et devient également réglable pour les onglets et accordéons, y compris leurs variantes. Le comportement interactif reste celui des blocs WordPress natifs.

**Application à un projet existant :** la palette, les polices, tailles, poids, rythme et styles visuels sont remplacés, y compris le CSS avancé de chaque élément. Les variantes personnalisées gardent leur nom et reçoivent le nouveau style de base ; leurs puces et médias sont conservés. Le nom du projet, la planche, l’unité/aimantation de grille, les largeurs, l’adaptation et les préréglages d’ombres restent en place. La fenêtre détaille cette portée avant application.

**Annuler l’application** restaure les fondations visuelles précédentes, tant qu’elles n’ont pas été éditées depuis. Le nom, la planche, les largeurs et l’adaptation modifiés séparément restent conservés. Une modification visuelle fait passer le sélecteur à **Standard · personnalisée**. La simple sélection d’un élément, l’ajout d’un exemple ou une modification du profil responsive ne marque pas la charte comme personnalisée. Le statut est conservé après sauvegarde/rechargement.

Les **nouveaux projets** démarrent avec Standard et le profil Composition. Les anciens projets et les duplications gardent leur apparence tant que la charte n’est pas appliquée explicitement. La définition minimale historique reste utilisée par les migrations, afin de ne pas réinitialiser les brouillons existants.

Le thème exporté contient les styles dans theme.json et ses feuilles autonomes. Il ne charge ni CSS ni JavaScript Bootstrap. Cette charte s’inspire de ses conventions visuelles, avec une typographie Arial et des composants WordPress. Les cinq tailles et les cinq espacements exportés sont conservés ; la charte suit le mode adaptatif choisi. Les styles de formulaires natifs entraînent WordPress 6.9 minimum pour le thème ; ajouter des onglets natifs à la planche nécessite 7.1, comme auparavant.

## Nouveautés 0.28.0 : adaptation et profils cohérents

**Général → Adaptation** regroupe trois profils, des explications sous chaque option et les dimensions du site :

| Profil | Typographie | Rythme et cinq paliers Gutenberg | Largeur de lecture |
| --- | --- | --- | --- |
| Composition | Stable en rem | Stables | Maximum stable |
| Lecture fluide | Titres, texte et composants fluides | Suivent la même unité effective | Maximum fluide |
| Mixte | Titres fluides, texte et composants stables | Espaces liés aux titres fluides ; paragraphes, composants et paliers stables | Maximum stable |

Les trois profils activent la grande largeur fluide sans changer les valeurs numériques de largeur déjà choisies. Les colonnes et compositions restent à construire dans Gutenberg. La largeur de lecture peut aussi devenir fluide avec des textes stables : le choix est indépendant dans **Dimensions du site**.

Choisir un profil applique ses réglages cohérents. Modifier **Typographie** vers un mode fluide active automatiquement **Espacements et rythme → Suivent la typographie** ; le designer peut ensuite dissocier volontairement ces paramètres. Les interlignes suivent toujours la taille de texte pour éviter de conserver une hauteur fixe trop serrée. Les options dérogeant au profil affichent **Personnalisé** ; **Rétablir le profil** restaure ses bornes et ses comportements, sans effacer les styles individuels ni les largeurs de référence.

Par défaut : variation entre **400 et 2000 px**, de **100 à 112,5 %**. Une valeur de référence de 16 px devient 16–18 px ; un titre personnalisé de 40 px devient 40–45 px. Le rapport de l’échelle typographique est conservé. Les limites restent atteintes au-delà des bornes. Le pourcentage minimal peut être réduit volontairement avec une indication sur la lisibilité. Les unités restent relatives au réglage de lecture de l’utilisateur ; la taille racine HTML n’est pas forcée.

**Les personnalisations locales suivent le choix général.** Tailles détachées de l’échelle, tailles de composants, variantes, états, interlignes, marges et paddings numériques restent stockés comme références à 100 %. Modifier un champ ne fige pas son résultat à la largeur d’aperçu courante. Les tailles calculées héritées sont reconverties en référence avant de les personnaliser, pour éviter un double agrandissement. Bordures, rayons, ombres et letter-spacing restent précis ; les unités em et % gardent leur adaptation naturelle. Les expressions CSS avancées déjà calculées (calc, clamp, variables…) restent sous le contrôle de leur auteur.

En Mixte, la grille principale reste stable. Les titres disposent de repères locaux correspondant à leur unité effective ; les espaces titre/paragraphe et titre/titre suivent cette unité. Les espaces entre paragraphes, y compris leurs valeurs personnalisées, restent stables. Les titres d’accordéons gardent une référence stable afin de ne pas hériter accidentellement d’un H3 fluide.

L’aperçu propose les largeurs **375, 768, 1200, 1920, 2000 et 2560 px**, un champ personnalisé de 240–4000 px, et **Ajuster** pour voir un grand écran en entier dans l’espace disponible. Cet ajustement réduit seulement l’affichage du simulateur : sa largeur CSS, ses calculs et l’export restent identiques. Une ligne indique les tailles effectives du texte/H1, l’unité de grille et le pourcentage d’affichage. Les poignées affichent l’espace rendu ; leur aide rappelle la valeur de référence.

L’export utilise les préréglages natifs de tailles/espacements (toujours cinq), les styles de theme.json et des variables WordPress dans settings.custom.adaptation. Les expressions CSS clamp/calc sont partagées entre l’aperçu et le thème. L’option de fluidité automatique WordPress reste désactivée pour éviter d’ajouter un second calcul à ces expressions déjà fluides. Aucun script d’adaptation ni dépendance au plugin n’est nécessaire sur le site exporté. Les anciens projets migrent avec le mode stable et gardent leur rendu tant qu’un profil n’est pas appliqué.

## Nouveautés 0.27.0 : formulaires complets

Le formulaire possède sept cibles compactes : **Champs**, **Labels**, **Aides et placeholder**, **Cases et radios**, **Groupes**, **Messages d’erreur**, **Bouton d’envoi**. Cliquez dans l’aperçu ou utilisez **Partie à modifier**. Les champs texte, textarea et select conservent leur configuration commune.

- **Champs** : Normal, Focus, Erreur, Read-only et Disabled. Les sélecteurs CSS réels utilisent `:focus-visible`, `[aria-invalid="true"]`, `:user-invalid`, `[readonly]` et `:disabled`. Le select n’a pas de faux état readonly. La bordure d’erreur suit la couleur des messages par défaut ; une bordure personnalisée dans l’état Erreur reste indépendante.
- **Labels et aides** : typographie, couleurs, espaces et effets habituels. Le placeholder reprend la couleur et les propriétés de texte compatibles de l’aide, en conservant la taille et la famille du champ.
- **Cases et radios** : couleur d’accent liée à la palette, taille, focus et état disabled. Les contrôles restent natifs, sans images ni JavaScript de remplacement.
- **Groupes** : fieldset/legend, marges, bordures et rythme des champs du spécimen. Les espacements et hauteurs minimales suivent l’unité de grille ; la hauteur minimale des champs et zones cliquables est arrondie au palier supérieur à partir de 44 px. Les contenus plus hauts restent libres de grandir.
- **Envoi** : même définition que les boutons du thème, avec survol, focus et disabled. Les faux états de l’aperçu ne désactivent pas réellement les champs et ne sont pas exportés.

Chaque thème exporte **assets/forms.css**, chargé sur le site et dans l’éditeur WordPress, même sans ajouter de formulaire à la planche. Les propriétés natives de champs restent dans theme.json lorsque le projet comporte leur configuration ; les règles complémentaires figurent également dans le CSS global du JSON. Les contrôles gardent le remplissage automatique, le sélecteur natif, la validation du navigateur et le redimensionnement vertical des textarea. Aucune suppression du focus ni couleur d’autofill forcée.

Le spécimen associe les labels et aides aux champs, distingue les groupes et donne des identifiants uniques aux formulaires ajoutés. Les exemples d’erreurs sont créés uniquement dans l’aperçu. L’export prépare leur présentation, sans inventer de messages ni de logique de validation/envoi. Les classes génériques `.form-help`, `.help-text`, `.description`, `.form-error` et `.field-error` sont prises en charge ; des extensions de formulaire utilisant un autre HTML peuvent nécessiter une adaptation. Les règles de mise en page propres au spécimen restent limitées à ses classes, pour laisser les autres extensions organiser leurs colonnes.

## Nouveautés 0.26.0 : images, tableaux et focus

Le menu **+ Ajouter à la grille** propose **Image et figure** et **Tableau**. Un clic sélectionne une partie ; le menu **Partie à modifier** donne accès aux autres cibles sans ajouter de panneau permanent.

- **Image et figure** : image de la médiathèque native (SVG acceptés si WordPress les autorise), texte alternatif du spécimen, aspect-ratio, object-fit, bordures/rayon, espaces et ombre. La figure se règle séparément ; la légende utilise le style global des légendes déjà présent.
- **Tableau** : cellules, en-tête, lignes alternées, conteneur et légende. Couleurs liées à la palette, typographie, bordures et espaces selon la cible. Le conteneur propose table-layout et défile horizontalement sur les petits écrans quand le tableau est plus large que le contenu.
- **Focus** : troisième état des liens et boutons, second état des champs texte/textarea/select du formulaire. Contour réglable en couleur, épaisseur et décalage ; le bouton submit suit les boutons. Les cases et radios conservent leurs contrôles natifs ; la 0.27 ajoute leur contour de focus réglable. L’aperçu montre des exemplaires Normal/Survol/Focus pour les liens et boutons. Les exemplaires de démonstration des états ne sont pas exportés.

L’export conserve des blocs WordPress natifs pour l’image et le tableau. Les propriétés prises en charge nativement utilisent theme.json ; le CSS complémentaire reste dans le JSON et dans la feuille autonome du thème. Les réglages explicites de focus natif nécessitent WordPress 6.9 ; la version minimale du thème est adaptée à l’export. Un contour visible est présent par défaut, même sans personnalisation.

L’image du spécimen est embarquée pour éviter toute URL dépendant du site source ; l’original sélectionné est également copié dans assets/images. Le choix de cette image sert à la démonstration du thème : il ne remplace pas les images des futurs contenus du site. Sans sélection, une illustration SVG de démonstration est fournie. Les projets existants n’acquièrent pas automatiquement de nouveaux exemples sur la planche.

## Organisation de l’inspecteur

La barre latérale comporte trois onglets, avec une prévisualisation à gauche :

1. **Général** : projet, charte, unité et aimantation, palette, ombres, adaptation et dimensions du site.
2. **Typographie** : polices par défaut du thème et des titres ; référence, hiérarchie et échelle partagées ; rythme et espaces entre les blocs.
3. **Élément** : sélecteur P/H1–H6 et réglages complets de la cible : police, rang, taille, interligne, apparence, espaces et effets ; polices héritées configurées dans Typographie.

Un clic sur un titre, un paragraphe ou un composant ouvre Élément. La sélection et les modifications sont conservées en changeant d’onglet. Les flèches gauche/droite, Début et Fin parcourent les quatre onglets au clavier. Les panneaux repliables conservent leur état pendant la session.

**Lié à l’échelle / Taille personnalisée** est une information non cliquable. Le menu Rang permet de choisir un rang ou une taille personnalisée. Le bouton **Revenir au rythme recommandé** restaure les espaces calculés pour la configuration actuelle, sans modifier la typographie.

L’interface utilise des surfaces blanches et grises et l’accent natif WordPress (`--wp-admin-theme-color`). Le cyan reste réservé aux repères. Les données et les exports existants sont conservés ; aucune migration n’est nécessaire.

## Sections repliables harmonisées

Les panneaux utilisent tous le même composant WordPress : titre, chevron à droite, surfaces et bordures identiques, activation au clic, à Entrée ou à Espace. Les sous-sections conservent ce chevron avec une présentation plus discrète. Leur état d’ouverture est conservé pendant la navigation de l’atelier, sans être ajouté au projet ou à l’export.

| Contexte | Sections principales | Sous-sections repliables |
| --- | --- | --- |
| Général | Couleurs et ombres, Arrière-plan du site, Mise en page, Grille et unité, Transitions et animations, Options WordPress | Attributions, Ombres |
| Élément · texte | Espacements du texte | Valeurs libres d’espacement |
| Typographie | Polices par défaut, Échelle et hiérarchie, Fluidité et rythme | Réglages avancés, tailles Gutenberg |
| Typographie | Espaces entre les blocs | Espaces actuels par niveau |
| Élément · texte | Typographie, Couleurs, Espacements, Border, Ombre et CSS | Selon la complexité |
| Élément · composants | Typography, Couleurs, Espacements, Border, Ombre et CSS | Variantes et réglages spécifiques |

Le nom et l’état d’enregistrement du projet, la cible sélectionnée, la partie du composant et les états normal/survol restent accessibles hors des panneaux repliables. La liaison à l’échelle reste une information non cliquable. Replier une section ne modifie aucune valeur et ne marque pas le projet comme modifié. Le panneau Dimensions du site conserve son lien avec les repères de mise en page.

## Créer, appliquer et supprimer des styles

Les sept familles **titres, paragraphes, boutons, listes, séparateurs, onglets et accordéons** disposent de styles nommés. Cliquez sur l’exemple dans la planche, choisissez son style ou utilisez **+ Ajouter un style**. Les styles sont exportés comme styles de blocs natifs, enregistrés par le thème pour Gutenberg.

- **Titres** : les styles appartiennent au bloc WordPress Titre et sont donc utilisables sur H1 à H6. Chaque titre de la planche peut recevoir le style choisi ; ses dimensions restent celles du niveau dans la grille.
- **Paragraphes** : chaque exemple peut recevoir un style distinct. Les réglages de police et de dimensions de la grille restent communs au texte courant ; couleurs, graisse, décoration, caractères, bordures, ombre et CSS peuvent appartenir au style nommé.
- **Onglets et accordéons** : le style s’applique au composant complet. Choisissez ensuite la partie à modifier : titres/onglets, barre, panneaux, éléments ou conteneur. Ces réglages sont ciblés sous le style du composant, y compris les états disponibles.
- **Liens isolés** : ils restent gérés par les réglages globaux et de survol ; ce sont des éléments de texte enrichi, sans famille de styles de bloc distincte dans cet atelier.

**Supprimer ce style** est proposé pour les styles personnalisés. La suppression nettoie les réglages et les références du projet ; tous les exemples concernés reviennent au style par défaut. Les autres styles sont conservés. Les préréglages natifs Plein/Contour et Ligne/Large/Pointillés restent disponibles.

**Retirer de la planche** retire uniquement un exemple. La suppression d’un style s’applique au projet et aux prochains exports. Elle ne supprime aucun fichier de la médiathèque ; une image devenue inutilisée est simplement omise du prochain ZIP.

## Styles de boutons

Un bouton sélectionné possède un panneau **Style du bouton**. Il propose **Plein** et **Contour** (le style natif WordPress outline). Contour utilise par défaut un fond transparent, une bordure de 1px et les couleurs de la palette. Le bouton Plein existant et ses réglages sont conservés.

**+ Ajouter un style** demande un nom et copie le style actuellement sélectionné, y compris son état de survol. Le nouveau style est immédiatement attribué à l’exemple sélectionné. Ses réglages restent indépendants : couleurs, typographie, marges, bordures, ombre et CSS avancé sont enregistrés sous sa propre référence. Les boutons qui utilisent le même style nommé partagent ces réglages ; ils continuent à suivre les couleurs et ombres globales référencées.

Pour comparer plusieurs styles sur la même planche, ajoutez un autre bouton avec **+ Ajouter à la grille**, puis choisissez son style. **Retirer de la planche** retire uniquement l’exemple, pas le style créé. Les nouveaux exemples commencent avec Plein.

L’export ajoute les variantes sous styles.blocks.core/button.variations dans theme.json, leurs règles de survol et de CSS avancé dans la feuille de composants, et l’enregistrement des styles personnalisés dans functions.php. Le thème conserve donc ses styles dans Gutenberg et sur le site sans Minimal Theme Studio. Contour conserve le slug natif outline ; les styles supplémentaires reçoivent un identifiant stable mts-bouton-N.

## Images décoratives et séparateurs

Les images se sélectionnent dans la **médiathèque WordPress**, avec les actions **Choisir**, **Remplacer** et **Retirer**. Les images reconnues par la médiathèque sont acceptées, y compris les SVG pris en charge par Safe SVG. Le plugin ne remplace pas les règles d’envoi ou de nettoyage du site. Pour les icônes et les puces, une image avec fond transparent est préférable.

- **Boutons → Icône du bouton** : image avant/après le texte, taille, distance au texte en unités de grille. Chaque style nommé dispose de son image ; un réglage de survol peut remplacer l’image ou sa taille. Sans personnalisation du survol, l’icône normale est conservée. Retirer l’image au survol la masque dans cet état uniquement.
- **Listes → Puces → Image personnalisée** : image sans répétition à gauche de chaque élément, taille, distance au texte et décalage vertical. Les éléments de liste conservent leur hauteur minimale pour éviter le chevauchement d’une grande puce. Les styles de listes permettent de conserver plusieurs jeux de puces.
- **+ Ajouter à la grille → Séparateur** : styles natifs Ligne, Large et Pointillés, plus styles nommés supplémentaires. Le type Image propose une image centrée/contenue, répétée horizontalement ou étirée. La largeur est relative au conteneur et la hauteur suit la grille. Les espaces avant/après restent réglables.
- Les images sont décoratives : le texte du bouton et le contenu des listes portent le sens ; le séparateur reste un bloc natif hr.

Le projet conserve les identifiants des médias, sans y intégrer les fichiers ou des URL distantes. L’aperçu isolé utilise les mêmes fichiers sous forme de données locales. À l’export, seuls les médias utilisés par des styles sont copiés dans **assets/images/**. Les fichiers identiques sont dédupliqués même si plusieurs médias les référencent. Les images sont référencées relativement depuis la feuille CSS du thème, qui reste autonome dans Gutenberg et sur le site.

Les originaux doivent être présents dans le dossier d’envoi local de WordPress : aucune image distante n’est téléchargée à l’export. Une image manquante est signalée pour être remplacée. Aucune liste de formats ni limite de poids supplémentaire n’est imposée par l’atelier ; les règles de WordPress et de l’hébergement s’appliquent. Retirer un média d’un style ne supprime jamais le fichier de la médiathèque.

## Marges, bordures, ombres et CSS avancé

Dans **Élément → Marges et bordures**, les marges internes et l’épaisseur des bordures utilisent quatre champs **Haut / Droite / Bas / Gauche**. La case **Lié** synchronise les quatre côtés : la cocher reprend la première valeur disponible, puis toute modification est appliquée partout. Décochée, chaque côté reste indépendant. Une valeur vide conserve l’héritage ; **0** supprime explicitement l’espace ou la bordure de ce côté.

Les marges internes et externes acceptent **× unité**, **px** et **rem**. Changer d’unité conserve la dimension actuelle ; les valeurs en × unité continuent ensuite de suivre la grille. Les bordures acceptent px/rem, un style, une couleur liée à la palette ou personnalisée, et un rayon. Pour une bordure haute uniquement, déliez les côtés et mettez les trois autres à 0.

Ces contrôles sont disponibles pour les textes, liens, boutons, listes et toutes les parties des onglets/accordéons. Les composants disposent aussi de marges externes par côté. Les titres et paragraphes gardent leurs marges contextuelles dans les réglages de rythme pour éviter deux commandes concurrentes. **Général → Dimensions du site → Bords du site** utilise le même contrôle directionnel, avec un plafond de 5vw sur les côtés pour préserver les petits écrans.

**Général → Ombres du thème** propose les cinq préréglages WordPress éditables : Naturelle (natural), Profonde (deep), Nette (sharp), Contour (outlined) et Franche (crisp). Les nouveaux projets utilisent leurs valeurs natives. Les trois ombres déjà enregistrées en 0.18.0 conservent leurs valeurs et leurs noms ; seules les deux références manquantes sont ajoutées. Le bouton **+ Ajouter une ombre** crée un préréglage nommé supplémentaire, dans une limite de douze ombres au total. **Contour** possède deux couches, toutes deux éditables. Dans **Élément → Ombre portée**, choisissez Hériter, Aucune, un préréglage ou une ombre personnalisée. Une référence à un préréglage suit ses modifications globales ; l’ombre personnalisée reste locale. Le type **Boîte · box-shadow** utilise le mécanisme natif WordPress ; **Silhouette · drop-shadow** utilise un filtre CSS portable, sans étendue. Les ombres globales sont des références disponibles, pas une ombre imposée à tous les éléments.

**CSS avancé** accepte des déclarations sans sélecteur ni accolades, dans l’état en cours de modification. Exemple : text-wrap: balance;. Les déclarations sont ciblées automatiquement ; elles peuvent remplacer les contrôles visuels sans mettre ces contrôles à jour. Sélecteurs, règles @, URL et balisage ne sont pas acceptés. Un brouillon invalide reste visible avec un message et n’est pas appliqué : la dernière version valide est celle enregistrée/exportée.

L’export conserve les propriétés natives dans theme.json, les préréglages dans settings.shadow.presets, et les références var:preset|shadow|slug. Le CSS avancé ciblé figure dans styles.css de theme.json et dans assets/components.css avec les règles complémentaires. Les filtres drop-shadow et certains ciblages de conteneurs restent dans cette feuille CSS. Tous les fichiers nécessaires sont inclus dans le thème autonome.

## Composer dans l’aperçu

- Cliquez sur un texte pour choisir son style ; les boutons P et H1 à H6 permettent également cette sélection.
- Glissez horizontalement les valeurs **Taille**, **Interligne** et **Espace après**, ou utilisez les flèches du clavier.
- Glissez verticalement les poignées entre les blocs pour modifier leur intervalle. Le contexte est indiqué dans l’inspecteur.
- Choisissez d’abord **Police par défaut du thème** dans le groupe de configuration générale ; tous les éléments la suivent initialement.
- Cliquez sur un texte puis modifiez **Police de cet élément** pour personnaliser sa balise ; choisissez **Police par défaut** pour rétablir le suivi. **Valeurs exactes** permet une saisie numérique.
- La prévisualisation reste visible à gauche pendant le défilement des réglages sur ordinateur.

La typographie suit la balise. L’intervalle dépend de l’enchaînement, pas seulement de la balise sélectionnée. Deux paragraphes peuvent donc montrer des intervalles différents selon le bloc qui les suit. Le focus au clavier et le contexte de la poignée sont conservés après le recalcul WordPress.

La planche contient les six niveaux de titre et quatre paragraphes afin de montrer les quatre relations.

Les champs exacts utilisent des libellés courts : **Taille de police (rem)**, **Interligne (× taille)** et **Espace après (× unité)**. L’interligne est le `line-height` demandé comme multiple de la taille de police ; la valeur **Interligne** en pixels montre la hauteur effectivement appliquée après aimantation. **Espace après** concerne le bloc sélectionné et son successeur ; le contexte (par exemple H1 → paragraphe) reste affiché.

## Ajouter des éléments et définir leurs styles

Le bouton **+ Ajouter à la grille**, en bas de la planche, propose **Lien**, **Bouton**, **Liste**, **Onglets** et **Accordéon**. Chaque ajout vient après le contenu déjà présent et ouvre son inspecteur dans Élément. Un clic sur un élément de la planche retrouve ses réglages. **Retirer de la planche** supprime son exemple sans effacer la définition du style du thème.

Les styles sont globaux par type : modifier un bouton concerne les boutons du thème. Les exemples ne sont pas des blocs éditables de page et ne créent pas une personnalisation locale par instance. La planche ajoutée est sauvegardée et incluse dans le modèle Typographie exporté.

- **Liens et boutons** : états normal et survol affichés côte à côte ; couleurs, taille, interligne, graisse et décoration. Les boutons proposent aussi bordure, rayon et espacements. Dans Espacements, **Marge H ↔** (gauche/droite) et **Marge V ↕** (haut/bas) sont côte à côte ; **Avant** et **Après** occupent la ligne suivante. Les valeurs sont en multiples de grille. Les nouveaux boutons utilisent 3 unités horizontalement et 1,5 unité verticalement ; les anciennes marges uniformes explicitement choisies sont conservées sur les deux axes.
- **Onglets** : styles distincts pour l’onglet (normal/survol/actif), sa barre, le panneau de contenu, la zone des panneaux et le conteneur général ; les panneaux restent interactifs. Dans l’aperçu comme sur le site, les flèches déplacent le focus ; Entrée ou Espace active l’onglet.
- **Accordéons** : styles distincts pour le titre (normal/survol/ouvert), le panneau de contenu, chaque élément titre+panneau et le conteneur général ; ouverture/fermeture au clic.
- **Listes** : puces, retrait et espace entre les items. **Ajouter un style** crée une variante nommée avec flèches, coches de checklist ou autre marqueur. Le style choisi pour un exemple peut être changé sans modifier les autres exemples. Modifier la définition d’une variante concerne toutes les listes qui l’utilisent. Les coches sont décoratives, pas des cases interactives.

Le sélecteur **Partie à modifier** dans l’inspecteur choisit la cible exacte. Cliquer le contenu d’un panneau le sélectionne aussi directement. Le cadre cyan suit le panneau ou le conteneur sélectionné. Les styles restent partagés par type et par partie, pas propres à chaque occurrence.

Les panneaux proposent couleur de texte, fond, bordure, rayon, marges internes H/V, marges avant/après et typographie. La typographie explicitement définie sur un panneau s’applique aussi à ses paragraphes et éléments de listes ; les styles propres aux liens restent distincts. Les conteneurs proposent les réglages de boîte pertinents.

La **Barre des onglets** possède son propre fond, ses bordures, ses marges internes, l’espace entre les onglets, leur alignement et le retour à la ligne. Par défaut, les onglets sont groupés à gauche, avec un espace nul et un retour à la ligne autorisé. Le conteneur général règle notamment l’espace entre barre et panneaux. L’accordéon distingue l’espace entre les éléments et celui entre un titre et son panneau.

Pendant une modification, l’atelier conserve l’onglet actif et les panneaux d’accordéon ouverts. Choisir un panneau d’accordéon fermé depuis le sélecteur ouvre un exemple pour le concevoir. Ces états d’inspection ne sont pas enregistrés comme comportement initial du thème exporté. Au rechargement de l’atelier, l’aperçu reprend les états initiaux.

L’export cible les blocs natifs (`core/tabs`, `core/tab-list`, `core/tab-panels`, `core/tab-panel`, `core/accordion`, `core/accordion-item`, `core/accordion-panel`). Les propriétés de la barre que WordPress redirige vers les boutons sont appliquées au parent par la feuille de composants, pour préserver l’indépendance des deux niveaux. Les anciens réglages des onglets et titres d’accordéons sont conservés.

Les tailles des nouveaux éléments utilisent les rem ; leurs espacements utilisent des multiples de l’unité de grille. Les champs vides héritent du style général. Les familles des nouveaux composants suivent la police générale du thème. La limite de la planche est de 40 exemples, avec 16 variantes de listes et 24 couleurs.

### Typographie de tous les éléments textuels

Les paragraphes et H1 à H6 disposent des contrôles typographiques dans **Élément** : famille, rang, taille, interligne, graisse, décoration et espacement des caractères. Taille et interligne ont chacun un seul champ ; le panneau Espacements du texte gère uniquement les relations entre les blocs.

Tous les composants textuels proposent également **Espacement des caractères (px)**. Un champ vide hérite du style ; 0 supprime l’espacement supplémentaire. Les valeurs vont de −32 à 192 px, avec un pas de saisie de 0,1 px. La sauvegarde et l’export utilisent les pixels pour tous les éléments et états. **Réinitialiser cet élément** retire aussi ses personnalisations de typographie et de couleur.

Les anciens projets (format 8) utilisaient des em. Lors du chargement, chaque valeur est convertie une seule fois en pixels à la taille du texte concerné, sur la base de référence de 16 px. Les états des composants prennent leur taille propre ou celle du style normal. Les changements ultérieurs de taille ne redimensionnent plus cet espacement. Le format 9 empêche une seconde conversion.

## Palette du thème

Dans **Général**, la palette est placée après les réglages de grille. Cinq pastilles compactes de 28 px sont alignées côte à côte, avec leur nom abrégé si nécessaire. Cliquer une pastille ouvre le nom modifiable, le code hexadécimal gris et le sélecteur WordPress. **Ajouter une couleur** complète la palette sur des rangées de cinq. Les noms initiaux suivent la convention courante **Base**, **Contrast**, **Accent**, **Accent 2**, **Accent 3** ; il s’agit de noms de préréglages, pas de rôles imposés par WordPress.

Dans l’inspecteur, un réglage **Texte**, **Arrière-plan** ou **Bordure** ouvre les couleurs nommées, un sélecteur personnalisé et **Hériter**. Les couleurs des paragraphes et des six niveaux de titres sont également disponibles. Une couleur nommée conserve une référence à son identifiant stable : renommer ou recolorer la palette met à jour tous ses usages. Une couleur personnalisée reste indépendante. Les palettes initiales de WordPress sont désactivées pour présenter les couleurs du thème.

Les couleurs et propriétés prises en charge sont exportées dans `theme.json`. Les marqueurs, états actifs et sélecteurs spécifiques sont complétés par `assets/components.css`. Le thème enregistre lui-même les variantes de listes dans Gutenberg, sans dépendre du plugin. Les blocs d’onglets et d’accordéons utilisent les interactions natives de WordPress sur le site public. Les simulations de survol et contrôles de conception restent dans l’atelier.

## Polices de la bibliothèque WordPress

Les familles système restent disponibles par défaut. Les familles installées dans **Apparence → Polices** apparaissent dans le même sélecteur avec la mention **WordPress**, y compris lorsqu’elles ne sont pas activées dans le thème courant. L’atelier lit les familles natives `wp_font_family` et leurs variantes `wp_font_face` sans modifier les familles existantes ni les styles globaux du site. Les familles libres du plugin sont installées lors de l’application de leur charte.

Cliquez sur **Gérer les polices WordPress** pour ouvrir la bibliothèque dans un autre onglet. Sur les anciennes versions de WordPress, ce lien ouvre l’éditeur de site. Après installation ou suppression d’une police, rechargez l’atelier ; enregistrez auparavant les modifications que vous souhaitez conserver.

La famille par défaut constitue la base du thème. Les éléments en mode **Police par défaut** suivent immédiatement ses changements ; les choix propres à P ou H1 à H6 restent indépendants. Une police propre à P modifie tous les paragraphes sans changer la famille globale ni celle des titres. Le choix explicite d’une famille, même identique à la valeur globale actuelle, crée une personnalisation ; sélectionnez **Police par défaut** pour la relier à nouveau. **Réinitialiser cet élément** rétablit aussi le suivi de la police par défaut actuelle.

Les anciens brouillons adoptent leur police du texte courant comme valeur globale. Les niveaux qui utilisaient la même famille la suivent ; ceux qui avaient une autre famille conservent celle-ci. Cette migration garde leur apparence.

Le choix de famille est indépendant pour P et chaque niveau H1 à H6. Les graisses, styles, plages variables et sous-ensembles installés sont conservés ; cette version n’ajoute pas de réglage de graisse ou d’axes variables.

L’aperçu incorpore les fichiers locaux dans ses déclarations `@font-face` produites par WordPress, pour charger les polices même dans l’iframe d’origine opaque. Le ZIP copie toutes les variantes installées de la famille globale et des familles personnalisées utilisées dans `assets/fonts/`. Les sources deviennent `file:./assets/fonts/…` dans `theme.json`. Les fichiers communs sont dédupliqués ; aucune dépendance vers le site source n’est conservée.

Les fichiers doivent être accessibles dans le répertoire natif de polices (`wp_get_font_dir()`, y compris s’il est personnalisé). Les sources exclusivement distantes ou les fichiers manquants déclenchent une erreur explicite ; aucun téléchargement externe n’est effectué. Une famille supprimée ne réinitialise pas le brouillon : choisissez une autre famille ou réinstallez-la pour rétablir l’aperçu et l’export. Les polices uniquement fournies par un autre thème ne sont pas importées automatiquement : installez-les dans la bibliothèque pour les utiliser ici.

## Un seul rythme : recommandé ou personnalisé

**Rythme entre les blocs** constitue l’unique référence. Les valeurs initiales sont déjà celles du rythme recommandé pour la grille, les tailles et les interlignes actuels. Il n’existe plus de profil fixe en concurrence avec des suggestions.

En mode **Recommandé**, modifier la proportion, la référence, le rang, une taille, un interligne, l’aimant ou la base de grille recalcule automatiquement les espacements. Les changements de famille de police ne modifient pas les valeurs de rythme tant que les dimensions des boîtes de ligne restent identiques.

La première modification manuelle d’un espacement passe tout le rythme en mode **Personnalisé**. Les proportions et interlignes peuvent ensuite changer sans écraser ces réglages. Une indication invite à revenir au rythme recommandé si la configuration typographique diffère de celle du dernier calcul. Le bouton **Revenir au rythme recommandé** recalcule toutes les valeurs pour la configuration actuelle, retire les exceptions héritées, rétablit aussi l’espace de fin et reprend le suivi automatique. Il conserve les polices, tailles, rangs et interlignes choisis.

Le panneau présente deux réglages communs : **Paragraphe → paragraphe** et **Titre → titre**. Les passages paragraphe → titre et titre → paragraphe dépendent du niveau concerné : le tableau **Espaces actuels par niveau** montre ces valeurs effectives, en tenant compte des exceptions héritées. Cliquez sur H1 à H6 dans le tableau ou directement dans la planche pour sélectionner ce style. Les poignées, **Espace après** et **Espaces de ce titre** permettent de les modifier.

**Avant** signifie après un paragraphe ; **Après** signifie avant un paragraphe. Le premier H1 ne reçoit pas de marge supérieure supplémentaire. Les règles concernent les titres H1 à H6 et les paragraphes directement adjacents dans un même conteneur ; elles ne traversent pas les groupes imbriqués et ne couvrent pas encore les images ou listes.

Une seule marge porte chaque intervalle : la marge supérieure du bloc suivant. Les marges inférieures des blocs intermédiaires sont nulles. Le dernier bloc conserve un espace de sortie indiqué comme **Fin du contenu**. En mode recommandé, il correspond à l’espace entre paragraphes. La touche **Début / Home** sur une poignée rétablit la recommandation de cet intervalle, calculée pour la typographie actuelle ; elle ne réinitialise pas les autres intervalles.

Si une exception d’un ancien brouillon est active, la poignée ajuste cette exception ; **Utiliser les relations** permet de la retirer. **Réinitialiser cet élément** réinitialise sa typographie et ses espaces propres selon les recommandations de la configuration courante. En mode personnalisé, les autres intervalles restent inchangés.

### Calcul du rythme recommandé

Ces valeurs sont une règle de départ propre à Theme Studio, pas une norme officielle associée aux rapports typographiques. Le calcul utilise les hauteurs de ligne effectives :

- avant un titre : maximum entre l’interligne du texte courant et 75 % de celui du titre ;
- après un titre : 25 % de son interligne, borné entre 8 et 24 px de référence avant arrondi ;
- entre paragraphes, entre titres successifs et en fin de contenu : deux tiers de l’interligne du texte courant ;
- chaque résultat est arrondi vers le haut au demi-pas de la grille et limité à 32 unités.

Avec une référence de 16 px, un rapport de 1,25, une grille de 8 px et les interlignes initiaux, les valeurs suivantes sont effectivement utilisées par défaut :

| Niveau | Avant, après un paragraphe | Après, avant un paragraphe |
| --- | ---: | ---: |
| H1 | 48 px | 16 px |
| H2 | 36 px | 12 px |
| H3 | 32 px | 12 px |
| H4 à H6 | 24 px | 8 px |

Les paragraphes et les titres successifs sont séparés de 16 px dans cette configuration. Les valeurs personnalisées sont enregistrées en unités de grille : changer la base redimensionne donc leur valeur en pixels, sans remplacer les unités choisies.

Le mode et les espacements sont sauvegardés dans le brouillon. L’export contient des règles CSS explicites pour chaque niveau ; il ne dépend d’aucun calcul du plugin sur le site public.

## Grille et unités

La base est réglable de 4 à 32 px de référence. Les interlignes et les intervalles aimantés utilisent le **demi-pas** : 4 px avec une base de 8. Cela permet 12 px entre un titre et son paragraphe sans casser le rythme.

La grille cyan n’affiche que des traits fins, sans lignes épaisses ni subdivisions supplémentaires. Les fonds turquoise `#06B6C4` couvrent les boîtes réelles des titres et paragraphes à 7,5 % d’opacité, ou 12 % pour le bloc sélectionné. Les marges restent claires. Le texte ne devient pas transparent.

Le bouton Précision, les repères de lignes de base et le raccourci Maj ont été supprimés. Les mesures internes de police restent utilisées uniquement pour le calage optique du premier H1.

- **Grille** ou **G** : afficher/masquer la grille et les fonds.
- **Aimant** : lier les interlignes et les intervalles au demi-pas.
- **Alt pendant le glissement d’une poignée** : ajuster l’intervalle par pixel de référence.
- **Flèches haut/bas** sur une poignée : ajuster ; **Home/Début** : revenir à la valeur initiale de cette relation.

L’aperçu commence par une bande blanche de quatre unités. Le premier H1 et la grille commencent ensuite ensemble. Un calage optique aligne le haut visible du H1 avec le haut de son bloc, sans modifier sa hauteur de mise en page. Le calage est recalculé lors des changements de police, de largeur et de taille de texte.

Les px de l’interface se réfèrent à une racine de 16 px. Le thème utilise des rem et suit les préférences du navigateur. Les largeurs 375 px, 768 px et disponible servent à observer les retours à la ligne ; il n’y a pas encore de réglages fluides ou par breakpoint. Les largeurs de contenu et étendue sont désormais configurables dans Dimensions du site.

## Cinq espacements Gutenberg à l’export

Le `theme.json` définit cinq `settings.spacing.spacingSizes`, dérivés de la base de grille. Pour une unité de 8 px de référence :

| Préréglage | Multiple | Taille de référence | Valeur exportée |
| --- | ---: | ---: | ---: |
| Très petit | ×1 | 8 px | 0.5rem |
| Petit | ×2 | 16 px | 1rem |
| Moyen | ×3 | 24 px | 1.5rem |
| Grand | ×4 | 32 px | 2rem |
| Très grand | ×8 | 64 px | 4rem |

Avec une base de 10 px, les cinq valeurs deviennent 10, 20, 30, 40 et 80 px de référence. Les valeurs sont exportées en `rem`, pour suivre les préférences de taille du navigateur.

`settings.spacing.margin`, `padding` et `blockGap` sont activés pour les blocs qui prennent ces fonctions en charge. `defaultSpacingSizes` vaut `false` : les tailles prédéfinies de WordPress ne sont pas proposées en plus des cinq tailles du thème. Aucune échelle supplémentaire n’est générée à l’origine du thème. WordPress peut conserver ses variables CSS internes de compatibilité ; cela n’ajoute pas de choix à la palette.

Les slugs sont `30`, `40`, `50`, `60` et `70` (50 pour Moyen). Le demi-pas reste un repère de l’atelier et n’ajoute pas de sixième préréglage. Les valeurs personnalisées restent disponibles dans Gutenberg selon le fonctionnement natif de l’éditeur ; elles ne sont pas forcées à un multiple. Les réglages enregistrés auparavant dans les styles globaux d’un site peuvent avoir priorité sur ceux d’un thème.

Cette palette sert aux espacements de mise en page Gutenberg. Le rythme typographique garde ses valeurs contextuelles par niveau, qui peuvent utiliser le demi-pas pour obtenir par exemple 12 ou 36 px. Les cinq préréglages ne quantifient pas ces espacements de texte.

## Dimensions du site

Dans **Général**, le panneau dépliable **Dimensions du site** configure la largeur du contenu, la grande largeur et les espacements de mise en page.

Avec une grille de 8 px, les valeurs initiales sont :

| Réglage | Valeur | Export |
| --- | --- | --- |
| Contenu | 48 rem (768 px de référence) | `settings.layout.contentSize` |
| Grande largeur fluide | de 72 à 112 rem (1152 à 1792 px) | `settings.layout.wideSize: clamp(72rem, 92vw, 112rem)` |
| Entre les blocs / gouttière | Moyen, 3 unités (24 px) | `styles.spacing.blockGap: var:preset\|spacing\|50` |
| Bords du site | Petit, 2 unités (16 px maximum) | Padding natif, plafonné à 5vw sur les écrans très étroits |

Le contenu reste plafonné pour préserver la lecture ; les blocs alignés en **Grande largeur** peuvent s’étendre sur les grands écrans jusqu’à la borne choisie. Les bornes sont des largeurs maximales de blocs : sur petit écran, la largeur réelle se réduit à la place disponible. Le mode fixe désactive la croissance fluide et conserve un maximum en rem. Les colonnes natives utilisent la gouttière et se réorganisent selon le fonctionnement WordPress.

Les champs de largeur sont présentés en rem et arrondis à l’unité de grille. Ils sont stockés en nombres d’unités : changer l’unité de grille redimensionne donc les largeurs et les espacements de mise en page. Les bornes restent ordonnées : contenu ≤ grande largeur minimale ≤ maximale. Les réglages des titres et paragraphes gardent leurs espacements contextuels propres.

Ouvrir le panneau montre, en bas de la planche, des repères de contenu, de grande largeur et de gouttière. Ces repères ne sont pas exportés. Les vues 1920 et 2560 px permettent d’observer les grands écrans ; leur aperçu peut défiler horizontalement dans l’atelier. La largeur réellement disponible pour le site dépend du viewport, pas des dimensions physiques de l’écran.

Les cinq espacements utilisent désormais les identifiants WordPress recommandés `30`, `40`, `50`, `60`, `70`, avec les mêmes multiples ×1, ×2, ×3, ×4, ×8. Les anciens identifiants `rhythm-*` ne sont plus générés : du contenu extérieur au projet qui les utilisait explicitement nécessite un remplacement de références. Aucun espacement ni couleur du projet n’est perdu.

## Échelle proportionnelle

Cinq échelles sont proposées : seconde majeure 1,125 ; tierce mineure 1,2 ; tierce majeure 1,25 ; quarte juste 1,333333 ; quinte juste 1,5. Le rapport personnalisé accepte 1,01 à 1,6 et la référence 8 à 48 px.

La taille est calculée par **référence × rapport^rang**. Par défaut : texte courant et H6 au rang 0, H5 au rang 1, H4 au rang 2, H3 au rang 3, H2 au rang 4, H1 au rang 5. Chaque titre lié accepte un rang de 0 à 8, sans changer sa balise HTML.

Modifier une taille individuellement la détache de l’échelle et signale une surcharge. **Rétablir la taille de l’échelle** rétablit la valeur calculée. Les modifications de police, d’interligne et d’intervalle ne détachent pas la taille. **Lier toute la hiérarchie** relie toutes les tailles en conservant leurs rangs.

Les anciens brouillons gardent leurs tailles comme surcharges jusqu’à leur liaison explicite. Les tailles effectives restent comprises entre 8 et 192 px de référence ; une combinaison excessive bloque la sauvegarde et l’export avec un message, sans plafonnement silencieux.

## Cinq tailles de police à l’export

**Typographie → Échelle et hiérarchie → Tailles disponibles dans Gutenberg** présente la palette réellement exportée. Elle est calculée à partir de la référence et du rapport, indépendamment des tailles personnalisées des balises.

| Nom | Slug | Calcul | Exemple à 16 px et rapport 1,25 |
| --- | --- | --- | ---: |
| Petit | small | Référence × 0,875 | 14 px |
| Normal | medium | Référence | 16 px |
| Grand | large | Référence × rapport³ | 31,25 px |
| Très grand | x-large | Référence × rapport⁴ | 39,06 px |
| Énorme | xx-large | Référence × rapport⁵ | 48,83 px |

Les valeurs sont exportées en rem. Les tailles natives supplémentaires de WordPress restent désactivées. Les légendes utilisent Petit. Les styles liés aux rangs 0, 3, 4 et 5 référencent les préréglages correspondants ; les rangs intermédiaires et tailles personnalisées sont écrits directement en rem, sans créer d’autres préréglages. Modifier l’unité d’espacement de grille ne change pas cette palette de polices ; modifier la référence ou le rapport la recalcule.

Les anciens préréglages body et heading-1…heading-6 ne sont plus générés. Les styles du thème sont raccordés aux nouvelles références ; du contenu WordPress extérieur au projet qui utilisait explicitement les anciens préréglages doit être adapté séparément.

## Sauvegarde et export

**Enregistrer** conserve le projet en base de données, dans une entrée de métadonnées propre à son utilisateur (`mts_saved_project_<id>`), au format 14. La sauvegarde n’est pas automatique. L’ancien brouillon unique est migré à la première ouverture ; désactiver le plugin ne supprime pas les projets.

**Exporter** exporte les réglages affichés, même non enregistrés. Installez ce second ZIP dans **Apparence → Thèmes → Ajouter un thème → Téléverser un thème**.

Le thème comprend :

- `theme.json` : familles système et polices WordPress utilisées, cinq préréglages de tailles, styles des éléments et échelle d’espacement ;
- `assets/fonts/` : fichiers des familles WordPress utilisées, si présentes ;
- `assets/rhythm.css` : règles de succession et exceptions, chargées sur le site et dans l’éditeur ;
- `assets/components.css` : styles des composants, états et marqueurs de listes ;
- `assets/forms.css` : fondations des champs et états des formulaires ;
- les modèles d’index, d’article, de page et **Typographie** ;
- `style.css`, `functions.php` et un guide.

Il fonctionne sans le plugin. Les guides, fonds cyan et poignées ne sont pas exportés. Les styles enregistrés dans WordPress ou directement dans des blocs peuvent avoir priorité. Le calage optique n’est pas exporté : le site et l’éditeur conservent le comportement natif des titres.

## Sources et vérification

À la racine du dépôt, lancez `php tools/build-release.php` pour produire le ZIP installable dans `dist/`. Il contient les fichiers du plugin, ses ressources, la licence et le `readme.txt` WordPress.org. Les tests, les rapports de validation et la documentation de développement restent dans le dépôt.

L’anglais est la langue source. Le français (`fr_FR`) est livré dans `languages/` et suit la langue du profil WordPress, ou celle du site si le profil hérite de ce réglage. Pour actualiser les traductions après avoir modifié les textes sources, régénérez le gabarit, mettez le catalogue français à jour, puis compilez les fichiers lus par WordPress.

```sh
wp i18n make-pot . languages/minimal-theme-studio.pot --exclude=tests,tools,dist,languages
wp i18n update-po languages/minimal-theme-studio.pot languages/minimal-theme-studio-fr_FR.po
wp i18n make-mo languages
wp i18n make-json languages/minimal-theme-studio-fr_FR.po --no-purge --pretty-print
```

Le ZIP installable contient toutes les sources non minifiées :

- `includes/class-mts-hierarchy.php` : répartition des rangs et des préréglages typographiques ;
- `includes/class-mts-specimens.php` : textes de lecture et jeux de caractères propres à l’aperçu ;
- `includes/class-mts-fonts.php` : catalogue natif, préparation de l’aperçu et copie autonome des polices ;
- `includes/class-mts-project.php` : modèle, migration, validation et génération des styles ;
- `includes/class-mts-layout.php`, `assets/layout-ui.js` : dimensions, validation et panneau de mise en page ;
- `includes/class-mts-design.php` : palette, références, validation des composants, variantes et exemples de blocs natifs ;
- `assets/design-ui.js` : palette et inspecteurs contextuels ;
- `includes/class-mts-charts.php`, `assets/charts-ui.js` : charte Standard, sélection, application/annulation et détection des personnalisations ;
- `includes/class-mts-adaptation.php`, `assets/adaptation.js` : profils, bornes et références fluides partagées entre l’aperçu, l’inspecteur et l’export ;
- `includes/class-mts-forms.php` : fondations de formulaires, cibles partagées et états CSS autonomes ;
- `includes/class-mts-exporter.php` : fichiers du thème et ZIP ;
- `includes/class-mts-plugin.php` : administration, aperçu, sauvegarde et téléchargement ;
- `assets/app.js`, `assets/admin.css` : interface ;
- `assets/rhythm.js` : calculs partagés ;
- `assets/preview.js`, `assets/preview.css` : interactions et guides ;
- `assets/text-metrics.js` : métriques et calage du H1, uniquement dans l’atelier.
- `includes/class-mts-css.php` : normalisation de la spécificité des styles portables.
- `includes/class-mts-limits.php` : budgets de ressources et lecture bornée des assets.

L’iframe garde une origine opaque et échange des messages vérifiés par fenêtre émettrice et identifiant de session. Les requêtes de modification et l’export exigent les capacités et nonces WordPress. Aucun service externe n’est requis.

Sur une installation WordPress de test :

```sh
WP_ROOT=/chemin/vers/wordpress php tests/integration.php
node tests/rhythm.cjs
WP_ROOT=/chemin/vers/wordpress php tests/design.php
WP_ROOT=/chemin/vers/wordpress php tests/presets.php
WP_ROOT=/chemin/vers/wordpress php tests/layout.php
WP_ROOT=/chemin/vers/wordpress php tests/component-parts.php
WP_ROOT=/chemin/vers/wordpress php tests/group-styles.php
WP_ROOT=/chemin/vers/wordpress MTS_TEST_FONT=/chemin/vers/une-police.woff2 php tests/font-library.php
```

Le parcours `tests/group-styles-browser.cjs` utilise Playwright sur une installation jetable avec `MTS_QA_URL`, `MTS_QA_USER` et `MTS_QA_PASSWORD`. Pour le parcours Gutenberg, lancez d’abord `tests/group-styles.php` avec `MTS_GROUP_FIXTURE` pointant vers un fichier JSON temporaire. Il contient le ZIP à activer et le balisage d’une page de test. Désactivez le Studio sur ce site, puis passez l’identifiant de cette page dans `MTS_QA_POST`.

Voir `VERIFICATION.md`. Licence GPL-2.0-or-later.

## Indicateur d’onglet actif

Dans Élément → Onglet → Actif, le panneau **Indicateur actif** permet de l’afficher ou le masquer, de régler son épaisseur (0 à 16 px) et sa couleur (palette ou personnalisée). « Hériter » utilise la couleur du texte. Le réglage est indépendant des marges et bordures du bouton, et disponible pour chaque style d’onglets. Les projets existants conservent l’indicateur natif de 2 px. Le CSS correspondant est inclus dans `assets/components.css` du thème exporté.

## Projets enregistrés

L’accueil **Mes projets** permet de créer, ouvrir, dupliquer et supprimer les projets. Chaque compte WordPress dispose de sa propre liste. Le brouillon de l’ancienne version est repris automatiquement comme premier projet, sans changer ses réglages.

Dans l’atelier, **Enregistrer** sauvegarde le projet ouvert. **Mes projets** revient à la liste ; en cas de modifications non enregistrées, une fenêtre propose de les enregistrer, de les abandonner ou d’annuler. Il n’y a pas d’enregistrement automatique. Le nom du thème se modifie dans les réglages généraux et devient le nom du projet après enregistrement.

Dupliquer copie les réglages enregistrés dans un projet indépendant ; les images restent référencées dans la même médiathèque. La suppression demande confirmation et conserve les médias ainsi que les thèmes déjà exportés. Les sauvegardes concurrentes d’une autre fenêtre sont refusées pour éviter un écrasement silencieux.

Les projets sont stockés séparément dans les métadonnées utilisateur (`mts_saved_project_<identifiant>`). L’ancien brouillon est conservé lors de la migration. Aucun import/export du projet ni reprise sur un autre site n’est ajouté ; seul le ZIP du thème est exporté, comme auparavant.

## Citation, code, légende et formulaires

Le menu **Ajouter à la grille** propose **Citation**, **Code préformaté**, **Légende** et **Formulaire**. Un clic dans l’exemple ouvre les réglages partagés : couleurs de palette ou personnalisées, famille de police système/WordPress, taille, interligne, graisse, décoration, espacement des caractères en px, marges, bordures, ombres et CSS avancé. Les réglages restent dans le projet enregistré et son export.

- **Citation** utilise `core/quote`, avec un paragraphe et une attribution. La typographie choisie atteint aussi le paragraphe de la citation.
- **Code préformaté** utilise `core/code`. Les mêmes styles sont exportés pour `core/preformatted`. La police monospace est sélectionnée par défaut.
- **Légende** utilise `styles.elements.caption`, avec la petite taille de l’échelle par défaut. L’exemple de média est un simple support visuel ; les styles s’appliquent aux légendes natives.
- **Formulaire** partage les réglages de champs et d’envoi, complétés par les cibles labels, aides, cases/radios, groupes et erreurs décrites ci-dessus. Les champs texte, email, téléphone, nombre, URL, recherche, mot de passe, zones de texte et listes déroulantes partagent une seule configuration. Les champs sans type et les contrôles de date/heure utilisent le même style via le complément CSS. Les cases à cocher et boutons radio gardent leur fonctionnement natif avec accent/taille/focus configurables. Les champs masqués et sélecteurs de fichiers conservent leur présentation native.

Les styles de champs sont exportés à l’identique dans `styles.elements.textInput` et `styles.elements.select`. Le thème déclare alors WordPress 6.9 minimum. Les sélecteurs complémentaires et les styles d’envoi sont inclus dans `styles.css` du JSON et dans `assets/components.css`, avec les fondations et états complémentaires dans `assets/forms.css`. Les boutons d’envoi utilisent la définition commune des boutons, y compris le survol ; une modification depuis le formulaire est donc partagée avec les boutons du thème. Aucune configuration séparée par type de champ n’est nécessaire.

Le formulaire de la planche est un exemple visuel ; aucun traitement ou envoi de messages n’est ajouté. Les polices de la bibliothèque WordPress utilisées uniquement dans ces nouveaux éléments sont également incluses dans le ZIP du thème. Comme pour les autres styles globaux, un plugin de formulaire peut appliquer ses propres styles plus spécifiques.

Référence : https://developer.wordpress.org/news/2025/11/how-wordpress-6-9-gives-forms-a-theme-json-makeover/

## Organisation de l’inspecteur

L’onglet **Général** regroupe Grille, Couleurs et ombres et Adaptation, dont les dimensions du site. **Typographie** rassemble les polices par défaut, l’échelle et le rythme communs ; **Élément** rassemble les réglages de la cible.

Dans **Élément**, l’en-tête affiche la cible, la partie du composant, le style et l’état lorsque pertinents, ainsi que la portée du changement : tous les H1, tous les boutons Contour, tous les champs de formulaire, etc. Le sélecteur de style reste distinct des états Normal / Survol / Actif ou Ouvert.

Les champs de typographie distinguent les valeurs **Héritées** des valeurs **Personnalisées**. **Personnaliser** reprend la valeur effective ; **Rétablir** retire la surcharge sans copier la référence. La famille et la taille des titres/paragraphes conservent leur fonctionnement propre : héritage de la police par défaut, liaison à l’échelle ou taille personnalisée. Les raccourcis ouvrent la police par défaut ou l’échelle dans Typographie. Les couleurs indiquent aussi leur origine et conservent les références de palette. Les groupes d’espacements et de bordures proposent un rétablissement ciblé ; les contrôles par côté restent disponibles.

Les valeurs de repli sont lues dans la prévisualisation isolée. Pour les composants à états, la mesure est indépendante du pointeur et de l’onglet ouvert. Cette lecture ne modifie pas le projet. Les contrôles suivent l’ordre commun Typographie, Couleurs, Espacements, Bordures, Ombre et CSS avancé, avec les réglages spécifiques à chaque composant. L’inspecteur revient en haut lors d’un changement de cible.

Cette version ne modifie ni le format des projets, ni leur stockage, ni le moteur d’export. Les fichiers d’interface restent propres au plugin et ne sont pas ajoutés au thème exporté.

## Inspecteur compact

La suppression d’un exemple se trouve à droite du titre sous **× Supprimer**. Les indications répétées de portée et les renvois vers la police générale ont été retirés de l’inspecteur des éléments. Le style et l’état restent dans le chemin sous le titre.

**Typography** regroupe les propriétés en deux colonnes : `font-size`, `font-weight`, `line-height`, `letter-spacing` et `text-decoration`, avec `font-family` sur la largeur disponible. **Edit** active une surcharge et **Reset** rétablit la référence. Les champs hérités restent grisés et leur origine est disponible dans les libellés accessibles ou les infobulles. La typographie des titres et paragraphes conserve les contrôles de grille avancés repliables.

`padding`, `margin` et les épaisseurs de bordure présentent les quatre côtés sur une ligne, suivis d’un petit sélecteur d’unité puis de l’icône de liaison. La conversion conserve la dimension physique. L’icône bleue indique des côtés liés ; son nom accessible indique le groupe concerné. `border-style` et `border-radius` sont côte à côte. Les couleurs sont également présentées sur deux colonnes.

Ces changements concernent uniquement la présentation. Les projets et les thèmes exportés conservent leur format.

## Sections courtes directement visibles

Ouvrir **Espacements** affiche directement `padding` et `margin` (quand applicable), sans sous-panneau supplémentaire. Les groupes hérités vides ne créent plus une ligne pour une flèche seule. Le reset des groupes personnalisés reste disponible.

Le même principe s’applique aux sections courtes : police par défaut dans Typographie, bords du site dans Dimensions du site, espaces autour du séparateur, Espacements du texte dans Élément. Les palettes, collections d’ombres, informations de grille, tableaux de tailles et contrôles avancés plus riches restent repliables.

Les valeurs exactes des titres/paragraphes sont trois lignes avec libellé à gauche et champ à droite : `font-size (rem)`, `line-height (×)` et `after (× unit)`. Le rang d’échelle, les largeurs du site et la taille de référence utilisent également une disposition horizontale. Les valeurs, unités et règles de calcul restent inchangées.

## Chaîne séparée et nuancier d’ombres

Les contrôles directionnels utilisent les deux icônes natives WordPress : chaîne liée et chaîne séparée. L’icône, la couleur, l’état pressé et le libellé accessible changent ensemble pour padding, margin, bordures et bords du site.

**Ombres du thème** présente les préréglages sous forme de nuancier : aperçu de l’ombre et nom en dessous, avec retour à la ligne automatique. Un clic ouvre l’édition du nom et des valeurs ; les couches supplémentaires des ombres complexes restent disponibles. L’ajout de préréglages est conservé.

Dans **Ombre portée** d’un élément, le même nuancier permet de choisir une référence du thème. Les modes Default, None et Custom, les ombres personnalisées et le choix box-shadow/drop-shadow restent disponibles. Modifier un préréglage met à jour les éléments liés. Les projets et le thème exporté gardent les mêmes données et références.

## Décorations et marges — 0.77.1

Le panneau replié Icône et image est disponible pour les titres, paragraphes et leurs variantes, liens, boutons et libellés des onglets/accordéons. Une image décorative choisie dans la médiathèque est incluse dans les assets exportés. Position avant/après, taille contenue dans un carré sans déformation, distance liée à la grille et décalage vertical sont réglables. Les listes conservent leurs puces personnalisées et les séparateurs leur propre panneau. Les décorations ne portent pas d’information accessible ; réserver les images porteuses de sens aux blocs de contenu Gutenberg.

Les champs margin acceptent auto, y compris lorsque les côtés sont liés. Le changement d’unité conserve auto ; padding et border n’acceptent pas cette valeur. Pour centrer un bloc avec margin-inline auto, une largeur inférieure à son conteneur est nécessaire. La disposition des liens du pied de page reste à régler dans les modèles Gutenberg.

## Palette compacte — 0.77.1

Les palettes des réglages et des sélecteurs utilisent des pastilles regroupées avec retour à la ligne. Le nom reste disponible au survol et pour les technologies d’assistance. Ajouter une couleur dans les réglages généraux crée une pastille provisoire à damier, cliquable pour définir le nom et la couleur. Elle ne devient une référence du thème qu’après validation ; une entrée vide n’est pas exportée comme une fausse couleur transparente. Le parcours Ajouter à la grille de la vue Couleurs conserve sa fenêtre de création. Les boutons secondaires et les choix de palette utilisent un survol gris clair avec l’accent de l’administration.

## Couleurs liées — 0.77.1

Le sélecteur d’élément présente la couleur choisie avec nom/code, les pastilles du thème et une coche. Effacer dans le popup ou − à droite du champ retire seulement l’attribution locale, sans supprimer le préréglage. La pastille barrée indique l’absence de valeur explicite ; Fond transparent reste une valeur explicite pour les arrière-plans.

+ Ajouter ouvre la définition du nom et de la couleur. Valider ajoute une entrée au nuancier et attribue la référence palette à l’élément. Il n’y a plus de choix de nouvelle couleur indépendante dans ce popup. Les anciennes valeurs directes sont conservées jusqu’à leur modification. Gérer la palette conduit au nuancier général ; modification et suppression des couleurs y restent centralisées. L’ajout global ouvre aussi directement la fenêtre de définition, sans pastille provisoire.

## Sélecteur allégé — 0.77.1

Informations de couleur dans les infobulles et libellés accessibles ; grand aperçu, nom/code permanents et coche supprimés. Pastilles de 30 px dans des cibles de 44 px. Une pastille à damier propose un fond transparent. Effacer avec flèche d’annulation retire l’attribution locale ; aucun bouton − supplémentaire. Gérer la palette est un lien visuellement souligné, centré et accompagné d’une flèche extérieure.

## Icônes — 0.77.1

Le focus automatique natif du popup reste conservé ; il ne modifie pas la valeur attribuée. Effacer utilise le même composant d’icône que les autres boutons de réinitialisation. La flèche extérieure reprend le tracé employé dans l’en-tête.
