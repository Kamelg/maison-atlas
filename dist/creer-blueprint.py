import json,sys
base=sys.argv[1]; out=sys.argv[2]
bp={
 "$schema":"https://playground.wordpress.net/blueprint-schema.json",
 "meta":{"title":"Maison Atlas — démonstration","description":"Boucherie & épicerie à Bastogne : thème et extension Maison Atlas avec contenus et produits de démonstration.","author":"Maison Atlas"},
 "landingPage":"/",
 "preferredVersions":{"php":"8.3","wp":"latest"},
 "features":{"networking":True},
 "login":True,
 "steps":[
  {"step":"setSiteLanguage","language":"fr_FR"},
  {"step":"installPlugin","pluginData":{"resource":"wordpress.org/plugins","slug":"woocommerce"},"options":{"activate":True}},
  {"step":"installPlugin","pluginData":{"resource":"wordpress.org/plugins","slug":"autodescription"},"options":{"activate":True}},
  {"step":"setSiteLanguage","language":"fr_FR"},
  {"step":"installTheme","themeData":{"resource":"url","url":base+"maison-atlas-theme.zip"},"options":{"activate":True}},
  {"step":"installPlugin","pluginData":{"resource":"url","url":base+"maison-atlas-core.zip"},"options":{"activate":True}},
  {"step":"runPHP","code":"<?php require '/wordpress/wp-load.php'; ma_install_prepare();"},
  {"step":"runPHP","code":"<?php require '/wordpress/wp-load.php'; ma_install_content( array( 'demo' => true ) );"}
 ]
}
json.dump(bp,open(out,'w'),indent=2,ensure_ascii=False)
