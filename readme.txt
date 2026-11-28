=== Minimal Theme Studio ===
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.80.54
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Éditeur visuel de typographie et export de thème blocs autonome. Code source complet inclus.

== Installation ==
Téléversez le ZIP comme extension, activez puis ouvrez Apparence > Theme Studio.
L’export nécessite l’extension PHP ZipArchive.

== Description ==
Prévisualisation interactive, grille graduée, interlignes aimantés et poignées d’espacement.
Réglages du texte courant et des titres H1 à H6.
Polices système et bibliothèque WordPress, tailles en rem, interlignes et export ZIP du thème.
Voir README.md pour le guide et l’architecture.

== Changelog ==

= 0.80.54 =
Commandes d’élément réunies dans un catalogue de réglages lisibles : libellés, valeurs, unités, limites et portée. Rang et taille personnalisée, retrait et puces, indicateur actif, focus, disposition, images et tableaux, ombres et géométrie disponibles. Avant/Après suit le même rythme que les champs manuels. Raccourcis directs sans IA, réponses contrôlées et une étape d’historique existante. Assistants connectés : get-inspector-controls et format command pour prévisualiser/enregistrer les mêmes réglages.

= 0.80.53 =
Article typographique réorganisable par flèches sur le bloc sélectionné, ordre sauvegardé par projet et compatible avec Annuler/Rétablir. Un seul panneau Espacements avec Avant/Après contextualisés pour les défauts et variantes. Poignées ciblant les marges du style sélectionné ; cascade des marges locales conservée à l’export. Hiérarchie fixe et nouveaux styles ajoutés en dernier.

= 0.80.52 =
Grille facultative, désactivée au départ hors Typographie ; choix conservé par vue pendant l’édition. Article en flux naturel en premier, hiérarchie H1–H6 compacte ensuite. Nouveaux styles et exemples ajoutés en dernier avec défilement, sans remplacer les exemples par défaut.

= 0.80.51 =
Export des images limité aux styles du projet : fonds, décorations, puces et séparateurs actifs. Illustrations des chartes et images de démonstration réservées au Studio, sans copie ni base64 dans le thème. Compositions Image et texte et modèle Typographie avec bloc Image natif vide. Miniature du thème explicite conservée.

= 0.80.50 =
Champ de commande toujours visible dans Élément : raccourcis CSS directs sans IA, demandes libres via le fournisseur configuré, propriétés/parties/états validés. Champs et aperçu synchronisés, adaptation fluide conservée. Une commande correspond à une étape dans l’historique existant. Protection des réponses devenues obsolètes.

= 0.80.49 =
Responsive complet dans Mise en page, coefficients sans doublon, notifications sans déplacement de l’interface. Réglages des variantes d’onglets/accordéons rétablis et copie d’accordéon valide à l’enregistrement. Taille de référence et taille effective distinguées. Palette ouverte en vue Couleurs, arrière-plan réuni, retrait d’exemple distinct de suppression d’un style. Intitulés harmonisés.

= 0.80.48 =
Général réordonné, fluidité regroupée dans Typographie et réglages techniques repliés. Inspecteur harmonisé : sélecteurs compacts près du titre, style avant partie et état. Pastilles de couleur effective dans les champs locaux vides, sans valeur forcée. Références numériques discrètes, transparence préservée. Aperçu de mise en page limité à Général. Doublons de génération CSS des listes supprimés ; rendu et données existantes conservés.

= 0.80.47 =
CSS complémentaire exporté dans le CSS additionnel natif de Gutenberg, sans feuilles de style séparées. Placeholder indépendant des aides, sans couleur ni opacité forcées par défaut. Défilement fluide optionnel respectant la réduction des animations.


= 0.80.46 =
En-tête et pied de page natifs dans parts/header.html et parts/footer.html, déclarés dans theme.json et partagés par tous les modèles. Logo/titre/navigation responsive et titre/slogan du site, éditables dans Gutenberg.


= 0.80.45 =
Option Forcer les typos fluides dans WordPress : tailles personnalisées px/rem et nouveaux préréglages numériques adaptés aux mêmes pourcentages et bornes que le projet. Rendu autonome et aperçu Gutenberg, références conservées, modes titres seuls et désactivation respectés.


= 0.80.44 =
Palette unique sous Couleurs et ombres, attributions à la suite et pastilles dans les listes. Schémas détaillés des paramètres IA, nouvelle Ability get-parameter-schema et protocole complet partagé avec le chat.


= 0.80.43 =
Palette principale, attributions compactes repliées et couleurs supplémentaires regroupées sous Couleurs et ombres. Fond du site déplacé dans les attributions ; image et dégradé conservés dans Arrière-plan du site. Modèle et export inchangés.

= 0.80.42 =
Styles généraux partagés : couleurs, champs vides, cascade parent/enfant, migration des rôles automatiques et export natif personnalisable dans Gutenberg. Légendes du nuancier actualisées.

= 0.80.41 =
Le mode Auto conserve les proportions natives des images chargées en différé. Les ratios personnalisés restent exportés.

= 0.80.40 =
Lien × Supprimer sur les exemples ajoutés de la vue Composants ; retrait de la grille sans suppression du style.

= 0.80.39 =
IA : création de styles nommés avec propriétés, états et parties dans une proposition ; exemples ajoutés en bas et ciblés à l’aperçu/application ; validation et export autonome.

= 0.80.38 =
Tailles P/H1–H6 directement éditables : la saisie détache la taille du rang tout en conservant l’adaptation fluide.

= 0.80.37 =
Arrière-plan global : couleur du nuancier, image locale avec placement/répétition/défilement et dégradé ; aperçu, persistance et export natif WordPress.

= 0.80.36 =
Sélecteur UL/OL compact, placé à côté du titre Liste.

= 0.80.35 =
Listes : sélection UL/OL, réglages et variantes indépendants, styles de puces confinés aux UL ; numérotation native Gutenberg préservée.

= 0.80.34 =
Compositions natives courantes exportées dans patterns/. Options indépendantes Transitions CSS et Animations JavaScript, partagées avec l’aperçu et autonomes dans le thème ; réduction des mouvements respectée.

= 0.80.33 =
IA : harmonisation des polices par défaut et des titres, normalisation des références et familles disponibles, choix autorisés explicités et erreurs ciblées.

= 0.80.32 =
IA : schéma explicite des réglages theme.settings acceptés, consignes de modification des polices et messages de refus indiquant le champ précis.

= 0.80.31 =
Compatibilité IA : schémas rythme/adaptation précisés, prise en charge des angles indépendants, contexte actualisé des textes et composants et découverte du style personnalisé sélectionné.

= 0.80.30 =
Suppression des notices d’adaptation répétées et du décompte des exemples dans le choix des styles.

= 0.80.29 =
Sélection et actions de style compactées sous le titre, harmonisées pour les textes et composants ; chemins redondants et suppression en double retirés.

= 0.80.28 =
Bordures : style et couleur côte à côte, rayons des quatre angles liés ou indépendants, conservés et exportés dans le thème.

= 0.80.27 =
* Boutons Ajouter à la grille harmonisés : dimensions, typographie, bordures et focus stables entre vues et états.

= 0.80.26 =
* Sélecteur P/H1–H6 masqué dans la seule vue Couleurs ; réglages du texte sélectionné conservés.

= 0.80.25 =
* Typographie : boutons compacts pour italique, casse, souligné et barré ; activation/désactivation au clic et réinitialisation.
* Styles et export natif prenant en charge fontStyle, textTransform et souligné/barré combinés.

= 0.80.24 =
* Ajout dans Typographie : menu direct à icônes, avec titres H1–H6 puis autres textes, sans select intermédiaire.

= 0.80.23 =
* Inspecteur : choix et création du style avant la partie à modifier. Portée du style complet précisée pour onglets et accordéons.

= 0.80.22 =
* Grille éditoriale : rythme horizontal cyan, limites de largeur et colonnes réelles ardoise, espacements ambre au survol. Options Rythme et Structure indépendantes.
* Nuancier sans grille à la première ouverture ; position de rythme et poignée conservées.

= 0.80.21 =
* Boutons des couleurs de l’élément : nom de la couleur effective, y compris héritée, à la place du libellé de propriété répété.

= 0.80.20 =
* Noms de palette Base, Contrast, Accent 1, Accent 2… rétablis ; usages conservés comme informations séparées. Les légendes indiquent les noms réels des couleurs.
* Conversion des anciens noms automatiques sans modification des couleurs ou de leurs références.

= 0.80.19 =
* Rétablissement des marges natives dans les exemples textuels : listes, citations, code et légendes. Le rythme lié à la grille reste appliqué.

= 0.80.18 =
* Création de style : nouvel exemple, sélection et défilement dans la vue correspondante.
* Listes, citations, code préformaté et légendes dans Typographie ; séparateur dans Composants. Menu des textes groupé.
* Grille de cahier : carreaux bleu-violet et lignes intermédiaires bleu clair.

= 0.80.17 =
* Poignée affinée avec six points, poignée et réinitialisation accessibles pendant le défilement de l’aperçu.

= 0.80.16 =
* Poignée de déplacement vertical de la grille et petite icône de retour à sa position automatique. Décalage de session indépendant par vue.

= 0.80.15 =
* Palette par défaut : Fond, Texte, Action, Surface, Bordure et trois états. Chartes harmonisées, exemples de composants sous le nuancier.
* Opacité native activée : couleurs hexadécimales avec alpha conservées dans les projets et les exports.

= 0.80.14 =
* Exemples typographiques ajoutés en bas de la vue. Défilement doux vers les nouveaux textes et composants, avec respect de la préférence de mouvement réduit.

= 0.80.13 =
* Sélecteur de couleur limité aux boutons du nuancier ; les surfaces et textes d’exemple ne déclenchent plus son ouverture.

= 0.80.12 =
* Aperçus simplifiés : vue Typographie conservée avec son rythme, vue Couleurs conservée, retrait des échantillons de caractères et chiffres.

= 0.80.11 =
* Titre et actions en première ligne, retour et statut d’enregistrement en dessous.
* Espacement superflu avant la page d’exemple supprimé, grille étendue à la navigation.

= 0.80.10 =
* Barre de prévisualisation simplifiée et neuf largeurs disponibles.
* Retour au-dessus du titre, édition et historique par icônes, version en pied de page.
* Titres des projets agrandis, notices espacées et grille plus visible sans modifier le fond des blocs.

= 0.80.9 =
* Date du projet maintenue à droite du titre, indépendamment de la vignette et des liens d’action.

= 0.80.8 =
* Exporter ZIP et Installer depuis les cartes des projets, à partir de la dernière version enregistrée.
* Confirmation explicite du remplacement et absence d’activation automatique conservées.

= 0.80.7 =
* Image du thème depuis la médiathèque, indication 1200 × 900 px, remplacement et retrait.
* Vignette carrée 40 px dans les projets ; screenshot PNG/JPG inclus dans le thème autonome.

= 0.80.6 =
* Informations du thème éditables dans chaque projet : description, auteur, version, sites et licence.
* Sauvegarde et reprise dans style.css à l’export et à l’installation.

= 0.80.5 =
* Projets sur deux colonnes, sans en-tête de tableau ; une colonne sur mobile.

= 0.80.4 =
* Liste des projets simplifiée : ajout près du titre, noms cliquables et actions Renommer / Supprimer discrètes.
* Réglages du plugin directement visibles, présentation et libellés harmonisés.

= 0.80.3 =
Séparateurs : la largeur enregistrée prend priorité sur la règle native WordPress de 100 px dans Gutenberg et le thème autonome. Image étirée par défaut ; modes explicites conservés. Audit de sauvegarde, export, installation, styles natifs et interactions.

= 0.80.2 =
Largeur du contenu commune aux vues Titres, Couleurs et Composants. Page d’exemple : navigation et pied de page en pleine largeur, sections rédactionnelles/tableau/FAQ en largeur du contenu, introduction/cartes/formulaire en grande largeur. Marges intérieures respectées, sans débordement mobile.

= 0.80.1 =
Page d’exemple simplifiée et contextualisée pour les quatre chartes : image de charte rétablie, contenus et FAQ adaptés, catalogue H1/H2 et sections décoratives retirés. Rythme natif entre textes conservé, espacements entre sections sans cumul de padding.

= 0.80.0 =
Nouvelle page d’exemple basée sur la maquette fournie : blocs WordPress sélectionnables, accordéons, tableau, navigation, images et formulaire HTML. Contenus des fenêtres modales intégrés à la page, sans script de popup. Sélection des textes sans ouverture intempestive du nuancier.

= 0.79.2 =
Flèches de réinitialisation des groupes intégrées aux en-têtes Espacements et Border, sans ligne vide. Commandes indépendantes du repli, disponibilité conditionnelle conservée.

= 0.79.1 =
Boutons de réinitialisation harmonisés et activés selon les différences réelles. Réinitialiser cet élément restaure la charte appliquée, sans modifier les autres éléments ; rythme et hiérarchie suivent la même présentation.

= 0.79.0 =
Style commun des libellés dans les panneaux natifs et personnalisés : typographie, espacements, bordures, couleurs, images et CSS. Petits repères des quatre côtés conservés.

= 0.78.9 =
Palettes WordPress et Outils de l’éditeur reprennent le style des libellés Typographie.

= 0.78.8 =
Libellés des deux réglages d’espacement alignés sur le style de Typographie.

= 0.78.7 =
Avancé placé avant la section Espacements ; libellés Espace entre les blocs et Marges intérieures du site uniformisés.

= 0.78.6 =
Flèche extérieure rétablie sur Modifier ; infobulle de suggestions limitée à 240 px, texte sur plusieurs lignes, sans dépendance supplémentaire.

= 0.78.5 =
Assistant : lien Modifier avec icône sur la ligne du modèle ; suggestions en infobulle à côté de Votre demande, texte introductif supprimé.

= 0.78.4 =
Icône gomme WordPress ajoutée à gauche de Nouveau dans l’assistant de design.

= 0.78.3 =
Libellés clarifiés : Espacement entre les blocs et Marges intérieures du site.

= 0.78.2 =
Retrait du panneau Comment choisir et du texte d’aide sous la police des titres.

= 0.78.1 =
Bloc des largeurs fluides compact et homogène ; sélecteur unique des largeurs concernées, sans interrupteurs redondants dans Avancé.

= 0.78.0 =
Onglet Général réorganisé : repères de grille directs, Mise en page regroupée, liaison unique et champs communs lorsque liés. Textes d’aide allégés ; réglages et calculs existants conservés.

= 0.77.2 =
Boutons d’ajout de couleur et d’ombre harmonisés au grand format existant des couleurs.

= 0.77.1 =
* Gérer les polices aligné avec le libellé de la police par défaut du thème.

= 0.77.0 =
* Écran Réglages → Minimal Theme Studio : préférences IA persistantes, test, Abilities/MCP et informations techniques.
* Studio allégé : liens depuis les projets et le chat, réglages de thème conservés dans les projets.

= 0.76.4 =
* Focus automatique natif conservé : il ne modifie pas la couleur sélectionnée.
* Icône de réinitialisation partagée avec les autres réglages et flèche extérieure harmonisée.

= 0.76.3 =
* Sélecteur couleur allégé : grandes pastilles sans coche ni aperçu, transparence à damier.
* Retrait de −, Effacer avec flèche d’annulation et lien discret de gestion de palette.

= 0.76.2 =
* Sélecteur de couleurs avec aperçu, coche de sélection et retrait local par Effacer ou −.
* Ajout d’une couleur nommée et attribution de sa variable ; gestion du nuancier centralisée.

= 0.76.1 =
* Palettes compactes en pastilles avec noms au survol et libellés accessibles.
* Ajout d’une pastille vide à définir avant intégration à la palette exportée.
* Survol neutre des boutons secondaires et des choix de couleur du Studio.

= 0.76.0 =
* Icône et image repliable sur titres, paragraphes, liens et libellés des onglets/accordéons, avec export des assets.
* Margin accepte auto ; padding et bordures restent numériques.

= 0.75.5 =
* Chargement des modèles remplacé par leur sélection après récupération du catalogue.
* Choix explicite du modèle pour un fournisseur sélectionné et espacement régulier des réglages IA.

= 0.75.4 =
* Panneau Fournisseur avec le chevron natif WordPress, identique aux autres panneaux.
* Marge verticale de 12 px autour des notices d’erreur du chat.

= 0.75.3 =
* Configuration IA regroupée dans un panneau Fournisseur repliable.
* Repli après connexion réussie à l’envoi ; réouverture des erreurs fournisseur et espace accru pour les messages.

= 0.75.2 =
* Test IA minimal sans contexte du projet ni image.
* Découverte et choix explicite des modèles du fournisseur.
* Quotas nuls et crédits épuisés identifiés ; HTTP 429 générique ne suppose plus un refus temporaire.

= 0.75.1 =
* Diagnostic des erreurs fournisseur sans exposer les corps bruts ni les clés.
* Budget de réponse et délai facultatifs, bornés, sans relance automatique.

= 0.75.0 =
* Propositions IA au format WordPress + règles Studio, traduction validée et erreurs précises.
* Découverte progressive par deux nouvelles Abilities, contexte de chat ciblé et exemples. Ancien format conservé. Guide DESIGN-PROTOCOL.md.

= 0.74.0 =
* Chat de design avec consignes et image de référence, via les fournisseurs configurés dans WordPress.
* Prévisualiser, affiner et appliquer une proposition validée et annulable. Protection contre les propositions obsolètes. Guide CHAT.md.

= 0.73.0 =
* Sept Abilities natives avec permissions, validation et révisions.
* Panneau Connexion IA facultatif, compatible avec MCP Adapter installé séparément. Guide AI.md inclus.

= 0.72.0 =
* Suppression protégée contre les révisions obsolètes, isolation multisite, limite de 50 projets et liste allégée.
* Réutilisation des assets d’aperçu, suppression du CSS doublonné et rappel des modifications non enregistrées.


= 0.71.0 =
* Lecture fluide lie les pourcentages du contenu et des textes par défaut ; modification synchronisée dans les deux sens.
* Chaîne liée/déliée, passage à Personnalisé sans modifier les valeurs, reliaison explicite depuis les textes.
* Liaison enregistrée et annulable ; anciens plafonds différents conservés indépendants.


= 0.70.0 =
* Dimensions de départ puis interrupteur Largeurs fluides et plafonds « jusqu’à ».
* Contenu et typographie disposent de pourcentages indépendants ; progression existante préservée.
* Fenêtres, options indépendantes et pourcentages de départ dans Avancé ; exemples bornés explicites.


= 0.69.0 =
* Retrait des 92 % imposés à la grande largeur et du plafond caché de 5vw sur les paddings.
* Maximum fluide calculé entre les deux largeurs choisies, aux bornes de fenêtre affichées.
* Paddings natifs conservés exactement et modifiables ; alignements WordPress inchangés.


= 0.68.0 =
* Dimensions rapprochées des choix fixe/fluide ; plage de pixels du contenu et accès aux bornes communes.
* Adaptation commune : cibles actives explicites, bornes et échelles regroupées.
* Grande largeur distincte (92 % et ses propres bornes), pleine largeur expliquée, aides longues repliables.
* Options, valeurs, profils et logique d’export conservés.


= 0.67.0 =
* Équivalents en pixels sous les libellés des largeurs en rem, en petit et gris.
* Calcul à partir de l’unité de grille ; indication de référence 1 rem = 16 px, sans changement d’export.


= 0.66.0 =
* Couleurs de navigation : priorité corrigée face aux règles natives WordPress, sans !important.
* Sous-menus, menu mobile et états survol/focus/actif cohérents dans l’aperçu et le CSS exporté.
* Couleur native du bloc navigation conservée ; couleurs des liens ordinaires indépendantes.


= 0.65.0 =
* Barre Grille compacte ; options d’aimantation regroupées et adaptation du zoom explicitée.
* Quatre boutons de vue exclusifs avec icônes et navigation au clavier.
* Libellés Titre niveau 1 à 6 ; ajout de couleur en popup, en haut et en bas de la vue Couleurs.
* Grands nuanciers rectangulaires ; petites pastilles de l’inspecteur conservées.


= 0.64.0 =
* Icônes SVG officielles Gutenberg dans les menus d’ajout, sélecteurs P/H1–H6, en-têtes d’élément et champs de largeur.
* Libellés accessibles conservés ; ressources locales et licence/source incluses.
* Aucun ajout d’icônes ou de dépendance dans le thème exporté.

= 0.63.0 =
* Boutons contextuels + Ajouter à la grille, en haut et en bas de Hiérarchie des titres et Composants.
* Exemples supplémentaires H1–H6 et paragraphes : sélection de variante, création, suppression et comparaison avec les références par défaut.
* Création de variantes accompagnée d’un exemple ; enregistrement, migration et historique raccordés.
* Limite de 40 ajouts ; aucune mise en page supplémentaire exportée.

= 0.62.0 =
* Variantes de titres rattachées à H1–H6, catalogue filtré et héritage du niveau associé.
* Affectations individuelles conservées ; migration des anciennes variantes communes en copies indépendantes.
* Export CSS et theme.json limité au niveau ; filtre de catalogue réservé à Gutenberg, sans script public.
* Limite de 16 variantes par niveau, suppression/annulation et budgets existants conservés.

= 0.61.0 =
* Nouvelle vue Couleurs : palette nommée, usages, surfaces, actions, messages et formulaire pour les quatre chartes.
* Accès direct aux pastilles depuis l’aperçu ; références partagées et états des composants réels.
* Page composée enrichie avec accroche colorée, texte secondaire, surfaces et messages illustratifs.
* Panneaux espacés selon la grille, sans nouvelle composition exportée ni constructeur de page.

= 0.60.0 =
* Libellés discrets, nom du style et filets de séparation pour chaque composant ajouté.
* Hiérarchie clarifiée : titres seuls, paragraphe seul, rythme titres + paragraphes conservé et caractères.
* Exemples isolés éditables indépendamment ; page composée et export sans repères de présentation.

= 0.59.0 =
* Charte Interface verte : texte 18 px, titres compacts, hiérarchie Contrastée et rythme aéré lié à la grille.
* Dix couleurs aux identifiants communs par charte ; suppression des accents avec conservation du rendu et annulation.
* Graisses 800 et 900 disponibles.

= 0.58.0 =
* Styles des blocs natifs Navigation et Pagination : liens, états, sous-menu, menu mobile, conteneur et page courante.
* Exemples sélectionnables dans la page composée et ajoutables dans Composants ; création des menus et requêtes conservée dans Gutenberg.
* Export natif theme.json et complément CSS partagé avec l’éditeur, gouttières liées à la grille, chartes et historique raccordés.
* Tableau retiré uniquement de la page composée ; toujours disponible dans Composants.


= 0.57.0 =
* Annuler / Rétablir dans l’en-tête ; Ctrl/Cmd+Z, Ctrl/Cmd+Maj+Z et Ctrl+Y, également depuis l’aperçu.
* Historique de session par projet, 50 étapes et mémoire bornée ; gestes et modifications liées regroupés.
* Réglages, chartes, styles et exemples restaurés ensemble ; état d’enregistrement et limites d’export conservés.


= 0.56.0 =
* Aide Référence / Aperçu placée sous le champ line-height, sans réduire sa largeur ni chevaucher les contrôles voisins.


= 0.55.0 =
* Icône Réinitialiser estompée et désactivée quand la valeur correspond à la référence de charte ; active seulement après modification ou effacement.
* Même comparaison pour les couleurs et groupes ; tolérance aux arrondis de calcul.


= 0.54.0 =
* Les listes de propriétés affichent Défaut lorsque la valeur n’est pas définie ; les champs numériques restent blancs. Comportement et export inchangés.


= 0.53.0 =
* Icône Réinitialiser remplacée par le SVG fourni, en couleur d’accent native, avec tracé rempli et sans contour superposé.


= 0.52.0 =
* Icône retour et infobulle Réinitialiser : restauration ciblée des valeurs de la charte, distincte de leur suppression.
* Champs numériques et listes typographiques directement éditables ; effacer une valeur retire sa déclaration explicite.
* Champs non renseignés laissés blancs, sans placeholder initial ni valeur calculée imposée.
* Couleurs et groupes d’espacements/bordures utilisent aussi la restauration à la charte ; les autres propriétés restent intactes.


= 0.51.0 =
* Saisie numérique validée sur sortie du champ ou Entrée ; Échap annule, valeurs invalides rétablies. Champs similaires harmonisés (typo, marges, bordures, ombres, images).
* Affichage à deux décimales sans perte de précision enregistrée ; Hériter remplace Reset et interligne de référence distinct de l’aperçu.
* Rangs 0 à 8 avant la taille pour les variantes de paragraphes et titres ; lien à l’échelle, taille manuelle indépendante.
* Signature de citation sélectionnable et configurable séparément ; styles exportés dans la feuille commune au site et à l’éditeur.


= 0.50.0 =
* Affectation des variantes à chaque exemple de titre et de paragraphe, sans propagation aux autres exemples de même balise.
* Typographie d’une variante indépendante du niveau de base ; police, taille, interligne et marges propres au style.
* Compatibilité des anciennes sélections et contrôle des variantes de boutons, listes, séparateurs, onglets et accordéons.


= 0.49.0 =
* Conservation du défilement de la prévisualisation pendant les modifications des éléments.
* Restauration de la position réservée aux changements de vue ; sélection et contrôles conservés.

= 0.48.0 =
* Application de charte : réinitialisation complète des styles et états de chaque élément et variante, sans ancienne référence d’image, icône, puce ou CSS.
* Rétablissement des ombres par défaut et retrait des affectations locales de styles aux textes.
* Noms de variantes, exemples, projet, grille, dimensions et adaptation conservés ; les médias ne sont pas supprimés de WordPress.
* Statut personnalisée et annulation couvrent aussi les ombres et les affectations des textes ; états d’aperçu remis à Normal.


= 0.48.0 =
* Rythme des composants lié aux préréglages de grille : titres, paragraphes, listes, tableaux, images, séparateurs et autres blocs de flux.
* Citations à quatre unités avant/après par défaut ; un seul bloc porte l’intervalle, sans addition de marges.
* Valeurs personnalisées et zéros prioritaires ; styles Gutenberg vérifiés sur un thème exporté.
* Deux et trois colonnes natives, contenues dans la largeur du contenu et liées à la gouttière du site.
* Retrait des groupes d’exemple et des espacements artificiels de la page composée.


= 0.48.0 =
* Éditorial contemporain : référence Inter 16 px, interligne 24 px, légendes 14 px ; titres EB Garamond Regular et Inter variable conservés.
* Quatre contextes de démonstration distincts, avec textes, légendes, boutons, listes, citations, tableaux et formulaires adaptés.
* Quatre images WebP locales ; seule l’image de la charte utilisée entre dans les assets du thème, avec une composition native Image.
* Les images de médiathèque choisies par l’utilisateur restent prioritaires ; les projets existants ne sont pas réinitialisés.


= 0.48.0 =
* Un seul sélecteur Vue : page composée, hiérarchie des titres et composants ; retrait des deux onglets et du texte personnalisé.
* Caractères, chiffres et ponctuation intégrés après la hiérarchie ; séparateur éditable.
* Bouton Ajouter à la grille en haut et en bas de la vue Composants.
* Même gestion des variantes et des états dans chaque vue ; affectations des exemples de page temporaires, sans modifier les éléments enregistrés.


= 0.48.0 =
* Pourtour de l’aperçu avec le fond du site, blanc par défaut, sans ombre de cadre.
* Quatre textes d’essai : page composée, hiérarchie, caractères, texte personnalisé.
* Aperçus typographiques sans composants ; retour en haut, sélection et guides adaptés.


= 0.48.0 =
* Deux vues liées aux mêmes styles : Page de démonstration et Atelier de composants.
* Page fixe avec image et texte, liens, liste, citation, cartes, séparateurs, tableau et formulaire ; sélection des éléments imbriqués.
* Repères indépendants de rythme et de colonnes ; comparaison H1–H6 dans les textes d’essai.
* Atelier vide pour les nouveaux projets, conservation des éléments existants, variantes et états comparés.
* Compositions limitées à l’aperçu ; aucun modèle de page ni nouveau réglage de mise en page exporté.


= 0.48.0 =
* Grille et fonds cyan plus discrets ; poignées visibles à la sélection, au survol et au focus clavier.
* Espacements affichés en multiples de l’unité ; pixels effectifs en infobulle.
* Gouttières de l’aperçu appliquées une seule fois depuis les réglages du projet, origine de grille alignée sur le premier bloc. Export inchangé.


= 0.48.0 =
* Exporter .zip sans icône ; nom éditable dans l’en-tête et depuis la liste des projets, avec protection des révisions.
* Retrait du nom de l’inspecteur Général ; état d’enregistrement déplacé dans l’en-tête.
* Options des palettes WordPress clarifiées : affichage des préréglages natifs et autorisation des valeurs personnalisées ; conservation native des variables CSS expliquée.

= 0.48.0 =
Boutons Installer le thème (flèche bas) et Exporter (flèche haut droite). Installation via WordPress sans activation automatique ; confirmation avant remplacement, sauvegarde temporaire native et restauration sur erreur, activation séparée et accès à l’éditeur. Permissions, contrôles de destination, demandes liées au compte/site, verrou et détection de changements. Styles et modèles Gutenberg conservés, export inchangé.

= 0.39.0 =
Sécurité : refus des extensions exécutables dans les images, contrôle des fonctions CSS de chargement, plafonds de requête, CSS, médias, polices et aperçu. Miniatures WordPress pour l’aperçu, originaux conservés à l’export. Calage optique du H1 limité au Studio. CSS portable à spécificité modérée, chargé avant les styles globaux et déclaré dans l’éditeur ; correctifs du survol des variantes et des séparateurs image. Projets et fonctions existants conservés, format 14.

= 0.38.0 =
Polices par défaut du thème et des titres dans Typographie, avec héritage et exceptions par titre. Famille générique de secours garantie pour les polices importées. Treize interrupteurs WordPress dans Général : palettes et contrôles Gutenberg, exportés et sauvegardés par projet. Nouveaux projets activés, anciens réglages conservés, format 14. Consolidation des anciennes polices identiques des titres sans changement visuel.

= 0.37.0 =
Sélection d’un titre ou paragraphe dans Élément, avec tous ses contrôles typographiques et visuels réunis. Typographie réservée à l’échelle et au rythme communs. Police par défaut accessible dans Élément. Panneau Espaces entre les blocs corrigé : section principale avec les marges et le chevron standards, tableau détaillé en sous-section. Projets et export conservés.

= 0.36.0 =
Inspecteur à trois onglets Général, Typographie et Élément. Réglages typographiques communs et individuels regroupés, taille et interligne sans doublon, rang ou taille personnalisée dans le même menu. Premier clic Normal puis second clic Actif/Ouvert dans l’aperçu des tabs et accordéons. Icône de chaîne séparée barrée pour les côtés déliés. Données et export conservés.

= 0.35.0 =
Éditorial contemporain utilise EB Garamond Regular pour les titres et citations, Inter pour le texte. Ajout de la graisse 300 (Light), contrôles en 600, polices locales et export avec licences. Les projets existants restent inchangés jusqu’à réapplication de la charte.

= 0.34.0 =
Hiérarchies Régulière, Éditoriale et Compacte, indépendantes du rapport d’échelle. Tailles individuelles conservées lors des changements de référence ; réinitialisation adaptée au profil. Cinq tailles Gutenberg cohérentes avec le profil, compatibilité des anciens projets et de leurs chartes.

= 0.33.0 =
Textes d’essai Hiérarchie, Lecture, Caractères & chiffres et texte libre dans l’aperçu, sans modifier le projet ni les exports. Ajout de Work Sans, Poppins, Open Sans et Outfit. Polices locales avec licences, variantes réelles et installation native à l’enregistrement du projet.

= 0.32.0 =
Quatrième charte Éditorial contemporain : Instrument Serif / Inter, référence 18 px, échelle 1,25, bleu et encre froide, composants assortis. Polices locales avec licences, bibliothèque native WordPress et export autonome.

= 0.31.0 =
Polices libres locales Libre Baskerville / Source Sans 3 pour Classique premium ; troisième charte Atelier avec DM Sans. Bibliothèque native WordPress à l’application, styles normal/italique et graisses variables, assets et licences inclus dans le thème exporté.

= 0.30.0 =
Seconde charte Classique premium : Georgia/Arial, ivoire/bordeaux/bronze, rythme éditorial, composants et variantes complets. Choix de cartes avec aperçu fidèle, application et annulation. Fond de prévisualisation fidèle au thème.

= 0.29.0 =
Charte Standard sélectionnable : Arial, gris, boutons plein/outline, styles communs, panneaux et états des onglets/accordéons. Application annulable, statut personnalisé, nouveaux projets préconfigurés. Adaptation, dimensions, grille et médias conservés ; export sans Bootstrap.

= 0.28.0 =
Profils Composition/Lecture fluide/Mixte avec rythme cohérent, bornes et explications. Tailles et espacements personnalisés suivent le choix général. Largeur de lecture indépendante, grille effective, simulation de grands écrans ajustable et export WordPress autonome. Migration stable des anciens projets.

= 0.27.0 =
Fondations de formulaires exportées dans assets/forms.css et chargées dans l’éditeur : labels, aides/placeholder, groupes, cases/radios, états erreur/read-only/disabled et focus. Contrôles natifs, rythme lié à la grille, messages et bordures d’erreur cohérents.

= 0.26.0 =
Images/figures et tableaux ajoutables à la planche ; cibles contextuelles, médiathèque native et export autonome. État focus-visible pour liens, boutons et champs, avec contour personnalisable et aperçu immédiat.

= 0.21.1 =
Sélection des images confiée à la médiathèque native, compatibilité SVG avec Safe SVG, retrait des limites de formats et de poids propres à l’atelier. Stabilisation de l’inspecteur du séparateur lors des changements de style ; un seul sélecteur de style visible.

= 0.21.0 =
Séparateurs natifs et styles supplémentaires, motifs en image centrés/répétés/étirés. Icônes des styles de boutons et puces de listes en images. Médiathèque WordPress, copie des médias utilisés dans assets/images, déduplication et thème autonome.

= 0.20.0 =
Boutons Plein et Contour, styles supplémentaires nommés copiés depuis le style sélectionné, réglages indépendants normal/survol et export des variantes natives dans Gutenberg. Fond transparent sélectionnable. Conservation des réglages existants.

= 0.19.0 =
Sections et sous-sections repliables harmonisées avec les panneaux WordPress. Couleurs, dimensions, polices, rythme et échelle regroupés ; replis secondaires pour les valeurs exactes, les marges et les bordures. États d’ouverture conservés pendant la navigation. Correction d’un doublon d’inspecteur lors du changement de titre. Export inchangé.

= 0.18.1 =
Cinq préréglages natifs WordPress éditables, ajout d’ombres nommées, prise en charge des deux couches de Contour et conservation des ombres existantes.

= 0.18.0 =
CSS avancé ciblé par élément et état. Marges internes, marges externes des composants et bordures à quatre côtés liés ou indépendants. Bords du site directionnels. Ombres globales réutilisables, ombres personnalisées, box-shadow et drop-shadow. Conservation des anciens réglages et export autonome.

= 0.17.0 =
Sélection et styles distincts des panneaux, barres, éléments et conteneurs des onglets/accordéons. Espacement, alignement et retour à la ligne des onglets ; barre compacte par défaut. Conservation des états ouverts pendant l’édition. Export natif et feuille de composants autonome.

= 0.16.1 =
Boutons : marges internes horizontale et verticale indépendantes, puis Avant/Après sur la ligne suivante. Export des quatre côtés et conservation des anciens réglages uniformes.

= 0.16.0 =
Espacements 30/40/50/60/70, dimensions de site dans un panneau dépliable, grande largeur fluide et plafonnée, largeur de lecture, gouttière et bords liés à la grille. Repères de mise en page dans l’atelier et export natif autonome. Format de projet 10.

= 0.15.0 =
Cinq tailles de police partagées (Petit, Normal, Grand, Très grand, Énorme), calculées selon la référence et le rapport ; tableau dans Général. Styles intermédiaires et personnalisés conservés sans ajouter de préréglages. Espacement des caractères en pixels et migration unique des anciens réglages en em. Format de projet 9.

= 0.14.2 =
Réglages de graisse et décoration pour les paragraphes et H1 à H6. Espacement des caractères en em sur tous les éléments textuels et leurs états. Interface typographique partagée, sauvegarde et export.

= 0.14.1 =
Palette déplacée après la grille, cinq petites pastilles par rangée et édition au clic dans une fenêtre contextuelle. Ajout d’Accent 3 aux palettes initiales de quatre couleurs sans remplacer les couleurs existantes.

= 0.14.0 =
Sur la branche 0.11.1 : palette nommée et références partagées, ajout de liens, boutons, listes, onglets et accordéons à la planche. Inspecteurs actifs avec états normal/survol/actif, variantes de listes nommées et export autonome. Pré-requis natifs détectés. Format de projet 8 avec migration conservant typographie et rythme.

= 0.11.1 =
Reprise de la 0.11.0 : inspecteur à droite séparé en onglets Général et Élément, navigation clavier et ouverture contextuelle. État de liaison à l’échelle informatif et action de rétablissement séparée. Aperçu, données et export conservés.

= 0.11.0 =
Libellés plus clairs pour l’interligne et l’espace après. Cinq espacements Gutenberg exportés à ×1, ×2, ×3, ×4 et ×8 de la grille, utilisables pour margin, padding et gap.

= 0.10.0 =
Un seul rythme recommandé utilisé par défaut et lié à la typographie. Personnalisations conservées, tableau des valeurs réellement appliquées et bouton unique de retour au rythme recommandé.

= 0.9.0 =
Inspecteur hiérarchisé selon deux groupes, styles natifs WordPress sans vert, suggestions repliables, remise à zéro des espacements et état de liaison cliquable.

= 0.8.0 =
Police par défaut du thème choisie en premier, héritage pour tous les éléments, personnalisations par balise et retour au défaut. Migration des anciens brouillons sans changement visuel.

= 0.7.0 =
Polices installées dans la bibliothèque WordPress disponibles dans le sélecteur. Chargement dans l’aperçu isolé et copie des familles utilisées dans le thème autonome.

= 0.6.0 =
Espacements suggérés selon les interlignes, aperçu avant application, édition par niveau et conservation des réglages manuels.

= 0.5.0 =
Espacements contextuels entre titres et paragraphes. Suppression du mode Précision et de ses lignes.

= 0.4.1 =
Grille cyan sans traits épais et fonds turquoise translucides sur tous les titres et paragraphes.

= 0.4.0 =
Échelles proportionnelles, rapport personnalisé, rangs, tailles individuelles et presets natifs WordPress.

= 0.3.0 =
Départ sur le premier repère principal, calage optique du H1, grille allégée, cadre exact et lignes de base mesurées.

= 0.22.1 =
Indicateur d’onglet actif : affichage, épaisseur et couleur configurables, également pour les variantes et dans le thème exporté.

= 0.23.0 =
Gestion de plusieurs projets par utilisateur : création, ouverture, duplication et suppression confirmée. Migration du brouillon existant. Alerte avant de quitter sans enregistrer et protection contre les sauvegardes obsolètes. Export ZIP du thème conservé.

= 0.24.0 =
Citation, code préformaté, légende et formulaire ajoutables à la grille. Styles globaux partagés des champs dans textInput/select et styles d’envoi liés aux boutons. Familles de polices des éléments embarquées dans le thème.

= 0.25.0 =
Inspecteur réorganisé : quatre groupes généraux, cible et portée visibles, styles et états distincts, valeurs héritées avec Personnaliser/Rétablir, navigation vers les références et groupes de contrôles homogènes. Projets et export conservés.

= 0.25.1 =
Inspecteur compact : suppression alignée au titre, textes redondants retirés, propriétés CSS de typographie sur deux colonnes avec Edit/Reset, unités et liaison à droite des valeurs directionnelles, couleurs et bordures regroupées.

= 0.25.2 =
Suppression des replis inutiles dans les sections courtes. Padding/margin directement visibles dans Espacements ; valeurs exactes, rang d’échelle et dimensions en lignes compactes avec libellé et champ côte à côte.

= 0.25.3 =
Icône de chaîne séparée quand les côtés sont déliés. Nuancier visuel d’ombres, éditable au clic dans Général et sélectionnable sur les éléments, avec noms et retour à la ligne.
