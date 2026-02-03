
# TP - Commande de Pizza en Ligne


## Contexte du projet

Vous allez développer un système de commande de pizza en ligne en trois étapes. Le HTML et le CSS sont entièrement fournis. Votre travail consiste uniquement à écrire le code PHP nécessaire pour faire fonctionner l'application.

## Structure du projet

Le projet est organisé comme suit :
- etape1.php : Sélection de la pizza (taille et type de pâte)
- etape2.php : Saisie des coordonnées et choix des ingrédients supplémentaires
- confirmation.php : Affichage du récapitulatif de la commande
- partials/ : Contient les fichiers inclus (header et navigation)
- assets/ : Contient les ressources (CSS et images)


## ÉTAPE 1 : Sélection de la pizza (etape1.php)

### Description

Cette page est un formulaire complet permettant à l'utilisateur de choisir la taille de sa pizza et le type de pâte. Elle utilise la méthode GET pour transmettre les données à la page suivante.

### Fonctionnement actuel

Le formulaire est déjà entièrement fonctionnel en HTML. Il contient :
- Trois boutons radio pour la taille : petite (8 euros), moyenne (12 euros), grande (16 euros)
- Deux boutons radio pour le type de pâte : fine ou épaisse
- Un bouton de soumission qui envoie vers etape2.php

### Ce que vous devez faire

AUCUNE modification n'est nécessaire sur cette page. Le formulaire est déjà configuré avec :
- Ajouter la méthode qui permet d'envoyer les données via l'URL
- Les données doivent être envoyées à etape2.php avec les valeurs correctes


### Test de la page

Vérifiez que :
1. Vous pouvez sélectionner une taille de pizza
2. Vous pouvez sélectionner un type de pâte
3. En cliquant sur "Suivant", vous êtes redirigé vers etape2.php
4. L'URL de la page suivante contient les paramètres : etape2.php?taille=petite&pate=fine (exemple)



## ÉTAPE 2 : Coordonnées et ingrédients (etape2.php)

### Description

Cette page récupère les données de l'étape 1, affiche un récapitulatif, puis présente un formulaire pour collecter les informations de livraison et les ingrédients supplémentaires.

### Traitement à effectuer EN DÉBUT DE PAGE (avant le HTML)

#### 1. Vérification de l'accès à la page

Vous devez sécuriser l'accès à cette page pour éviter qu'un utilisateur y accède directement sans avoir complété l'étape 1.

**Vérifications à effectuer :**
- Vérifier que le paramètre GET "taille" existe
- Vérifier que le paramètre GET "pate" existe

**En cas d'échec :**
- Rediriger l'utilisateur vers etape1.php
- Arrêter immédiatement l'exécution du script (die ou exit)

**En cas de succès :**
- Récupérer la valeur du paramètre "taille" et la stocker dans une variable
- Récupérer la valeur du paramètre "pate" et la stocker dans une variable


### Affichage du récapitulatif

Dans la section "recap-box", vous devez :
- Remplacer les underscores "___________" de la taille par la variable correspondante
- Remplacer les underscores "___________" du type de pâte par la variable correspondante
- Utiliser la fonction de sécurisation pour afficher ces valeurs


