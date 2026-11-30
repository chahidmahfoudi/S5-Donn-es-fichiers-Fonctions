<?php

require_once 'fonctions.php';

$articles = get_article();

$categories = get_categorie();

require 'index-template.php';