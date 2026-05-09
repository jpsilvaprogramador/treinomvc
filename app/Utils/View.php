<?php

namespace App\Utils;

//Classe de gerenciamento das views
class View
{

/**
 * Método responsável por retornar o conteúdo de uma view
 * @param string $view
 * @return string
 */
private static function getContentView($view)
{
    $file = __DIR__ . '/../../src/view/' .$view. '.html';
    return file_exists($file) ? file_get_contents($file) : '';
}

/**
 * Métido responsável por retornar o conteúdo renderizado de uma view
 * @param string $view
 * @return string
 */
public static function render($view)
{
    //Exibe o conteúdo da view e o retorna renderizado
    $contentView = self::getContentView($view);
    return $contentView;
}
}