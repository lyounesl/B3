<?php


	$libProduit = $_POST[ "libelle" ] ;
	
	require "modeles/ModeleSBProduits.php" ;

	$libelleProduit= htmlspecialchars($libProduit, ENT_QUOTES, 'UTF-8');

	$produits = ModeleSBProduits::getProduitsByLibelle( $libelleProduit ) ;

	
	require "vues/vue-produits-recherches.php" ;

?>
